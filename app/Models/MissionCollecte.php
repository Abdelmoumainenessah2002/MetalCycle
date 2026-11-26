<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class MissionCollecte extends Model
{
    use LogsActivity;
    use HasFactory;

    protected $table = 'MissionCollecte';

    protected $fillable = [
        'numero',
        'chauffeur_id',
        'equipement_id',
        'date_depart_prevue',
        'date_retour_prevue',
        'date_depart',
        'date_retour',
        'statut',
        'observation'
    ];

    public function chauffeur()
    {
        return $this->belongsTo(Person::class, 'chauffeur_id');
    }

    public function equipement()
    {
        return $this->belongsTo(Equipement::class, 'equipement_id');
    }

    public function receptions()
    {
        return $this->hasMany(Reception::class, 'mission_collecte_id');
    }

    public function getReceptionAttribute(): ?Reception
    {
        if ($this->relationLoaded('receptions')) {
            return $this->receptions->first();
        }

        return $this->receptions()->first();
    }

    /**
     * Réceptions validées et acceptées associées à la mission.
     */
    public function getAcceptedReceptionsAttribute()
    {
        $recs = $this->relationLoaded('receptions') ? $this->receptions : $this->receptions()->get();
        return $recs->filter(function($r) {
            $st = trim((string)$r->statut);
            return strcasecmp($st, 'Acceptée') === 0 || strcasecmp($st, 'Acceptee') === 0;
        })->values();
    }

    /**
     * Poids net total validé et accepté de la mission (Kg).
     */
    public function getPoidsNetAccepteAttribute(): float
    {
        return (float) $this->accepted_receptions->sum('poids_net');
    }

    /**
     * Réception principale (acceptée et entrée en stock uniquement).
     */
    public function getPrimaryReceptionAttribute(): ?Reception
    {
        return $this->accepted_receptions->first();
    }

    // علاقة متعدد لمتعدد (تُرجع مجموعة من الطلبات)
    public function demandes()
    {
        return $this->belongsToMany(
            DemandeCollecte::class, 
            'MissionCollecteDemande', 
            'mission_collecte_id', 
            'demande_collecte_id'
        )->withPivot('quantite_allouee');
    }

    /**
     * Charge totale allouée à cette mission (Kg).
     */
    public function getChargeAlloueeAttribute(): float
    {
        $demandes = $this->relationLoaded('demandes')
            ? $this->demandes
            : $this->demandes()->get();

        $total = $demandes->sum(function ($d) {
            $alloc = $d->pivot->quantite_allouee ?? null;
            return $alloc !== null ? (float) $alloc : (float) ($d->quantite_estimee ?? 0);
        });

        return round((float) $total, 2);
    }

    // 🟢 العلاقة والمتحكمات الخاصة بالموردين المرتبطين بطلبات المهمة
    /**
     * Fournisseur principal lié aux demandes de la mission.
     */
    public function getFournisseurAttribute(): ?Fournisseur
    {
        if ($this->relationLoaded('demandes')) {
            return $this->demandes->first()?->fournisseur;
        }

        return $this->demandes()->with('fournisseur')->first()?->fournisseur;
    }

    /**
     * Méthode d'accès pour $mission->fournisseur()
     */
    public function fournisseur(): ?Fournisseur
    {
        return $this->fournisseur;
    }

    /**
     * Collection des fournisseurs uniques associés aux demandes de la mission.
     */
    public function getFournisseursAttribute()
    {
        $demandes = $this->relationLoaded('demandes')
            ? $this->demandes
            : $this->demandes()->with('fournisseur')->get();

        return $demandes->map(fn($d) => $d->fournisseur)
            ->filter()
            ->unique('id')
            ->values();
    }

    /**
     * Méthode d'accès pour $mission->fournisseurs()
     */
    public function fournisseurs()
    {
        return $this->fournisseurs;
    }

    /**
     * Noms des fournisseurs concaténés sous forme de texte (ex: "SARL METAL , EURL FER PLUS").
     */
    public function getFournisseursTextAttribute(): string
    {
        $names = $this->fournisseurs->pluck('nom_fournisseur')->filter()->all();
        return count($names) > 0 ? implode(' , ', $names) : '---';
    }
}