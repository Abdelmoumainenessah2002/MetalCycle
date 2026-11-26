<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>État d'Inventaire des Stocks MP</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 14mm 12mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5px;
            color: #0f172a;
            line-height: 1.3;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* 🏛️ En-tête officiel MetalCycle */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border-bottom: 2.5px solid #C1121F;
            padding-bottom: 6px;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .company-name {
            font-size: 20px;
            font-weight: 800;
            color: #0B1120;
            margin: 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .company-name span {
            color: #C1121F;
        }

        .company-sub {
            font-size: 8.5px;
            color: #C1121F;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 1px;
        }

        .company-address {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        .doc-meta {
            text-align: right;
        }

        .doc-title {
            font-size: 15px;
            font-weight: 800;
            color: #0B1120;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .doc-subtitle {
            font-size: 8.5px;
            color: #475569;
            font-weight: 500;
        }

        /* 🔍 Barre des Filtres Appliqués */
        .filters-bar {
            width: 100%;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #C1121F;
            padding: 5px 10px;
            margin-bottom: 10px;
            font-size: 8.5px;
            color: #334155;
            box-sizing: border-box;
        }

        .filters-title {
            font-weight: 700;
            color: #0B1120;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-right: 6px;
        }

        .filter-item {
            margin-right: 8px;
            display: inline-block;
        }

        .filter-item strong {
            color: #0f172a;
        }

        .filter-sep {
            color: #cbd5e1;
            margin-right: 8px;
        }

        /* 📊 Tableau de données */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .data-table th {
            background-color: #0B1120;
            color: #ffffff;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 6px 6px;
            border: 1px solid #0B1120;
            text-align: left;
        }

        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            font-size: 8.5px;
            vertical-align: middle;
            color: #1e293b;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: 700; }

        /* 🏷️ Badges de Statut */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7.5px;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .badge-success { background-color: #DCFCE7; color: #15803D; border: 0.5px solid #86EFAC; }

        /* 📦 Carte Récapitulative Totaux */
        .summary-card-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .summary-card-table td {
            width: 25%;
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            vertical-align: top;
            background-color: #ffffff;
        }

        .summary-metric-label {
            font-size: 7.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }

        .summary-metric-value {
            font-size: 13px;
            font-weight: 800;
            color: #0B1120;
            line-height: 1.1;
        }

        .summary-metric-sub {
            font-size: 7.5px;
            color: #475569;
            margin-top: 3px;
            font-weight: 500;
        }

        .highlight-green { color: #15803D !important; }
        .highlight-red   { color: #C1121F !important; }
        .highlight-blue  { color: #0284c7 !important; }

        /* ✍️ Signatures */
        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            page-break-inside: avoid;
        }

        .signatures-table td {
            width: 33.33%;
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            vertical-align: top;
            background-color: #f8fafc;
            height: 48px;
        }

        .sign-title {
            font-size: 8px;
            font-weight: 700;
            color: #0B1120;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 3px;
            margin-bottom: 4px;
        }

        .sign-placeholder {
            font-size: 7.5px;
            color: #94a3b8;
            font-style: italic;
            text-align: center;
            margin-top: 22px;
        }

        /* 📄 Pied de page fixe */
        .footer {
            position: fixed;
            bottom: -8mm;
            left: 0;
            right: 0;
            font-size: 7.5px;
            color: #64748b;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    <!-- 🏛️ En-tête officiel MetalCycle -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <h1 class="company-name">Metal<span>Cycle</span></h1>
                <div class="company-sub">Recyclage & Valorisation Métallique</div>
                <div class="company-address">Direction Industrielle & Gestion des Stocks | Zone Industrielle Oued Smar, Alger</div>
            </td>
            <td class="doc-meta" style="width: 50%;">
                <div class="doc-title">ÉTAT D'INVENTAIRE DES STOCKS MATIÈRES PREMIÈRES</div>
                <div class="doc-subtitle">
                    Inventaire instantané au <strong>{{ \Carbon\Carbon::now()->format('d/m/Y à H:i:s') }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <!-- 🔍 Barre des Filtres Appliqués -->
    <div class="filters-bar">
        <span class="filters-title">Filtres Appliqués :</span>
        @if(count($appliedFilters) > 0)
            @foreach($appliedFilters as $label => $val)
                <span class="filter-item"><strong>{{ $label }} :</strong> {{ $val }}</span>
                @if(!$loop->last) <span class="filter-sep">|</span> @endif
            @endforeach
        @else
            <span class="filter-item"><em>Inventaire complet de tous les stocks disponibles</em></span>
        @endif
    </div>

    <!-- 📊 Tableau de données -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;">Code</th>
                <th style="width: 17%;">Matière Première</th>
                <th style="width: 14%;">Catégorie</th>
                <th style="width: 15%;">Zone de Stockage</th>
                <th style="width: 11%; text-align: right;">Capacité Max</th>
                <th style="width: 12%; text-align: right;">Quantité Réelle (Kg)</th>
                <th style="width: 11%; text-align: right;">PMP (DZD/Kg)</th>
                <th style="width: 12%; text-align: right;">Valeur Stock (DZD)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                @php
                    $qteKg = (float) $row->quantite;
                    $prixMoyen = (float) ($row->prix_moyen ?? 0);
                    $valeurLot = $qteKg * $prixMoyen;
                    $capMax = (float) ($row->zoneStockage->capacite_max ?? 0);
                    $tauxOccupation = $capMax > 0 ? min(100, round(($qteKg / $capMax) * 100, 1)) : null;
                    $dateEntree = $row->date_entree ? \Carbon\Carbon::parse($row->date_entree) : ($row->updated_at ? \Carbon\Carbon::parse($row->updated_at) : null);
                @endphp
                <tr>
                    <td class="font-bold" style="white-space: nowrap; color: #0284c7;">
                        {{ $row->materiau->code ?? ('MAT-'.$row->materiau_id) }}
                    </td>
                    <td>
                        <strong style="color: #0f172a;">{{ $row->materiau->nom ?? '---' }}</strong>
                    </td>
                    <td>
                        {{ $row->materiau->categorie ?? 'Matière Recyclable' }}
                    </td>
                    <td>
                        <strong>{{ $row->zoneStockage->nom ?? 'Zone Générale' }}</strong>
                    </td>
                    <td class="text-right" style="white-space: nowrap;">
                        @if($capMax > 0)
                            {{ number_format($capMax, 0, ',', ' ') }} Kg
                            <div style="font-size: 7px; color: #64748b;">Occ: {{ $tauxOccupation }}%</div>
                        @else
                            <span style="color: #94a3b8;">Illimitée</span>
                        @endif
                    </td>
                    <td class="text-right font-bold" style="white-space: nowrap; color: #15803D;">
                        {{ number_format($qteKg, 2, ',', ' ') }}
                        <div style="font-size: 7px; color: #64748b; font-weight: normal;">
                            {{ number_format($qteKg / 1000, 2, ',', ' ') }} T
                        </div>
                    </td>
                    <td class="text-right" style="white-space: nowrap;">
                        {{ $prixMoyen > 0 ? number_format($prixMoyen, 2, ',', ' ') : '---' }}
                    </td>
                    <td class="text-right font-bold" style="white-space: nowrap; color: #C1121F;">
                        {{ $valeurLot > 0 ? number_format($valeurLot, 2, ',', ' ') : '---' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 25px; color: #94a3b8; font-style: italic;">
                        Aucun lot de matière première disponible en stock ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 📦 Carte Récapitulative Totaux -->
    <table class="summary-card-table">
        <tr>
            <!-- 1. Références en Stock -->
            <td>
                <div class="summary-metric-label">Références Matières</div>
                <div class="summary-metric-value highlight-blue">{{ $kpis['unique_materiaux'] }}</div>
                <div class="summary-metric-sub">{{ $kpis['total_count'] }} lots physiques</div>
            </td>

            <!-- 2. Tonnage Total Global -->
            <td style="background-color: #f0fdf4;">
                <div class="summary-metric-label">Tonnage Total Global</div>
                <div class="summary-metric-value highlight-green">
                    {{ number_format($kpis['total_quantite_kg'], 2, ',', ' ') }} <span style="font-size: 8px;">Kg</span>
                </div>
                <div class="summary-metric-sub">{{ number_format($kpis['total_quantite_ton'], 2, ',', ' ') }} Tonnes en entrepôt</div>
            </td>

            <!-- 3. Valorisation Totale du Stock -->
            <td style="background-color: #fff1f2;">
                <div class="summary-metric-label">Valorisation Globale au PMP</div>
                <div class="summary-metric-value highlight-red">
                    {{ number_format($kpis['total_valorisation'], 2, ',', ' ') }} <span style="font-size: 8px;">DZD</span>
                </div>
                <div class="summary-metric-sub">Actif circulant valorisé</div>
            </td>

            <!-- 4. Zones Exploités -->
            <td style="background-color: #f8fafc;">
                <div class="summary-metric-label">Zones & Emplacements</div>
                <div class="summary-metric-value">
                    {{ $kpis['unique_zones'] }} <span style="font-size: 8px;">Zones</span>
                </div>
                <div class="summary-metric-sub">Emplacements de stockage actifs</div>
            </td>
        </tr>
    </table>

    <!-- ✍️ Signatures officielles -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-title">Gestionnaire des Stocks & Magasin</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Contrôle de Gestion & Audit Interne</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Direction Industrielle & Financière</div>
                <div class="sign-placeholder">Signature & Validation</div>
            </td>
        </tr>
    </table>

    <!-- 📄 Pied de page officiel -->
    <div class="footer">
        MetalCycle ERP — Système Intégré de Collecte & Recyclage Métallique | Document édité automatiquement le {{ date('d/m/Y à H:i') }} | Page officielle confidentielle
    </div>

</body>
</html>
