<?php

namespace App\Http\Controllers;

use App\Models\MissionCollecte;
use App\Models\DemandeCollecte;
use App\Models\Person;
use App\Models\Equipement;
use App\Models\Reception;
use App\Services\NumberingService; // 👈 استدعاء خدمة الترقيم
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MissionCollecteController extends Controller
{
    public const SCREEN_CODE = 'collecte_missions';

    public function index(Request $request)
    {
        $screen = self::SCREEN_CODE;
        
        $query = MissionCollecte::with(['chauffeur', 'equipement', 'demandes']);
    
        // 🔒 عزل البيانات على مستوى السائق (Data Ownership)
        $user = auth()->user();
        if ($user && ($user->profile?->code === 'CHAUFFEUR' || $user->person?->role?->code === 'CHAUFFEUR')) {
            $query->where('chauffeur_id', $user->person_id);
        }

        // 1. فلترة حسب نص البحث
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero', 'like', "%{$search}%")
                  ->orWhereHas('chauffeur', function($ch) use ($search) {
                      $ch->where('nom', 'like', "%{$search}%")
                         ->orWhere('prenom', 'like', "%{$search}%");
                  });
            });
        }
    
        // 2. فلترة حسب الحالة
        if ($request->filled('status') && $request->status !== 'ALL') {
            $query->where('statut', $request->status);
        }
    
        // 3. الترقيم مع الحفاظ على مدخلات البحث
        $missions = $query->latest()->paginate(15)->appends($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('collecte._missions_table', compact('missions', 'screen'))->render(),
                'pagination' => (string) $missions->links()
            ]);
        }
    
        $activeMissions = MissionCollecte::whereRaw("LTRIM(RTRIM(statut)) IN ('Planifiée', 'En cours')")
            ->get(['chauffeur_id', 'equipement_id']);

        $busyChauffeurIds = $activeMissions->pluck('chauffeur_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $busyEquipementIds = $activeMissions->pluck('equipement_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $chauffeurs = Person::where('actif', 1)
            ->whereHas('role', function($q) { 
                $q->where('code', 'CHAUFFEUR'); 
            })
            ->when(count($busyChauffeurIds) > 0, fn($q) => $q->whereNotIn('id', $busyChauffeurIds))
            ->orderBy('nom', 'asc')
            ->get();
            
        $equipements = Equipement::where('actif', 1)
            ->where('type', 'Camion')
            ->whereRaw("LTRIM(RTRIM(etat)) = 'Disponible'")
            ->when(count($busyEquipementIds) > 0, fn($q) => $q->whereNotIn('id', $busyEquipementIds))
            ->orderByRaw('CASE WHEN capacite_max IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('capacite_max', 'asc')
            ->orderBy('nom', 'asc')
            ->get();
    
        $allDemandes = DemandeCollecte::whereIn('statut', ['Validée', 'Partiellement planifiée', 'Planifiée'])
            ->with(['fournisseur', 'materiau', 'missions'])
            ->get();
    
        // 🟢 معاينة الرقم التلقائي القادم للمهمة
        $nextNumero = NumberingService::preview('compteur_mission');

        return view('collecte.missions', compact('missions', 'chauffeurs', 'equipements', 'allDemandes', 'screen', 'nextNumero'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_depart_prevue' => 'required|date',
            'date_retour_prevue' => 'required|date|after_or_equal:date_depart_prevue',
            'chauffeur_id'       => 'required|exists:Person,id',
            'equipement_id'      => 'required|exists:Equipement,id',
            'demande_id'         => 'required_without:demandes|nullable|integer|exists:DemandeCollecte,id',
            'demandes'           => 'required_without:demande_id|nullable|array',
            'quantite_allouee'   => 'nullable',
            'observation'        => 'nullable|string|max:255',
        ], [
            'date_retour_prevue.after_or_equal' => 'La date de retour prévue doit être égale ou supérieure à la date de départ prévue.',
        ]);

        $allocResult = $this->validateSingleDemandAllocation($request);

        if ($allocResult['error'] !== null) {
            return back()->withInput()->with('error', $allocResult['error']);
        }

        if ($availabilityError = $this->validateResourceAvailability(
            (int) $request->chauffeur_id,
            (int) $request->equipement_id,
            (float) $allocResult['totalLoad']
        )) {
            return back()->withInput()->with('error', $availabilityError);
        }

        DB::transaction(function () use ($request, $allocResult) {
            $mission = MissionCollecte::create([
                'numero'           => null,
                'date_depart_prevue' => Carbon::parse($request->date_depart_prevue)->format('Y-m-d H:i:s'), 
                'date_retour_prevue' => Carbon::parse($request->date_retour_prevue)->format('Y-m-d H:i:s'), 
                'chauffeur_id'       => $request->chauffeur_id,
                'equipement_id'      => $request->equipement_id,
                'statut'             => 'Planifiée', 
                'observation'        => $request->observation,
            ]);

            $demande = $allocResult['demande'];
            $mission->demandes()->attach([
                $demande->id => ['quantite_allouee' => $allocResult['totalLoad']],
            ]);

            $demande->syncAllocationStatus();
        });

        return redirect()->route('collecte.missions.index')->with('success', 'Mission créée et planifiée avec succès.');
    }

    /**
     * Enforces the strict 1-to-1 rule (1 Mission = 1 Demande) and validates quantite_allouee.
     */
    protected function validateSingleDemandAllocation(Request $request, ?int $excludeMissionId = null): array
    {
        $rawDemandes = $request->input('demandes');
        $ids = [];

        if (is_array($rawDemandes) && count($rawDemandes) > 0) {
            $ids = array_values(array_unique(array_filter(array_map('intval', $rawDemandes), fn($id) => $id > 0)));
        }

        if ($request->filled('demande_id')) {
            $singleId = (int) $request->input('demande_id');
            if ($singleId > 0) {
                if (count($ids) > 0 && ($ids !== [$singleId])) {
                    return ['error' => 'Une mission de collecte ne peut concerner qu\'une seule demande à la fois.', 'demande' => null, 'totalLoad' => 0.0];
                }
                $ids = [$singleId];
            }
        }

        if (count($ids) !== 1) {
            return ['error' => 'Une mission de collecte ne peut concerner qu\'une seule demande à la fois.', 'demande' => null, 'totalLoad' => 0.0];
        }

        $demandeId = $ids[0];
        $demande = DemandeCollecte::with('missions')->find($demandeId);

        if (!$demande) {
            return ['error' => 'La demande sélectionnée est introuvable.', 'demande' => null, 'totalLoad' => 0.0];
        }

        $statut = trim((string) $demande->statut);
        $isAlreadyOnExcluded = $excludeMissionId !== null
            && $demande->missions->contains(fn($m) => (int) $m->id === $excludeMissionId);

        if (!in_array($statut, ['Validée', 'Partiellement planifiée'], true) && !$isAlreadyOnExcluded) {
            return [
                'error' => "La demande {$demande->numero} n'est plus disponible pour une nouvelle planification (statut : {$statut}).",
                'demande' => null, 'totalLoad' => 0.0,
            ];
        }

        $allocatedOtherMissions = (float) $demande->missions
            ->filter(function ($m) use ($excludeMissionId) {
                if ($excludeMissionId !== null && (int) $m->id === $excludeMissionId) {
                    return false;
                }
                return strcasecmp(trim((string) $m->statut), 'Annulée') !== 0;
            })
            ->sum(fn($m) => $m->pivot->quantite_allouee !== null ? (float) $m->pivot->quantite_allouee : (float) ($demande->quantite_estimee ?? 0));

        $restante = max(0.0, round((float) ($demande->quantite_estimee ?? 0) - $allocatedOtherMissions, 2));

        $rawQtyInput = $request->input('quantite_allouee');
        if (is_array($rawQtyInput)) {
            $rawQty = $rawQtyInput[$demandeId] ?? $rawQtyInput[(string) $demandeId] ?? null;
        } else {
            $rawQty = $rawQtyInput;
        }

        $qty = ($rawQty !== null && $rawQty !== '') ? round((float) $rawQty, 2) : $restante;

        if ($qty <= 0) {
            return [
                'error' => "La quantité à charger pour la demande {$demande->numero} doit être strictement supérieure à 0 Kg.",
                'demande' => null, 'totalLoad' => 0.0,
            ];
        }

        if ($qty > $restante) {
            return [
                'error' => "La quantité demandée pour {$demande->numero} (" . number_format($qty, 2, ',', ' ')
                    . " Kg) dépasse la quantité restante (" . number_format($restante, 2, ',', ' ') . " Kg).",
                'demande' => null, 'totalLoad' => 0.0,
            ];
        }

        return [
            'error'     => null,
            'demande'   => $demande,
            'totalLoad' => $qty,
        ];
    }

    /**
     * Vérifier que le chauffeur et le camion sélectionnés sont disponibles,
     * ne sont affectés à aucune mission active ("Planifiée" ou "En cours")
     * et que la charge allouée respecte la capacité maximale du camion.
     */
    protected function validateResourceAvailability(int $chauffeurId, int $equipementId, float $newMissionWeight, ?int $excludeMissionId = null): ?string
    {
        $chauffeur = Person::where('id', $chauffeurId)
            ->where('actif', 1)
            ->whereHas('role', fn($q) => $q->where('code', 'CHAUFFEUR'))
            ->first();

        if (!$chauffeur) {
            return 'Le chauffeur sélectionné est introuvable ou inactif.';
        }

        $equipement = Equipement::where('id', $equipementId)
            ->where('actif', 1)
            ->where('type', 'Camion')
            ->first();

        if (!$equipement || trim((string) $equipement->etat) !== 'Disponible') {
            return 'Le camion sélectionné n\'est pas disponible (état actuel : ' . ($equipement->etat ?? 'Inconnu') . ').';
        }

        $truckBusy = MissionCollecte::whereRaw("LTRIM(RTRIM(statut)) IN ('Planifiée', 'En cours')")
            ->where('equipement_id', $equipementId)
            ->when($excludeMissionId !== null, fn($q) => $q->where('id', '!=', $excludeMissionId))
            ->exists();

        if ($truckBusy) {
            return 'Ce camion est déjà affecté à une mission active (Planifiée ou En cours).';
        }

        $driverBusy = MissionCollecte::whereRaw("LTRIM(RTRIM(statut)) IN ('Planifiée', 'En cours')")
            ->where('chauffeur_id', $chauffeurId)
            ->when($excludeMissionId !== null, fn($q) => $q->where('id', '!=', $excludeMissionId))
            ->exists();

        if ($driverBusy) {
            return 'Ce chauffeur est déjà affecté à une mission active (Planifiée ou En cours).';
        }

        if ($equipement->capacite_max !== null && (float) $equipement->capacite_max > 0 && $newMissionWeight > (float) $equipement->capacite_max) {
            return 'La charge totale allouée (' . number_format($newMissionWeight, 2, ',', ' ')
                . ' Kg) dépasse la capacité maximale du camion ('
                . number_format((float) $equipement->capacite_max, 2, ',', ' ') . ' Kg).';
        }

        return null;
    }

    /**
     * التحقق من ملكية السائق للمهمة (Record-Level Authorization)
     */
    protected function authorizeChauffeurMission(MissionCollecte $mission): void
    {
        $user = auth()->user();
        if ($user && ($user->profile?->code === 'CHAUFFEUR' || $user->person?->role?->code === 'CHAUFFEUR')) {
            if ((int)$mission->chauffeur_id !== (int)$user->person_id) {
                abort(403, "Action non autorisée sur la mission d'un autre chauffeur.");
            }
        }
    }

    public function update(Request $request, $id)
    {
        $mission = MissionCollecte::findOrFail($id);
        $this->authorizeChauffeurMission($mission);

        if ($mission->statut !== 'Planifiée') {
            return back()->with('error', 'Impossible de modifier une mission en cours ou terminée.');
        }

        $request->validate([
            'date_depart_prevue' => 'required|date',
            'date_retour_prevue' => 'required|date|after_or_equal:date_depart_prevue',
            'chauffeur_id'       => 'required|exists:Person,id',
            'equipement_id'      => 'required|exists:Equipement,id',
            'demande_id'         => 'required_without:demandes|nullable|integer|exists:DemandeCollecte,id',
            'demandes'           => 'required_without:demande_id|nullable|array',
            'quantite_allouee'   => 'nullable',
            'observation'        => 'nullable|string|max:255',
        ], [
            'date_retour_prevue.after_or_equal' => 'La date de retour prévue doit être égale ou supérieure à la date de départ prévue.',
        ]);

        $allocResult = $this->validateSingleDemandAllocation($request, (int) $mission->id);

        if ($allocResult['error'] !== null) {
            return back()->withInput()->with('error', $allocResult['error']);
        }

        if ($availabilityError = $this->validateResourceAvailability(
            (int) $request->chauffeur_id,
            (int) $request->equipement_id,
            (float) $allocResult['totalLoad'],
            (int) $mission->id
        )) {
            return back()->withInput()->with('error', $availabilityError);
        }

        DB::transaction(function () use ($request, $mission, $allocResult) {
            $oldDemandeIds = $mission->demandes()->pluck('demande_collecte_id')->toArray();

            $mission->update([
                'date_depart_prevue' => Carbon::parse($request->date_depart_prevue)->format('Y-m-d H:i:s'),
                'date_retour_prevue' => Carbon::parse($request->date_retour_prevue)->format('Y-m-d H:i:s'),
                'chauffeur_id'       => $request->chauffeur_id,
                'equipement_id'      => $request->equipement_id,
                'observation'        => $request->observation,
            ]);

            $demande = $allocResult['demande'];
            $mission->demandes()->sync([
                $demande->id => ['quantite_allouee' => $allocResult['totalLoad']],
            ]);

            $allAffectedIds = array_unique(array_merge($oldDemandeIds, [$demande->id]));
            foreach (DemandeCollecte::whereIn('id', $allAffectedIds)->get() as $affectedDemande) {
                $affectedDemande->syncAllocationStatus();
            }
        });

        return redirect()->route('collecte.missions.index')->with('success', 'Mission modifiée avec succès.');
    }

    // 🟢 الانطلاق وانشاء الرقم الرسمي تلقائياً
    public function demarrer(Request $request, $id)
    {
        $mission = MissionCollecte::findOrFail($id);
        $this->authorizeChauffeurMission($mission);

        $request->validate([
            'date_depart' => 'required|date',
        ]);

        if ($mission->statut === 'Planifiée') {
            // توليد الرقم الرسمي للمهمة وزيادة العداد في الـ DB
            $officialNumero = NumberingService::generate('compteur_mission');

            $mission->update([
                'numero'      => $officialNumero,
                'statut'      => 'En cours',
                'date_depart' => Carbon::parse($request->date_depart)->format('Y-m-d H:i:s')
            ]);

            return back()->with('success', 'La mission est démarrée avec le N° ' . $officialNumero);
        }

        return back()->with('error', 'Statut invalide.');
    }

    public function cloturer(Request $request, $id)
    {
        $mission = MissionCollecte::findOrFail($id);
        $this->authorizeChauffeurMission($mission);

        $request->validate([
            'date_retour' => 'required|date|after_or_equal:' . $mission->date_depart,
        ], [
            'date_retour.after_or_equal' => 'La date de retour réelle ne peut pas être antérieure à la date de départ réelle.',
        ]);

        if ($mission->statut === 'En cours') {
            $mission->update([
                'statut'      => 'Terminée',
                'date_retour' => Carbon::parse($request->date_retour)->format('Y-m-d H:i:s')
            ]);
            return back()->with('success', 'La mission est terminée.');
        }
        return back()->with('error', 'Statut invalide.');
    }

    public function annuler(Request $request, $id)
    {
        $mission = MissionCollecte::findOrFail($id);

        if ($mission->statut !== 'En cours') {
            return back()->with('error', 'Seules les missions en cours peuvent être annulées.');
        }

        $request->validate([
            'motif_annulation' => 'required|string|max:255',
        ], [
            'motif_annulation.required' => 'Le motif d\'annulation est obligatoire.',
        ]);

        DB::transaction(function () use ($mission, $request) {
            $demandesIds = $mission->demandes()->pluck('demande_collecte_id')->toArray();

            $observation = $mission->observation 
                ? $mission->observation . " | Annulée: " . $request->motif_annulation 
                : "Annulée: " . $request->motif_annulation;

            $mission->update([
                'statut'      => 'Annulée',
                'observation' => $observation,
            ]);

            foreach (DemandeCollecte::whereIn('id', $demandesIds)->get() as $demande) {
                $demande->syncAllocationStatus();
            }
        });

        return back()->with('success', 'La mission a été annulée et ses demandes sont réouvertes.');
    }

    public function destroy($id)
    {
        $mission = MissionCollecte::findOrFail($id);
        $this->authorizeChauffeurMission($mission);

        // حماية المفتاح الأجنبي: منع حذف المهمة إذا كانت مرتبطة بأي عملية استلام
        if (Reception::where('mission_collecte_id', $mission->id)->exists()) {
            return back()->with('error', 'Impossible de supprimer cette mission car elle est déjà liée à une réception.');
        }

        if ($mission->statut !== 'Planifiée') {
            return back()->with('error', 'Impossible de supprimer cette mission.');
        }

        DB::transaction(function () use ($mission) {
            $oldDemandes = $mission->demandes()->pluck('demande_collecte_id')->toArray();
            
            $mission->demandes()->detach();
            $mission->delete();

            foreach (DemandeCollecte::whereIn('id', $oldDemandes)->get() as $demande) {
                $demande->syncAllocationStatus();
            }
        });

        return back()->with('success', 'Mission supprimée avec succès.');
    }

    /**
     * Impression officielle de l'Ordre de Mission au format PDF pour le chauffeur.
     * Document logistique et de transit routier (AUCUNE donnée financière / prix).
     */
    public function printPdf($id)
    {
        $mission = MissionCollecte::with([
            'chauffeur',
            'equipement',
            'demandes.fournisseur',
            'demandes.materiau'
        ])->findOrFail($id);

        $this->authorizeChauffeurMission($mission);

        if ($mission->statut === 'Annulée') {
            abort(403, "L'ordre de mission ne peut pas être imprimé pour une mission annulée.");
        }

        $safeNumero = str_replace(['/', '\\', ' '], '_', $mission->numero ?? ('MIS_' . $mission->id));
        $filename = "Ordre_Mission_{$safeNumero}.pdf";

        $pdf = Pdf::loadView('collecte.mission_pdf', compact('mission'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream($filename);
    }
}