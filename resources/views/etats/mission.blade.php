@extends('layouts.app')

@section('content')

<!-- 📌 En-tête de page & Bouton Export PDF -->
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0; font-size: 24px; font-weight: 700; color: #1e293b;">État des Missions de Collecte</h2>
        <p style="color: #64748b; margin: 4px 0 0 0; font-size: 14px;">Bilan des tournées et missions de collecte clôturées et réceptionnées</p>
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

<!-- 📊 Cartes Récapitulatives KPIs (100% données terminées globales) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 25px;">
    <!-- 1. Total Missions Clôturées -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Missions Clôturées</span>
        <h3 style="margin: 8px 0 0 0; color: #0284c7; font-size: 24px; font-weight: 800;">{{ $kpis['total_count'] }}</h3>
        <small style="color: #94a3b8; font-size: 12px;">Tournées exécutées avec succès (Global)</small>
    </div>

    <!-- 2. Demandes Collectées -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #16a34a;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Demandes Exécutées</span>
        <h3 style="margin: 8px 0 0 0; color: #16a34a; font-size: 24px; font-weight: 800;">{{ $kpis['total_demandes'] }}</h3>
        <small style="color: #94a3b8; font-size: 12px;">Enlèvements fournisseurs réalisés</small>
    </div>

    <!-- 3. Poids Net Total Réceptionné (Exactement synchronisé avec les lignes) -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #15803D;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Poids Net Pesé Usine</span>
        <h3 style="margin: 8px 0 0 0; color: #15803D; font-size: 24px; font-weight: 800;">
            {{ number_format($kpis['total_poids_net'], 2, ',', ' ') }} <span style="font-size: 14px; font-weight: 600;">Kg</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ number_format($kpis['total_poids_net'] / 1000, 2, ',', ' ') }} Tonnes entrées en usine</small>
    </div>

    <!-- 4. Flotte & Chauffeurs Mobilisés -->
    <div style="background: white; padding: 18px 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #6366f1;">
        <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Flotte & Équipages</span>
        <h3 style="margin: 8px 0 0 0; color: #6366f1; font-size: 24px; font-weight: 800;">
            {{ $kpis['unique_chauffeurs'] }} <span style="font-size: 13px; font-weight: 600; color: #64748b;">Chauffeurs</span>
        </h3>
        <small style="color: #94a3b8; font-size: 12px;">{{ $kpis['unique_camions'] }} Camions & Engins mobilisés</small>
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

        <!-- Chauffeur -->
        <div style="flex: 1.2; min-width: 170px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-user-tie" style="margin-right: 5px; color: #64748b;"></i> Chauffeur
            </label>
            <select name="chauffeur_id" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white; color: #334155;">
                <option value="">Tous les chauffeurs</option>
                @foreach($chauffeurs as $ch)
                    <option value="{{ $ch->id }}" {{ $chauffeurId == $ch->id ? 'selected' : '' }}>
                        {{ $ch->nom }} {{ $ch->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Camion / Équipement -->
        <div style="flex: 1.2; min-width: 170px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                <i class="fa-solid fa-truck" style="margin-right: 5px; color: #64748b;"></i> Véhicule / Camion
            </label>
            <select name="equipement_id" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; background: white; color: #334155;">
                <option value="">Tous les véhicules</option>
                @foreach($equipements as $eq)
                    <option value="{{ $eq->id }}" {{ $equipementId == $eq->id ? 'selected' : '' }}>
                        {{ $eq->immatriculation }} ({{ $eq->nom }})
                    </option>
                @endforeach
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
                <th style="padding: 12px 14px;">N° Mission</th>
                <th style="padding: 12px 14px;">Dates (Départ / Retour)</th>
                <th style="padding: 12px 14px;">Chauffeur & Camion</th>
                <th style="padding: 12px 14px;">Fournisseurs Desservis</th>
                <th style="padding: 12px 14px;">Matières & Demandes</th>
                <th style="padding: 12px 14px; text-align: right;">Volume Estimé</th>
                <th style="padding: 12px 14px; text-align: right;">Réf. Réception & Poids Net</th>
                <th style="padding: 12px 14px; text-align: center;">Statut</th>
            </tr>
        </thead>
        <tbody style="font-size: 13px; color: #1e293b;">
            @forelse($data as $row)
                @php
                    // Calcul rigoureux et synchronisé du poids net accepté
                    $poidsNetAccepte = $row->poids_net_accepte;
                    $primaryReception = $row->primary_reception;
                    $isAcceptee = $primaryReception && (strcasecmp(trim((string)$primaryReception->statut), 'Acceptée') === 0 || strcasecmp(trim((string)$primaryReception->statut), 'Acceptee') === 0);

                    $fournisseursNoms = $row->demandes->map(fn($d) => $d->fournisseur?->nom_fournisseur)->filter()->unique()->values();
                    $matieresNoms = $row->demandes->map(fn($d) => $d->materiau?->nom)->filter()->unique()->values();
                    $qteEstimee = $row->demandes->sum('quantite_estimee');
                    $dateDepart = $row->date_depart ? \Carbon\Carbon::parse($row->date_depart) : null;
                    $dateRetour = $row->date_retour ? \Carbon\Carbon::parse($row->date_retour) : null;
                @endphp
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                    <td style="padding: 12px 14px; white-space: nowrap; font-weight: 700; color: #0284c7;">
                        {{ $row->numero ?? ('MIS-'.str_pad($row->id, 5, '0', STR_PAD_LEFT)) }}
                    </td>
                    <td style="padding: 12px 14px; font-size: 12px; color: #475569; white-space: nowrap;">
                        <div><strong style="color: #0f172a;">Dép:</strong> {{ $dateDepart ? $dateDepart->format('d/m/Y H:i') : '---' }}</div>
                        <div><strong style="color: #0f172a;">Ret:</strong> {{ $dateRetour ? $dateRetour->format('d/m/Y H:i') : '---' }}</div>
                    </td>
                    <td style="padding: 12px 14px;">
                        <strong style="color: #0f172a; display: block;">
                            {{ $row->chauffeur ? ($row->chauffeur->nom . ' ' . $row->chauffeur->prenom) : '---' }}
                        </strong>
                        <div style="font-size: 11.5px; color: #64748b;">
                            {{ $row->equipement ? ($row->equipement->immatriculation . ' (' . $row->equipement->nom . ')') : '---' }}
                        </div>
                    </td>
                    <td style="padding: 12px 14px; max-width: 220px;">
                        @if($fournisseursNoms->count() > 0)
                            <div style="font-weight: 600; color: #0f172a;">{{ $fournisseursNoms->take(2)->implode(', ') }}</div>
                            @if($fournisseursNoms->count() > 2)
                                <small style="color: #64748b; font-size: 11px;">+ {{ $fournisseursNoms->count() - 2 }} autre(s)</small>
                            @endif
                        @else
                            <span style="color: #94a3b8; font-style: italic;">---</span>
                        @endif
                    </td>
                    <td style="padding: 12px 14px;">
                        <span style="background: #f1f5f9; color: #1e293b; padding: 3px 8px; border-radius: 6px; font-weight: 600; font-size: 12px; display: inline-block;">
                            {{ $matieresNoms->count() > 0 ? $matieresNoms->implode(', ') : '---' }}
                        </span>
                        <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                            {{ $row->demandes->count() }} demande(s) liée(s)
                        </div>
                    </td>
                    <td style="padding: 12px 14px; text-align: right; font-weight: 600; color: #475569; white-space: nowrap;">
                        {{ number_format($qteEstimee, 2, ',', ' ') }} Kg
                    </td>
                    <td style="padding: 12px 14px; text-align: right; white-space: nowrap;">
                        @if($primaryReception && $poidsNetAccepte > 0)
                            <div style="font-weight: 700; color: #15803D;">
                                {{ number_format($poidsNetAccepte, 2, ',', ' ') }} Kg
                            </div>
                            <small style="color: #0284c7; font-weight: 600; font-size: 11px;">
                                {{ $primaryReception->numero ?? ('REC-'.$primaryReception->id) }}
                            </small>
                        @else
                            <span style="color: #94a3b8; font-style: italic; font-size: 12px;">---</span>
                        @endif
                    </td>
                    <td style="padding: 12px 14px; text-align: center; white-space: nowrap;">
                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 11.5px; font-weight: 700; background: #DCFCE7; color: #15803D; border: 1px solid #86EFAC;">
                            Terminée
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8; font-style: italic;">
                        <i class="fa-solid fa-truck-moving" style="font-size: 28px; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                        Aucune mission de collecte terminée ne correspond aux critères sélectionnés.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($data->total() > 0)
            <tfoot style="background: #f8fafc; font-weight: 700; border-top: 2px solid #cbd5e1;">
                <tr>
                    <td colspan="5" style="text-align: right; color: #475569; text-transform: uppercase; font-size: 12px; padding: 14px;">
                        Total Global Filtré ({{ $kpis['total_count'] }} missions, {{ $kpis['total_demandes'] }} demandes) :
                    </td>
                    <td style="color: #475569; font-size: 13.5px; text-align: right; padding: 14px; white-space: nowrap;">
                        {{ number_format($kpis['total_qte_estimee'], 2, ',', ' ') }} Kg
                    </td>
                    <td style="color: #15803D; font-size: 14px; text-align: right; padding: 14px; white-space: nowrap;">
                        {{ number_format($kpis['total_poids_net'], 2, ',', ' ') }} Kg
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>

<!-- 📄 Pagination propre -->
@if($data->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="font-size: 13px; color: #64748b;">
            Affichage de <strong>{{ $data->firstItem() ?? 0 }}</strong> à <strong>{{ $data->lastItem() ?? 0 }}</strong> sur <strong>{{ $data->total() }}</strong> missions terminées
        </div>
        <div>
            {{ $data->links() }}
        </div>
    </div>
@endif

@endsection
