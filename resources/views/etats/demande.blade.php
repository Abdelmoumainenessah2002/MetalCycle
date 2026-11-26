@extends('layouts.app')

@section('content')

<!-- 📌 En-tête de page & Bouton Export PDF -->
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: #1e293b;">État des Demandes de Collecte</h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 14px;">Suivi officiel des demandes de collecte validées, planifiées et traitées</p>
    </div>

    <div style="display: flex; gap: 10px;">
        @if(auth()->user()->canAccess($screen, 'exporter'))
            <a href="{{ route('etats.pdf', array_merge(['type' => $type], request()->all())) }}" target="_blank"
               style="padding: 10px 20px; background: #C1121F; color: white; border: none; border-radius: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; text-decoration: none; box-shadow: 0 2px 4px rgba(193, 18, 31, 0.2); transition: all 0.2s;"
               onmouseover="this.style.background='#9e0e19'" onmouseout="this.style.background='#C1121F'">
                <i class="fa-solid fa-file-pdf"></i> Exporter PDF
            </a>
        @endif
    </div>
</div>

<!-- 📊 Cartes Récapitulatives KPIs (100% données validées globales) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 25px;">
    <!-- 1. Total Demandes Validées -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Demandes Validées</span>
        <h3 style="margin: 8px 0 0 0; color: #0284c7; font-size: 24px; font-weight: 800;">{{ $kpis['total_count'] }}</h3>
        <small style="color: #94a3b8; font-size: 12px;">Enregistrements confirmés (Global)</small>
    </div>

    <!-- 2. Quantité Totale Estimée -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #15803D;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Volume Estimé Total</span>
        <h3 style="margin: 8px 0 0 0; color: #15803D; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['total_qte_estimee'], 2, ',', ' ') }} <span style="font-size: 14px; font-weight: 600;">Kg</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ number_format($kpis['total_qte_estimee'] / 1000, 2, ',', ' ') }} Tonnes prévues</small>
    </div>

    <!-- 3. Demandes Validées (Prêtes à planifier) -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #16a34a;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Validées (À Planifier)</span>
        <h3 style="margin: 8px 0 0 0; color: #16a34a; font-size: 24px; font-weight: 800;">{{ $kpis['count_validee'] }}</h3>
        <small style="color: #94a3b8; font-size: 12px;">Prêtes pour tournée</small>
    </div>

    <!-- 4. Demandes Planifiées / Traitées -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #6366f1;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">En Mission / Traitées</span>
        <h3 style="margin: 8px 0 0 0; color: #6366f1; font-size: 24px; font-weight: 800;">
            {{ $kpis['count_planifiee'] + $kpis['count_traitee'] }}
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ $kpis['count_planifiee'] }} Planifiées | {{ $kpis['count_traitee'] }} Traitées</small>
    </div>
</div>

<!-- 🔍 Barre de Filtrage Multi-Critères -->
<div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px;">
    <form method="GET" action="{{ route('etats.index', $type) }}" data-date-range-form data-date-error-message="La date de fin ne peut pas être antérieure à la date de début." style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        
        <!-- Période : Date Début -->
        <div style="flex: 1; min-width: 140px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-calendar-day" style="margin-right: 5px; color: #64748b;"></i> Date Début
            </label>
            <input type="date" name="date_debut" value="{{ $dateDebut ?? '' }}" data-date-start
                   style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; color: #1e293b;">
        </div>

        <!-- Période : Date Fin -->
        <div style="flex: 1; min-width: 140px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-calendar-check" style="margin-right: 5px; color: #64748b;"></i> Date Fin
            </label>
            <input type="date" name="date_fin" value="{{ $dateFin ?? '' }}" data-date-end
                   style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; color: #1e293b;">
        </div>

        <!-- Sous-filtre de statut validé -->
        <div style="flex: 1; min-width: 170px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-list-check" style="margin-right: 5px; color: #64748b;"></i> Statut Validé
            </label>
            <select name="statut" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white; color: #334155;">
                <option value="">Toutes validées (Global)</option>
                <option value="Validée" {{ $statut == 'Validée' ? 'selected' : '' }}>Validée (À planifier)</option>
                <option value="Partiellement planifiée" {{ $statut == 'Partiellement planifiée' ? 'selected' : '' }}>Partiellement planifiée</option>
                <option value="Planifiée" {{ $statut == 'Planifiée' ? 'selected' : '' }}>Planifiée (En mission)</option>
                <option value="Traitée" {{ $statut == 'Traitée' ? 'selected' : '' }}>Traitée (Clôturée)</option>
            </select>
        </div>

        <!-- Fournisseur -->
        <div style="flex: 1.2; min-width: 180px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-handshake" style="margin-right: 5px; color: #64748b;"></i> Fournisseur
            </label>
            <select name="fournisseur_id" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white; color: #334155;">
                <option value="">Tous les fournisseurs</option>
                @foreach($fournisseurs as $f)
                    <option value="{{ $f->id }}" {{ $fournisseurId == $f->id ? 'selected' : '' }}>
                        {{ $f->nom_fournisseur }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Matériau -->
        <div style="flex: 1; min-width: 160px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-boxes-stacked" style="margin-right: 5px; color: #64748b;"></i> Matériau
            </label>
            <select name="materiau_id" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white; color: #334155;">
                <option value="">Tous les matériaux</option>
                @foreach($materiaux as $m)
                    <option value="{{ $m->id }}" {{ $materiauId == $m->id ? 'selected' : '' }}>
                        {{ $m->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 8px;">
            <button type="submit" style="padding: 9.5px 18px; background: #0284c7; color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-filter"></i> Filtrer
            </button>
            <a href="{{ route('etats.index', $type) }}" style="padding: 9.5px 14px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; display: flex; align-items: center;" title="Réinitialiser">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>
    </form>
</div>

<!-- 📋 Tableau de Données Enrichi -->
<div class="table-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #0B1120; color: white; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.5px;">
                <th style="padding: 12px 14px;">N° Demande</th>
                <th style="padding: 12px 14px;">Date Demande</th>
                <th style="padding: 12px 14px;">Fournisseur & Contact</th>
                <th style="padding: 12px 14px;">Matériau</th>
                <th style="padding: 12px 14px; text-align: right;">Qté Estimée (Kg)</th>
                <th style="padding: 12px 14px;">Lieu Collecte</th>
                <th style="padding: 12px 14px;">Mission Liée</th>
                <th style="padding: 12px 14px; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody style="font-size: 13px; color: #1e293b;">
            @forelse($data as $row)
                @php
                    $mission = $row->missions->first();
                    $dateDemande = $row->date_demande ? \Carbon\Carbon::parse($row->date_demande) : ($row->created_at ? \Carbon\Carbon::parse($row->created_at) : null);
                @endphp
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                    <td style="padding: 12px 14px; white-space: nowrap; font-weight: 700; color: #0284c7;">
                        {{ $row->numero ?? ('DEM-'.str_pad($row->id, 5, '0', STR_PAD_LEFT)) }}
                    </td>
                    <td style="padding: 12px 14px; white-space: nowrap; color: #475569;">
                        {{ $dateDemande ? $dateDemande->format('d/m/Y') : '---' }}
                    </td>
                    <td style="padding: 12px 14px;">
                        <strong style="color: #0f172a; display: block;">{{ $row->fournisseur->nom_fournisseur ?? '---' }}</strong>
                        <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                            @if($row->fournisseur?->filiale)
                                <span style="background: #e2e8f0; padding: 1px 6px; border-radius: 4px; font-weight: 600;">{{ $row->fournisseur->filiale->nom }}</span>
                            @endif
                            @if($row->telephone || $row->contact)
                                <span>{{ $row->contact }} ({{ $row->telephone }})</span>
                            @endif
                        </div>
                    </td>
                    <td style="padding: 12px 14px;">
                        <span style="background: #f1f5f9; color: #1e293b; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 12px; display: inline-block;">
                            {{ $row->materiau->nom ?? '---' }}
                        </span>
                        @if($row->materiau?->categorie)
                            <small style="color: #64748b; display: block; margin-top: 2px;">{{ $row->materiau->categorie }}</small>
                        @endif
                    </td>
                    <td style="padding: 12px 14px; text-align: right; font-weight: 700; color: #15803D; white-space: nowrap;">
                        {{ number_format($row->quantite_estimee, 2, ',', ' ') }} Kg
                    </td>
                    <td style="padding: 12px 14px; font-size: 12px; color: #475569; max-width: 180px;">
                        {{ $row->adresse_collecte ?: ($row->fournisseur->adresse ?? '---') }}
                    </td>
                    <td style="padding: 12px 14px;">
                        @if($mission)
                            <div style="font-weight: 700; color: #0284c7;">{{ $mission->numero ?? ('MIS-'.$mission->id) }}</div>
                            <small style="color: #64748b; font-size: 11px;">
                                {{ $mission->chauffeur?->nom ?? '' }} | {{ $mission->equipement?->immatriculation ?? '' }}
                            </small>
                        @else
                            <span style="color: #94a3b8; font-style: italic; font-size: 12px;">Non planifiée</span>
                        @endif
                    </td>
                    <td style="padding: 12px 14px; text-align: center; white-space: nowrap;">
                        @if(strcasecmp(trim((string)$row->statut), 'Validée') === 0)
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC;">Validée</span>
                        @elseif(strcasecmp(trim((string)$row->statut), 'Partiellement planifiée') === 0)
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #FEF3C7; color: #B45309; border: 1px solid #FCD34D;">Partiellement planifiée</span>
                        @elseif(strcasecmp(trim((string)$row->statut), 'Planifiée') === 0)
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #E0F2FE; color: #0284c7; border: 1px solid #BAE6FD;">Planifiée</span>
                        @elseif(strcasecmp(trim((string)$row->statut), 'Traitée') === 0)
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #EDE9FE; color: #6D28D9; border: 1px solid #DDD6FE;">Traitée</span>
                        @else
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 600; background: #f1f5f9; color: #475569;">{{ $row->statut }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8; font-style: italic;">
                        <i class="fa-solid fa-inbox" style="font-size: 28px; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                        Aucune demande de collecte validée ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($data->total() > 0)
            <tfoot style="background: #f8fafc; font-weight: 700; border-top: 2px solid #cbd5e1;">
                <tr>
                    <td colspan="4" style="text-align: right; color: #475569; text-transform: uppercase; font-size: 12px; padding: 14px;">
                        Total Global Filtré ({{ $kpis['total_count'] }} demandes confirmées) :
                    </td>
                    <td style="color: #15803D; font-size: 14px; text-align: right; padding: 14px; white-space: nowrap;">
                        {{ number_format($kpis['total_qte_estimee'], 2, ',', ' ') }} Kg
                    </td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>

<!-- 📄 Pagination propre -->
@if($data->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="font-size: 13px; color: #64748b;">
            Affichage de <strong>{{ $data->firstItem() ?? 0 }}</strong> à <strong>{{ $data->lastItem() ?? 0 }}</strong> sur <strong>{{ $data->total() }}</strong> demandes validées
        </div>
        <div>
            {{ $data->links() }}
        </div>
    </div>
@endif

@endsection
