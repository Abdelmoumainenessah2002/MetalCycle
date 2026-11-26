@extends('layouts.app')

@section('content')
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2>Missions de Collecte</h2>
        <p style="color: #777;">Organisation et suivi des tournées de collecte</p>
    </div>
    
    @if(auth()->user()->canAccess($screen, 'create'))
        <button style="border:none; padding:10px 20px; color: white; background-color: #C1121F; border-radius:8px; cursor:pointer; font-weight: 600;" onclick="openAddModal()">
            <i class="fa-solid fa-plus"></i> Nouvelle Mission
        </button>
    @endif
</div>

<!-- شريط البحث والفلترة المباشرة عبر AJAX (بدون زر إعادة الضبط) -->
<div style="margin-bottom: 20px; display: flex; gap: 15px; align-items: center;">
    <div style="flex: 1; max-width: 400px; position: relative;">
        <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #64748b;">
            <i class="fa-solid fa-magnifying-glass"></i>
        </span>
        <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Rechercher (N° Mission, Chauffeur)..." 
               style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; box-sizing: border-box;">
    </div>
    <div style="width: 200px;">
        <select id="statusSelect" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; background: white; cursor: pointer;">
            <option value="ALL" {{ request('status') == 'ALL' ? 'selected' : '' }}>Tous les statuts</option>
            <option value="Planifiée" {{ request('status') == 'Planifiée' ? 'selected' : '' }}>Planifiée</option>
            <option value="En cours" {{ request('status') == 'En cours' ? 'selected' : '' }}>En cours</option>
            <option value="Terminée" {{ request('status') == 'Terminée' ? 'selected' : '' }}>Terminée</option>
            <option value="Annulée" {{ request('status') == 'Annulée' ? 'selected' : '' }}>Annulée</option>
        </select>
    </div>
</div>

@if(session('success'))
    <div style="background-color: #DCFCE7; color: #15803D; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background-color: #FEE2E2; color: #991B1B; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        {{ session('error') }}
    </div>
@endif
@if(isset($errors) && $errors->any())
    <div style="background-color: #FEE2E2; color: #991B1B; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 1. تغيير overflow إلى auto في الحاوية -->
<div class="table-card" style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow-x: auto;">
    
    <!-- 2. إضافة min-width للجدول وتقليل الهوامش داخل العناوين -->
    <table id="missionTable" style="width: 100%; min-width: 950px; border-collapse: collapse; text-align: left;">
        <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
            <tr>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600;">N° Mission</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600;">Départ / Retour Prévu</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600;">Départ / Retour Réel</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600;">Chauffeur</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600;">Camion</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600; text-align: center;">Demande &amp; Charge</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600;">Statut</th>
                <th style="padding: 12px 10px; color: #ffffff; font-weight: 600; text-align: center; white-space: nowrap; width: 1%;">Actions</th>
            </tr>
        </thead>
        <tbody id="missionsTbody">
            @include('collecte._missions_table')
        </tbody>
    </table>
</div>

<div id="paginationContainer" style="margin-top: 15px; display: flex; justify-content: flex-end;">
    {{ $missions->links() }}
</div>

<!-- Modal الرئيسية للإنشاء والتعديل والمعاينة -->
<div id="missionModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index:999; align-items:center; justify-content:center; padding: 20px; box-sizing: border-box;">
    <div style="background:white; width:100%; max-width:720px; padding: 25px 30px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <h3 id="modalTitle" style="margin-top:0; color: #1e293b;">Nouvelle Mission</h3>
        <form id="missionForm" method="POST" style="display:flex; flex-direction:column; gap:12px; margin: 0;">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; font-weight: 600;">Demande validée * <small style="color:#64748b; font-weight:500;">(1 seule demande par mission)</small></label>
                <div id="demandesContainer" style="max-height: 140px; overflow-y: auto; border: 1px solid #e2e8f0; padding: 10px; border-radius: 10px;"></div>
                <div id="singleAllocationBox" style="display:none; margin-top: 6px; padding: 10px 12px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                    <div>
                        <label for="m_quantite_allouee" style="font-size: 12.5px; font-weight: 700; color: #0f172a; margin: 0; display: block;">
                            Quantité à charger (Kg) *
                        </label>
                        <small id="allocationBoundsHint" style="color: #64748b; font-size: 11.5px;"></small>
                    </div>
                    <input type="number"
                           step="0.01"
                           min="0.01"
                           name="quantite_allouee"
                           id="m_quantite_allouee"
                           disabled
                           required
                           oninput="handleAllocatedQtyInput(this)"
                           style="width: 180px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; background: #ffffff;">
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 13px; font-weight: 600;">Date & Heure Départ Prévue *</label>
                    <input type="datetime-local" name="date_depart_prevue" id="m_date_depart_prevue" required class="modal-input" style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; width:100%; box-sizing:border-box;">
                </div>
                <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 13px; font-weight: 600;">Date & Heure Retour Prévue *</label>
                    <input type="datetime-local" name="date_retour_prevue" id="m_date_retour_prevue" required class="modal-input" style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; width:100%; box-sizing:border-box;">
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 13px; font-weight: 600;">Chauffeur *</label>
                    <select name="chauffeur_id" id="m_chauffeur" required class="modal-input" style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; background:white; width:100%;">
                        <option value="">Sélectionnez...</option>
                        @foreach($chauffeurs as $ch) <option value="{{ $ch->id }}">{{ $ch->nom }} {{ $ch->prenom }}</option> @endforeach
                    </select>
                </div>
                <div style="flex: 1; display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 13px; font-weight: 600;">Camion *</label>
                    <select name="equipement_id" id="m_equipement" required class="modal-input" onchange="handleManualTruckChange()" style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; background:white; width:100%;">
                        <option value="">Sélectionnez...</option>
                        @foreach($equipements as $eq)
                            @php
                                $capLabel = $eq->capacite_max !== null
                                    ? number_format($eq->capacite_max, 0, ',', ' ') . ' Kg'
                                    : 'Non définie';
                                $baseLabel = "{$eq->nom} ({$eq->immatriculation}) — Cap: {$capLabel}";
                            @endphp
                            <option value="{{ $eq->id }}"
                                    data-capacite="{{ $eq->capacite_max !== null ? (float) $eq->capacite_max : '' }}"
                                    data-base-label="{{ $baseLabel }}">
                                {{ $baseLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Indicateur en direct : Charge totale vs Capacité camion -->
            <div id="capacityIndicatorBanner" style="display:none; padding: 10px 14px; border-radius: 10px; font-size: 12.5px; border: 1px solid #e2e8f0; background: #f8fafc; color: #334155;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                    <div id="capacityMetricsText" style="font-weight: 600;"></div>
                    <span id="capacityStatusBadge" style="padding: 3px 10px; border-radius: 20px; font-weight: 700; font-size: 12px;"></span>
                </div>
                <div id="capacityHintText" style="margin-top: 4px; font-size: 12px;"></div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; font-weight: 600;">Observation</label>
                <textarea name="observation" id="m_observation" rows="2" class="modal-input" style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; resize:none; width:100%; box-sizing:border-box;"></textarea>
            </div>

            <div style="display:flex; justify-content: flex-end; gap:12px; margin-top:10px;">
                <button type="button" onclick="closeModal()" style="background:#f1f5f9; color:#475569; border:none; padding:11px 20px; border-radius:10px; cursor:pointer; font-weight:600;">Fermer</button>
                <a id="btnModalPrintPdf" href="#" target="_blank" style="display:none; background:#475569; color:white; border:none; padding:11px 20px; border-radius:10px; text-decoration:none; font-weight:600; align-items:center; gap:8px;">
                    <i class="fa-solid fa-print"></i> Imprimer Ordre de Mission
                </a>
                <button type="submit" id="btnSubmit" style="background:#C1121F; color:white; border:none; padding:11px 20px; border-radius:10px; cursor:pointer; font-weight:600;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal DEPART -->
<div id="departModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index:999; align-items:center; justify-content:center; padding: 20px; box-sizing: border-box;">
    <div style="background:white; width:100%; max-width:450px; padding: 25px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <h3 style="margin-top:0; color: #1e293b;">Départ de la Mission</h3>
        <form id="departForm" method="POST" style="display:flex; flex-direction:column; gap:15px; margin: 0;">
            @csrf
            @method('PATCH')
            
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 13px; font-weight: 600;">N° Mission Officiel</label>
                <input type="text"  id="input_numero_mission" value="{{ $nextNumero ?? \App\Services\NumberingService::preview('compteur_mission') }}" readonly 
       style="padding:10px; border:1px solid #cbd5e1; border-radius:10px; width:100%; box-sizing:border-box; font-size:13px; outline:none; background-color:#f1f5f9; color:#0f172a; font-weight:bold; cursor: not-allowed;">
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 13px; font-weight: 600;">Date & Heure de Départ Réelle *</label>
                <input type="datetime-local" name="date_depart" id="input_date_depart" required style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; width:100%; box-sizing:border-box;">
            </div>

            <div style="display:flex; justify-content: flex-end; gap:12px; margin-top:10px;">
                <button type="button" onclick="closeDepartModal()" style="background:#f1f5f9; color:#475569; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; font-weight:600;">Annuler</button>
                <button type="submit" style="background:#854D0E; color:white; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; font-weight:600;">Confirmer le Départ</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal CLOTURER -->
<div id="clotureModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index:999; align-items:center; justify-content:center; padding: 20px; box-sizing: border-box;">
    <div style="background:white; width:100%; max-width:450px; padding: 25px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <h3 style="margin-top:0; color: #1e293b;">Clôturer la Mission</h3>
        <form id="clotureForm" method="POST" style="display:flex; flex-direction:column; gap:15px; margin: 0;">
            @csrf
            @method('PATCH')
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 13px; font-weight: 600;">Date & Heure de Retour Réelle *</label>
                <input type="datetime-local" name="date_retour" id="input_date_retour" required style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content: flex-end; gap:12px; margin-top:10px;">
                <button type="button" onclick="closeClotureModal()" style="background:#f1f5f9; color:#475569; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; font-weight:600;">Annuler</button>
                <button type="submit" style="background:#10b981; color:white; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; font-weight:600;">Valider la Clôture</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal ANNULER -->
<div id="annulerModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index:999; align-items:center; justify-content:center; padding: 20px; box-sizing: border-box;">
    <div style="background:white; width:100%; max-width:450px; padding: 25px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <h3 style="margin-top:0; color: #991B1B;">Annuler la Mission</h3>
        <p style="font-size: 13px; color: #64748b; margin-bottom: 15px;">
            En annulant cette mission, les demandes de collecte associées repasseront au statut <b>Validée</b> pour être re-planifiées.
        </p>
        <form id="annulerForm" method="POST" style="display:flex; flex-direction:column; gap:15px; margin: 0;">
            @csrf
            @method('PATCH')
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 13px; font-weight: 600;">Motif d'annulation *</label>
                <textarea name="motif_annulation" id="input_motif_annulation" required rows="3" placeholder="Raison de l'annulation (ex: Panne camion, Problème chauffeur...)" style="padding:10px; border:1px solid #e2e8f0; border-radius:10px; width:100%; box-sizing:border-box; resize:none;"></textarea>
            </div>
            <div style="display:flex; justify-content: flex-end; gap:12px; margin-top:10px;">
                <button type="button" onclick="closeAnnulerModal()" style="background:#f1f5f9; color:#475569; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; font-weight:600;">Retour</button>
                <button type="submit" style="background:#ef4444; color:white; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; font-weight:600;">Confirmer l'annulation</button>
            </div>
        </form>
    </div>
</div>

<script>
    const allDemandes = @json($allDemandes);
    
    // متغيرات التحكم بالبحث والطلبات المتزامنة
    let searchTimeout = null;
    let searchController = null;
    let lastSearchQuery = null;
    let lastStatusQuery = null;
    
    function getCurrentDateTime() {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        return now.toISOString().slice(0, 16);
    }
    
    function openDepartModal(missionId) {
        document.getElementById('departForm').action = '/collecte/missions/' + missionId + '/demarrer';
        document.getElementById('input_date_depart').value = getCurrentDateTime();
        document.getElementById('departModal').style.display = 'flex';
    }
    function closeDepartModal() {
        document.getElementById('departModal').style.display = 'none';
    }
    
    let missionDateController = null;
    let clotureDateController = null;

    function openClotureModal(missionId, dateDepartReelle) {
        document.getElementById('clotureForm').action = '/collecte/missions/' + missionId + '/cloturer';
        const inputRetour = document.getElementById('input_date_retour');
        const nowStr = getCurrentDateTime();
        
        if (dateDepartReelle) {
            const minDateStr = dateDepartReelle.substring(0, 16).replace(' ', 'T');
            inputRetour.dataset.minDate = minDateStr;
            inputRetour.value = (nowStr < minDateStr) ? minDateStr : nowStr;
        } else {
            inputRetour.dataset.minDate = '';
            inputRetour.removeAttribute('min');
            inputRetour.value = nowStr;
        }

        if (clotureDateController) {
            clotureDateController.syncMin();
            clotureDateController.clear();
        }
        
        document.getElementById('clotureModal').style.display = 'flex';
    }
    function closeClotureModal() {
        if (clotureDateController) {
            clotureDateController.clear();
        }
        document.getElementById('clotureModal').style.display = 'none';
    }
    
    function openAnnulerModal(missionId) {
        document.getElementById('annulerForm').action = '/collecte/missions/' + missionId + '/annuler';
        document.getElementById('input_motif_annulation').value = '';
        document.getElementById('annulerModal').style.display = 'flex';
    }
    function closeAnnulerModal() {
        document.getElementById('annulerModal').style.display = 'none';
    }
    
    document.addEventListener('DOMContentLoaded', function () {
        if (window.MetalCycleDates) {
            missionDateController = window.MetalCycleDates.initDateRangeValidation({
                form: '#missionForm',
                startInput: '#m_date_depart_prevue',
                endInput: '#m_date_retour_prevue',
                errorMessage: "La date de retour prévue ne peut pas être antérieure à la date de départ prévue."
            });

            clotureDateController = window.MetalCycleDates.initMinDateValidation({
                form: '#clotureForm',
                input: '#input_date_retour',
                getMinValue: function () {
                    const el = document.getElementById('input_date_retour');
                    return el ? (el.dataset.minDate || '') : '';
                },
                errorMessage: "La date de retour réelle ne peut pas être antérieure à la date de départ réelle."
            });
        }
    
        // --- سكربت البحث اللحظي والتصفيات عبر AJAX المحسّن ---
        const searchInput = document.getElementById('searchInput');
        const statusSelect = document.getElementById('statusSelect');
    
        function fetchFilteredData(pageUrl = null) {
            const search = searchInput ? searchInput.value.trim() : '';
            const status = statusSelect ? statusSelect.value : '';
    
            // منع تكرار الطلب إذا لم يتغير نص البحث أو الحالة (إلا في حال الانتقال بين الصفحات)
            if (!pageUrl && search === lastSearchQuery && status === lastStatusQuery) {
                return;
            }
            lastSearchQuery = search;
            lastStatusQuery = status;
    
            // إلغاء أي طلب بحث سابق لا يزال قيد المعالجة في الخلفية
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();
    
            let url = pageUrl || "{{ route('collecte.missions.index') }}";
            const params = new URLSearchParams({ search: search, status: status });
            const fetchUrl = url.includes('?') ? `${url}&${params.toString()}` : `${url}?${params.toString()}`;
    
            window.history.pushState({}, '', fetchUrl);
    
            fetch(fetchUrl, {
                signal: searchController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                // إعادة تحميل الصفحة فوراً إذا انتهت الجلسة (401 أو 419)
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
                    document.getElementById('missionsTbody').innerHTML = data.html;
                }
                if (data.pagination !== undefined && document.getElementById('paginationContainer')) {
                    document.getElementById('paginationContainer').innerHTML = data.pagination;
                }
            })
            .catch(error => {
                if (error.name === 'AbortError') return; // تجاهل خطأ الإلغاء الطبيعي
                console.error('Fetch Error:', error);
            });
        }
    
        // البحث أثناء الكتابة مع مهلة انتظار 450ms لتخفيف إغراق السيرفر
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => fetchFilteredData(), 450);
            });
        }
    
        // الفلترة عند تغيير الحالة
        if (statusSelect) {
            statusSelect.addEventListener('change', () => {
                lastSearchQuery = null; // إعادة ضبط لإتاحة البحث بنفس الكلمة
                fetchFilteredData();
            });
        }
    
        // الترقيم (Pagination)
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
    
    function formatKg(val) {
        return new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 2 }).format(val) + ' Kg';
    }

    function getSelectedDemandeRadio() {
        return document.querySelector('#demandesContainer input.demande-radio:checked');
    }

    function getSelectedDemandesTotalKg() {
        const rb = getSelectedDemandeRadio();
        if (!rb) return 0;
        const qtyInput = document.getElementById('m_quantite_allouee');
        const rawVal = (qtyInput && !qtyInput.disabled && qtyInput.value !== '')
            ? parseFloat(qtyInput.value)
            : parseFloat(rb.dataset.qty || '0');
        return isNaN(rawVal) ? 0 : Math.round(rawVal * 100) / 100;
    }

    function getSelectedTruckEffectiveCapacity() {
        const select = document.getElementById('m_equipement');
        if (!select || select.selectedIndex < 0) return null;
        return getOptionEffectiveCapacity(select.options[select.selectedIndex]);
    }

    function getOptionEffectiveCapacity(opt) {
        if (!opt || !opt.value) return null;
        const raw = opt.dataset.capacite;
        if (raw === '' || raw === undefined) return null;
        const val = parseFloat(raw);
        return isNaN(val) ? null : val;
    }

    function refreshEquipementOptionLabels(totalRequired) {
        const select = document.getElementById('m_equipement');
        if (!select) return;

        Array.from(select.options).forEach(opt => {
            if (!opt.value) return;
            const baseLabel = opt.dataset.baseLabel || opt.textContent;
            const effCap = getOptionEffectiveCapacity(opt);

            if (totalRequired > 0 && effCap !== null && effCap < totalRequired) {
                opt.textContent = baseLabel + ' — ⚠️ Capacité insuffisante';
            } else {
                opt.textContent = baseLabel;
            }
        });
    }

    function findBestFitEquipementId(totalRequired) {
        if (totalRequired <= 0) return null;
        const select = document.getElementById('m_equipement');
        if (!select) return null;

        let bestOption = null;
        let bestCap = Infinity;

        Array.from(select.options).forEach(opt => {
            if (!opt.value) return;
            const effCap = getOptionEffectiveCapacity(opt);
            if (effCap !== null && effCap >= totalRequired && effCap < bestCap) {
                bestCap = effCap;
                bestOption = opt;
            }
        });

        return bestOption ? bestOption.value : null;
    }

    function hasAnySufficientTruck(totalRequired) {
        return findBestFitEquipementId(totalRequired) !== null;
    }

    let truckManuallySelected = false;

    function syncAllocationInputFromSelection(isReadonly = false) {
        const box = document.getElementById('singleAllocationBox');
        const qtyInput = document.getElementById('m_quantite_allouee');
        const hintEl = document.getElementById('allocationBoundsHint');
        const rb = getSelectedDemandeRadio();

        if (!box || !qtyInput || !hintEl) return;

        if (!rb) {
            box.style.display = 'none';
            qtyInput.disabled = true;
            qtyInput.value = '';
            qtyInput.removeAttribute('max');
            qtyInput.dataset.userEdited = '0';
            hintEl.textContent = '';
            return;
        }

        const demandMax = parseFloat(rb.dataset.qty || '0') || 0;
        const truckCap = getSelectedTruckEffectiveCapacity();
        const effectiveMax = (truckCap !== null && truckCap > 0)
            ? Math.round(Math.min(demandMax, truckCap) * 100) / 100
            : demandMax;

        box.style.display = 'flex';
        qtyInput.disabled = false;
        qtyInput.readOnly = isReadonly;
        qtyInput.style.background = isReadonly ? '#f8fafc' : '#ffffff';
        qtyInput.max = effectiveMax;

        if (!isReadonly && qtyInput.dataset.userEdited !== '1') {
            qtyInput.value = effectiveMax;
        }

        if (truckCap !== null && truckCap > 0) {
            hintEl.textContent = `Restant sur demande : ${formatKg(demandMax)} | Max autorisé pour ce camion : ${formatKg(effectiveMax)}`;
        } else {
            hintEl.textContent = `Restant sur demande : ${formatKg(demandMax)}`;
        }
    }

    function handleManualTruckChange() {
        truckManuallySelected = true;
        const qtyInput = document.getElementById('m_quantite_allouee');
        if (qtyInput && !qtyInput.readOnly) {
            // Quand l'utilisateur change de camion, ajuster automatiquement la charge au min(restant, capacite_max)
            qtyInput.dataset.userEdited = '0';
        }
        syncAllocationInputFromSelection(false);
        updateCapacityIndicator();
    }

    function clearTransientOptions() {
        document.querySelectorAll('#m_chauffeur option[data-transient="1"], #m_equipement option[data-transient="1"]').forEach(opt => opt.remove());
    }

    function ensureOptionExists(selectId, id, label, capacite = null) {
        if (!id) return;
        const select = document.getElementById(selectId);
        if (!select) return;
        const exists = Array.from(select.options).some(o => String(o.value) === String(id));
        if (!exists) {
            const opt = document.createElement('option');
            opt.value = id;
            opt.textContent = label;
            opt.dataset.transient = '1';
            if (selectId === 'm_equipement') {
                opt.dataset.baseLabel = label;
                opt.dataset.capacite = (capacite !== null && capacite !== undefined && capacite !== '') ? capacite : '';
            }
            select.appendChild(opt);
        }
    }

    function handleAllocatedQtyInput(inputEl) {
        if (inputEl) {
            inputEl.dataset.userEdited = '1';
        }
        const totalRequired = getSelectedDemandesTotalKg();
        refreshEquipementOptionLabels(totalRequired);

        const select = document.getElementById('m_equipement');
        if (select && !select.disabled && !truckManuallySelected) {
            const bestId = findBestFitEquipementId(totalRequired);
            if (bestId !== null) {
                select.value = bestId;
                syncAllocationInputFromSelection(false);
            }
        }

        updateCapacityIndicator();
    }

    function handleDemandeSelectionChange(changedRadio = null) {
        const qtyInput = document.getElementById('m_quantite_allouee');
        if (qtyInput) {
            qtyInput.dataset.userEdited = '0';
        }

        const rb = changedRadio || getSelectedDemandeRadio();
        const select = document.getElementById('m_equipement');
        if (rb && select && !select.disabled && !truckManuallySelected) {
            const demandRestant = parseFloat(rb.dataset.qty || '0') || 0;
            const bestId = findBestFitEquipementId(demandRestant);
            if (bestId !== null) {
                select.value = bestId;
            } else if (!select.value) {
                select.value = '';
            }
        }

        syncAllocationInputFromSelection(false);
        updateCapacityIndicator();
    }

    function updateCapacityIndicator() {
        const banner = document.getElementById('capacityIndicatorBanner');
        const metricsEl = document.getElementById('capacityMetricsText');
        const badgeEl = document.getElementById('capacityStatusBadge');
        const hintEl = document.getElementById('capacityHintText');
        const select = document.getElementById('m_equipement');
        if (!banner || !select) return;

        const totalRequired = getSelectedDemandesTotalKg();
        refreshEquipementOptionLabels(totalRequired);

        if (totalRequired <= 0) {
            banner.style.display = 'none';
            return;
        }

        banner.style.display = 'block';
        const selectedOpt = select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
        const hasTruckSelected = Boolean(selectedOpt && selectedOpt.value);
        const effCap = hasTruckSelected ? getOptionEffectiveCapacity(selectedOpt) : null;
        const anySufficientInFleet = hasAnySufficientTruck(totalRequired);

        const capDisplay = hasTruckSelected
            ? (effCap !== null ? formatKg(effCap) : 'Non définie')
            : 'Aucun camion sélectionné';

        const rb = getSelectedDemandeRadio();
        const demandRestant = rb ? (parseFloat(rb.dataset.qty || '0') || 0) : 0;
        const remainAfter = Math.max(0, Math.round((demandRestant - totalRequired) * 100) / 100);
        const splitHint = remainAfter > 0 ? ` Reste sur la demande après cette mission : ${formatKg(remainAfter)}.` : '';

        metricsEl.innerHTML = `Charge de la mission : <strong>${formatKg(totalRequired)}</strong> &nbsp;|&nbsp; Capacité du camion : <strong>${capDisplay}</strong>`;

        if (hasTruckSelected && effCap !== null && effCap >= totalRequired) {
            const pct = effCap > 0 ? Math.round((totalRequired / effCap) * 100) : 0;
            banner.style.background = '#DCFCE7';
            banner.style.borderColor = '#86EFAC';
            banner.style.color = '#15803D';
            badgeEl.style.background = '#15803D';
            badgeEl.style.color = '#ffffff';
            badgeEl.textContent = '✅ Capacité adaptée';
            hintEl.textContent = `Taux de chargement estimé : ${pct}% (${formatKg(effCap - totalRequired)} de marge).${splitHint}`;
        } else if (!anySufficientInFleet) {
            banner.style.background = '#FEF3C7';
            banner.style.borderColor = '#F59E0B';
            banner.style.color = '#92400E';
            badgeEl.style.background = '#D97706';
            badgeEl.style.color = '#ffffff';
            badgeEl.textContent = '⚠️ Capacité insuffisante pour un seul trajet — fractionnement multi-missions nécessaire';
            hintEl.textContent = hasTruckSelected && effCap !== null
                ? `Dépassement de ${formatKg(totalRequired - effCap)} par rapport au camion sélectionné.`
                : 'Aucun camion disponible ne dispose d\'une capacité suffisante pour transporter la totalité en un seul voyage.';
        } else if (hasTruckSelected && effCap !== null && effCap < totalRequired) {
            banner.style.background = '#FEF3C7';
            banner.style.borderColor = '#F59E0B';
            banner.style.color = '#92400E';
            badgeEl.style.background = '#D97706';
            badgeEl.style.color = '#ffffff';
            badgeEl.textContent = '⚠️ Camion sous-dimensionné';
            hintEl.textContent = `Le camion sélectionné (${formatKg(effCap)}) est inférieur à la charge (${formatKg(totalRequired)}). Un camion plus grand est disponible dans la liste.`;
        } else {
            banner.style.background = '#FEF3C7';
            banner.style.borderColor = '#FCD34D';
            banner.style.color = '#92400E';
            badgeEl.style.background = '#B45309';
            badgeEl.style.color = '#ffffff';
            badgeEl.textContent = 'ℹ️ Capacité non définie';
            hintEl.textContent = 'La capacité maximale de ce camion n\'est pas renseignée dans le référentiel Équipements.';
        }
    }

    function renderDemandes(selectedIds = [], isReadonly = false, missionAllocations = {}) {
        const container = document.getElementById('demandesContainer');
        const qtyInput = document.getElementById('m_quantite_allouee');
        container.innerHTML = '';

        const selectedId = selectedIds.length > 0 ? Number(selectedIds[0]) : null;
        const filtered = allDemandes.filter(d => {
            if (selectedId !== null && Number(d.id) === selectedId) return true;
            const st = (d.statut || '').trim();
            const restant = parseFloat(d.quantite_restante ?? d.quantite_estimee ?? 0) || 0;
            return (st === 'Validée' || st === 'Partiellement planifiée') && restant > 0;
        });
        
        if(filtered.length === 0) {
            container.innerHTML = '<p style="color:#888; font-size:13px; margin:0;">Aucune demande validée disponible.</p>';
            syncAllocationInputFromSelection(isReadonly);
            updateCapacityIndicator();
            return;
        }

        filtered.forEach(d => {
            const isChecked = selectedId !== null && Number(d.id) === selectedId;
            const checked = isChecked ? 'checked' : '';
            const disabled = isReadonly ? 'disabled' : '';
            const estimee = parseFloat(d.quantite_estimee ?? 0) || 0;
            const restant = parseFloat(d.quantite_restante ?? estimee) || 0;
            const currentAlloc = missionAllocations[d.id] !== undefined && missionAllocations[d.id] !== null
                ? parseFloat(missionAllocations[d.id])
                : null;
            const maxAllowed = currentAlloc !== null
                ? Math.min(estimee, Math.round((restant + currentAlloc) * 100) / 100)
                : restant;

            container.innerHTML += `
                <div style="display:flex; align-items:center; gap:10px; padding:6px 0; border-bottom: 1px dashed #f1f5f9;">
                    <input type="radio" class="demande-radio" id="demande_rb_${d.id}" name="demande_id" value="${d.id}" data-qty="${maxAllowed}" ${checked} ${disabled} required onchange="handleDemandeSelectionChange(this)">
                    <label for="demande_rb_${d.id}" style="font-size:13px; cursor:pointer;">
                        <b>${d.numero}</b> - ${d.fournisseur?.nom_fournisseur || '---'} (${d.materiau?.nom || '---'})
                        <span style="color:#64748b;">| Restant:</span> <strong style="color:#0284c7;">${formatKg(maxAllowed)}</strong> <span style="color:#64748b;">/ ${formatKg(estimee)}</span>
                    </label>
                </div>`;
        });

        if (qtyInput) {
            if (selectedId !== null && missionAllocations[selectedId] !== undefined) {
                qtyInput.value = missionAllocations[selectedId];
                qtyInput.dataset.userEdited = '1';
            } else {
                qtyInput.value = '';
                qtyInput.dataset.userEdited = '0';
            }
        }

        syncAllocationInputFromSelection(isReadonly);
        updateCapacityIndicator();
    }
    
    function openAddModal() {
        clearTransientOptions();
        truckManuallySelected = false;
        document.getElementById('modalTitle').innerText = "Nouvelle Mission";
        document.getElementById('missionForm').action = "{{ route('collecte.missions.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('btnSubmit').style.display = 'block';
        const btnPrint = document.getElementById('btnModalPrintPdf');
        if (btnPrint) btnPrint.style.display = 'none';
        document.getElementById('m_date_depart_prevue').value = '';
        document.getElementById('m_date_retour_prevue').value = '';
        document.getElementById('m_date_retour_prevue').removeAttribute('min');
        if (missionDateController) {
            missionDateController.clear();
        }
        document.getElementById('m_chauffeur').value = '';
        document.getElementById('m_equipement').value = '';
        document.getElementById('m_observation').value = '';
        toggleInputs(false);
        renderDemandes([], false);
        document.getElementById('missionModal').style.display = 'flex';
    }
    
    function openEditModal(m, selectedIds) {
        document.getElementById('modalTitle').innerText = "Modifier la Mission";
        document.getElementById('missionForm').action = '/collecte/missions/' + m.id;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('btnSubmit').style.display = 'block';
        const btnPrint = document.getElementById('btnModalPrintPdf');
        if (btnPrint) btnPrint.style.display = 'none';
        setupModalData(m, selectedIds, false);
    }
    
    function openViewModal(m) {
        document.getElementById('modalTitle').innerText = "Consulter la Mission";
        document.getElementById('btnSubmit').style.display = 'none';
        const btnPrint = document.getElementById('btnModalPrintPdf');
        if (btnPrint) {
            if (m.statut !== 'Annulée') {
                btnPrint.href = '/collecte/missions/' + m.id + '/pdf';
                btnPrint.style.display = 'inline-flex';
            } else {
                btnPrint.style.display = 'none';
            }
        }
        const selectedIds = m.demandes.map(d => d.id);
        setupModalData(m, selectedIds, true);
    }
    
    function setupModalData(m, selectedIds, isReadonly) {
        clearTransientOptions();
        truckManuallySelected = !isReadonly && Boolean(m.equipement_id);

        if(m.date_depart_prevue) {
            const startVal = m.date_depart_prevue.substring(0,16).replace(' ', 'T');
            document.getElementById('m_date_depart_prevue').value = startVal;
        } else {
            document.getElementById('m_date_depart_prevue').value = '';
        }
        if(m.date_retour_prevue) {
            document.getElementById('m_date_retour_prevue').value = m.date_retour_prevue.substring(0,16).replace(' ', 'T');
        } else {
            document.getElementById('m_date_retour_prevue').value = '';
        }
        if (missionDateController) {
            missionDateController.syncMin();
            missionDateController.clear();
        }

        if (m.chauffeur) {
            ensureOptionExists('m_chauffeur', m.chauffeur_id, `${m.chauffeur.nom || ''} ${m.chauffeur.prenom || ''}`.trim());
        }
        if (m.equipement) {
            const cap = m.equipement.capacite_max;
            const capLbl = (cap !== null && cap !== undefined) ? `${formatKg(parseFloat(cap))}` : 'Non définie';
            ensureOptionExists(
                'm_equipement',
                m.equipement_id,
                `${m.equipement.nom || 'Camion'} (${m.equipement.immatriculation || ''}) — Cap: ${capLbl}`,
                cap
            );
        }
        
        document.getElementById('m_chauffeur').value = m.chauffeur_id || '';
        document.getElementById('m_equipement').value = m.equipement_id || '';
        document.getElementById('m_observation').value = m.observation || '';
        
        const missionAllocations = {};
        if (Array.isArray(m.demandes)) {
            m.demandes.forEach(d => {
                if (d.pivot && d.pivot.quantite_allouee !== undefined && d.pivot.quantite_allouee !== null) {
                    missionAllocations[d.id] = parseFloat(d.pivot.quantite_allouee);
                } else {
                    missionAllocations[d.id] = parseFloat(d.quantite_estimee || 0);
                }
            });
        }

        toggleInputs(isReadonly);
        renderDemandes(selectedIds, isReadonly, missionAllocations);
        document.getElementById('missionModal').style.display = 'flex';
    }
    
    function toggleInputs(isReadonly) {
        let inputs = document.getElementsByClassName('modal-input');
        for (let i = 0; i < inputs.length; i++) {
            inputs[i].disabled = isReadonly;
            inputs[i].style.background = isReadonly ? '#f8fafc' : 'white';
        }
    }
    
    function closeModal() {
        if (missionDateController) {
            missionDateController.clear();
        }
        document.getElementById('missionModal').style.display = 'none';
    }
    </script>
@endsection