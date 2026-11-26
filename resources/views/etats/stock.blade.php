@extends('layouts.app')

@section('content')

<!-- 📌 En-tête de page & Bouton Export PDF -->
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: #1e293b;">État des Stocks Matières Premières</h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 14px;">Situation d'inventaire instantané, valorisation au PMP et taux d'occupation des zones</p>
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

<!-- 📊 Cartes Récapitulatives KPIs (Inventaire réel disponible global) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 25px;">
    <!-- 1. Références Matières -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Matières Référencées</span>
        <h3 style="margin: 8px 0 0 0; color: #0284c7; font-size: 24px; font-weight: 800;">{{ $kpis['unique_materiaux'] }}</h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ $kpis['total_count'] }} lots physiques en stock</small>
    </div>

    <!-- 2. Tonnage Total en Stock -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #15803D;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Stock Total Global</span>
        <h3 style="margin: 8px 0 0 0; color: #15803D; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['total_quantite_kg'], 2, ',', ' ') }} <span style="font-size: 14px; font-weight: 600;">Kg</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ number_format($kpis['total_quantite_ton'], 2, ',', ' ') }} Tonnes physiques</small>
    </div>

    <!-- 3. Valorisation Totale du Stock -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #C1121F;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Valeur Totale du Stock</span>
        <h3 style="margin: 8px 0 0 0; color: #C1121F; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['total_valorisation'], 2, ',', ' ') }} <span style="font-size: 13px; font-weight: 600;">DZD</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">Valorisé au Prix Moyen Pondéré</small>
    </div>

    <!-- 4. Zones Exploités -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #6366f1;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Zones Actives</span>
        <h3 style="margin: 8px 0 0 0; color: #6366f1; font-size: 24px; font-weight: 800;">
            {{ $kpis['unique_zones'] }} <span style="font-size: 13px; font-weight: 600; color: #64748b;">Zones</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">Hangar & parcs de stockage</small>
    </div>
</div>

<!-- 🔍 Barre de Filtrage Multi-Critères (Troncature updated_at éliminée) -->
<div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px;">
    <form method="GET" action="{{ route('etats.index', $type) }}" data-date-range-form data-date-error-message="La date de fin ne peut pas être antérieure à la date de début." style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        
        <!-- Matériau -->
        <div style="flex: 1.5; min-width: 180px;">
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

        <!-- Zone de Stockage -->
        <div style="flex: 1.5; min-width: 180px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-warehouse" style="margin-right: 5px; color: #64748b;"></i> Zone de Stockage
            </label>
            <select name="zone_stockage_id" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white; color: #334155;">
                <option value="">Toutes les zones</option>
                @foreach($zones as $z)
                    <option value="{{ $z->id }}" {{ $zoneId == $z->id ? 'selected' : '' }}>
                        {{ $z->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filtre Date Entrée Optionnelle -->
        <div style="flex: 1; min-width: 140px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-calendar-day" style="margin-right: 5px; color: #64748b;"></i> Entrée Après le
            </label>
            <input type="date" name="date_debut" value="{{ $dateDebut ?? '' }}" data-date-start
                   style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; color: #1e293b;">
        </div>

        <div style="flex: 1; min-width: 140px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-calendar-check" style="margin-right: 5px; color: #64748b;"></i> Entrée Avant le
            </label>
            <input type="date" name="date_fin" value="{{ $dateFin ?? '' }}" data-date-end
                   style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; color: #1e293b;">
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

<!-- 📋 Tableau d'Inventaire Enrichi -->
<div class="table-card" style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #0B1120; color: white; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.5px;">
                <th style="padding: 12px 14px;">Matière Première</th>
                <th style="padding: 12px 14px;">Zone de Stockage</th>
                <th style="padding: 12px 14px;">Capacité & Occupation</th>
                <th style="padding: 12px 14px; text-align: right;">Quantité en Stock (Kg)</th>
                <th style="padding: 12px 14px; text-align: right;">Prix Moyen Pondéré (DZD)</th>
                <th style="padding: 12px 14px; text-align: right;">Valeur du Lot (DZD)</th>
                <th style="padding: 12px 14px; text-align: center;">Dernier Mouvement</th>
                <th style="padding: 12px 14px; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody style="font-size: 13px; color: #1e293b;">
            @forelse($data as $row)
                @php
                    $qteKg = (float) $row->quantite;
                    $prixMoyen = (float) ($row->prix_moyen ?? 0);
                    $valeurLot = $qteKg * $prixMoyen;
                    $capMax = (float) ($row->zoneStockage->capacite_max ?? 0);
                    $tauxOccupation = $capMax > 0 ? min(100, round(($qteKg / $capMax) * 100, 1)) : null;
                    $dateEntree = $row->date_entree ? \Carbon\Carbon::parse($row->date_entree) : ($row->updated_at ? \Carbon\Carbon::parse($row->updated_at) : null);
                @endphp
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                    <td style="padding: 12px 14px;">
                        <strong style="color: #0284c7; font-size: 13.5px; display: block;">
                            {{ $row->materiau->nom ?? '---' }}
                        </strong>
                        <div style="font-size: 11.5px; color: #64748b;">
                            Code: {{ $row->materiau->code ?? 'N/A' }}
                            @if($row->materiau?->categorie)
                                | {{ $row->materiau->categorie }}
                            @endif
                        </div>
                    </td>
                    <td style="padding: 12px 14px;">
                        <span style="background: #f1f5f9; color: #1e293b; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 12px; display: inline-block;">
                            {{ $row->zoneStockage->nom ?? 'Zone Générale' }}
                        </span>
                        @if($row->zoneStockage?->code)
                            <small style="color: #64748b; display: block; margin-top: 2px;">Réf: {{ $row->zoneStockage->code }}</small>
                        @endif
                    </td>
                    <td style="padding: 12px 14px;">
                        @if($capMax > 0)
                            <div style="display: flex; justify-content: space-between; font-size: 11px; margin-bottom: 3px;">
                                <span>{{ number_format($qteKg, 0, ',', ' ') }} / {{ number_format($capMax, 0, ',', ' ') }} Kg</span>
                                <strong>{{ $tauxOccupation }}%</strong>
                            </div>
                            <div style="width: 100%; background: #e2e8f0; height: 6px; border-radius: 3px; overflow: hidden;">
                                <div style="width: {{ $tauxOccupation }}%; background: {{ $tauxOccupation > 90 ? '#ef4444' : ($tauxOccupation > 70 ? '#f59e0b' : '#10b981') }}; height: 100%;"></div>
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 12px;">Capacité non plafonnée</span>
                        @endif
                    </td>
                    <td style="padding: 12px 14px; text-align: right; font-weight: 800; color: #15803D; white-space: nowrap;">
                        {{ number_format($qteKg, 2, ',', ' ') }} Kg
                        <div style="font-size: 11px; color: #64748b; font-weight: 500;">
                            {{ number_format($qteKg / 1000, 2, ',', ' ') }} Tonnes
                        </div>
                    </td>
                    <td style="padding: 12px 14px; text-align: right; color: #475569; white-space: nowrap;">
                        {{ $prixMoyen > 0 ? number_format($prixMoyen, 2, ',', ' ') . ' DZD' : '---' }}
                    </td>
                    <td style="padding: 12px 14px; text-align: right; font-weight: 800; color: #C1121F; white-space: nowrap;">
                        {{ $valeurLot > 0 ? number_format($valeurLot, 2, ',', ' ') . ' DZD' : '---' }}
                    </td>
                    <td style="padding: 12px 14px; text-align: center; font-size: 12px; color: #475569; white-space: nowrap;">
                        {{ $dateEntree ? $dateEntree->format('d/m/Y H:i') : '---' }}
                    </td>
                    <td style="padding: 12px 14px; text-align: center; white-space: nowrap;">
                        <span style="padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC;">
                            Disponible
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8; font-style: italic;">
                        <i class="fa-solid fa-cubes" style="font-size: 28px; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                        Aucun lot de matière première disponible ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($data->total() > 0)
            <tfoot style="background: #f8fafc; font-weight: 700; border-top: 2px solid #cbd5e1;">
                <tr>
                    <td colspan="3" style="text-align: right; color: #475569; text-transform: uppercase; font-size: 12px; padding: 14px;">
                        Total Global Filtré ({{ $kpis['total_count'] }} lots disponibles) :
                    </td>
                    <td style="color: #15803D; font-size: 14px; text-align: right; padding: 14px; white-space: nowrap;">
                        {{ number_format($kpis['total_quantite_kg'], 2, ',', ' ') }} Kg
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
            Affichage de <strong>{{ $data->firstItem() ?? 0 }}</strong> à <strong>{{ $data->lastItem() ?? 0 }}</strong> sur <strong>{{ $data->total() }}</strong> lots de stock
        </div>
        <div>
            {{ $data->links() }}
        </div>
    </div>
@endif

@endsection
