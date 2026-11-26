<?php

namespace App\Http\Controllers;

use App\Models\Reception;
use App\Models\ReceptionDetail;
use App\Models\MissionCollecte;
use App\Models\Fournisseur;
use App\Models\Person;
use App\Models\Materiau;
use App\Models\ZoneStockage;
use App\Models\StockMP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Services\NumberingService;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceptionController extends Controller
{
    public const SCREEN_CODE = 'reception_receptions';

    public function index(Request $request)
    {
        $screen = self::SCREEN_CODE;

        $query = $this->buildFilteredQuery($request);

        $receptions = $query->orderBy('created_at', 'desc')
                            ->paginate(15)
                            ->appends($request->all());

        $fournisseurs = Fournisseur::where('fournisseur_bloque', 0)->orderBy('nom_fournisseur', 'asc')->get();

        $existingMissionIds = Reception::whereNotNull('mission_collecte_id')
            ->pluck('mission_collecte_id')
            ->toArray();

        $allMissionsRaw = MissionCollecte::with([
            'chauffeur',
            'equipement',
            'demandes.fournisseur',
            'demandes.materiau',
        ])->get();

        $missions = $allMissionsRaw->map(function($mission) {
            $linkedDemande = $mission->demandes->first();
            $quantiteAllouee = $linkedDemande
                ? (float) ($linkedDemande->pivot->quantite_allouee ?? $linkedDemande->quantite_estimee ?? 0)
                : null;

            return [
                'id' => $mission->id,
                'numero' => $mission->numero,
                'fournisseurs_text' => $mission->fournisseurs_text,
                'demande_numero' => $linkedDemande?->numero,
                'materiau_id' => $linkedDemande?->materiau_id,
                'materiau_nom' => $linkedDemande?->materiau?->nom,
                'materiau_unite' => $linkedDemande?->materiau?->unite ?? 'Kg',
                'quantite_allouee' => $quantiteAllouee,
                'chauffeur' => $mission->chauffeur ? ['nom' => $mission->chauffeur->nom, 'prenom' => $mission->chauffeur->prenom] : null,
                'equipement' => $mission->equipement ? [
                    'matricule' => $mission->equipement->immatriculation ?? $mission->equipement->matricule ?? $mission->equipement->code ?? '---',
                    'libelle' => $mission->equipement->libelle ?? $mission->equipement->nom ?? '---'
                ] : null
            ];
        });

        $availableMissions = MissionCollecte::where('statut', 'Terminée')
            ->whereNotIn('id', $existingMissionIds)
            ->orderBy('numero', 'asc')
            ->get();

        $controleurs = Person::where('actif', 1)->get(); 
        $materiaux = Materiau::where('actif', 1)->get();
        $zones = ZoneStockage::where('actif', 1)->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('reception._table', compact('receptions', 'screen', 'zones'))->render(),
                'pagination' => (string) $receptions->links()
            ]);
        }

        $countEnAttenteTare = Reception::where('statut', 'En attente Tare')->count();
        $countEnAttenteValidation = Reception::where('statut', 'En attente Validation')->count();
        $countAcceptee = Reception::where('statut', 'Acceptée')->count();

        return view('reception.index', compact(
            'receptions', 
            'missions', 
            'availableMissions', 
            'fournisseurs', 
            'controleurs', 
            'materiaux', 
            'zones', 
            'screen',
            'countEnAttenteTare',
            'countEnAttenteValidation',
            'countAcceptee'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_reception' => 'required|in:Collecte Interne,Réception Directe',
            'mission_collecte_id' => 'required_if:type_reception,Collecte Interne|nullable|exists:MissionCollecte,id',
            'fournisseur_id' => 'nullable|exists:Fournisseur,id',
            'date_reception' => 'required|date',
            'poids_fournisseur' => 'nullable|numeric|min:0',
            'poids_entree' => 'required|numeric|min:0',
            'materiau_id' => 'required_if:type_reception,Réception Directe|nullable|exists:Materiau,id',
            'prix_unitaire' => 'nullable|numeric|min:0',
            'observation' => 'nullable|string',
        ]);

        $resolved = $this->resolveReceptionMissionData($request);
        if (!$resolved['materiau_id']) {
            return back()->withInput()->withErrors([
                'materiau_id' => 'La matière est requise et n\'a pas pu être résolue depuis la mission sélectionnée.',
            ]);
        }

        DB::transaction(function () use ($request, $resolved) {
            $reception = Reception::create([
                'numero' => null,
                'mission_collecte_id' => $request->type_reception === 'Collecte Interne' ? $request->mission_collecte_id : null,
                'fournisseur_id' => $resolved['fournisseur_id'],
                'type_reception' => $request->type_reception,
                'date_reception' => Carbon::parse($request->date_reception)->format('Y-m-d H:i:s'),
                'poids_fournisseur' => $request->poids_fournisseur,
                'poids_entree' => $request->poids_entree,
                'poids_sortie' => null,
                'poids_net' => null,
                'statut' => 'En attente Tare',
                'observation' => $request->observation
            ]);

            $quantiteDeclaree = $request->filled('poids_fournisseur')
                ? $request->poids_fournisseur
                : ($resolved['quantite_allouee'] ?? 0);

            ReceptionDetail::create([
                'reception_id' => $reception->id,
                'materiau_id' => $resolved['materiau_id'],
                'quantite_declaree' => $quantiteDeclaree,
                'quantite_reelle' => 0,
                'prix_unitaire' => $request->prix_unitaire ?? 0,
                'observation' => null
            ]);
        });
    
        return redirect()->route('reception.index')->with('success', 'Étape 1 enregistrée : Camion en attente de déchargement.');
    }

    /**
     * Résout le fournisseur, la matière et la quantité allouée à partir de la mission sélectionnée.
     */
    protected function resolveReceptionMissionData(Request $request): array
    {
        $finalFournisseurId = $request->fournisseur_id;
        $finalMateriauId = $request->filled('materiau_id') ? (int) $request->materiau_id : null;
        $quantiteAllouee = null;

        if ($request->type_reception === 'Collecte Interne' && $request->mission_collecte_id) {
            $mission = MissionCollecte::with(['demandes.fournisseur', 'demandes.materiau'])
                ->find($request->mission_collecte_id);

            if ($mission) {
                if ($mission->fournisseur) {
                    $finalFournisseurId = $mission->fournisseur->id;
                }

                $linkedDemande = $mission->demandes->first();
                if ($linkedDemande) {
                    $finalMateriauId = $finalMateriauId ?? $linkedDemande->materiau_id;
                    $quantiteAllouee = (float) ($linkedDemande->pivot->quantite_allouee ?? $linkedDemande->quantite_estimee ?? 0);
                }
            }
        }

        return [
            'fournisseur_id'   => $finalFournisseurId,
            'materiau_id'      => $finalMateriauId,
            'quantite_allouee' => $quantiteAllouee,
        ];
    }

    public function storeTare(Request $request, $id)
    {
        $reception = Reception::findOrFail($id);

        if ($reception->statut !== 'En attente Tare') {
            return redirect()->route('reception.index')
                ->with('error', 'Impossible de saisir la tare : la réception n\'est pas en attente de tare.');
        }

        $request->validate([
            'poids_sortie' => 'required|numeric|min:0',
            'observation'  => 'nullable|string',
        ]);

        $poids_net = abs($reception->poids_entree - $request->poids_sortie);

        $newObservation = $request->filled('observation') ? $request->observation : $reception->observation;

        $reception->update([
            'poids_sortie' => $request->poids_sortie,
            'poids_net'    => $poids_net,
            'statut'       => 'En attente Validation',
            'observation'  => $newObservation,
        ]);

        return redirect()->route('reception.index')->with('success', 'Étape 2 enregistrée : Poids Tare ajouté avec succès.');
    }

    /**
     * المصادقة على عملية الاستلام مع تسجيل تاريخ Validation
     */
    public function validateReception(Request $request, $id)
    {
        $reception = Reception::with('details')->findOrFail($id);

        if ($reception->statut !== 'En attente Validation') {
            return redirect()->route('reception.index')
                ->with('error', 'Impossible de valider cette réception : elle n\'est pas en attente de validation.');
        }

        $request->validate([
            'statut'           => 'required|in:Acceptée,Refusée',
            'zone_stockage_id' => 'required_if:statut,Acceptée|nullable|exists:ZoneStockage,id',
            'numero'           => ['nullable', 'string', 'max:30', Rule::unique('Reception', 'numero')->ignore($reception->id)],
            'date_validation'  => 'nullable|date',
            'observation'      => 'nullable|string',
        ], [
            'statut.required'              => 'Veuillez sélectionner une décision finale (Acceptée ou Refusée) avant de clôturer la réception.',
            'statut.in'                    => 'La décision sélectionnée est invalide (doit être Acceptée ou Refusée).',
            'zone_stockage_id.required_if' => 'La zone de stockage est obligatoire lorsque la réception est acceptée.',
            'zone_stockage_id.exists'      => 'La zone de stockage sélectionnée est introuvable.',
        ]);

        if ($request->statut === 'Acceptée') {
            DB::transaction(function () use ($reception, $request) {
                $newObservation = $request->filled('observation') ? $request->observation : $reception->observation;

                // 🟢 استخدام الرقم المدخل، ثم المسجل سابقاً، أو استدعاء NumberingService للإنشاء
                if ($request->filled('numero')) {
                    $numero = trim($request->numero);
                    NumberingService::syncCounterFromNumero('compteur_reception', $numero);
                } elseif (!empty($reception->numero)) {
                    $numero = $reception->numero;
                } else {
                    $numero = NumberingService::generate('compteur_reception');
                }

                $reception->update([
                    'numero'           => $numero,
                    'zone_stockage_id' => $request->zone_stockage_id,
                    'date_validation'  => Carbon::parse($request->date_validation ?? now())->format('Y-m-d H:i:s'),
                    'controleur_id'    => auth()->user()?->person_id ?? $reception->controleur_id,
                    'statut'           => 'Acceptée',
                    'observation'      => $newObservation,
                ]);

                foreach ($reception->details as $detail) {
                    $detail->update([
                        'quantite_reelle' => $reception->poids_net
                    ]);

                    $qteNouvelle = $reception->poids_net;
                    $prixNouveau = $detail->prix_unitaire ?? 0;
                    $zoneId = $request->zone_stockage_id;
                    $materiauId = $detail->materiau_id;

                    $stockExisting = StockMP::where('zone_stockage_id', $zoneId)
                        ->where('materiau_id', $materiauId)
                        ->first();

                    if ($stockExisting) {
                        $qteAncienne = $stockExisting->quantite;
                        $prixAncien = $stockExisting->prix_moyen;
                        $qteTotale = $qteAncienne + $qteNouvelle;

                        $nouveauPrixMoyen = $qteTotale > 0 
                            ? (($qteNouvelle * $prixNouveau) + ($qteAncienne * $prixAncien)) / $qteTotale 
                            : $prixNouveau;

                        $stockExisting->update([
                            'quantite'    => $qteTotale,
                            'prix_moyen'  => $nouveauPrixMoyen,
                            'date_entree' => now(),
                        ]);
                    } else {
                        StockMP::create([
                            'zone_stockage_id' => $zoneId,
                            'materiau_id'      => $materiauId,
                            'quantite'         => $qteNouvelle,
                            'prix_moyen'       => $prixNouveau,
                            'date_entree'      => now(),
                            'statut'           => 'Disponible',
                        ]);
                    }
                }
            });

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Réception validée et acceptée avec succès. Le stock MP a été mis à jour.'
                ]);
            }

            return redirect()->route('reception.index')
                ->with('success', 'Réception validée et acceptée avec succès. Le stock MP a été mis à jour.');
        } elseif ($request->statut === 'Refusée') {
            $newObservation = $request->filled('observation') ? $request->observation : $reception->observation;

            $reception->update([
                'statut'          => 'Refusée',
                'date_validation' => $request->date_validation ? Carbon::parse($request->date_validation)->format('Y-m-d H:i:s') : now(),
                'controleur_id'   => auth()->user()?->person_id ?? $reception->controleur_id,
                'observation'     => $newObservation,
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'La réception a été marquée comme Refusée. Aucun stock n\'a été ajouté.'
                ]);
            }

            return redirect()->route('reception.index')
                ->with('warning', 'La réception a été marquée comme Refusée. Aucun stock n\'a été ajouté.');
        }
    }

    public function update(Request $request, $id)
    {
        $reception = Reception::findOrFail($id);

        if (in_array($reception->statut, ['Acceptée', 'Refusée'])) {
            return redirect()->back()->with('error', 'Impossible de modifier une réception déjà clôturée.');
        }

        $request->validate([
            'type_reception'      => 'required|in:Collecte Interne,Réception Directe',
            'mission_collecte_id' => 'required_if:type_reception,Collecte Interne|nullable|exists:MissionCollecte,id',
            'fournisseur_id'      => 'nullable|exists:Fournisseur,id',
            'numero'              => ['nullable', 'string', 'max:30', Rule::unique('Reception', 'numero')->ignore($reception->id)],
            'poids_fournisseur'   => 'nullable|numeric|min:0',
            'poids_entree'        => 'required|numeric|min:0',
            'poids_sortie'        => 'nullable|numeric|min:0',
            'materiau_id'         => 'required_if:type_reception,Réception Directe|nullable|exists:Materiau,id',
            'prix_unitaire'       => 'nullable|numeric|min:0',
            'observation'         => 'nullable|string',
        ]);

        $resolved = $this->resolveReceptionMissionData($request);
        if (!$resolved['materiau_id']) {
            return back()->withInput()->withErrors([
                'materiau_id' => 'La matière est requise et n\'a pas pu être résolue depuis la mission sélectionnée.',
            ]);
        }

        DB::transaction(function () use ($reception, $request, $resolved) {
            if ($reception->statut === 'En attente Tare') {
                $poidsSortie = null;
                $poidsNet = null;
            } else {
                $poidsSortie = $request->poids_sortie;
                $poidsNet = ($poidsSortie !== null && $poidsSortie !== '') ? abs($request->poids_entree - $poidsSortie) : null;
            }

            $reception->update([
                'mission_collecte_id' => $request->type_reception === 'Collecte Interne' ? $request->mission_collecte_id : null,
                'fournisseur_id'      => $resolved['fournisseur_id'],
                'type_reception'      => $request->type_reception,
                'poids_fournisseur'   => $request->poids_fournisseur,
                'poids_entree'        => $request->poids_entree,
                'poids_sortie'        => $poidsSortie,
                'poids_net'           => $poidsNet,
                'observation'         => $request->observation,
            ]);

            $quantiteDeclaree = $request->filled('poids_fournisseur')
                ? $request->poids_fournisseur
                : ($resolved['quantite_allouee'] ?? 0);

            $detail = $reception->details()->first();
            if ($detail) {
                $detail->update([
                    'materiau_id'       => $resolved['materiau_id'],
                    'quantite_declaree' => $quantiteDeclaree,
                    'prix_unitaire'     => $request->prix_unitaire ?? 0,
                ]);
            }
        });

        return redirect()->route('reception.index')->with('success', 'Réception modifiée avec succès.');
    }

    public function destroy($id)
    {
        $reception = Reception::findOrFail($id);

        if (in_array($reception->statut, ['Acceptée', 'Refusée'])) {
            return redirect()->back()->with('error', 'Impossible de supprimer une réception déjà clôturée.');
        }

        DB::transaction(function () use ($reception) {
            $reception->details()->delete();
            $reception->delete();
        });

        return redirect()->route('reception.index')->with('success', 'Réception supprimée avec succès.');
    }

    /**
     * Imprimer le Bon de Réception au format PDF (Acceptée uniquement)
     */
    public function printPdf($id)
    {
        $reception = Reception::with([
            'details.materiau',
            'zoneStockage',
            'mission.chauffeur',
            'mission.equipement',
            'mission.demandes.fournisseur',
            'fournisseur',
            'controleur'
        ])->findOrFail($id);

        if ($reception->statut !== 'Acceptée') {
            abort(403, "Le Bon de Réception ne peut être imprimé que pour une réception acceptée.");
        }

        $safeNumero = str_replace(['/', '\\', ' '], '_', $reception->numero ?? $reception->id);
        $filename = "Bon_Reception_{$safeNumero}.pdf";

        $pdf = Pdf::loadView('receptions.pdf', compact('reception'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream($filename);
    }

    /**
     * Construire la requête de filtrage multi-critères commune à l'index et à l'export PDF
     */
    private function buildFilteredQuery(Request $request)
    {
        $query = Reception::with([
            'mission.chauffeur', 
            'mission.equipement', 
            'mission.demandes.fournisseur',
            'mission.demandes.materiau',
            'fournisseur', 
            'controleur', 
            'details.materiau',
            'zoneStockage'
        ]);

        // 1. Recherche par N° Réception, N° Mission, ou Matricule de l'équipement
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('numero', 'like', "%{$search}%")
                  ->orWhereHas('mission', function ($m) use ($search) {
                      $m->where('numero', 'like', "%{$search}%")
                        ->orWhereHas('equipement', function ($eq) use ($search) {
                            $eq->where('immatriculation', 'like', "%{$search}%")
                               ->orWhere('code', 'like', "%{$search}%")
                               ->orWhere('nom', 'like', "%{$search}%");
                        });
                  });
            });
        }

        // 2. Statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // 3. Fournisseur (direct ou associé aux demandes de la mission)
        if ($request->filled('fournisseur_id')) {
            $fournisseurId = $request->fournisseur_id;
            $query->where(function ($q) use ($fournisseurId) {
                $q->where('fournisseur_id', $fournisseurId)
                  ->orWhereHas('mission.demandes', function ($d) use ($fournisseurId) {
                      $d->where('fournisseur_id', $fournisseurId);
                  });
            });
        }

        // 4. Matière (via les détails de réception)
        if ($request->filled('materiau_id')) {
            $materiauId = $request->materiau_id;
            $query->whereHas('details', function ($d) use ($materiauId) {
                $d->where('materiau_id', $materiauId);
            });
        }

        // 5. Période : Date début
        if ($request->filled('date_debut')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('date_reception', '>=', $request->date_debut)
                  ->orWhere(function ($sub) use ($request) {
                      $sub->whereNull('date_reception')
                          ->whereDate('created_at', '>=', $request->date_debut);
                  });
            });
        }

        // 6. Période : Date fin
        if ($request->filled('date_fin')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('date_reception', '<=', $request->date_fin)
                  ->orWhere(function ($sub) use ($request) {
                      $sub->whereNull('date_reception')
                          ->whereDate('created_at', '<=', $request->date_fin);
                  });
            });
        }

        // 7. Compatibilité date unique (si transmise par l'ancien filtre)
        if ($request->filled('date')) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('date_reception', $request->date)
                  ->orWhere(function ($sub) use ($request) {
                      $sub->whereNull('date_reception')
                          ->whereDate('created_at', $request->date);
                  });
            });
        }

        return $query;
    }

    /**
     * Exporter la liste récapitulative des réceptions filtrées en PDF (A4 Paysage)
     */
    public function exportPdf(Request $request)
    {
        $query = $this->buildFilteredQuery($request);

        $receptions = $query->orderBy('created_at', 'desc')->get();

        // Récupérer les filtres appliqués pour affichage dans l'en-tête du PDF
        $appliedFilters = [];
        if ($request->filled('search')) {
            $appliedFilters['Recherche'] = $request->search;
        }
        if ($request->filled('statut')) {
            $appliedFilters['Statut'] = $request->statut;
        }
        if ($request->filled('fournisseur_id')) {
            $fournisseur = Fournisseur::find($request->fournisseur_id);
            $appliedFilters['Fournisseur'] = $fournisseur ? $fournisseur->nom_fournisseur : 'ID: ' . $request->fournisseur_id;
        }
        if ($request->filled('materiau_id')) {
            $materiau = Materiau::find($request->materiau_id);
            $appliedFilters['Matière'] = $materiau ? $materiau->nom : 'ID: ' . $request->materiau_id;
        }
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $appliedFilters['Période'] = Carbon::parse($request->date_debut)->format('d/m/Y') . ' au ' . Carbon::parse($request->date_fin)->format('d/m/Y');
        } elseif ($request->filled('date_debut')) {
            $appliedFilters['Période'] = 'À partir du ' . Carbon::parse($request->date_debut)->format('d/m/Y');
        } elseif ($request->filled('date_fin')) {
            $appliedFilters['Période'] = "Jusqu'au " . Carbon::parse($request->date_fin)->format('d/m/Y');
        } elseif ($request->filled('date')) {
            $appliedFilters['Période'] = 'Date : ' . Carbon::parse($request->date)->format('d/m/Y');
        }

        // Calcul des métriques de synthèse
        $totalCount = $receptions->count();
        $countAcceptee = $receptions->where('statut', 'Acceptée')->count();
        $countRefusee = $receptions->where('statut', 'Refusée')->count();
        $countEnAttente = $totalCount - ($countAcceptee + $countRefusee);

        $totalPoidsNetAccepte = 0;
        $totalValorisationAcceptee = 0;

        foreach ($receptions as $rep) {
            $isAcceptee = ($rep->statut === 'Acceptée');
            $pNet = (float)($rep->poids_net ?? 0);
            
            if ($isAcceptee) {
                $totalPoidsNetAccepte += $pNet;
            }

            // Calcul valorisation par détail
            $detail = $rep->details->first();
            $pu = $detail ? (float)($detail->prix_unitaire ?? 0) : 0;
            $montant = $pNet * $pu;

            if ($isAcceptee) {
                $totalValorisationAcceptee += $montant;
            }
        }

        $pdf = Pdf::loadView('reception.list_pdf', compact(
            'receptions',
            'appliedFilters',
            'totalCount',
            'countAcceptee',
            'countRefusee',
            'countEnAttente',
            'totalPoidsNetAccepte',
            'totalValorisationAcceptee'
        ));

        $pdf->setPaper('a4', 'landscape');

        $timestamp = Carbon::now()->format('Ymd_His');
        return $pdf->stream("Etat_Receptions_{$timestamp}.pdf");
    }
}