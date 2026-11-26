@extends('layouts.app')

@section('content')
<div class="page-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2>Gestion des Matériaux</h2>
        <p style="color: #777;">Liste des types de métaux et matières recyclables</p>
    </div>
    
    {{-- فحص صلاحية الإنشاء قبل إظهار زر الإضافة --}}
    @if(auth()->user()->canAccess($screen, 'create'))
        <button class="red" style="border:none; padding:10px 20px; color: white; background-color: #C1121F; border-radius:8px; cursor:pointer; font-weight: 600;" onclick="openAddModal()">
            <i class="fa-solid fa-plus"></i> Ajouter Matériau
        </button>
    @endif
</div>

<div style="margin-bottom: 20px; display: flex; max-width: 400px; position: relative;">
    <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #64748b;">
        <i class="fa-solid fa-magnifying-glass"></i>
    </span>
    <input type="text" id="materiauSearchBar" onkeyup="filterMateriauTable()" placeholder="Rechercher par nom, code, catégorie..." 
           style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); transition: border 0.2s;"
           onfocus="this.style.borderColor='#C1121F'" onblur="this.style.borderColor='#e2e8f0'">
</div>

<div id="alertContainer">
    @if(session('success'))
        <div class="alert-box alert-success" style="background-color: #DCFCE7; color: #15803D; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; border: 1px solid #86EFAC;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.closest('.alert-box').remove()" style="background: none; border: none; color: #15803D; cursor: pointer; font-size: 18px; line-height: 1; padding: 0 5px;" title="Fermer">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-box alert-error" style="background-color: #FEE2E2; color: #991B1B; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; border: 1px solid #FCA5A5;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.closest('.alert-box').remove()" style="background: none; border: none; color: #991B1B; cursor: pointer; font-size: 18px; line-height: 1; padding: 0 5px;" title="Fermer">&times;</button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert-box alert-error" style="background-color: #FEE2E2; color: #991B1B; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; border: 1px solid #FCA5A5;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px;"></i>
                <span>Veuillez corriger les erreurs suivantes :</span>
            </div>
            <ul style="margin: 0; padding-left: 25px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<div class="table-card">
    <table id="materiauTable">
        <thead>
            <tr>
                <th>Code</th>
                <th>Nom du Matériau</th>
                <th>Catégorie</th>
                <th>Unité</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materiaux as $materiau)
            <tr>
                <td>
                    <span style="background: #F1F5F9; color: #475569; padding: 5px 10px; border-radius:6px; font-weight:600;">
                        {{ $materiau->code }}
                    </span>
                </td>
                <td><strong>{{ $materiau->nom }}</strong></td>
                <td>
                    <span style="padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; background: {{ $materiau->categorie == 'Ferreux' ? '#FFE4E6' : '#CFFAFE' }}; color: {{ $materiau->categorie == 'Ferreux' ? '#991B1B' : '#115E59' }};">
                        {{ $materiau->categorie }}
                    </span>
                </td>
                <td>{{ $materiau->unite }}</td>
                <td style="color: #64748b; font-size: 13px;">{{ $materiau->description ?? '---' }}</td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        {{-- فحص صلاحية التعديل --}}
                        @if(auth()->user()->canAccess($screen, 'edit'))
                            <button type="button" class="warning" style="border:none; cursor:pointer; font-size:14px; padding: 6px 12px; background: #f59e0b; color: white; border-radius: 6px;" onclick="openEditModal({{ json_encode($materiau) }})">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        @endif

                        {{-- فحص صلاحية الحذف --}}
                        @if(auth()->user()->canAccess($screen, 'delete'))
                            <form action="{{ route('referentiels.materiaux.destroy', $materiau->id) }}" method="POST" onsubmit="return confirmDeleteMateriau(event, this);" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="danger" style="border:none; cursor:pointer; font-size:14px; padding: 6px 12px; background: #dc2626; color: white; border-radius: 6px;" title="Supprimer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color: #888; padding: 30px;">Aucun matériau enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="addModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index:999; align-items:center; justify-content:center;">
    <div style="background:white; width:500px; padding:35px; border-radius:20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <h3 style="margin-top:0; margin-bottom: 25px; font-weight: 700; color: #1e293b; font-size: 22px;">Ajouter un Matériau</h3>
        
        <form action="{{ route('referentiels.materiaux.store') }}" method="POST" style="display:flex; flex-direction:column; gap:15px;">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Code Matériau</label>
                <input type="text" name="code" placeholder="Ex: FER001" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Nom du Matériau</label>
                <input type="text" name="nom" placeholder="Ex: Ferraille" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Catégorie</label>
                <select name="categorie" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box; background:white;">
                    <option value="Ferreux">Ferreux</option>
                    <option value="Non Ferreux">Non Ferreux</option>
                </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Unité de mesure</label>
                <input type="text" name="unite" placeholder="Ex: Kg, Tonne" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Description (Optionnelle)</label>
                <input type="text" name="description" placeholder="Notes complémentaires..." style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content: flex-end; gap:12px; margin-top:15px;">
                <button type="button" onclick="closeAddModal()" style="background:#f1f5f9; color:#475569; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Annuler</button>
                <button type="submit" style="background:#C1121F; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index:999; align-items:center; justify-content:center;">
    <div style="background:white; width:500px; padding:35px; border-radius:20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
        <h3 style="margin-top:0; margin-bottom: 25px; font-weight: 700; color: #1e293b; font-size: 22px;">Modifier le Matériau</h3>
        
        <form id="editForm" method="POST" style="display:flex; flex-direction:column; gap:15px;">
            @csrf
            @method('PUT')
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Code Matériau</label>
                <input type="text" name="code" id="edit_code" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Nom du Matériau</label>
                <input type="text" name="nom" id="edit_nom" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Catégorie</label>
                <select name="categorie" id="edit_categorie" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box; background:white;">
                    <option value="Ferreux">Ferreux</option>
                    <option value="Non Ferreux">Non Ferreux</option>
                </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Unité de mesure</label>
                <input type="text" name="unite" id="edit_unite" placeholder="Ex: Kg, Tonne" required style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label style="font-size: 13px; color: #334155; font-weight: 600;">Description</label>
                <input type="text" name="description" id="edit_description" style="padding:10px; border:1px solid #e2e8f0; border-radius:8px; width:100%; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content: flex-end; gap:12px; margin-top:15px;">
                <button type="button" onclick="closeEditModal()" style="background:#f1f5f9; color:#475569; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Annuler</button>
                <button type="submit" style="background:#f59e0b; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">Modifier</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() { 
    document.getElementById('addModal').style.display = 'flex'; 
}
function closeAddModal() { 
    document.getElementById('addModal').style.display = 'none'; 
}

function openEditModal(materiau) {
    document.getElementById('editForm').action = '/referentiels/materiaux/' + materiau.id;
    
    document.getElementById('edit_code').value = materiau.code;
    document.getElementById('edit_nom').value = materiau.nom;
    document.getElementById('edit_categorie').value = materiau.categorie;
    document.getElementById('edit_unite').value = materiau.unite;
    document.getElementById('edit_description').value = materiau.description ? materiau.description : '';
    
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() { 
    document.getElementById('editModal').style.display = 'none'; 
}

// 🔍 دالة جافاسكريبت للبحث الفوري في جدول المواد
function filterMateriauTable() {
    let input = document.getElementById("materiauSearchBar");
    let filter = input.value.toLowerCase().trim();
    let table = document.getElementById("materiauTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let tdCode = tr[i].getElementsByTagName("td")[0]; // الكود
        let tdNom = tr[i].getElementsByTagName("td")[1];  // الاسم
        let tdCat = tr[i].getElementsByTagName("td")[2];  // الفئة

        if (tdCode || tdNom || tdCat) {
            let codeText = tdCode.textContent || tdCode.innerText;
            let nomText = tdNom.textContent || tdNom.innerText;
            let catText = tdCat.textContent || tdCat.innerText;

            if (
                codeText.toLowerCase().indexOf(filter) > -1 || 
                nomText.toLowerCase().indexOf(filter) > -1 ||
                catText.toLowerCase().indexOf(filter) > -1
            ) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

// 🗑️ معالجة حذف المادة مع دعم AJAX ورسائل التنبيه الفورية
function confirmDeleteMateriau(event, form) {
    if (!confirm('Supprimer ce matériau ?')) {
        event.preventDefault();
        return false;
    }

    event.preventDefault();
    const url = form.action;
    const tokenInput = form.querySelector('input[name="_token"]');
    const token = tokenInput ? tokenInput.value : '';

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(async response => {
        let data = null;
        try {
            data = await response.json();
        } catch (e) {}

        if (response.ok && data && data.success) {
            const tr = form.closest('tr');
            if (tr) {
                tr.style.transition = 'all 0.3s ease';
                tr.style.opacity = '0';
                setTimeout(() => tr.remove(), 300);
            }
            showAlert(data.message || 'Matériau supprimé avec succès.', 'success');
        } else {
            const message = (data && data.message) ? data.message : 'Impossible de supprimer ce matériau : il est déjà utilisé dans le stock MP ou dans des opérations.';
            showAlert(message, 'error');
        }
    })
    .catch(error => {
        console.error('Erreur AJAX, soumission normale du formulaire:', error);
        form.submit();
    });

    return false;
}

// 📢 عرض تنبيهات النظام بتصميم MetalCycle
function showAlert(message, type = 'error') {
    const container = document.getElementById('alertContainer');
    if (!container) return;

    const isSuccess = type === 'success';
    const bg = isSuccess ? '#DCFCE7' : '#FEE2E2';
    const color = isSuccess ? '#15803D' : '#991B1B';
    const border = isSuccess ? '#86EFAC' : '#FCA5A5';
    const icon = isSuccess ? 'fa-circle-check' : 'fa-circle-exclamation';

    container.innerHTML = `
        <div class="alert-box alert-${type}" style="background-color: ${bg}; color: ${color}; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; border: 1px solid ${border}; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: all 0.3s ease;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid ${icon}" style="font-size: 18px;"></i>
                <span>${message}</span>
            </div>
            <button type="button" onclick="this.closest('.alert-box').remove()" style="background: none; border: none; color: ${color}; cursor: pointer; font-size: 18px; line-height: 1; padding: 0 5px;" title="Fermer">&times;</button>
        </div>
    `;

    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
@endsection