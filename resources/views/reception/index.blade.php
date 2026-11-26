@extends('layouts.app')

@section('content')
<style>
    .btn-action {
        border: none;
        padding: 8px 10px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .btn-primary-custom { background-color: #0f172a; color: white; }
    .btn-primary-custom:hover { background-color: #1e293b; }
    
    .btn-warning-custom { background-color: #f59e0b; color: white; }
    .btn-warning-custom:hover { background-color: #d97706; }
    
    .btn-success-custom { background-color: #10b981; color: white; }
    .btn-success-custom:hover { background-color: #059669; }
    
    .btn-info-custom { background-color: #f1f5f9; color: #475569; }
    .btn-info-custom:hover { background-color: #e2e8f0; color: #0f172a; }

    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .stat-card {
        background: white;
        padding: 16px 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        flex: 1;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .modal-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
    }
    .modal-section-title {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
</style>

<!-- Header Section -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; color: #0f172a; font-weight: 700; font-size: 24px;">Gestion des Réceptions</h2>
        <p style="margin: 4px 0 0; color: #64748b; font-size: 14px;">Suivi et contrôle du pesage de matières premières</p>
    </div>
    
    <div style="display: flex; align-items: center; gap: 10px;">
        <a id="btnExportReceptionsPdf" href="{{ route('receptions.export.pdf') }}" target="_blank" class="btn-action" style="background-color: #C1121F; color: #ffffff; padding: 10px 18px; font-size: 14px; gap: 8px; text-decoration: none; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; box-shadow: 0 2px 4px rgba(193,18,31,0.25);">
            <i class="fa-solid fa-file-pdf"></i> Imprimer Liste PDF
        </a>

        @if(auth()->user()->canAccess($screen, 'create'))
            <button class="btn-action btn-primary-custom" style="padding: 10px 18px; font-size: 14px; gap: 6px;" onclick="openStage1Modal()">
                <i class="fa-solid fa-plus"></i> Nouvelle Réception
            </button>
        @endif
    </div>
</div>

<!-- Stats Widgets -->
<div style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
    <div class="stat-card">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-truck-moving"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">En attente Tare</div>
            <div style="font-size: 18px; font-weight: 700; color: #0f172a;">{{ $countEnAttenteTare }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">En attente Validation</div>
            <div style="font-size: 18px; font-weight: 700; color: #0f172a;">{{ $countEnAttenteValidation }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">Réceptions Validées</div>
            <div style="font-size: 18px; font-weight: 700; color: #0f172a;">{{ $countAcceptee }}</div>
        </div>
    </div>
</div>

@if(session('success'))
    <div style="background-color: #DCFCE7; color: #15803D; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; font-size: 14px; border: 1px solid #86EFAC; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#15803D; cursor:pointer; font-size:18px; line-height:1;">&times;</button>
    </div>
@endif

@if(session('warning'))
    <div style="background-color: #FEF3C7; color: #92400E; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; font-size: 14px; border: 1px solid #FCD34D; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i>
            <span>{{ session('warning') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#92400E; cursor:pointer; font-size:18px; line-height:1;">&times;</button>
    </div>
@endif

@if(session('error'))
    <div style="background-color: #FEE2E2; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; font-size: 14px; border: 1px solid #FCA5A5; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#991B1B; cursor:pointer; font-size:18px; line-height:1;">&times;</button>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div style="background-color: #FEE2E2; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; font-size: 14px; border: 1px solid #FCA5A5;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>Veuillez corriger les erreurs suivantes :</span>
        </div>
        <ul style="margin:0; padding-left:22px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Filtres Avancés Multi-Critères -->
<div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <div style="display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end;">
        
        <!-- Recherche Texte -->
        <div style="flex: 2; min-width: 220px;">
            <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.3px;">
                <i class="fa-solid fa-magnifying-glass" style="margin-right: 4px; color: #94a3b8;"></i> Recherche
            </label>
            <div style="position: relative;">
                <input type="text" id="searchMissionInput" value="{{ request('search') }}" placeholder="N° Réception, Mission, ou Matricule..." style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; background: #ffffff; transition: border-color 0.2s;">
            </div>
        </div>

        <!-- Statut -->
        <div style="flex: 1.2; min-width: 160px;">
            <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.3px;">
                <i class="fa-solid fa-tag" style="margin-right: 4px; color: #94a3b8;"></i> Statut
            </label>
            <select id="filterStatutSelect" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: white; outline: none; cursor: pointer; color: #0f172a;">
                <option value="">Tous les statuts</option>
                <option value="En attente Tare" {{ request('statut') == 'En attente Tare' ? 'selected' : '' }}>En attente Tare</option>
                <option value="En attente Validation" {{ request('statut') == 'En attente Validation' ? 'selected' : '' }}>En attente Validation</option>
                <option value="Acceptée" {{ request('statut') == 'Acceptée' ? 'selected' : '' }}>Acceptée</option>
                <option value="Refusée" {{ request('statut') == 'Refusée' ? 'selected' : '' }}>Refusée</option>
            </select>
        </div>

        <!-- Fournisseur -->
        <div style="flex: 1.5; min-width: 180px;">
            <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.3px;">
                <i class="fa-solid fa-building" style="margin-right: 4px; color: #94a3b8;"></i> Fournisseur
            </label>
            <select id="filterFournisseurSelect" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: white; outline: none; cursor: pointer; color: #0f172a;">
                <option value="">Tous les fournisseurs</option>
                @foreach($fournisseurs as $fr)
                    <option value="{{ $fr->id }}" {{ request('fournisseur_id') == $fr->id ? 'selected' : '' }}>
                        {{ $fr->nom_fournisseur }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Matière -->
        <div style="flex: 1.3; min-width: 160px;">
            <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.3px;">
                <i class="fa-solid fa-boxes-stacked" style="margin-right: 4px; color: #94a3b8;"></i> Matière
            </label>
            <select id="filterMateriauSelect" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: white; outline: none; cursor: pointer; color: #0f172a;">
                <option value="">Toutes les matières</option>
                @foreach($materiaux as $mat)
                    <option value="{{ $mat->id }}" {{ request('materiau_id') == $mat->id ? 'selected' : '' }}>
                        {{ $mat->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Période : Date début -->
        <div style="flex: 1; min-width: 135px;">
            <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.3px;">
                <i class="fa-regular fa-calendar-days" style="margin-right: 4px; color: #94a3b8;"></i> Date début
            </label>
            <input type="date" id="filterDateDebutInput" value="{{ request('date_debut') }}" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; color: #0f172a; background: white;">
        </div>

        <!-- Période : Date fin -->
        <div style="flex: 1; min-width: 135px;">
            <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.3px;">
                <i class="fa-regular fa-calendar-check" style="margin-right: 4px; color: #94a3b8;"></i> Date fin
            </label>
            <input type="date" id="filterDateFinInput" value="{{ request('date_fin') }}" style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; color: #0f172a; background: white;">
        </div>

        <!-- Bouton Reset -->
        <div style="flex: 0 0 auto;">
            <button type="button" id="btnResetFilters" title="Réinitialiser tous les filtres" style="height: 37px; width: 38px; border: 1px solid #cbd5e1; background: #f8fafc; color: #64748b; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; transition: all 0.2s ease;">
                <i class="fa-solid fa-rotate-right"></i>
            </button>
        </div>

    </div>
</div>

<!-- Main Table -->
<div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.02); overflow-x: auto;">
    <table id="receptionsTable" style="width: 100%; min-width: 980px; border-collapse: collapse; text-align: left; font-size: 13px;">
        <thead style="background-color: #111827; border-bottom: 1px solid #1e293b;">
            <tr>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700; white-space: nowrap;">N° Réception</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700; white-space: nowrap;">Date</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700;">Type / Mission</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700;">Poids Fournisseur</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700;">Poids Brut (Entrée)</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700;">Poids Tare (Sortie)</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700;">Poids Net</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700; text-align: center;">Statut</th>
                <th style="padding: 12px 14px; color: #ffffff; font-weight: 700; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody id="receptionsTbody">
            @include('reception._table')
        </tbody>
    </table>
</div>

<div id="paginationContainer" style="margin-top: 15px; display: flex; justify-content: flex-end;">
    {{ $receptions->links() }}
</div>

<!-- Modal -->
<div id="receptionModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.5); backdrop-filter: blur(3px); z-index:999; align-items:center; justify-content:center; padding: 20px;">
    <div style="background:white; width:100%; max-width:800px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden; display: flex; flex-direction: column; max-height: 90vh;">
        
        <div style="padding: 18px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
            <h3 id="modalTitle" style="margin:0; color: #0f172a; font-size: 17px; font-weight: 700;">Titre Modal</h3>
            <button onclick="closeModal()" style="border:none; background:transparent; color:#94a3b8; font-size:18px; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div style="padding: 20px 24px; overflow-y: auto;">
            <form id="receptionForm" method="POST" style="display:flex; flex-direction:column; gap:12px;" novalidate>
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <input type="hidden" name="date_reception" id="r_date_hidden">

                <!-- Logistics Section -->
                <div class="modal-section">
                    <div class="modal-section-title"><i class="fa-solid fa-truck"></i> Origine et Logistique</div>
                    <div style="display: flex; gap: 12px; margin-bottom: 10px;">
                        <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 600;">Type Réception *</label>
                            <select name="type_reception" id="r_type" required onchange="toggleTypeFields()" style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; background:white; font-size:13px;">
                                <option value="Réception Directe">Réception Directe </option>
                                <option value="Collecte Interne">Collecte Interne </option>
                            </select>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; margin-bottom: 10px;">
                        <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;" id="missionGroup">
                            <label style="font-size: 12px; font-weight: 600;">Mission de Collecte *</label>
                            <select name="mission_collecte_id" id="r_mission" style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; background:white; font-size:13px;">
                                <option value="">Sélectionnez la mission...</option>
                                @foreach($availableMissions as $ms) 
                                    <option value="{{ $ms->id }}">{{ $ms->numero }}</option> 
                                @endforeach
                            </select>
                        </div>
                        
                        <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;" id="singleFournisseurGroup">
                            <label style="font-size: 12px; font-weight: 600;">Fournisseur *</label>
                            <select name="fournisseur_id" id="r_fournisseur" style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; background:white; font-size:13px;">
                                <option value="">Sélectionnez le fournisseur...</option>
                                @foreach($fournisseurs as $fr) 
                                    <option value="{{ $fr->id }}">{{ $fr->nom_fournisseur }}</option> 
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display: none; flex-direction: column; gap: 4px; margin-bottom: 10px;" id="multiFournisseursGroup">
                        <label style="font-size: 12px; font-weight: 700; color: #64748b;">Tous les Fournisseurs Associés</label>
                        <input type="text" id="r_multi_fournisseurs" readonly style="padding:8px 12px; border:1px solid #e2e8f0; border-radius:8px; background:#f1f5f9; color:#b91c1c; font-weight:700; font-size:13px;">
                    </div>

                    <div style="display: flex; gap: 12px;" id="logisticInfoGroup">
                        <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 600; color:#64748b;">Chauffeur</label>
                            <input type="text" id="r_chauffeur_nom" readonly style="padding:8px 12px; border:1px solid #e2e8f0; border-radius:8px; background:#f1f5f9; font-size:13px;">
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 600; color:#64748b;">Camion / Matricule</label>
                            <input type="text" id="r_camion_mat" readonly style="padding:8px 12px; border:1px solid #e2e8f0; border-radius:8px; background:#f1f5f9; font-size:13px;">
                        </div>
                    </div>

                    <div id="missionAllocatedGroup" style="display: none; margin-top: 10px; padding: 9px 12px; border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                        <div style="font-size: 12px; font-weight: 700; color: #1e40af;">
                            <i class="fa-solid fa-box-open" style="margin-right: 5px;"></i>
                            Quantité allouée / attendue (Mission)
                        </div>
                        <div id="r_quantite_allouee_display" style="font-size: 13px; font-weight: 800; color: #0369a1;">---</div>
                    </div>
                </div>

                <!-- Article & Stockage Section -->
                <div class="modal-section">
                    <div class="modal-section-title"><i class="fa-solid fa-boxes-stacked"></i> Article & Prix</div>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <div style="flex: 2; min-width: 180px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #0f172a;">Matière *</label>
                            <select name="materiau_id" id="r_materiau_id" required style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; background:white; font-size:13px;">
                                <option value="">Sélectionnez la matière...</option>
                                @foreach($materiaux as $m)
                                    <option value="{{ $m->id }}">{{ $m->nom }} ({{ $m->unite }})</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="materiau_id" id="r_materiau_id_hidden" value="" disabled>
                            <small id="materiauLockedHint" style="display:none; color:#0369a1; font-weight:600; font-size:11px;">
                                <i class="fa-solid fa-lock"></i> Matière définie automatiquement par la demande de la mission
                            </small>
                        </div>

                        <div style="flex: 1; min-width: 120px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #0f172a;">Prix Unitaire (DZD)</label>
                            <input type="number" step="0.01" name="prix_unitaire" id="r_prix_unitaire" placeholder="Ex: 150.00" style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                        </div>

                        <div style="flex: 1.5; min-width: 160px; display: none; flex-direction: column; gap: 4px;" id="displayZoneGroup">
                            <label style="font-size: 12px; font-weight: 700; color: #0369a1;">Zone de Stockage</label>
                            <input type="text" id="r_zone_display" readonly style="padding:8px 12px; border:1px solid #93c5fd; border-radius:8px; background:#f0f9ff; color:#0369a1; font-weight:700; font-size:13px;">
                        </div>

                        <div style="flex: 1.5; min-width: 160px; display: none; flex-direction: column; gap: 4px;" id="displayDateValGroup">
                            <label id="lbl_date_val_display" style="font-size: 12px; font-weight: 700; color: #0369a1;">Date de Validation</label>
                            <input type="text" id="r_date_val_display" readonly style="padding:8px 12px; border:1px solid #93c5fd; border-radius:8px; background:#f0f9ff; color:#0369a1; font-weight:700; font-size:13px;">
                        </div>
                    </div>
                </div>

                <!-- ALERT BOX -->
                <div id="weightComparisonAlert" style="display:none; padding: 12px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <i id="weightAlertIcon" class="fa-solid" style="font-size: 16px;"></i>
                    <span id="weightAlertText"></span>
                </div>

                <!-- MISSION ALLOCATION COMPARISON ALERT -->
                <div id="missionAllocationComparisonAlert" style="display:none; padding: 11px 16px; border-radius: 10px; font-weight: 600; font-size: 12.5px; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <i id="missionAllocAlertIcon" class="fa-solid" style="font-size: 15px;"></i>
                    <span id="missionAllocAlertText"></span>
                </div>

                <!-- Weights Section -->
                <div class="modal-section" style="background: #ffffff; border-color: #cbd5e1;">
                    <div class="modal-section-title"><i class="fa-solid fa-scale-balanced"></i> Mesures du Pesage (Kg)</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 130px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 11px; font-weight: 600; color: #475569;">Poids Fournisseur</label>
                            <input type="number" step="0.01" name="poids_fournisseur" id="r_poids_fournisseur" placeholder="5000" oninput="calculateAndCompareWeights()" style="padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                        </div>

                        <div style="flex: 1; min-width: 130px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 11px; font-weight: 700; color: #0f172a;">Poids Entrée (Brut) *</label>
                            <input type="number" step="0.01" name="poids_entree" id="r_poids_entree" required oninput="calculateAndCompareWeights()" style="padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                        </div>
                        
                        <div style="flex: 1; min-width: 130px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 11px; font-weight: 700; color: #0f172a;">Poids Sortie (Tare)</label>
                            <input type="number" step="0.01" name="poids_sortie" id="r_poids_sortie" oninput="calculateAndCompareWeights()" style="padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                        </div>

                        <div style="flex: 1; min-width: 130px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 11px; font-weight: 700; color: #0f172a;">Poids Net Calculé</label>
                            <input type="text" id="r_poids_net_display" readonly placeholder="---" style="padding:8px 10px; border:1px solid #94a3b8; border-radius:8px; background: #f1f5f9; font-weight: 800; color: #0f172a; font-size:13px;">
                        </div>
                    </div>
                </div>

                <!-- 4. Observation -->
                <div style="display: flex; flex-direction: column; gap: 4px;" id="observationContainer">
                    <label style="font-size: 12px; font-weight: 600;" id="lbl_observation">Observation</label>
                    <textarea name="observation" id="r_observation" rows="2" placeholder="Remarques complémentaires..." style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px; resize:none; transition: all 0.2s ease;"></textarea>
                </div>

                <!-- 5. ÉTAPE DE VALIDATION OFFICIELLE (Placée en bas comme étape finale irréversible) -->
                <div id="validationSection" class="modal-section" style="display:none; background: #f0f7ff; border: 2px solid #3b82f6; border-radius: 12px; padding: 18px; margin-top: 6px; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.08); transition: all 0.3s ease;">
                    <div id="validationHeader" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #bfdbfe;">
                        <div class="modal-section-title" id="validationTitle" style="color: #1e40af; font-size: 13px; font-weight: 800; display: flex; align-items: center; gap: 8px; margin: 0;">
                            <i class="fa-solid fa-clipboard-check" style="font-size: 16px;"></i> ÉTAPE DE VALIDATION OFFICIELLE
                        </div>
                        <span id="validationBadge" style="background: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="fa-solid fa-lock"></i> Décision Irréversible
                        </span>
                    </div>

                    <!-- Message d'alerte contextuel si aucune décision n'est sélectionnée -->
                    <div id="decisionAlertMessage" style="display: none; background-color: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 10px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; margin-bottom: 12px; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 15px;"></i>
                        <span id="decisionAlertText">Veuillez sélectionner une décision finale (Acceptée ou Refusée) avant de clôturer la réception.</span>
                    </div>

                    <div style="display: flex; gap: 12px; margin-bottom: 10px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #1e40af;" id="lbl_decision">Décision *</label>
                            <select name="statut" id="r_statut_validation" onchange="toggleNumeroRequirement()" style="padding:9px 12px; border:2px solid #93c5fd; border-radius:8px; background:white; font-weight:700; font-size:13px; outline:none; transition: all 0.2s ease;">
                                <option value="" selected disabled>-- Choisir la décision finale --</option>
                                <option value="Acceptée">Acceptée (Approuvée)</option>
                                <option value="Refusée">Refusée (Rejetée)</option>
                            </select>
                        </div>
                        
                        <div style="flex: 1; min-width: 180px; display: none; flex-direction: column; gap: 4px;" id="numeroGroup">
                            <label style="font-size: 12px; font-weight: 700; color: #1e40af;">N° Réception Officiel *</label>
                            <input type="text" 
                                   name="numero" 
                                   id="r_numero" 
                                   style="padding:8px 12px; border:1px solid #93c5fd; border-radius:8px; font-size:13px; background:#f1f5f9; color:#64748b;"
                                   placeholder="Généré automatiquement par le système"
                                   readonly>
                        </div>

                        <div style="flex: 1; min-width: 180px; display: none; flex-direction: column; gap: 4px;" id="dateValidationGroup">
                            <label id="lbl_date_validation_modal" style="font-size: 12px; font-weight: 700; color: #1e40af;">Date de Validation</label>
                            <input type="datetime-local" 
                                   name="date_validation" 
                                   id="r_date_validation" 
                                   readonly 
                                   style="padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px; background:#f1f5f9; color:#475569; pointer-events: none;">
                        </div>
                    </div>

                    <div style="display: none; flex-direction: column; gap: 4px;" id="zoneGroup">
                        <label style="font-size: 12px; font-weight: 700; color: #1e40af;" id="lbl_zone">Zone de Stockage *</label>
                        <select name="zone_stockage_id" id="r_zone" style="padding:9px 12px; border:1px solid #93c5fd; border-radius:8px; background:white; font-size:13px;">
                            <option value="">Sélectionnez la zone de stockage...</option>
                            @foreach($zones as $zn) 
                                <option value="{{ $zn->id }}">{{ $zn->nom }}</option> 
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display:flex; justify-content: flex-end; align-items: center; gap:10px; margin-top:10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                    <a href="#" id="btnPrintPdf" target="_blank" class="btn-action" style="display:none; text-decoration: none; align-items: center; gap: 6px; padding: 8px 16px; background-color: #C1121F; color: #ffffff; border-radius: 8px; font-weight: 700; font-size: 13px; box-shadow: 0 2px 4px rgba(193,18,31,0.25);">
                        <i class="fa-solid fa-print"></i> Imprimer Bon de Réception
                    </a>
                    <button type="button" onclick="closeModal()" class="btn-action btn-info-custom" style="padding: 8px 14px;">Fermer</button>
                    <button type="submit" id="btnSubmit" class="btn-action btn-primary-custom" style="padding: 8px 14px;">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const materiauxOptions = @json($materiaux);
    const missionsData = @json($missions);
    const availableMissionsData = @json($availableMissions);
    
    let searchTimeout = null;
    let searchController = null;
    let lastFilterSignature = null;

    function getFilterParams() {
        const searchInput = document.getElementById('searchMissionInput');
        const statutSelect = document.getElementById('filterStatutSelect');
        const fournisseurSelect = document.getElementById('filterFournisseurSelect');
        const materiauSelect = document.getElementById('filterMateriauSelect');
        const dateDebutInput = document.getElementById('filterDateDebutInput');
        const dateFinInput = document.getElementById('filterDateFinInput');

        const search = searchInput ? searchInput.value.trim() : '';
        const statut = statutSelect ? statutSelect.value : '';
        const fournisseur_id = fournisseurSelect ? fournisseurSelect.value : '';
        const materiau_id = materiauSelect ? materiauSelect.value : '';
        const date_debut = dateDebutInput ? dateDebutInput.value : '';
        const date_fin = dateFinInput ? dateFinInput.value : '';

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (statut) params.append('statut', statut);
        if (fournisseur_id) params.append('fournisseur_id', fournisseur_id);
        if (materiau_id) params.append('materiau_id', materiau_id);
        if (date_debut) params.append('date_debut', date_debut);
        if (date_fin) params.append('date_fin', date_fin);

        return params;
    }

    function updatePdfExportUrl() {
        const btnExport = document.getElementById('btnExportReceptionsPdf');
        if (!btnExport) return;
        const baseUrl = "{{ route('receptions.export.pdf') }}";
        const params = getFilterParams();
        const queryString = params.toString();
        btnExport.href = queryString ? `${baseUrl}?${queryString}` : baseUrl;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchMissionInput');
        const statutSelect = document.getElementById('filterStatutSelect');
        const fournisseurSelect = document.getElementById('filterFournisseurSelect');
        const materiauSelect = document.getElementById('filterMateriauSelect');
        const dateDebutInput = document.getElementById('filterDateDebutInput');
        const dateFinInput = document.getElementById('filterDateFinInput');
        const btnResetFilters = document.getElementById('btnResetFilters');
        const receptionForm = document.getElementById('receptionForm');

        updatePdfExportUrl();

        if (receptionForm) {
            receptionForm.addEventListener('submit', function (e) {
                const validationSection = document.getElementById('validationSection');
                const isValidationStage = validationSection && validationSection.style.display !== 'none';

                if (isValidationStage) {
                    const decisionSelect = document.getElementById('r_statut_validation');
                    const decision = decisionSelect ? decisionSelect.value : '';

                    // 1. Décision obligatoire explicite
                    if (!decision || (decision !== 'Acceptée' && decision !== 'Refusée')) {
                        e.preventDefault();
                        showDecisionAlert("Veuillez sélectionner une décision finale (Acceptée ou Refusée) avant de clôturer la réception.");
                        if (decisionSelect) decisionSelect.focus();
                        return false;
                    }

                    // 2. Vérification et confirmation pour Acceptée
                    if (decision === 'Acceptée') {
                        const zoneSelect = document.getElementById('r_zone');
                        if (!zoneSelect || !zoneSelect.value) {
                            e.preventDefault();
                            showDecisionAlert("Veuillez sélectionner une zone de stockage pour stocker la matière acceptée.");
                            if (zoneSelect) zoneSelect.focus();
                            return false;
                        }

                        const confirmed = confirm("Confirmez-vous l'ACCEPTATION définitive de cette réception et la mise à jour du stock MP ? Cette action est irréversible.");
                        if (!confirmed) {
                            e.preventDefault();
                            return false;
                        }
                    } else if (decision === 'Refusée') {
                        // 3. Vérification motif et confirmation pour Refusée
                        const obsInput = document.getElementById('r_observation');
                        if (obsInput && !obsInput.value.trim()) {
                            e.preventDefault();
                            showDecisionAlert("Veuillez obligatoirement renseigner le motif du refus dans le champ Observation.");
                            obsInput.focus();
                            return false;
                        }

                        const confirmed = confirm("⚠️ ATTENTION : Vous êtes sur le point de REFUSER définitivement cette réception. Aucun stock ne sera ajouté et cette action est irréversible. Voulez-vous continuer ?");
                        if (!confirmed) {
                            e.preventDefault();
                            return false;
                        }
                    }
                }

                enableAllInputs();
            });
        }
    
        function fetchFilteredData(pageUrl = null) {
            const params = getFilterParams();
            const currentSignature = params.toString();

            if (!pageUrl && currentSignature === lastFilterSignature) {
                return;
            }
            lastFilterSignature = currentSignature;

            updatePdfExportUrl();
    
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();
    
            let url = pageUrl || "{{ route('reception.index') }}";
            const fetchUrl = url.includes('?') 
                ? `${url}&${currentSignature}` 
                : (currentSignature ? `${url}?${currentSignature}` : url);
    
            window.history.pushState({}, '', fetchUrl);
    
            fetch(fetchUrl, {
                signal: searchController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.status === 401 || response.status === 419 || response.redirected) {
                    window.location.reload();
                    return null;
                }
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (!data) return;
                if (data.html !== undefined) {
                    document.getElementById('receptionsTbody').innerHTML = data.html;
                }
                if (data.pagination !== undefined && document.getElementById('paginationContainer')) {
                    document.getElementById('paginationContainer').innerHTML = data.pagination;
                }
            })
            .catch(error => {
                if (error.name === 'AbortError') return;
                console.error('Fetch Error:', error);
            });
        }
    
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => fetchFilteredData(), 350);
            });
        }
    
        if (statutSelect) {
            statutSelect.addEventListener('change', () => {
                lastFilterSignature = null;
                fetchFilteredData();
            });
        }

        if (fournisseurSelect) {
            fournisseurSelect.addEventListener('change', () => {
                lastFilterSignature = null;
                fetchFilteredData();
            });
        }

        if (materiauSelect) {
            materiauSelect.addEventListener('change', () => {
                lastFilterSignature = null;
                fetchFilteredData();
            });
        }
    
        const receptionDateController = (window.MetalCycleDates && dateDebutInput && dateFinInput)
            ? window.MetalCycleDates.initDateRangeValidation({
                startInput: dateDebutInput,
                endInput: dateFinInput,
                errorMessage: "La date de fin ne peut pas être antérieure à la date de début.",
                onValidBlur: function () {
                    lastFilterSignature = null;
                    fetchFilteredData();
                }
            })
            : null;

        if (btnResetFilters) {
            btnResetFilters.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                if (statutSelect) statutSelect.value = '';
                if (fournisseurSelect) fournisseurSelect.value = '';
                if (materiauSelect) materiauSelect.value = '';
                if (dateDebutInput) dateDebutInput.value = '';
                if (dateFinInput) {
                    dateFinInput.value = '';
                    dateFinInput.removeAttribute('min');
                }
                if (receptionDateController) {
                    receptionDateController.clear();
                }

                lastFilterSignature = null;
                fetchFilteredData();
            });
        }
    
        const pagContainer = document.getElementById('paginationContainer');
        if (pagContainer) {
            pagContainer.addEventListener('click', function (e) {
                let link = e.target.closest('a');
                if (link) {
                    e.preventDefault();
                    fetchFilteredData(link.href);
                }
            });
        }
    });
    
    let currentMissionAllocatedQty = null;

    function formatReceptionKg(val) {
        return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val) + ' Kg';
    }

    function updateMissionAllocationComparison(pNet) {
        const allocBox = document.getElementById('missionAllocationComparisonAlert');
        const allocIcon = document.getElementById('missionAllocAlertIcon');
        const allocText = document.getElementById('missionAllocAlertText');
        if (!allocBox || !allocIcon || !allocText) return;

        if (currentMissionAllocatedQty === null || currentMissionAllocatedQty <= 0) {
            allocBox.style.display = 'none';
            return;
        }

        if (pNet !== null && pNet > 0) {
            const diff = Math.round((pNet - currentMissionAllocatedQty) * 100) / 100;
            const pct = ((Math.abs(diff) / currentMissionAllocatedQty) * 100).toFixed(2);
            allocBox.style.display = 'flex';

            if (diff === 0) {
                allocBox.style.background = '#DCFCE7';
                allocBox.style.color = '#15803D';
                allocBox.style.border = '1px solid #86EFAC';
                allocIcon.className = 'fa-solid fa-circle-check';
                allocText.innerHTML = `<strong>Conforme à la mission :</strong> Poids Net (${formatReceptionKg(pNet)}) = Quantité allouée (${formatReceptionKg(currentMissionAllocatedQty)}).`;
            } else if (diff < 0) {
                allocBox.style.background = '#FEF3C7';
                allocBox.style.color = '#92400E';
                allocBox.style.border = '1px solid #FCD34D';
                allocIcon.className = 'fa-solid fa-scale-unbalanced';
                allocText.innerHTML = `<strong>Écart vs Mission (Manque) :</strong> Attendu ${formatReceptionKg(currentMissionAllocatedQty)} | Pesé Net ${formatReceptionKg(pNet)} | Écart : <strong>-${formatReceptionKg(Math.abs(diff))}</strong> (-${pct}%).`;
            } else {
                allocBox.style.background = '#E0F2FE';
                allocBox.style.color = '#0369A1';
                allocBox.style.border = '1px solid #BAE6FD';
                allocIcon.className = 'fa-solid fa-circle-info';
                allocText.innerHTML = `<strong>Écart vs Mission (Surplus) :</strong> Attendu ${formatReceptionKg(currentMissionAllocatedQty)} | Pesé Net ${formatReceptionKg(pNet)} | Écart : <strong>+${formatReceptionKg(diff)}</strong> (+${pct}%).`;
            }
        } else {
            allocBox.style.display = 'flex';
            allocBox.style.background = '#EFF6FF';
            allocBox.style.color = '#1E40AF';
            allocBox.style.border = '1px solid #BFDBFE';
            allocIcon.className = 'fa-solid fa-truck-ramp-box';
            allocText.innerHTML = `<strong>Charge attendue de la mission :</strong> ${formatReceptionKg(currentMissionAllocatedQty)} — L'écart avec le poids net réel sera calculé après la saisie de la tare.`;
        }
    }

    function calculateAndCompareWeights() {
    const pFournisseur = parseFloat(document.getElementById('r_poids_fournisseur').value) || 0;
    const pEntree = parseFloat(document.getElementById('r_poids_entree').value) || 0;
    const pSortie = parseFloat(document.getElementById('r_poids_sortie').value) || 0;
    
    const alertBox = document.getElementById('weightComparisonAlert');
    const alertIcon = document.getElementById('weightAlertIcon');
    const alertText = document.getElementById('weightAlertText');
    const netDisplay = document.getElementById('r_poids_net_display');
    
    // 🔘 زر الحفظ / الاستلام
    const btnSubmit = document.getElementById('btnSubmit');

    if (pEntree > 0 && pSortie > 0) {

        // ❌ حالة الخطأ: وزن الخروج أكبر من أو يساوي وزن الدخول
        if (pSortie >= pEntree) {
            netDisplay.value = '---';
            alertBox.style.display = 'flex';
            alertBox.style.background = '#FEE2E2';
            alertBox.style.color = '#991B1B';
            alertBox.style.border = '1px solid #FCA5A5';
            alertIcon.className = 'fa-solid fa-triangle-exclamation';
            alertText.innerHTML = `<strong>Erreur de Saisie :</strong> Le poids de sortie (${pSortie} Kg) ne peut pas être supérieur ou égal au poids d'entrée (${pEntree} Kg).`;
            updateMissionAllocationComparison(null);
            
            // 🛑 تجميد الزر لمنع الحفظ الخاطئ
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.5';
                btnSubmit.style.cursor = 'not-allowed';
            }
            return;
        }

        // ✅ الأوزان منطقية الصحيحة: فك تجميد الزر
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '1';
            btnSubmit.style.cursor = 'pointer';
        }

        const pNet = pEntree - pSortie;
        netDisplay.value = pNet.toFixed(2) + " Kg";
        updateMissionAllocationComparison(pNet);

        if (pFournisseur > 0) {
            const diff = pNet - pFournisseur;
            const percentage = ((Math.abs(diff) / pFournisseur) * 100).toFixed(2);

            alertBox.style.display = 'flex';

            if (diff === 0) {
                alertBox.style.background = '#DCFCE7';
                alertBox.style.color = '#15803D';
                alertBox.style.border = '1px solid #86EFAC';
                alertIcon.className = 'fa-solid fa-circle-check';
                alertText.innerHTML = `<strong>Poids Conforme :</strong> Le poids net (${pNet.toFixed(2)} Kg) est parfaitement identique au poids fournisseur.`;
            } else if (diff < 0) {
                alertBox.style.background = '#FEE2E2';
                alertBox.style.color = '#991B1B';
                alertBox.style.border = '1px solid #FCA5A5';
                alertIcon.className = 'fa-solid fa-triangle-exclamation';
                alertText.innerHTML = `<strong>Écart Détecté (Manque) :</strong> Le poids net (${pNet.toFixed(2)} Kg) est <strong>inférieur</strong> au poids fournisseur (${pFournisseur} Kg) de <strong>${Math.abs(diff).toFixed(2)} Kg</strong> (${percentage}% d'écart).`;
            } else {
                alertBox.style.background = '#FEF3C7';
                alertBox.style.color = '#92400E';
                alertBox.style.border = '1px solid #FCD34D';
                alertIcon.className = 'fa-solid fa-circle-info';
                alertText.innerHTML = `<strong>Écart Détecté (Surplus) :</strong> Le poids net (${pNet.toFixed(2)} Kg) est <strong>supérieur</strong> au poids fournisseur (${pFournisseur} Kg) de <strong>+${diff.toFixed(2)} Kg</strong> (+${percentage}% d'écart).`;
            }
        } else {
            alertBox.style.display = 'none';
        }
    } else {
        netDisplay.value = '---';
        alertBox.style.display = 'none';
        updateMissionAllocationComparison(null);

        // 🟢 إعادة الزر للوضع الطبيعي إذا كانت الحقول لم تكتمل بعد
        if (btnSubmit) {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '1';
            btnSubmit.style.cursor = 'pointer';
        }
    }

    // 🔒 إذا كنا في مرحلة المصادقة (Stage 3)، يتم تطبيق القيود وحالة الزر بناءً على القرار المختار
    const validationSec = document.getElementById('validationSection');
    if (validationSec && validationSec.style.display !== 'none') {
        toggleNumeroRequirement();
    }
}
    
    function clearMissionMetadata() {
        currentMissionAllocatedQty = null;
        const allocGroup = document.getElementById('missionAllocatedGroup');
        const allocDisplay = document.getElementById('r_quantite_allouee_display');
        const matSelect = document.getElementById('r_materiau_id');
        const matHidden = document.getElementById('r_materiau_id_hidden');
        const matHint = document.getElementById('materiauLockedHint');

        if (allocGroup) allocGroup.style.display = 'none';
        if (allocDisplay) allocDisplay.textContent = '---';
        if (matHidden) {
            matHidden.value = '';
            matHidden.disabled = true;
        }
        if (matSelect) {
            matSelect.disabled = false;
            matSelect.style.backgroundColor = '#ffffff';
        }
        if (matHint) matHint.style.display = 'none';
        updateMissionAllocationComparison(null);
    }

    function applyMissionMetadata(selectedMission) {
        const multiInput = document.getElementById('r_multi_fournisseurs');
        const chauffeurInput = document.getElementById('r_chauffeur_nom');
        const camionInput = document.getElementById('r_camion_mat');
        const allocGroup = document.getElementById('missionAllocatedGroup');
        const allocDisplay = document.getElementById('r_quantite_allouee_display');
        const matSelect = document.getElementById('r_materiau_id');
        const matHidden = document.getElementById('r_materiau_id_hidden');
        const matHint = document.getElementById('materiauLockedHint');

        if (!selectedMission) {
            if (multiInput) multiInput.value = '';
            if (chauffeurInput) chauffeurInput.value = '';
            if (camionInput) camionInput.value = '';
            clearMissionMetadata();
            return;
        }

        if (multiInput) multiInput.value = selectedMission.fournisseurs_text ? selectedMission.fournisseurs_text : 'Aucun fournisseur trouvé';
        if (chauffeurInput) chauffeurInput.value = selectedMission.chauffeur ? (selectedMission.chauffeur.nom + ' ' + selectedMission.chauffeur.prenom) : '---';
        if (camionInput) camionInput.value = selectedMission.equipement ? selectedMission.equipement.matricule : '---';

        if (selectedMission.materiau_id && matSelect) {
            matSelect.value = selectedMission.materiau_id;
            matSelect.disabled = true;
            matSelect.style.backgroundColor = '#f1f5f9';
            if (matHidden) {
                matHidden.value = selectedMission.materiau_id;
                matHidden.disabled = false;
            }
            if (matHint) matHint.style.display = 'block';
        } else {
            if (matSelect) {
                matSelect.disabled = false;
                matSelect.style.backgroundColor = '#ffffff';
            }
            if (matHidden) {
                matHidden.value = '';
                matHidden.disabled = true;
            }
            if (matHint) matHint.style.display = 'none';
        }

        const qtyVal = selectedMission.quantite_allouee !== null && selectedMission.quantite_allouee !== undefined
            ? parseFloat(selectedMission.quantite_allouee)
            : null;
        currentMissionAllocatedQty = (qtyVal !== null && !isNaN(qtyVal) && qtyVal > 0) ? qtyVal : null;

        if (currentMissionAllocatedQty !== null && allocGroup && allocDisplay) {
            allocGroup.style.display = 'flex';
            const demRef = selectedMission.demande_numero ? `${selectedMission.demande_numero} — ` : '';
            const matRef = selectedMission.materiau_nom ? `${selectedMission.materiau_nom} | ` : '';
            allocDisplay.textContent = `${demRef}${matRef}${formatReceptionKg(currentMissionAllocatedQty)}`;
        } else if (allocGroup) {
            allocGroup.style.display = 'none';
        }

        calculateAndCompareWeights();
    }

    function toggleTypeFields() {
        const type = document.getElementById('r_type').value;
        const missionGroup = document.getElementById('missionGroup');
        const singleFournisseurGroup = document.getElementById('singleFournisseurGroup');
        const multiFournisseursGroup = document.getElementById('multiFournisseursGroup');
        const logisticInfoGroup = document.getElementById('logisticInfoGroup');
    
        if(type === 'Collecte Interne') {
            missionGroup.style.display = 'flex';
            multiFournisseursGroup.style.display = 'flex';
            singleFournisseurGroup.style.display = 'none';
            logisticInfoGroup.style.display = 'flex';
            document.getElementById('r_mission').required = true;
            document.getElementById('r_fournisseur').required = false;

            const currentMissionId = document.getElementById('r_mission').value;
            if (currentMissionId) {
                const selectedMission = missionsData.find(m => m.id == currentMissionId);
                applyMissionMetadata(selectedMission);
            } else {
                clearMissionMetadata();
            }
        } else {
            missionGroup.style.display = 'none';
            multiFournisseursGroup.style.display = 'none';
            singleFournisseurGroup.style.display = 'flex';
            logisticInfoGroup.style.display = 'none';
            document.getElementById('r_mission').required = false;
            document.getElementById('r_fournisseur').required = true;
            document.getElementById('r_mission').value = '';
            document.getElementById('r_multi_fournisseurs').value = '';
            document.getElementById('r_chauffeur_nom').value = '';
            document.getElementById('r_camion_mat').value = '';
            clearMissionMetadata();
        }
    }
    
    document.getElementById('r_mission').addEventListener('change', function() {
        const missionId = this.value;
        const selectedMission = missionId ? missionsData.find(m => m.id == missionId) : null;
        applyMissionMetadata(selectedMission);
    });
    
    function toggleNumeroRequirement() {
        const decisionSelect = document.getElementById('r_statut_validation');
        const decision = decisionSelect ? decisionSelect.value : '';
        const numeroInput = document.getElementById('r_numero');
        const numeroGroup = document.getElementById('numeroGroup');
        const zoneGroup = document.getElementById('zoneGroup');
        const zoneSelect = document.getElementById('r_zone');
        const dateValGroup = document.getElementById('dateValidationGroup');
        const dateValInput = document.getElementById('r_date_validation');
        const dateValLabel = document.getElementById('lbl_date_validation_modal');
        const btnSubmit = document.getElementById('btnSubmit');
        const validationSection = document.getElementById('validationSection');
        const validationHeader = document.getElementById('validationHeader');
        const validationTitle = document.getElementById('validationTitle');
        const validationBadge = document.getElementById('validationBadge');
        const alertMessage = document.getElementById('decisionAlertMessage');
        const obsLabel = document.getElementById('lbl_observation');
        const obsInput = document.getElementById('r_observation');

        if (alertMessage) alertMessage.style.display = 'none';

        if (decision === 'Acceptée') {
            if (dateValLabel) dateValLabel.innerText = 'Date de Validation';
            if (numeroGroup) numeroGroup.style.display = 'flex';
            if (zoneGroup) zoneGroup.style.display = 'flex';
            if (dateValGroup) dateValGroup.style.display = 'flex';

            if (numeroInput) {
                numeroInput.required = false;
                numeroInput.readOnly = true;
                if (!numeroInput.value) {
                    numeroInput.placeholder = 'Généré automatiquement par le système';
                }
                numeroInput.style.backgroundColor = '#f1f5f9';
                numeroInput.style.color = '#64748b';
            }

            if (zoneSelect) {
                zoneSelect.required = true;
                zoneSelect.disabled = false;
            }
            if (dateValInput) dateValInput.required = true;

            // Card styling: Emerald Green
            if (validationSection) {
                validationSection.style.border = '2px solid #10B981';
                validationSection.style.backgroundColor = '#f0fdf4';
            }
            if (validationHeader) validationHeader.style.borderColor = '#bbf7d0';
            if (validationTitle) validationTitle.style.color = '#15803d';
            if (validationBadge) {
                validationBadge.style.backgroundColor = '#dcfce7';
                validationBadge.style.color = '#15803d';
                validationBadge.innerHTML = '<i class="fa-solid fa-circle-check"></i> Acceptation Définitive';
            }

            resetObservationStyle();

            // Submit button: Active Emerald Green
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.style.opacity = '1';
                btnSubmit.style.cursor = 'pointer';
                btnSubmit.style.backgroundColor = '#059669';
                btnSubmit.style.borderColor = '#059669';
                btnSubmit.style.color = '#ffffff';
                btnSubmit.innerHTML = '<i class="fa-solid fa-circle-check"></i> Accepter et Clôturer';
                btnSubmit.title = '';
            }
        } else if (decision === 'Refusée') {
            if (dateValLabel) dateValLabel.innerText = 'Date de Refus';
            if (numeroGroup) numeroGroup.style.display = 'none';
            if (zoneGroup) zoneGroup.style.display = 'none';
            if (dateValGroup) dateValGroup.style.display = 'flex';

            if (numeroInput) {
                numeroInput.required = false;
                numeroInput.value = '';
            }
            if (zoneSelect) {
                zoneSelect.required = false;
                zoneSelect.value = '';
            }
            if (dateValInput) dateValInput.required = true;

            // Card styling: Danger Red
            if (validationSection) {
                validationSection.style.border = '2px solid #ef4444';
                validationSection.style.backgroundColor = '#fef2f2';
            }
            if (validationHeader) validationHeader.style.borderColor = '#fecaca';
            if (validationTitle) validationTitle.style.color = '#b91c1c';
            if (validationBadge) {
                validationBadge.style.backgroundColor = '#fee2e2';
                validationBadge.style.color = '#b91c1c';
                validationBadge.innerHTML = '<i class="fa-solid fa-ban"></i> Refus Définitif';
            }

            // Highlight Observation field as required/recommended for refusal reason
            if (obsLabel) {
                obsLabel.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Observation (Motif du refus obligatoire) *';
                obsLabel.style.color = '#b91c1c';
                obsLabel.style.fontWeight = '700';
            }
            if (obsInput) {
                obsInput.style.borderColor = '#f87171';
                obsInput.style.backgroundColor = '#fff1f2';
                obsInput.placeholder = 'Veuillez obligatoirement préciser le motif du refus (ex: non-conformité matière, écart poids excessif, etc.)...';
            }

            // Submit button: Active Danger Red
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.style.opacity = '1';
                btnSubmit.style.cursor = 'pointer';
                btnSubmit.style.backgroundColor = '#dc2626';
                btnSubmit.style.borderColor = '#dc2626';
                btnSubmit.style.color = '#ffffff';
                btnSubmit.innerHTML = '<i class="fa-solid fa-ban"></i> Refuser Définitivement';
                btnSubmit.title = '';
            }
        } else {
            // Initial Empty State
            if (numeroGroup) numeroGroup.style.display = 'none';
            if (zoneGroup) zoneGroup.style.display = 'none';
            if (dateValGroup) dateValGroup.style.display = 'none';

            if (zoneSelect) {
                zoneSelect.required = false;
                zoneSelect.value = '';
            }

            // Card styling: Distinct Blue Irreversible
            if (validationSection) {
                validationSection.style.border = '2px solid #3b82f6';
                validationSection.style.backgroundColor = '#f0f7ff';
            }
            if (validationHeader) validationHeader.style.borderColor = '#bfdbfe';
            if (validationTitle) validationTitle.style.color = '#1e40af';
            if (validationBadge) {
                validationBadge.style.backgroundColor = '#dbeafe';
                validationBadge.style.color = '#1e40af';
                validationBadge.innerHTML = '<i class="fa-solid fa-lock"></i> Décision Irréversible';
            }

            resetObservationStyle();

            // Submit button: Visually Muted / Disabled
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.5';
                btnSubmit.style.cursor = 'not-allowed';
                btnSubmit.style.backgroundColor = '#94a3b8';
                btnSubmit.style.borderColor = '#94a3b8';
                btnSubmit.style.color = '#ffffff';
                btnSubmit.innerHTML = 'Choisir une décision pour valider';
                btnSubmit.title = 'Veuillez sélectionner une décision finale (Acceptée ou Refusée) avant de clôturer la réception.';
            }
        }
    }

    function showDecisionAlert(msg) {
        const alertBox = document.getElementById('decisionAlertMessage');
        const alertText = document.getElementById('decisionAlertText');
        if (alertBox && alertText) {
            alertText.innerText = msg;
            alertBox.style.display = 'flex';
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            alert(msg);
        }
    }

    function resetObservationStyle() {
        const obsLabel = document.getElementById('lbl_observation');
        const obsInput = document.getElementById('r_observation');
        if (obsLabel) {
            obsLabel.innerHTML = 'Observation';
            obsLabel.style.color = '#0f172a';
            obsLabel.style.fontWeight = '600';
        }
        if (obsInput) {
            obsInput.style.borderColor = '#cbd5e1';
            obsInput.style.backgroundColor = '#ffffff';
            obsInput.placeholder = 'Remarques complémentaires...';
        }
    }

    function resetButtonDefault(btn, text) {
        if (!btn) return;
        btn.disabled = false;
        btn.style.opacity = '1';
        btn.style.cursor = 'pointer';
        btn.style.backgroundColor = '';
        btn.style.borderColor = '';
        btn.style.color = '';
        btn.innerText = text;
        btn.title = '';
    }

    // دالة مساعدة لإخفاء خانة عرض التاريخ المخصص
    function hideDisplayDateGroup() {
        const displayDateValGroup = document.getElementById('displayDateValGroup');
        if (displayDateValGroup) {
            displayDateValGroup.style.display = 'none';
        }
    }
    
    function hidePrintButton() {
        const btnPrint = document.getElementById('btnPrintPdf');
        if (btnPrint) btnPrint.style.display = 'none';
    }

    function openStage1Modal() {
        hidePrintButton();
        document.getElementById('modalTitle').innerText = "Nouveau Pesage Brut (Entrée Camion)";
        document.getElementById('receptionForm').action = "{{ route('reception.store') }}";
        document.getElementById('formMethod').value = "POST";
        
        document.getElementById('weightComparisonAlert').style.display = 'none';
        document.getElementById('validationSection').style.display = 'none';
        document.getElementById('displayZoneGroup').style.display = 'none';
        hideDisplayDateGroup();
        
        const btnSubmit = document.getElementById('btnSubmit');
        btnSubmit.style.display = 'block';
        resetButtonDefault(btnSubmit, "Enregistrer l'entrée");
        resetObservationStyle();
        
        document.getElementById('receptionForm').reset();
        resetMissionSelectOptions();
        enableAllInputs();
        
        document.getElementById('r_poids_sortie').readOnly = true;
        document.getElementById('r_poids_sortie').required = false;
        document.getElementById('r_zone').required = false;

        const numeroInput = document.getElementById('r_numero');
        if (numeroInput) {
            numeroInput.required = false;
            numeroInput.setAttribute('name', 'numero');
        }
    
        const d = new Date();
        const formattedDate = d.getFullYear() + '-' + ('0' + (d.getMonth()+1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2) + ' ' + ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2) + ':' + ('0' + d.getSeconds()).slice(-2);
        document.getElementById('r_date_hidden').value = formattedDate;
    
        toggleTypeFields();
        document.getElementById('receptionModal').style.display = 'flex';
    }

    function openEditModal(data) {
        hidePrintButton();
        document.getElementById('modalTitle').innerText = "Modifier la réception";
        document.getElementById('receptionForm').action = "/receptions/" + data.id;
        document.getElementById('formMethod').value = "PUT";
        
        document.getElementById('weightComparisonAlert').style.display = 'none';
        document.getElementById('validationSection').style.display = 'none';
        document.getElementById('displayZoneGroup').style.display = 'none';
        hideDisplayDateGroup();

        const btnSubmit = document.getElementById('btnSubmit');
        btnSubmit.style.display = 'block';
        resetButtonDefault(btnSubmit, "Mettre à jour");
        resetObservationStyle();

        enableAllInputs();
        fillBasicData(data);

        const tareInput = document.getElementById('r_poids_sortie');
        if (data.statut === 'En attente Tare') {
            tareInput.value = '';
            tareInput.readOnly = true;
            tareInput.style.backgroundColor = '#f1f5f9';
        } else {
            tareInput.readOnly = false;
            tareInput.style.backgroundColor = '#ffffff';
            tareInput.placeholder = "";
        }

        document.getElementById('receptionModal').style.display = 'flex';
    }
    
    function openStage2Modal(r) {
        hidePrintButton();
        document.getElementById('modalTitle').innerText = "Pesage Tare (Sortie Camion)";
        document.getElementById('receptionForm').action = "/receptions/" + r.id + "/tare";
        document.getElementById('formMethod').value = "PUT";
    
        document.getElementById('weightComparisonAlert').style.display = 'none';
        document.getElementById('validationSection').style.display = 'none';
        document.getElementById('displayZoneGroup').style.display = 'none';
        hideDisplayDateGroup();

        const btnSubmit = document.getElementById('btnSubmit');
        btnSubmit.style.display = 'block';
        resetButtonDefault(btnSubmit, "Valider la Tare");
        resetObservationStyle();
    
        enableAllInputs();
        fillBasicData(r);
        disableStage1Inputs();

        const numeroInput = document.getElementById('r_numero');
        if (numeroInput) {
            numeroInput.required = false;
            numeroInput.setAttribute('name', 'numero');
        }

        document.getElementById('r_poids_sortie').readOnly = false;
        document.getElementById('r_poids_sortie').required = true;
        document.getElementById('r_poids_sortie').focus();
    
        calculateAndCompareWeights();
        document.getElementById('receptionModal').style.display = 'flex';
    }
    
    function openStage3Modal(r) {
        hidePrintButton();
        document.getElementById('modalTitle').innerText = "Validation de la Réception";
        document.getElementById('receptionForm').action = "/receptions/" + r.id + "/validate";
        document.getElementById('formMethod').value = "PUT";

        document.getElementById('validationSection').style.display = 'block';
        document.getElementById('displayZoneGroup').style.display = 'none';
        hideDisplayDateGroup();

        document.getElementById('btnSubmit').style.display = 'block';
        resetObservationStyle();

        enableAllInputs();
        fillBasicData(r);
        disableStage1Inputs();
        
        const numeroInput = document.getElementById('r_numero');
        if (numeroInput) {
            numeroInput.value = r.numero_official || r.numero || '';
            // Champ en aperçu lecture seule : ne pas soumettre un numéro prévisualisé périmé afin que NumberingService génère un N° unique
            if (r.numero) {
                numeroInput.setAttribute('name', 'numero');
            } else {
                numeroInput.removeAttribute('name');
            }
        }

        document.getElementById('r_zone').disabled = false;
        document.getElementById('r_statut_validation').disabled = false;
        document.getElementById('r_statut_validation').value = '';
        document.getElementById('r_poids_sortie').readOnly = true;

        const d = new Date();
        const formattedNow = d.getFullYear() + '-' + ('0' + (d.getMonth()+1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2) + 'T' + ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2);
        
        const dateValInput = document.getElementById('r_date_validation');
        dateValInput.value = r.date_validation ? r.date_validation.replace(' ', 'T').substring(0, 16) : formattedNow;
        dateValInput.readOnly = true;
        dateValInput.style.pointerEvents = 'none';
        dateValInput.style.backgroundColor = '#f1f5f9';

        calculateAndCompareWeights();
        toggleNumeroRequirement();

        document.getElementById('receptionModal').style.display = 'flex';
    }
    
    function openViewModal(r) {
    try {
        document.getElementById('modalTitle').innerText = "Détails Réception " + (r.numero ? ("- " + r.numero) : "");
        document.getElementById('validationSection').style.display = 'none';
        document.getElementById('btnSubmit').style.display = 'none';

        enableAllInputs();
        fillBasicData(r);
        disableStage1Inputs();
        
        const tareInput = document.getElementById('r_poids_sortie');
        if (tareInput) tareInput.readOnly = true;

        // 1. عرض المنطقة إذا كانت متوفرة
        const displayZoneGroup = document.getElementById('displayZoneGroup');
        const zoneDisplayInput = document.getElementById('r_zone_display');

        if (r.statut === 'Acceptée' && r.zone_nom_calculated && zoneDisplayInput) {
            displayZoneGroup.style.display = 'flex';
            zoneDisplayInput.value = r.zone_nom_calculated;
        } else if (displayZoneGroup) {
            displayZoneGroup.style.display = 'none';
        }

        // 2. عرض تاريخ المصادقة / الرفض وتغيير العنوان
        const displayDateValGroup = document.getElementById('displayDateValGroup');
        const dateValDisplayInput = document.getElementById('r_date_val_display');
        const lblDateValDisplay = document.getElementById('lbl_date_val_display');

        if (r.date_validation && displayDateValGroup && dateValDisplayInput) {
            displayDateValGroup.style.display = 'flex';
            
            // تغيير عنوان وحقل التاريخ حسب حالة الرفض أو القبول
            if (lblDateValDisplay) {
                lblDateValDisplay.innerText = (r.statut === 'Refusée') ? 'Date de Refus' : 'Date de Validation';
                lblDateValDisplay.style.color = (r.statut === 'Refusée') ? '#b91c1c' : '#0369a1';
            }

            let rawDate = String(r.date_validation);
            let formattedDate = rawDate.replace('T', ' ').substring(0, 16);
            dateValDisplayInput.value = formattedDate;
        } else if (displayDateValGroup) {
            displayDateValGroup.style.display = 'none';
        }

        // 3. Bouton Imprimer Bon de Réception (Acceptée uniquement)
        const btnPrint = document.getElementById('btnPrintPdf');
        if (btnPrint) {
            if (r.statut === 'Acceptée') {
                btnPrint.href = `/receptions/${r.id}/pdf`;
                btnPrint.style.display = 'inline-flex';
            } else {
                btnPrint.style.display = 'none';
            }
        }

        calculateAndCompareWeights();
    } catch (error) {
        console.error("Erreur dans openViewModal:", error);
    }

    // فتح النافذة المنبثقة دائماً بغض النظر عن أي خطأ ثانوي
    document.getElementById('receptionModal').style.display = 'flex';
}
    
    function fillBasicData(r) {
        document.getElementById('r_type').value = r.type_reception || '';
        toggleTypeFields();
    
        const missionSelect = document.getElementById('r_mission');
        const missionId = r.mission_collecte_id;
    
        if (missionId) {
            const selectedMission = missionsData.find(m => m.id == missionId);
            if (selectedMission) {
                let optionExists = Array.from(missionSelect.options).some(opt => opt.value == missionId);
                if (!optionExists) {
                    const newOption = new Option(selectedMission.numero, selectedMission.id, true, true);
                    missionSelect.add(newOption);
                }
    
                missionSelect.value = missionId;
                applyMissionMetadata(selectedMission);
            }
        } else {
            missionSelect.value = '';
            clearMissionMetadata();
        }
    
        if(r.type_reception === 'Réception Directe') {
            document.getElementById('r_fournisseur').value = r.fournisseur_id || '';
        }
    
        document.getElementById('r_poids_fournisseur').value = r.poids_fournisseur || '';
        document.getElementById('r_poids_entree').value = r.poids_entree || '';
        document.getElementById('r_poids_sortie').value = r.poids_sortie || '';
        document.getElementById('r_observation').value = r.observation || '';
    
        if(r.details && r.details.length > 0) {
            document.getElementById('r_materiau_id').value = r.details[0].materiau_id;
            document.getElementById('r_prix_unitaire').value = r.details[0].prix_unitaire || '';
        }
    }

    function enableAllInputs() {
        document.getElementById('r_type').disabled = false;
        document.getElementById('r_mission').disabled = false;
        document.getElementById('r_fournisseur').disabled = false;
        document.getElementById('r_materiau_id').disabled = false;
        document.getElementById('r_materiau_id').style.backgroundColor = '#ffffff';
        const matHidden = document.getElementById('r_materiau_id_hidden');
        if (matHidden) {
            matHidden.disabled = true;
            matHidden.value = '';
        }
        const matHint = document.getElementById('materiauLockedHint');
        if (matHint) matHint.style.display = 'none';
        document.getElementById('r_prix_unitaire').readOnly = false;
        document.getElementById('r_poids_fournisseur').readOnly = false;
        document.getElementById('r_poids_entree').readOnly = false;
        document.getElementById('r_poids_sortie').readOnly = false;
        document.getElementById('r_observation').readOnly = false;
        document.getElementById('r_zone').disabled = false;
        
        const numeroInput = document.getElementById('r_numero');
        if (numeroInput) numeroInput.disabled = false;
        const dateValInput = document.getElementById('r_date_validation');
        if (dateValInput) {
            dateValInput.readOnly = true;
            dateValInput.style.pointerEvents = 'none';
            dateValInput.style.backgroundColor = '#f1f5f9';
        }
    }
    
    function disableStage1Inputs() {
        document.getElementById('r_type').disabled = true;
        document.getElementById('r_mission').disabled = true;
        document.getElementById('r_fournisseur').disabled = true;
        document.getElementById('r_materiau_id').disabled = true;
        document.getElementById('r_prix_unitaire').readOnly = true;
        document.getElementById('r_poids_fournisseur').readOnly = true;
        document.getElementById('r_poids_entree').readOnly = true;
        document.getElementById('r_zone').disabled = true;
    }

    function resetMissionSelectOptions() {
        const missionSelect = document.getElementById('r_mission');
        if (!missionSelect) return;
        
        missionSelect.innerHTML = '<option value="">Sélectionnez la mission...</option>';
        availableMissionsData.forEach(ms => {
            const opt = document.createElement('option');
            opt.value = ms.id;
            opt.textContent = ms.numero;
            missionSelect.appendChild(opt);
        });
    }

    function closeModal() { 
        const btnPrint = document.getElementById('btnPrintPdf');
        if (btnPrint) btnPrint.style.display = 'none';
        resetObservationStyle();
        const decisionAlert = document.getElementById('decisionAlertMessage');
        if (decisionAlert) decisionAlert.style.display = 'none';
        document.getElementById('receptionModal').style.display = 'none'; 
    }
</script>
@endsection