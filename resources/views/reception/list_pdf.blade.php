<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>État Récapitulatif des Réceptions</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 14mm 12mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9px;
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
            font-size: 16px;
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
        .badge-warning { background-color: #FEF3C7; color: #92400E; border: 0.5px solid #FCD34D; }
        .badge-info    { background-color: #E0F2FE; color: #0369A1; border: 0.5px solid #BAE6FD; }
        .badge-danger  { background-color: #FEE2E2; color: #991B1B; border: 0.5px solid #FCA5A5; }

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

        .highlight-red {
            color: #C1121F !important;
        }

        .highlight-green {
            color: #15803D !important;
        }

        /* ✍️ Signatures */
        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }

        .signatures-table td {
            width: 33.33%;
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            vertical-align: top;
            background-color: #f8fafc;
            height: 52px;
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
            margin-top: 24px;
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
                <div class="company-address">Direction des Opérations & Pesage | Zone Industrielle Oued Smar, Alger</div>
            </td>
            <td class="doc-meta" style="width: 50%;">
                <div class="doc-title">ÉTAT RÉCAPITULATIF DES RÉCEPTIONS</div>
                <div class="doc-subtitle">
                    Généré le <strong>{{ \Carbon\Carbon::now()->format('d/m/Y à H:i:s') }}</strong>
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
            <span class="filter-item"><em>Tous les enregistrements (aucun filtre actif)</em></span>
        @endif
    </div>

    <!-- 📊 Tableau de données -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 9%;">N° Réception</th>
                <th style="width: 9%;">Date Entrée</th>
                <th style="width: 13%;">Type / Mission</th>
                <th style="width: 17%;">Fournisseur(s)</th>
                <th style="width: 13%;">Matière</th>
                <th style="width: 10%; text-align: right;">Poids Net (Kg)</th>
                <th style="width: 10%; text-align: right;">Prix Unit. (DZD)</th>
                <th style="width: 11%; text-align: right;">Montant Total (DZD)</th>
                <th style="width: 8%; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receptions as $rep)
                @php
                    $dateEntree = $rep->date_reception ? \Carbon\Carbon::parse($rep->date_reception) : ($rep->created_at ? \Carbon\Carbon::parse($rep->created_at) : null);
                    
                    if ($rep->type_reception === 'Collecte Interne' && $rep->mission) {
                        $fournisseurNom = $rep->mission->fournisseurs_text ?: ($rep->fournisseur->nom_fournisseur ?? '---');
                    } else {
                        $fournisseurNom = $rep->fournisseur->nom_fournisseur ?? ($rep->mission->fournisseurs_text ?? '---');
                    }

                    $detail = $rep->details->first();
                    $matiereNom = $detail && $detail->materiau ? $detail->materiau->nom : '---';
                    $prixUnitaire = $detail ? (float)($detail->prix_unitaire ?? 0) : 0;
                    $poidsNet = (float)($rep->poids_net ?? 0);
                    $montantTotal = $poidsNet * $prixUnitaire;
                @endphp
                <tr>
                    <td class="font-bold" style="white-space: nowrap;">
                        {{ $rep->numero ?? ('REC-'.str_pad($rep->id, 5, '0', STR_PAD_LEFT)) }}
                    </td>
                    <td style="white-space: nowrap;">
                        {{ $dateEntree ? $dateEntree->format('d/m/Y H:i') : '---' }}
                    </td>
                    <td>
                        <div class="font-bold">{{ $rep->type_reception }}</div>
                        @if($rep->mission)
                            <div style="font-size: 7.5px; color: #64748b;">Mis: {{ $rep->mission->numero }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $fournisseurNom }}
                    </td>
                    <td>
                        {{ $matiereNom }}
                    </td>
                    <td class="text-right font-bold" style="white-space: nowrap;">
                        {{ $rep->poids_net ? number_format($rep->poids_net, 2, ',', ' ') : '---' }}
                    </td>
                    <td class="text-right" style="white-space: nowrap;">
                        {{ $prixUnitaire > 0 ? number_format($prixUnitaire, 2, ',', ' ') : '---' }}
                    </td>
                    <td class="text-right font-bold {{ $montantTotal > 0 && $rep->statut === 'Acceptée' ? 'highlight-red' : '' }}" style="white-space: nowrap;">
                        {{ $montantTotal > 0 ? number_format($montantTotal, 2, ',', ' ') : '---' }}
                    </td>
                    <td class="text-center">
                        @if($rep->statut == 'Acceptée')
                            <span class="badge badge-success">Acceptée</span>
                        @elseif($rep->statut == 'Refusée')
                            <span class="badge badge-danger">Refusée</span>
                        @elseif($rep->statut == 'En attente Tare')
                            <span class="badge badge-warning">Att. Tare</span>
                        @elseif($rep->statut == 'En attente Validation')
                            <span class="badge badge-info">Att. Val.</span>
                        @else
                            <span class="badge badge-info">{{ $rep->statut }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 25px; color: #94a3b8; font-style: italic;">
                        Aucune réception ne correspond aux critères de recherche sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 📦 Carte Récapitulative Totaux (Footer Card) -->
    <table class="summary-card-table">
        <tr>
            <!-- 1. Total Réceptions -->
            <td>
                <div class="summary-metric-label">Total Réceptions Affichées</div>
                <div class="summary-metric-value">{{ $totalCount }}</div>
                <div class="summary-metric-sub">Lignes sélectionnées</div>
            </td>

            <!-- 2. Répartition par Statut -->
            <td>
                <div class="summary-metric-label">Répartition par Statut</div>
                <div style="font-size: 9px; line-height: 1.4; color: #1e293b;">
                    <span style="color: #15803D; font-weight: 700;">● Acceptées : {{ $countAcceptee }}</span><br>
                    <span style="color: #991B1B; font-weight: 700;">● Refusées : {{ $countRefusee }}</span><br>
                    <span style="color: #D97706; font-weight: 700;">● En cours / attente : {{ $countEnAttente }}</span>
                </div>
            </td>

            <!-- 3. Poids Net Total Accepté -->
            <td style="background-color: #f8fafc;">
                <div class="summary-metric-label">Poids Net Total Accepté</div>
                <div class="summary-metric-value highlight-green">
                    {{ number_format($totalPoidsNetAccepte, 2, ',', ' ') }} <span style="font-size: 9px; font-weight: 600;">Kg</span>
                </div>
                <div class="summary-metric-sub">Matières entrées en stock MP</div>
            </td>

            <!-- 4. Valorisation Totale Acceptée -->
            <td style="background-color: #fff1f2;">
                <div class="summary-metric-label">Valorisation Totale Acceptée</div>
                <div class="summary-metric-value highlight-red">
                    {{ number_format($totalValorisationAcceptee, 2, ',', ' ') }} <span style="font-size: 9px; font-weight: 600;">DZD</span>
                </div>
                <div class="summary-metric-sub">Montant HT des réceptions validées</div>
            </td>
        </tr>
    </table>

    <!-- ✍️ Signatures officielles -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-title">Responsable Pesage / Bascule</div>
                <div class="sign-placeholder">Visa & Cachet</div>
            </td>
            <td>
                <div class="sign-title">Contrôle Qualité & Tri</div>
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
        MetalCycle ERP — Système Intégré de Pesage & Recyclage Métallique | Document édité automatiquement le {{ date('d/m/Y à H:i') }} | Page officielle confidentielle
    </div>

</body>
</html>
