<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemandeCollecte;
use App\Models\MissionCollecte;
use App\Models\Reception;
use App\Models\StockMP;
use App\Models\Materiau;
use App\Models\Fournisseur;
use App\Models\ZoneStockage;
use App\Models\Person;
use App\Models\Equipement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class EtatController extends Controller
{
    protected array $screenCodes = [
        'demande'   => 'etats_demande',
        'mission'   => 'etats_mission',
        'reception' => 'etats_reception',
        'stock'     => 'etats_stock',
    ];

    public function getScreenCode(Request $request)
    {
        $type = $request->route('type') ?? $request->input('type', 'demande');
        return $this->screenCodes[$type] ?? 'etats_demande';
    }

    public function index(Request $request, $type)
    {
        $screen = $this->getScreenCode($request);

        // 1. Construire la requête de base
        $baseQuery = $this->buildQuery($type, $request);

        // 2. CRUCIAL : Calculer les KPIs et totaux globaux sur TOUT le jeu de données filtré (sans pagination)
        $allFilteredData = (clone $baseQuery)->get();
        $kpis = $this->calculateKpis($type, $allFilteredData);

        // 3. Paginer la requête pour l'affichage de la table web (15 lignes / page)
        $data = $baseQuery->paginate(15)->withQueryString();

        // Données d'aide aux filtres
        $materiaux = Materiau::where('actif', 1)->orderBy('nom')->get();
        $fournisseurs = Fournisseur::where('fournisseur_bloque', 0)->orderBy('nom_fournisseur')->get();
        $zones = ZoneStockage::where('actif', 1)->orderBy('nom')->get();
        $chauffeurs = Person::where('actif', 1)
            ->whereHas('role', fn($q) => $q->where('code', 'CHAUFFEUR'))
            ->orderBy('nom')
            ->get();
        $equipements = Equipement::where('actif', 1)->orderBy('immatriculation')->get();

        // Variables de requêtes pour rémanence dans les formulaires
        $dateDebut      = $request->input('date_debut');
        $dateFin        = $request->input('date_fin');
        $statut         = $request->input('statut');
        $fournisseurId  = $request->input('fournisseur_id');
        $materiauId     = $request->input('materiau_id');
        $zoneId         = $request->input('zone_stockage_id');
        $chauffeurId    = $request->input('chauffeur_id');
        $equipementId   = $request->input('equipement_id');

        return view("etats.{$type}", compact(
            'data', 'type', 'screen', 'kpis',
            'dateDebut', 'dateFin', 'statut', 'fournisseurId', 'materiauId',
            'zoneId', 'chauffeurId', 'equipementId',
            'materiaux', 'fournisseurs', 'zones', 'chauffeurs', 'equipements'
        ));
    }

    public function exportPdf(Request $request, $type)
    {
        // Pour le PDF, on extrait 100% du jeu de données filtré (sans pagination)
        $query = $this->buildQuery($type, $request);
        $data = $query->get();

        $kpis = $this->calculateKpis($type, $data);
        $appliedFilters = $this->getAppliedFiltersDescription($type, $request);

        $dateDebut = $request->input('date_debut');
        $dateFin   = $request->input('date_fin');

        $pdf = Pdf::loadView("etats.pdf.{$type}", compact(
            'data', 'type', 'kpis', 'appliedFilters', 'dateDebut', 'dateFin'
        ));

        // Format paysage A4 officiel standard
        $pdf->setPaper('a4', 'landscape');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        $filename = "Etat_" . ucfirst($type) . "_" . now()->format('Ymd_His') . ".pdf";

        return $pdf->download($filename);
    }

    /**
     * Construction de la requête filtrée commune (Web & PDF)
     * Règle stricte: SEULS les enregistrements confirmés/validés/terminés et non supprimés sont retournés.
     */
    private function buildQuery(string $type, Request $request)
    {
        $dateDebut     = $request->input('date_debut');
        $dateFin       = $request->input('date_fin');
        $statut        = $request->input('statut');
        $fournisseurId = $request->input('fournisseur_id');
        $materiauId    = $request->input('materiau_id');
        $zoneId        = $request->input('zone_stockage_id');
        $chauffeurId   = $request->input('chauffeur_id');
        $equipementId  = $request->input('equipement_id');

        return match ($type) {
            // 1. ÉTAT DES DEMANDES DE COLLECTE
            'demande' => (function() use ($dateDebut, $dateFin, $statut, $fournisseurId, $materiauId) {
                $q = DemandeCollecte::with([
                    'fournisseur.filiale',
                    'materiau',
                    'missions.chauffeur',
                    'missions.equipement'
                ]);

                // Règle d'or : Uniquement les demandes validées/actives (exclure En attente, Refusée, Annulée)
                $allowedStatuses = ['Validée', 'Partiellement planifiée', 'Planifiée', 'Traitée'];
                if ($statut && in_array($statut, $allowedStatuses)) {
                    $q->whereRaw("LTRIM(RTRIM(statut)) = ?", [$statut]);
                } else {
                    $q->where(function($sub) {
                        $sub->whereRaw("LTRIM(RTRIM(statut)) IN ('Validée', 'Partiellement planifiée', 'Planifiée', 'Traitée')");
                    });
                }

                // Filtre Fournisseur
                if ($fournisseurId) {
                    $q->where('fournisseur_id', $fournisseurId);
                }

                // Filtre Matériau
                if ($materiauId) {
                    $q->where('materiau_id', $materiauId);
                }

                // Filtre Date (date_demande ou created_at) sans troncature forcée
                if ($dateDebut) {
                    $q->where(function($sub) use ($dateDebut) {
                        $sub->whereDate('date_demande', '>=', $dateDebut)
                            ->orWhere(function($sub2) use ($dateDebut) {
                                $sub2->whereNull('date_demande')
                                     ->where('created_at', '>=', "{$dateDebut} 00:00:00");
                            });
                    });
                }
                if ($dateFin) {
                    $q->where(function($sub) use ($dateFin) {
                        $sub->whereDate('date_demande', '<=', $dateFin)
                            ->orWhere(function($sub2) use ($dateFin) {
                                $sub2->whereNull('date_demande')
                                     ->where('created_at', '<=', "{$dateFin} 23:59:59");
                            });
                    });
                }

                return $q->orderBy('date_demande', 'desc')->orderBy('id', 'desc');
            })(),

            // 2. ÉTAT DES MISSIONS DE COLLECTE
            'mission' => (function() use ($dateDebut, $dateFin, $chauffeurId, $equipementId, $fournisseurId) {
                $q = MissionCollecte::with([
                    'chauffeur',
                    'equipement',
                    'demandes.fournisseur',
                    'demandes.materiau',
                    'receptions' => fn($r) => $r->whereRaw("LTRIM(RTRIM(statut)) IN ('Acceptée', 'Acceptee')"),
                    'receptions.details.materiau',
                    'receptions.zoneStockage'
                ]);

                // Règle d'or : Uniquement les missions clôturées et terminées AYANT au moins une réception Acceptée (entrée en stock)
                $q->whereRaw("LTRIM(RTRIM(statut)) = 'Terminée'");
                $q->whereHas('receptions', function($subR) {
                    $subR->whereRaw("LTRIM(RTRIM(statut)) IN ('Acceptée', 'Acceptee')");
                });

                // Filtre Chauffeur
                if ($chauffeurId) {
                    $q->where('chauffeur_id', $chauffeurId);
                }

                // Filtre Camion / Équipement
                if ($equipementId) {
                    $q->where('equipement_id', $equipementId);
                }

                // Filtre Fournisseur (via les demandes de la mission)
                if ($fournisseurId) {
                    $q->whereHas('demandes', fn($sub) => $sub->where('fournisseur_id', $fournisseurId));
                }

                // Filtre Date (date_retour réelle ou date_depart)
                if ($dateDebut) {
                    $q->where(function($sub) use ($dateDebut) {
                        $sub->whereDate('date_retour', '>=', $dateDebut)
                            ->orWhere(function($sub2) use ($dateDebut) {
                                $sub2->whereNull('date_retour')
                                     ->whereDate('date_depart', '>=', $dateDebut);
                            })
                            ->orWhere(function($sub3) use ($dateDebut) {
                                $sub3->whereNull('date_retour')
                                     ->whereNull('date_depart')
                                     ->where('created_at', '>=', "{$dateDebut} 00:00:00");
                            });
                    });
                }
                if ($dateFin) {
                    $q->where(function($sub) use ($dateFin) {
                        $sub->whereDate('date_retour', '<=', $dateFin)
                            ->orWhere(function($sub2) use ($dateFin) {
                                $sub2->whereNull('date_retour')
                                     ->whereDate('date_depart', '<=', $dateFin);
                            })
                            ->orWhere(function($sub3) use ($dateFin) {
                                $sub3->whereNull('date_retour')
                                     ->whereNull('date_depart')
                                     ->where('created_at', '<=', "{$dateFin} 23:59:59");
                            });
                    });
                }

                return $q->orderBy('date_retour', 'desc')->orderBy('id', 'desc');
            })(),

            // 3. ÉTAT DES RÉCEPTIONS DE MATIÈRES
            'reception' => (function() use ($dateDebut, $dateFin, $fournisseurId, $materiauId) {
                $q = Reception::with([
                    'mission.chauffeur',
                    'mission.equipement',
                    'mission.demandes.fournisseur',
                    'fournisseur',
                    'controleur',
                    'details.materiau',
                    'zoneStockage'
                ]);

                // Règle d'or : Uniquement les réceptions confirmées et acceptées
                $q->whereRaw("LTRIM(RTRIM(statut)) IN ('Acceptée', 'Acceptee')");

                // Filtre Fournisseur (direct ou lié aux demandes de la mission)
                if ($fournisseurId) {
                    $q->where(function($sub) use ($fournisseurId) {
                        $sub->where('fournisseur_id', $fournisseurId)
                            ->orWhereHas('mission.demandes', fn($d) => $d->where('fournisseur_id', $fournisseurId));
                    });
                }

                // Filtre Matériau (via ReceptionDetail)
                if ($materiauId) {
                    $q->whereHas('details', fn($d) => $d->where('materiau_id', $materiauId));
                }

                // Filtre Date (date_validation ou date_reception)
                if ($dateDebut) {
                    $q->where(function($sub) use ($dateDebut) {
                        $sub->whereDate('date_validation', '>=', $dateDebut)
                            ->orWhere(function($sub2) use ($dateDebut) {
                                $sub2->whereNull('date_validation')
                                     ->whereDate('date_reception', '>=', $dateDebut);
                            })
                            ->orWhere(function($sub3) use ($dateDebut) {
                                $sub3->whereNull('date_validation')
                                     ->whereNull('date_reception')
                                     ->where('created_at', '>=', "{$dateDebut} 00:00:00");
                            });
                    });
                }
                if ($dateFin) {
                    $q->where(function($sub) use ($dateFin) {
                        $sub->whereDate('date_validation', '<=', $dateFin)
                            ->orWhere(function($sub2) use ($dateFin) {
                                $sub2->whereNull('date_validation')
                                     ->whereDate('date_reception', '<=', $dateFin);
                            })
                            ->orWhere(function($sub3) use ($dateFin) {
                                $sub3->whereNull('date_validation')
                                     ->whereNull('date_reception')
                                     ->where('created_at', '<=', "{$dateFin} 23:59:59");
                            });
                    });
                }

                return $q->orderBy('date_validation', 'desc')->orderBy('id', 'desc');
            })(),

            // 4. ÉTAT DES STOCKS MP
            'stock' => (function() use ($materiauId, $zoneId, $dateDebut, $dateFin) {
                $q = StockMP::with(['materiau', 'zoneStockage']);

                // Règle d'or : Stocks actifs et disponibles avec quantité positive
                $q->where(function($sub) {
                    $sub->whereNull('statut')
                        ->orWhereRaw("LTRIM(RTRIM(statut)) = 'Disponible'");
                })->where('quantite', '>', 0);

                // Filtre Matériau
                if ($materiauId) {
                    $q->where('materiau_id', $materiauId);
                }

                // Filtre Zone de Stockage
                if ($zoneId) {
                    $q->where('zone_stockage_id', $zoneId);
                }

                // Filtrage optionnel par date_entree
                if ($dateDebut) {
                    $q->whereDate('date_entree', '>=', $dateDebut);
                }
                if ($dateFin) {
                    $q->whereDate('date_entree', '<=', $dateFin);
                }

                return $q->orderBy('quantite', 'desc');
            })(),

            default => abort(404),
        };
    }

    /**
     * Calcul rigoureux et consolidé des KPIs (100% sur données confirmées)
     */
    private function calculateKpis(string $type, $data): array
    {
        return match ($type) {
            'demande' => [
                'total_count'        => $data->count(),
                'total_qte_estimee'  => (float) $data->sum('quantite_estimee'),
                'count_validee'      => $data->filter(fn($d) => strcasecmp(trim((string)$d->statut), 'Validée') === 0)->count(),
                'count_partiellement'=> $data->filter(fn($d) => strcasecmp(trim((string)$d->statut), 'Partiellement planifiée') === 0)->count(),
                'count_planifiee'    => $data->filter(fn($d) => strcasecmp(trim((string)$d->statut), 'Planifiée') === 0)->count(),
                'count_traitee'      => $data->filter(fn($d) => strcasecmp(trim((string)$d->statut), 'Traitée') === 0)->count(),
            ],
            'mission' => [
                'total_count'        => $data->count(),
                'total_demandes'     => $data->sum(fn($m) => $m->demandes->count()),
                'total_qte_estimee'  => (float) $data->sum(fn($m) => $m->demandes->sum('quantite_estimee')),
                // Utilise la méthode d'accès robuste poids_net_accepte pour garantir une parité exacte à 100% avec les lignes du tableau
                'total_poids_net'    => (float) $data->sum(fn($m) => $m->poids_net_accepte),
                'unique_chauffeurs'  => $data->pluck('chauffeur_id')->filter()->unique()->count(),
                'unique_camions'     => $data->pluck('equipement_id')->filter()->unique()->count(),
            ],
            'reception' => [
                'total_count'        => $data->count(),
                'total_poids_net'    => (float) $data->sum('poids_net'),
                'total_valorisation' => (float) $data->sum(function($rep) {
                    $detail = $rep->details->first();
                    $prix = $detail ? (float)($detail->prix_unitaire ?? 0) : 0;
                    return (float)($rep->poids_net ?? 0) * $prix;
                }),
                'poids_moyen'        => $data->count() > 0 ? ((float) $data->sum('poids_net') / $data->count()) : 0,
            ],
            'stock' => [
                'total_count'        => $data->count(),
                'total_quantite_kg'  => (float) $data->sum('quantite'),
                'total_quantite_ton' => ((float) $data->sum('quantite')) / 1000,
                'total_valorisation' => (float) $data->sum(fn($s) => (float)$s->quantite * (float)($s->prix_moyen ?? 0)),
                'unique_materiaux'   => $data->pluck('materiau_id')->filter()->unique()->count(),
                'unique_zones'       => $data->pluck('zone_stockage_id')->filter()->unique()->count(),
            ],
            default => [],
        };
    }

    /**
     * Libellé descriptif des filtres actifs pour le bandeau officiel du PDF
     */
    private function getAppliedFiltersDescription(string $type, Request $request): array
    {
        $filters = [];

        // Filtre Statut (Demandes)
        if ($request->filled('statut')) {
            $filters['Statut'] = $request->statut;
        } elseif ($type === 'demande') {
            $filters['Statut'] = 'Toutes les demandes validées (Validée, Planifiée, Traitée)';
        } elseif ($type === 'mission') {
            $filters['Statut'] = 'Missions Clôturées & Terminées uniquement';
        } elseif ($type === 'reception') {
            $filters['Statut'] = 'Réceptions Validées & Acceptées uniquement';
        } elseif ($type === 'stock') {
            $filters['Statut'] = 'Lots de Stock Disponibles (> 0 Kg)';
        }

        // Filtre Période
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $filters['Période'] = 'Du ' . Carbon::parse($request->date_debut)->format('d/m/Y') . ' au ' . Carbon::parse($request->date_fin)->format('d/m/Y');
        } elseif ($request->filled('date_debut')) {
            $filters['Période'] = 'À partir du ' . Carbon::parse($request->date_debut)->format('d/m/Y');
        } elseif ($request->filled('date_fin')) {
            $filters['Période'] = 'Jusqu\'au ' . Carbon::parse($request->date_fin)->format('d/m/Y');
        } else {
            $filters['Période'] = 'Historique complet (aucun filtre de date)';
        }

        // Filtre Fournisseur
        if ($request->filled('fournisseur_id')) {
            $fournisseur = Fournisseur::find($request->fournisseur_id);
            if ($fournisseur) {
                $filters['Fournisseur'] = $fournisseur->nom_fournisseur;
            }
        }

        // Filtre Matériau
        if ($request->filled('materiau_id')) {
            $materiau = Materiau::find($request->materiau_id);
            if ($materiau) {
                $filters['Matériau'] = $materiau->nom;
            }
        }

        // Filtre Zone
        if ($request->filled('zone_stockage_id')) {
            $zone = ZoneStockage::find($request->zone_stockage_id);
            if ($zone) {
                $filters['Zone de Stockage'] = $zone->nom;
            }
        }

        // Filtre Chauffeur
        if ($request->filled('chauffeur_id')) {
            $chauffeur = Person::find($request->chauffeur_id);
            if ($chauffeur) {
                $filters['Chauffeur'] = $chauffeur->nom . ' ' . $chauffeur->prenom;
            }
        }

        // Filtre Camion
        if ($request->filled('equipement_id')) {
            $camion = Equipement::find($request->equipement_id);
            if ($camion) {
                $filters['Véhicule'] = $camion->immatriculation . ' (' . $camion->nom . ')';
            }
        }

        return $filters;
    }
}
