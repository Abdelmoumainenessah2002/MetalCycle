<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ordre de Mission - {{ $mission->numero ?? ('MIS-'.$mission->id) }}</title>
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

        /* 🏛️ Header MetalCycle */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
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

        /* 🏷️ Status Badges */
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
        .badge-info    { background-color: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; }
        .badge-danger  { background-color: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }

        /* 📦 Document Sections */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 8px;
            background-color: #f1f5f9;
            border-left: 3px solid #C1121F;
            margin-top: 10px;
            margin-bottom: 6px;
        }

        /* 📋 Info Table */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .info-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            font-size: 9px;
            vertical-align: top;
        }

        .info-label {
            width: 20%;
            background-color: #f8fafc;
            color: #475569;
            font-weight: bold;
        }

        .info-value {
            width: 30%;
            color: #0f172a;
            font-weight: 500;
        }

        /* 📊 Data Table */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 6px;
        }

        table.data-table th {
            background-color: #111827;
            color: #ffffff;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            border: 1px solid #111827;
            padding: 5px 6px;
            text-align: left;
        }

        table.data-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            font-size: 9px;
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

        /* ⚠️ Authorization Banner & Notices */
        .alert-box {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 500;
            margin-top: 2px;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .alert-secondary { background-color: #F8FAFC; color: #334155; border: 1px solid #CBD5E1; }
        .alert-warning   { background-color: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; }

        /* 📝 Observation Box */
        .observation-box {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 9px;
            color: #334155;
            min-height: 24px;
            margin-bottom: 8px;
        }

        /* ✍️ Signatures Table */
        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .signatures-table td {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
            background-color: #ffffff;
            height: 72px;
        }

        .sign-title {
            font-size: 9px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 3px;
            margin-bottom: 3px;
        }

        .sign-name {
            font-size: 8.5px;
            color: #475569;
            font-style: italic;
        }

        .sign-notice {
            font-size: 7.5px;
            color: #94a3b8;
            margin-top: 36px;
            text-align: center;
        }

        /* 📄 Footer */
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

    <!-- 🏛️ En-tête officiel MetalCycle -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <h1 class="company-name">Metal<span>Cycle</span></h1>
                <div class="company-sub">Système de Gestion du Recyclage & Logistique</div>
                <div class="company-address">Direction des Opérations & Collecte des Métaux Recyclables</div>
            </td>
            <td class="doc-meta" style="width: 45%;">
                <div class="doc-title">ORDRE DE MISSION</div>
                <div class="doc-num">N° : {{ $mission->numero ?? ('MIS-'.str_pad($mission->id, 5, '0', STR_PAD_LEFT)) }}</div>
                <div class="doc-dates">
                    <strong>Statut :</strong> 
                    @if($mission->statut === 'Planifiée')
                        <span class="badge badge-info">Planifiée</span>
                    @elseif($mission->statut === 'En cours')
                        <span class="badge badge-warning">En cours</span>
                    @elseif($mission->statut === 'Terminée')
                        <span class="badge badge-success">Terminée</span>
                    @else
                        <span class="badge badge-danger">{{ $mission->statut }}</span>
                    @endif
                    <br>
                    <strong>Date d'Émission :</strong> {{ date('d/m/Y à H:i') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- 📜 Déclaration Officielle d'Autorisation de Transit -->
    <div class="alert-box alert-secondary" style="border-left: 3px solid #C1121F;">
        <strong>AUTORISATION DE TRANSIT ET D'ENLÈVEMENT :</strong> La direction de MetalCycle mandate et autorise le chauffeur désigné ci-après à exécuter le transport logistique et l'enlèvement des matériaux recyclables auprès des sites fournisseurs mentionnés sur le présent ordre de mission.
    </div>

    <!-- 🚚 Section 1 : Autorisation & Équipage (Chauffeur & Véhicule) -->
    <div class="section-title">1. Autorisation, Chauffeur & Véhicule Assigné</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Chauffeur Assigné :</td>
            <td class="info-value">
                <strong>{{ $mission->chauffeur ? ($mission->chauffeur->nom . ' ' . $mission->chauffeur->prenom) : '---' }}</strong>
            </td>
            <td class="info-label">Matricule Chauffeur :</td>
            <td class="info-value">
                {{ $mission->chauffeur->matricule ?? '---' }}
            </td>
        </tr>
        <tr>
            <td class="info-label">Téléphone Chauffeur :</td>
            <td class="info-value">
                {{ $mission->chauffeur->telephone ?? '---' }}
            </td>
            <td class="info-label">Véhicule / Équipement :</td>
            <td class="info-value">
                {{ $mission->equipement->nom ?? '---' }}
                @if($mission->equipement && ($mission->equipement->marque || $mission->equipement->modele))
                    <small style="color:#64748b;">({{ trim(($mission->equipement->marque ?? '') . ' ' . ($mission->equipement->modele ?? '')) }})</small>
                @endif
            </td>
        </tr>
        <tr>
            <td class="info-label">Immatriculation Camion :</td>
            <td class="info-value">
                <strong style="color: #C1121F; font-size: 10px;">{{ $mission->equipement->immatriculation ?? ($mission->equipement->code ?? '---') }}</strong>
            </td>
            <td class="info-label">Points d'Enlèvement :</td>
            <td class="info-value">
                <strong>{{ $mission->demandes->count() }} demande(s) liée(s)</strong>
            </td>
        </tr>
        <tr>
            <td class="info-label">Départ Prévu :</td>
            <td class="info-value">
                {{ $mission->date_depart_prevue ? \Carbon\Carbon::parse($mission->date_depart_prevue)->format('d/m/Y H:i') : '---' }}
            </td>
            <td class="info-label">Retour Prévu :</td>
            <td class="info-value">
                {{ $mission->date_retour_prevue ? \Carbon\Carbon::parse($mission->date_retour_prevue)->format('d/m/Y H:i') : '---' }}
            </td>
        </tr>
        @if($mission->date_depart || $mission->date_retour)
        <tr>
            <td class="info-label">Départ Réel :</td>
            <td class="info-value">
                {{ $mission->date_depart ? \Carbon\Carbon::parse($mission->date_depart)->format('d/m/Y H:i') : 'Non renseigné' }}
            </td>
            <td class="info-label">Retour Réel :</td>
            <td class="info-value">
                {{ $mission->date_retour ? \Carbon\Carbon::parse($mission->date_retour)->format('d/m/Y H:i') : 'En attente' }}
            </td>
        </tr>
        @endif
    </table>

    <!-- 🗺️ Section 2 : Itinéraire & Points d'Enlèvement (AUCUNE VALEUR FINANCIÈRE / PRIX) -->
    <div class="section-title">2. Itinéraire & Points d'Enlèvement (Sites Fournisseurs)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 15%;">N° Demande</th>
                <th style="width: 25%;">Fournisseur & Contact</th>
                <th style="width: 23%;">Lieu de Collecte</th>
                <th style="width: 15%;">Nature Matériau</th>
                <th style="width: 17%; text-align: right;">Poids Estimé</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalQte = 0;
            @endphp
            @forelse($mission->demandes as $idx => $demande)
                @php
                    $qte = (float)($demande->pivot->quantite_allouee ?? $demande->quantite_estimee ?? 0);
                    $totalQte += $qte;
                @endphp
                <tr>
                    <td class="text-center font-bold">{{ $idx + 1 }}</td>
                    <td>
                        <strong style="color: #0369A1;">{{ $demande->numero ?? ('DEM-'.$demande->id) }}</strong>
                    </td>
                    <td>
                        <strong>{{ $demande->fournisseur->nom_fournisseur ?? '---' }}</strong>
                        @if($demande->fournisseur?->telephone || $demande->telephone)
                            <br><small style="color: #64748b;">Tél: {{ $demande->telephone ?: $demande->fournisseur?->telephone }}</small>
                        @endif
                        @if($demande->contact || $demande->fournisseur?->contact)
                            <br><small style="color: #64748b;">Contact: {{ $demande->contact ?: $demande->fournisseur?->contact }}</small>
                        @endif
                    </td>
                    <td>
                        {{ $demande->adresse_collecte ?: ($demande->fournisseur?->adresse ?: 'Site Fournisseur') }}
                    </td>
                    <td>
                        <strong>{{ $demande->materiau->nom ?? ($demande->materiau->nom_materiau ?? '---') }}</strong>
                    </td>
                    <td class="text-right font-bold">
                        {{ $qte > 0 ? number_format($qte, 2, '.', ' ') . ' Kg' : '---' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 12px; color: #94a3b8;">
                        Aucune demande de collecte assignée à cette mission.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($mission->demandes->count() > 0)
        <tfoot>
            <tr>
                <td colspan="5" class="text-right font-bold">Total Estimation de Chargement :</td>
                <td class="text-right font-bold text-primary" style="font-size: 10px;">
                    {{ number_format($totalQte, 2, '.', ' ') }} Kg
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- 📝 Section 3 : Consignes de Sécurité & Observations -->
    <div class="section-title">3. Consignes de Transport & Observations</div>
    <div class="observation-box">
        <strong>Observations :</strong> {{ $mission->observation ?: 'Aucune observation spécifique enregistrée.' }}
    </div>

    <div class="alert-box alert-warning">
        <strong>CONSIGNES DE SÉCURITÉ ET DE CIRCULATION :</strong><br>
        1. Le port des Équipements de Protection Individuelle (EPI) est obligatoire lors de l'accès aux sites fournisseurs et pendant les opérations de manutention.<br>
        2. Le chauffeur est tenu de vérifier l'arrimage, le bâchage et la conformité du chargement avant tout départ d'un site d'enlèvement.<br>
        3. En cas d'incident, panne mécanique ou non-conformité constatée sur site, contacter immédiatement le Responsable Logistique MetalCycle.
    </div>

    <!-- ✍️ Section 4 : Visas & Signatures (Tripartite) -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="sign-title">Visa Responsable Collecte</div>
                <div class="sign-name">Direction Logistique MetalCycle</div>
                <div class="sign-notice">Cachet & Signature d'Autorisation</div>
            </td>
            <td>
                <div class="sign-title">Visa Fournisseur(s)</div>
                <div class="sign-name">Confirmation de Chargement</div>
                <div class="sign-notice">Cachet & Signature sur Site</div>
            </td>
            <td>
                <div class="sign-title">Signature du Chauffeur</div>
                <div class="sign-name">
                    @if($mission->chauffeur)
                        {{ $mission->chauffeur->nom }} {{ $mission->chauffeur->prenom }}
                    @else
                        Chauffeur Assigné
                    @endif
                </div>
                <div class="sign-notice">Date & Émargement au Départ</div>
            </td>
        </tr>
    </table>

    <!-- 📄 Footer fixe -->
    <div class="footer">
        MetalCycle — Ordre de Mission de Collecte — N° {{ $mission->numero ?? $mission->id }} — Imprimé le {{ date('d/m/Y à H:i') }} — Document officiel de transit et de circulation
    </div>

</body>
</html>