@extends('layouts.app')

@section('content')

<!-- 📌 En-tête de page & Bouton Export PDF -->
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: #1e293b;">État des Réceptions de Matières</h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 14px;">Registre officiel des réceptions validées, pesées et intégrées en stock MP</p>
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

<!-- 📊 Cartes Récapitulatives KPIs (100% données validées/acceptées globales) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 25px;">
    <!-- 1. Total Réceptions Acceptées -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Réceptions Validées</span>
        <h3 style="margin: 8px 0 0 0; color: #0284c7; font-size: 24px; font-weight: 800;">{{ $kpis['total_count'] }}</h3>
        <small style="color: #94a3b8; font-size: 12px;">Bons de réception acceptés (Global)</small>
    </div>

    <!-- 2. Poids Net Total Accepté -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #15803D;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Poids Net Total</span>
        <h3 style="margin: 8px 0 0 0; color: #15803D; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['total_poids_net'], 2, ',', ' ') }} <span style="font-size: 14px; font-weight: 600;">Kg</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ number_format($kpis['total_poids_net'] / 1000, 2, ',', ' ') }} Tonnes intégrées en stock</small>
    </div>

    <!-- 3. Valorisation Totale HT -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #C1121F;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Valorisation Globale HT</span>
        <h3 style="margin: 8px 0 0 0; color: #C1121F; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['total_valorisation'], 2, ',', ' ') }} <span style="font-size: 13px; font-weight: 600;">DZD</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">Montant total des achats valorisés</small>
    </div>

    <!-- 4. Poids Moyen par Réception -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #6366f1;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Poids Net Moyen</span>
        <h3 style="margin: 8px 0 0 0; color: #6366f1; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['poids_moyen'], 2, ',', ' ') }} <span style="font-size: 14px; font-weight: 600;">Kg</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">Moyenne nette par rotation/pesée</small>
    </div>
</div>

<!-- 🔍 Barre de Filtrage Multi-Critères (Statut redondant supprimé) -->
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

        <!-- Fournisseur -->
        <div style="flex: 1.5; min-width: 200px;">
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
        <div style="flex: 1.2; min-width: 180px;">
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
                <th style="padding: 12px 14px;">N° Réception</th>
                <th style="padding: 12px 14px;">Date Entrée / Validation</th>
                <th style="padding: 12px 14px;">Type & Mission</th>
                <th style="padding: 12px 14px;">Fournisseur</th>
                <th style="padding: 12px 14px;">Matériau</th>
                <th style="padding: 12px 14px; text-align: right;">Poids Net (Kg)</th>
                <th style="padding: 12px 14px; text-align: right;">Prix Unit. (DZD)</th>
                <th style="padding: 12px 14px; text-align: right;">Montant Total (DZD)</th>
                <th style="padding: 12px 14px;">Zone & Contrôleur</th>
                <th style="padding: 12px 14px; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody style="font-size: 13px; color: #1e293b;">
            @forelse($data as $row)
                @php
                    $dateValidation = $row->date_validation ? \Carbon\Carbon::parse($row->date_validation) : ($row->date_reception ? \Carbon\Carbon::parse($row->date_reception) : ($row->created_at ? \Carbon\Carbon::parse($row->created_at) : null));
                    $detail = $row->details->first();
                    $matiereNom = $detail && $detail->materiau ? $detail->materiau->nom : '---';
                    $prixUnitaire = $detail ? (float)($detail->prix_unitaire ?? 0) : 0;
                    $poidsNet = (float)($row->poids_net ?? 0);
                    $montantTotal = $poidsNet * $prixUnitaire;

                    if ($row->type_reception === 'Collecte Interne' && $row->mission) {
                        $fournisseurNom = $row->mission->fournisseurs_text ?: ($row->fournisseur->nom_fournisseur ?? '---');
                    } else {
                        $fournisseurNom = $row->fournisseur->nom_fournisseur ?? ($row->mission->fournisseurs_text ?? '---');
                    }
                @endphp
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                    <td style="padding: 12px 14px; white-space: nowrap; font-weight: 700; color: #0284c7;">
                        {{ $row->numero ?? ('REC-'.str_pad($row->id, 5, '0', STR_PAD_LEFT)) }}
                    </td>
                    <td style="padding: 12px 14px; font-size: 12px; color: #475569; white-space: nowrap;">
                        {{ $dateValidation ? $dateValidation->format('d/m/Y H:i') : '---' }}
                    </td>
                    <td style="padding: 12px 14px;">
                        <strong style="color: #0f172a; font-size: 12px; display: block;">{{ $row->type_reception }}</strong>
                        @if($row->mission)
                            <div style="font-size: 11px; color: #0284c7;">
                                Mis: {{ $row->mission->numero ?? ('MIS-'.$row->mission->id) }}
                                @if($row->mission->equipement)
                                    <span style="color: #64748b;">({{ $row->mission->equipement->immatriculation }})</span>
                                @endif
                            </div>
                        @endif
                    </td>
                    <td style="padding: 12px 14px; max-width: 180px;">
                        <strong style="color: #0f172a; display: block;">{{ $fournisseurNom }}</strong>
                        @if($row->fournisseur?->telephone)
                            <small style="color: #64748b; font-size: 11px;">{{ $row->fournisseur->telephone }}</small>
                        @endif
                    </td>
                    <td style="padding: 12px 14px;">
                        <span style="background: #f1f5f9; color: #1e293b; padding: 3px 8px; border-radius: 6px; font-weight: 600; font-size: 12px; display: inline-block;">
                            {{ $matiereNom }}
                        </span>
                    </td>
                    <td style="padding: 12px 14px; text-align: right; font-weight: 700; color: #15803D; white-space: nowrap;">
                        {{ number_format($poidsNet, 2, ',', ' ') }} Kg
                    </td>
                    <td style="padding: 12px 14px; text-align: right; color: #475569; white-space: nowrap;">
                        {{ $prixUnitaire > 0 ? number_format($prixUnitaire, 2, ',', ' ') : '---' }}
                    </td>
                    <td style="padding: 12px 14px; text-align: right; font-weight: 700; color: #C1121F; white-space: nowrap;">
                        {{ $montantTotal > 0 ? number_format($montantTotal, 2, ',', ' ') : '---' }}
                    </td>
                    <td style="padding: 12px 14px; font-size: 11.5px; color: #475569;">
                        @if($row->zoneStockage)
                            <div><strong style="color: #0f172a;">Zone:</strong> {{ $row->zoneStockage->nom }}</div>
                        @endif
                        @if($row->controleur)
                            <div><span style="color: #64748b;">Ctrl:</span> {{ $row->controleur->nom }}</div>
                        @endif
                    </td>
                    <td style="padding: 12px 14px; text-align: center; white-space: nowrap;">
                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC;">
                            Acceptée
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 40px; color: #94a3b8; font-style: italic;">
                        <i class="fa-solid fa-scale-balanced" style="font-size: 28px; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                        Aucune réception acceptée ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($data->total() > 0)
            <tfoot style="background: #f8fafc; font-weight: 700; border-top: 2px solid #cbd5e1;">
                <tr>
                    <td colspan="5" style="text-align: right; color: #475569; text-transform: uppercase; font-size: 12px; padding: 14px;">
                        Total Global Filtré ({{ $kpis['total_count'] }} réceptions acceptées) :
                    </td>
                    <td style="color: #15803D; font-size: 14px; text-align: right; padding: 14px; white-space: nowrap;">
                        {{ number_format($kpis['total_poids_net'], 2, ',', ' ') }} Kg
                    </td>
                    <td></td>
                    <td style="color: #C1121F; font-size: 14px; text-align: right; padding: 14px; white-space: nowrap;">
                        {{ number_format($kpis['total_valorisation'], 2, ',', ' ') }} DZD
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>

<!-- 📄 Pagination propre -->
@if($data->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="font-size: 13px; color: #64748b;">
            Affichage de <strong>{{ $data->firstItem() ?? 0 }}</strong> à <strong>{{ $data->lastItem() ?? 0 }}</strong> sur <strong>{{ $data->total() }}</strong> réceptions acceptées
        </div>
        <div>
            {{ $data->links() }}
        </div>
    </div>
@endif

@endsection
