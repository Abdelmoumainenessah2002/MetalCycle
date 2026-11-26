<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;
class DemandeCollecte extends Model
{
    use LogsActivity;
    use HasFactory;

    // اسم الجدول في قاعدة البيانات
    protected $table = 'DemandeCollecte';

    // الحقول المسموح بحفظها وتعديلها (Mass Assignment)
    protected $fillable = [
        'numero',
        'fournisseur_id',
        'materiau_id',
        'quantite_estimee',
        'date_demande',
        'adresse_collecte',
        'contact',
        'telephone',
        'statut',
        'observation',
        'motif_annulation',
    ];

    protected $appends = [
        'quantite_planifiee',
        'quantite_restante',
    ];

    // علاقة طلب الجمع مع المورد (كل طلب ينتمي إلى مورد واحد)
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    // علاقة طلب الجمع مع المادة/المنتج (كل طلب يحتوي على مادة واحدة)
    public function materiau()
    {
        return $this->belongsTo(Materiau::class, 'materiau_id');
    }

    // علاقة طلب الجمع مع مهام الجمع (عبر جدول الوسيط MissionCollecteDemande)
    public function missions()
    {
        return $this->belongsToMany(
            MissionCollecte::class, 
            'MissionCollecteDemande', 
            'demande_collecte_id', 
            'mission_collecte_id'
        )->withPivot('quantite_allouee');
    }

    /**
     * Quantité totale déjà planifiée sur des missions non annulées (Kg).
     */
    public function getQuantitePlanifieeAttribute(): float
    {
        $missions = $this->relationLoaded('missions')
            ? $this->missions
            : $this->missions()->get();

        $total = $missions
            ->filter(fn($m) => strcasecmp(trim((string) $m->statut), 'Annulée') !== 0)
            ->sum(function ($m) {
                $alloc = $m->pivot->quantite_allouee ?? null;
                return $alloc !== null ? (float) $alloc : (float) ($this->quantite_estimee ?? 0);
            });

        return round((float) $total, 2);
    }

    /**
     * Quantité restante à planifier (Kg).
     */
    public function getQuantiteRestanteAttribute(): float
    {
        $estimee = (float) ($this->quantite_estimee ?? 0);
        return max(0.0, round($estimee - $this->quantite_planifiee, 2));
    }

    /**
     * Recalcule et met à jour le statut de la demande selon la quantité restante.
     */
    public function syncAllocationStatus(): void
    {
        if (in_array(trim((string) $this->statut), ['En attente', 'Refusée', 'Annulée', 'Traitée'], true)) {
            return;
        }

        $this->load('missions');
        $planifiee = $this->quantite_planifiee;
        $restante = $this->quantite_restante;

        if ($planifiee <= 0) {
            $newStatut = 'Validée';
        } elseif ($restante > 0) {
            $newStatut = 'Partiellement planifiée';
        } else {
            $newStatut = 'Planifiée';
        }

        if ($this->statut !== $newStatut) {
            $this->update(['statut' => $newStatut]);
        }
    }

    


}
