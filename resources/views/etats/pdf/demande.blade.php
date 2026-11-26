<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>État Récapitulatif des Demandes de Collecte</title>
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

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: 700;
        }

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
        .badge-info    { background-color: #E0F2FE; color: #0369A1; border: 0.5px solid #BAE6FD; }
        .badge-purple  { background-color: #EDE9FE; color: #6D28D9; border: 0.5px solid #DDD6FE; }

        /* 📦 Carte Récapitulative Totaux (Footer Card) */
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
        .highlight-blue  { color: #0284c7 !important; }
        .highlight-red   { color: #C1121F !important; }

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
                <div class="company-address">Direction de la Logistique & Collecte | Zone Industrielle Oued Smar, Alger</div>
            </td>
            <td class="doc-meta" style="width: 50%;">
                <div class="doc-title">ÉTAT RÉCAPITULATIF DES DEMANDES DE COLLECTE</div>
                <div class="doc-subtitle">
                    Document officiel édité le <strong>{{ \Carbon\Carbon::now()->format('d/m/Y à H:i:s') }}</strong>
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
            <span class="filter-item"><em>Toutes les demandes validées (historique complet)</em></span>
        @endif
    </div>

    <!-- 📊 Tableau de données -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 10%;">N° Demande</th>
                <th style="width: 8%;">Date Dem.</th>
                <th style="width: 20%;">Fournisseur & Filiale</th>
                <th style="width: 14%;">Matériau</th>
                <th style="width: 11%; text-align: right;">Qté Estimée (Kg)</th>
                <th style="width: 16%;">Lieu de Collecte</th>
                <th style="width: 13%;">Mission Liée</th>
                <th style="width: 8%; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                @php
                    $mission = $row->missions->first();
                    $dateDemande = $row->date_demande ? \Carbon\Carbon::parse($row->date_demande) : ($row->created_at ? \Carbon\Carbon::parse($row->created_at) : null);
                @endphp
                <tr>
                    <td class="font-bold" style="white-space: nowrap; color: #0284c7;">
                        {{ $row->numero ?? ('DEM-'.str_pad($row->id, 5, '0', STR_PAD_LEFT)) }}
                    </td>
                    <td style="white-space: nowrap;">
                        {{ $dateDemande ? $dateDemande->format('d/m/Y') : '---' }}
                    </td>
                    <td>
                        <strong style="color: #0f172a;">{{ $row->fournisseur->nom_fournisseur ?? '---' }}</strong>
                        @if($row->fournisseur?->filiale)
                            <span style="color: #64748b; font-size: 7.5px;">[{{ $row->fournisseur->filiale->nom }}]</span>
                        @endif
                        @if($row->contact)
                            <div style="font-size: 7.5px; color: #64748b;">Contact: {{ $row->contact }} ({{ $row->telephone }})</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $row->materiau->nom ?? '---' }}</strong>
                        @if($row->materiau?->categorie)
                            <div style="font-size: 7.5px; color: #64748b;">{{ $row->materiau->categorie }}</div>
                        @endif
                    </td>
                    <td class="text-right font-bold" style="white-space: nowrap; color: #15803D;">
                        {{ number_format($row->quantite_estimee, 2, ',', ' ') }}
                    </td>
                    <td>
                        {{ $row->adresse_collecte ?: ($row->fournisseur->adresse ?? '---') }}
                    </td>
                    <td>
                        @if($mission)
                            <strong>{{ $mission->numero ?? ('MIS-'.$mission->id) }}</strong>
                            <div style="font-size: 7.5px; color: #64748b;">
                                {{ $mission->chauffeur?->nom ?? '' }}
                            </div>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Non planifiée</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($row->statut === 'Validée')
                            <span class="badge badge-success">Validée</span>
                        @elseif($row->statut === 'Partiellement planifiée')
                            <span class="badge badge-warning">Partiellement planifiée</span>
                        @elseif($row->statut === 'Planifiée')
                            <span class="badge badge-info">Planifiée</span>
                        @elseif($row->statut === 'Traitée')
                            <span class="badge badge-purple">Traitée</span>
                        @else
                            <span class="badge badge-info">{{ $row->statut }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 25px; color: #94a3b8; font-style: italic;">
                        Aucune demande de collecte validée ne correspond aux critères de recherche sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 📦 Carte Récapitulative Totaux (Footer Card) -->
    <table class="summary-card-table">
        <tr>
            <!-- 1. Total Demandes -->
            <td>
                <div class="summary-metric-label">Demandes Validées Affichées</div>
                <div class="summary-metric-value highlight-blue">{{ $kpis['total_count'] }}</div>
                <div class="summary-metric-sub">Dossiers confirmés</div>
            </td>

            <!-- 2. Volume Global Estimé -->
            <td style="background-color: #f0fdf4;">
                <div class="summary-metric-label">Volume Total Estimé</div>
                <div class="summary-metric-value highlight-green">
                    {{ number_format($kpis['total_qte_estimee'], 2, ',', ' ') }} <span style="font-size: 8px;">Kg</span>
                </div>
                <div class="summary-metric-sub">{{ number_format($kpis['total_qte_estimee'] / 1000, 2, ',', ' ') }} Tonnes prévues</div>
            </td>

            <!-- 3. Répartition Opérationnelle -->
            <td>
                <div class="summary-metric-label">Répartition par État</div>
                <div style="font-size: 8px; line-height: 1.4; color: #1e293b;">
                    <span style="color: #15803D; font-weight: 700;">● Validées (À planifier) : {{ $kpis['count_validee'] }}</span><br>
                    <span style="color: #0284c7; font-weight: 700;">● Planifiées (En mission) : {{ $kpis['count_planifiee'] }}</span><br>
                    <span style="color: #6D28D9; font-weight: 700;">● Traitées (Clôturées) : {{ $kpis['count_traitee'] }}</span>
                </div>
            </td>

            <!-- 4. Taux d'Exécution -->
            <td style="background-color: #f8fafc;">
                <div class="summary-metric-label">Taux d'Engagement</div>
                <div class="summary-metric-value">
                    {{ $kpis['total_count'] > 0 ? round((($kpis['count_planifiee'] + $kpis['count_traitee']) / $kpis['total_count']) * 100, 1) : 0 }}%
                </div>
                <div class="summary-metric-sub">Prises en charge en tournée</div>
            </td>
        </tr>
    </table>

    <!-- ✍️ Signatures officielles -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-title">Responsable Collecte & Planning</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Superviseur Logistique & Transport</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Direction des Opérations / Validation</div>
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
