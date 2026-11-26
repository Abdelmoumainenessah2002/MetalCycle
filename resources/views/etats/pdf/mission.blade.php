<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>État Récapitulatif des Missions de Collecte</title>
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
        .badge-warning { background-color: #FEF3C7; color: #92400E; border: 0.5px solid #FCD34D; }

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
                <div class="company-address">Direction de la Logistique & Flotte | Zone Industrielle Oued Smar, Alger</div>
            </td>
            <td class="doc-meta" style="width: 50%;">
                <div class="doc-title">ÉTAT RÉCAPITULATIF DES MISSIONS DE COLLECTE</div>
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
            <span class="filter-item"><em>Toutes les missions terminées (historique complet)</em></span>
        @endif
    </div>

    <!-- 📊 Tableau de données -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 9%;">N° Mission</th>
                <th style="width: 13%;">Dates (Départ / Retour)</th>
                <th style="width: 14%;">Chauffeur & Véhicule</th>
                <th style="width: 19%;">Fournisseurs Collectés</th>
                <th style="width: 14%;">Matières & Demandes</th>
                <th style="width: 10%; text-align: right;">Qté Estimée (Kg)</th>
                <th style="width: 13%; text-align: right;">Réf. Réception & Poids Net</th>
                <th style="width: 8%; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                @php
                    $poidsNetAccepte = $row->poids_net_accepte;
                    $primaryReception = $row->primary_reception;
                    $isAcceptee = $primaryReception && (strcasecmp(trim((string)$primaryReception->statut), 'Acceptée') === 0 || strcasecmp(trim((string)$primaryReception->statut), 'Acceptee') === 0);

                    $fournisseursNoms = $row->demandes->map(fn($d) => $d->fournisseur?->nom_fournisseur)->filter()->unique()->values();
                    $matieresNoms = $row->demandes->map(fn($d) => $d->materiau?->nom)->filter()->unique()->values();
                    $qteEstimee = $row->demandes->sum('quantite_estimee');
                    $dateDepart = $row->date_depart ? \Carbon\Carbon::parse($row->date_depart) : null;
                    $dateRetour = $row->date_retour ? \Carbon\Carbon::parse($row->date_retour) : null;
                @endphp
                <tr>
                    <td class="font-bold" style="white-space: nowrap; color: #0284c7;">
                        {{ $row->numero ?? ('MIS-'.str_pad($row->id, 5, '0', STR_PAD_LEFT)) }}
                    </td>
                    <td style="white-space: nowrap; font-size: 8px;">
                        <div><strong>Dép:</strong> {{ $dateDepart ? $dateDepart->format('d/m/Y H:i') : '---' }}</div>
                        <div><strong>Ret:</strong> {{ $dateRetour ? $dateRetour->format('d/m/Y H:i') : '---' }}</div>
                    </td>
                    <td>
                        <strong style="color: #0f172a;">{{ $row->chauffeur ? ($row->chauffeur->nom . ' ' . $row->chauffeur->prenom) : '---' }}</strong>
                        <div style="font-size: 7.5px; color: #64748b;">
                            {{ $row->equipement ? ($row->equipement->immatriculation . ' - ' . $row->equipement->nom) : '---' }}
                        </div>
                    </td>
                    <td>
                        {{ $fournisseursNoms->count() > 0 ? $fournisseursNoms->implode(', ') : '---' }}
                    </td>
                    <td>
                        <strong>{{ $matieresNoms->count() > 0 ? $matieresNoms->implode(', ') : '---' }}</strong>
                        <div style="font-size: 7.5px; color: #64748b;">{{ $row->demandes->count() }} demande(s) liée(s)</div>
                    </td>
                    <td class="text-right font-bold" style="white-space: nowrap; color: #475569;">
                        {{ number_format($qteEstimee, 2, ',', ' ') }}
                    </td>
                    <td class="text-right" style="white-space: nowrap;">
                        @if($primaryReception && $poidsNetAccepte > 0)
                            <strong style="color: #15803D;">{{ number_format($poidsNetAccepte, 2, ',', ' ') }} Kg</strong>
                            <div style="font-size: 7.5px; color: #0284c7;">{{ $primaryReception->numero ?? ('REC-'.$primaryReception->id) }}</div>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">---</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge badge-success">Terminée</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 25px; color: #94a3b8; font-style: italic;">
                        Aucune mission de collecte terminée ne correspond aux critères de recherche sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 📦 Carte Récapitulative Totaux -->
    <table class="summary-card-table">
        <tr>
            <!-- 1. Total Missions -->
            <td>
                <div class="summary-metric-label">Missions Terminées</div>
                <div class="summary-metric-value highlight-blue">{{ $kpis['total_count'] }}</div>
                <div class="summary-metric-sub">Tournées clôturées avec succès</div>
            </td>

            <!-- 2. Demandes Réalisées -->
            <td>
                <div class="summary-metric-label">Demandes Réalisées</div>
                <div class="summary-metric-value">{{ $kpis['total_demandes'] }}</div>
                <div class="summary-metric-sub">Points de collecte enlevés</div>
            </td>

            <!-- 3. Tonnage Réceptionné Usine (Synchronisé à 100%) -->
            <td style="background-color: #f0fdf4;">
                <div class="summary-metric-label">Poids Net Pesé Usine</div>
                <div class="summary-metric-value highlight-green">
                    {{ number_format($kpis['total_poids_net'], 2, ',', ' ') }} <span style="font-size: 8px;">Kg</span>
                </div>
                <div class="summary-metric-sub">{{ number_format($kpis['total_poids_net'] / 1000, 2, ',', ' ') }} Tonnes réceptionnées</div>
            </td>

            <!-- 4. Flotte Mobilisée -->
            <td style="background-color: #f8fafc;">
                <div class="summary-metric-label">Ressources Opérationnelles</div>
                <div style="font-size: 8.5px; line-height: 1.4; color: #1e293b;">
                    <strong>● Chauffeurs mobilisés :</strong> {{ $kpis['unique_chauffeurs'] }}<br>
                    <strong>● Camions engagés :</strong> {{ $kpis['unique_camions'] }}<br>
                    <strong>● Volume moyen/mission :</strong> {{ $kpis['total_count'] > 0 ? number_format($kpis['total_poids_net'] / $kpis['total_count'], 1, ',', ' ') : 0 }} Kg
                </div>
            </td>
        </tr>
    </table>

    <!-- ✍️ Signatures officielles -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-title">Responsable Flotte & Transport</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Chef de Bascule / Pesage Usine</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Direction des Opérations / Clôture</div>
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
