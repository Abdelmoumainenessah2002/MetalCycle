<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bon de Réception - {{ $reception->numero ?? $reception->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 12mm 14mm 12mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #111827;
            line-height: 1.35;
            background-color: #ffffff;
        }

        /* 🏛️ الهيدر الرئيسي وتنسيق الترويسة */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border-bottom: 3px solid #C1121F;
            padding-bottom: 8px;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .company-name {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin: 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .company-name span {
            color: #C1121F;
        }

        .company-sub {
            font-size: 9px;
            color: #C1121F;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        .company-address {
            font-size: 8.5px;
            color: #64748b;
            margin-top: 3px;
        }

        .doc-meta {
            text-align: right;
        }

        .doc-title {
            font-size: 17px;
            font-weight: 800;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .doc-num {
            font-size: 13px;
            font-weight: bold;
            color: #C1121F;
            margin-bottom: 4px;
        }

        .doc-dates {
            font-size: 9px;
            color: #334155;
            line-height: 1.4;
        }

        /* 🏷️ شارات الحالة */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }

        .badge-success { background-color: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .badge-warning { background-color: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; }
        .badge-danger  { background-color: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
        .badge-info    { background-color: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; }

        /* 📦 أقسام الوثيقة */
        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 8px;
            background-color: #f1f5f9;
            border-left: 3px solid #C1121F;
            margin-top: 12px;
            margin-bottom: 6px;
        }

        /* 📋 الجداول وتفاصيل المعلومات */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .info-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            font-size: 9.5px;
            vertical-align: top;
        }

        .info-label {
            width: 18%;
            background-color: #f8fafc;
            color: #475569;
            font-weight: bold;
        }

        .info-value {
            width: 32%;
            color: #0f172a;
            font-weight: 500;
        }

        /* ⚖️ بطاقات أوزان البسكول */
        .weights-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 6px;
        }

        .weights-table th {
            background-color: #111827;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 4px;
            text-align: center;
            border: 1px solid #111827;
        }

        .weights-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 4px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            background-color: #f8fafc;
        }

        .weight-net-col {
            background-color: #fef2f2 !important;
            color: #C1121F !important;
            font-size: 12px !important;
            border-color: #fca5a5 !important;
        }

        /* ⚠️ صندوق مطابقة الأوزان */
        .alert-box {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 600;
            margin-top: 4px;
            margin-bottom: 8px;
        }

        .alert-success { background-color: #DCFCE7; color: #15803D; border: 1px solid #86EFAC; }
        .alert-warning { background-color: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; }
        .alert-danger  { background-color: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
        .alert-secondary { background-color: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }

        /* 📊 جدول المواد والأسعار */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 8px;
        }

        table.data-table th {
            background-color: #111827;
            color: #ffffff;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            border: 1px solid #111827;
            padding: 6px 8px;
            text-align: left;
        }

        table.data-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 9.5px;
            vertical-align: middle;
            color: #111827;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        table.data-table tr {
            page-break-inside: avoid;
        }

        tfoot tr td {
            background-color: #fef2f2;
            border-top: 2px solid #C1121F !important;
            font-weight: bold;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .text-primary { color: #C1121F; }

        /* 📝 الملاحظات */
        .observation-box {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 9px;
            color: #334155;
            min-height: 28px;
            margin-bottom: 14px;
        }

        /* ✍️ مربعات التوقيع */
        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .signatures-table td {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
            background-color: #ffffff;
            height: 75px;
        }

        .sign-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 3px;
            margin-bottom: 4px;
        }

        .sign-name {
            font-size: 8.5px;
            color: #475569;
            font-style: italic;
        }

        .sign-notice {
            font-size: 8px;
            color: #94a3b8;
            margin-top: 40px;
            text-align: center;
        }

        /* 📄 التذييل الثابت */
        .footer {
            position: fixed;
            bottom: -9mm;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #64748b;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    <!-- 🏛️ ترويسة الوثيقة -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <h1 class="company-name">Metal<span>Cycle</span></h1>
                <div class="company-sub">Système de Gestion du Recyclage & Pesage</div>
                <div class="company-address">Unité Centrale de Collecte, Valorisation et Traitement des Métaux</div>
            </td>
            <td class="doc-meta" style="width: 45%;">
                <div class="doc-title">BON DE RÉCEPTION</div>
                <div class="doc-num">N° : {{ $reception->numero ?? ('REC-'.str_pad($reception->id, 5, '0', STR_PAD_LEFT)) }}</div>
                <div class="doc-dates">
                    <strong>Statut :</strong> <span class="badge badge-success">Acceptée</span><br>
                    <strong>Date Réception :</strong> {{ \Carbon\Carbon::parse($reception->date_reception)->format('d/m/Y H:i') }}<br>
                    <strong>Date Validation :</strong> {{ $reception->date_validation ? \Carbon\Carbon::parse($reception->date_validation)->format('d/m/Y H:i') : ($reception->updated_at ? \Carbon\Carbon::parse($reception->updated_at)->format('d/m/Y H:i') : '---') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- 🚚 معلومات النقل والموردين -->
    <div class="section-title">1. Origine & Transport (Logistique)</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Type Réception :</td>
            <td class="info-value"><strong>{{ $reception->type_reception }}</strong></td>
            <td class="info-label">Mission Liée :</td>
            <td class="info-value">{{ $reception->mission ? $reception->mission->numero : '--- (Réception Directe)' }}</td>
        </tr>
        <tr>
            <td class="info-label">Fournisseurs :</td>
            <td class="info-value" colspan="3">
                @php
                    $fournisseursText = '---';
                    if ($reception->type_reception === 'Collecte Interne' && $reception->mission) {
                        $fournisseursText = $reception->mission->fournisseurs_text ?: ($reception->fournisseur?->nom_fournisseur ?? '---');
                    } elseif ($reception->fournisseur) {
                        $fournisseursText = $reception->fournisseur->nom_fournisseur;
                    }
                @endphp
                <strong style="color: #C1121F;">{{ $fournisseursText }}</strong>
            </td>
        </tr>
        <tr>
            <td class="info-label">Chauffeur :</td>
            <td class="info-value">
                @if($reception->mission && $reception->mission->chauffeur)
                    {{ $reception->mission->chauffeur->nom }} {{ $reception->mission->chauffeur->prenom }}
                @else
                    ---
                @endif
            </td>
            <td class="info-label">Camion / Matricule :</td>
            <td class="info-value">
                @if($reception->mission && $reception->mission->equipement)
                    {{ $reception->mission->equipement->matricule ?? $reception->mission->equipement->code ?? $reception->mission->equipement->libelle ?? '---' }}
                @else
                    ---
                @endif
            </td>
        </tr>
        <tr>
            <td class="info-label">Contrôleur :</td>
            <td class="info-value">
                @if($reception->controleur)
                    {{ $reception->controleur->nom }} {{ $reception->controleur->prenom }}
                @else
                    ---
                @endif
            </td>
            <td class="info-label">Zone de Stockage :</td>
            <td class="info-value">
                <strong>{{ $reception->zoneStockage->nom ?? '---' }}</strong>
            </td>
        </tr>
    </table>

    <!-- ⚖️ قياسات الميزان الجسري (Pesage) -->
    <div class="section-title">2. Mesures du Pesage (Pont-Bascule)</div>
    <table class="weights-table">
        <thead>
            <tr>
                <th style="width: 25%;">Poids Fournisseur</th>
                <th style="width: 25%;">Poids Entrée (Brut)</th>
                <th style="width: 25%;">Poids Sortie (Tare)</th>
                <th style="width: 25%; background-color: #C1121F;">Poids Net Calculé</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $reception->poids_fournisseur ? number_format($reception->poids_fournisseur, 2, '.', ' ') . ' Kg' : '---' }}</td>
                <td>{{ number_format($reception->poids_entree, 2, '.', ' ') }} Kg</td>
                <td>{{ $reception->poids_sortie ? number_format($reception->poids_sortie, 2, '.', ' ') . ' Kg' : '---' }}</td>
                <td class="weight-net-col">{{ number_format($reception->poids_net, 2, '.', ' ') }} Kg</td>
            </tr>
        </tbody>
    </table>

    <!-- ⚠️ صندوق مطابقة الأوزان وتحديد الفارق -->
    @php
        $pFournisseur = (float)($reception->poids_fournisseur ?? 0);
        $pNet = (float)($reception->poids_net ?? 0);
        $diff = ($pFournisseur > 0 && $pNet > 0) ? ($pNet - $pFournisseur) : null;
        $percentage = ($pFournisseur > 0 && $diff !== null) ? round((abs($diff) / $pFournisseur) * 100, 2) : 0;
    @endphp

    @if($diff !== null)
        @if(abs($diff) < 0.001)
            <div class="alert-box alert-success">
                ✓ <strong>Poids Conforme :</strong> Le poids net mesuré ({{ number_format($pNet, 2, '.', ' ') }} Kg) est parfaitement identique au poids fournisseur déclaré.
            </div>
        @elseif($diff < 0)
            <div class="alert-box alert-danger">
                ⚠ <strong>Écart Détecté (Manque) :</strong> Le poids net ({{ number_format($pNet, 2, '.', ' ') }} Kg) est <strong>inférieur</strong> au poids fournisseur ({{ number_format($pFournisseur, 2, '.', ' ') }} Kg) de <strong>-{{ number_format(abs($diff), 2, '.', ' ') }} Kg (-{{ $percentage }}%)</strong>.
            </div>
        @else
            <div class="alert-box alert-warning">
                ℹ <strong>Écart Détecté (Surplus) :</strong> Le poids net ({{ number_format($pNet, 2, '.', ' ') }} Kg) est <strong>supérieur</strong> au poids fournisseur ({{ number_format($pFournisseur, 2, '.', ' ') }} Kg) de <strong>+{{ number_format($diff, 2, '.', ' ') }} Kg (+{{ $percentage }}%)</strong>.
            </div>
        @endif
    @else
        <div class="alert-box alert-secondary">
            ℹ <strong>Pesage Direct :</strong> Poids déclaré fournisseur non renseigné.
        </div>
    @endif

    <!-- 📋 جدول المواد والتقييم المالي -->
    <div class="section-title">3. Article Réceptionné & Valorisation</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 32%;">Matière</th>
                <th style="width: 23%;">Zone de Stockage</th>
                <th style="width: 15%; text-align: right;">Quantité Nette</th>
                <th style="width: 15%; text-align: right;">Prix Unitaire</th>
                <th style="width: 15%; text-align: right;">Montant Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalMontant = 0;
                $totalQte = 0;
            @endphp
            @forelse($reception->details as $detail)
                @php
                    $qte = (float)($reception->poids_net ?? $detail->quantite_reelle ?? 0);
                    $pu = (float)($detail->prix_unitaire ?? 0);
                    $ligneTotal = $qte * $pu;
                    $totalQte += $qte;
                    $totalMontant += $ligneTotal;
                @endphp
                <tr>
                    <td><strong>{{ $detail->materiau->nom ?? $detail->materiau->nom_materiau ?? '---' }}</strong></td>
                    <td>{{ $reception->zoneStockage->nom ?? '---' }}</td>
                    <td class="text-right font-bold">{{ number_format($qte, 2, '.', ' ') }} Kg</td>
                    <td class="text-right">{{ number_format($pu, 2, '.', ' ') }} DZD</td>
                    <td class="text-right font-bold text-primary">{{ number_format($ligneTotal, 2, '.', ' ') }} DZD</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 12px; color: #94a3b8;">Aucun détail enregistré.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right font-bold">Total Général :</td>
                <td class="text-right font-bold">{{ number_format($totalQte, 2, '.', ' ') }} Kg</td>
                <td></td>
                <td class="text-right font-bold text-primary" style="font-size: 11px;">
                    {{ number_format($totalMontant, 2, '.', ' ') }} DZD
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- 📝 الملاحظات -->
    <div class="section-title">4. Observations</div>
    <div class="observation-box">
        {{ $reception->observation ?: 'Aucune observation particulière enregistrée.' }}
    </div>

    <!-- ✍️ مربعات التوقيع الثلاثية -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-title">L'Agent de Réception</div>
                <div class="sign-name">Visa & Cachet</div>
                <div class="sign-notice">Date & Signature</div>
            </td>
            <td>
                <div class="sign-title">Le Contrôleur Qualité</div>
                <div class="sign-name">
                    @if($reception->controleur)
                        {{ $reception->controleur->nom }} {{ $reception->controleur->prenom }}
                    @else
                        Visa & Validation
                    @endif
                </div>
                <div class="sign-notice">Date & Signature</div>
            </td>
            <td>
                <div class="sign-title">Le Chauffeur / Transporteur</div>
                <div class="sign-name">
                    @if($reception->mission && $reception->mission->chauffeur)
                        {{ $reception->mission->chauffeur->nom }} {{ $reception->mission->chauffeur->prenom }}
                    @else
                        Visa Chauffeur
                    @endif
                </div>
                <div class="sign-notice">Date & Signature</div>
            </td>
        </tr>
    </table>

    <!-- 📄 تذييل الصفحة -->
    <div class="footer">
        MetalCycle — Bon de Réception Officiel — N° {{ $reception->numero ?? $reception->id }} — Imprimé le {{ date('d/m/Y à H:i') }} — Document généré automatiquement
    </div>

</body>
</html>
