@extends('layouts.admin')
@section('title', 'Catégories')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.cat-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.cat-header h1 { margin: 0; }

/* ════ KPI ROW ════ */
.cat-kpi-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
@media (max-width: 900px)  { .cat-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .cat-kpi-row { grid-template-columns: 1fr; } }

.cat-kpi {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: var(--fs-shadow-sm);
    transition: box-shadow .18s;
}
.cat-kpi:hover { box-shadow: var(--fs-shadow); }
.cat-kpi-icon {
    width: 38px; height: 38px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.cat-kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text, #0284C7); }
.cat-kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success); }
.cat-kpi-icon.purple { background: #F3E8FF;                color: #7C3AED; }
.cat-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); }
.cat-kpi-val   { font-size: 24px; font-weight: 700; color: var(--fs-text-primary); line-height: 1; font-family: var(--fs-font-display); }

/* ════ CATEGORY GRID ════ */
.cat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 14px;
}
@media (max-width: 480px) { .cat-grid { grid-template-columns: 1fr; } }

.cat-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 20px;
    box-shadow: var(--fs-shadow-sm);
    transition: box-shadow .18s, border-color .18s;
    display: flex;
    align-items: center;
    gap: 16px;
}
.cat-card:hover {
    box-shadow: var(--fs-shadow);
    border-color: var(--fs-accent-muted);
}

.cat-icon-preview {
    width: 52px; height: 52px;
    border-radius: var(--fs-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
    color: #fff;
}
.cat-info { flex: 1; min-width: 0; }
.cat-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--fs-text-primary);
    margin-bottom: 4px;
}
.cat-meta {
    font-size: 12px;
    color: var(--fs-text-muted);
    display: flex;
    align-items: center;
    gap: 6px;
}
.cat-meta i { font-size: 13px; opacity: .7; }

.cat-actions {
    display: flex;
    gap: 6px;
    flex-shrink: 0;
}
.btn-icon {
    width: 32px; height: 32px;
    border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border);
    background: var(--fs-surface);
    color: var(--fs-text-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    transition: all .15s;
}
.btn-icon:hover        { border-color: var(--fs-accent);  color: var(--fs-accent);  background: var(--fs-accent-muted); }
.btn-icon.danger:hover { border-color: var(--fs-danger, #DC2626); color: var(--fs-danger, #DC2626); background: #FEF2F2; }

/* ════ EMPTY STATE ════ */
.cat-empty {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
    grid-column: 1 / -1;
}
.cat-empty i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .5; }
.cat-empty p { font-size: 13px; margin: 0 0 16px; }

/* ════ MODAL ════ */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.4);
    backdrop-filter: blur(2px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity .25s;
}
.modal-overlay.open {
    opacity: 1;
    pointer-events: all;
}
.modal-dialog {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 28px;
    max-width: 460px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: translateY(8px);
    transition: transform .25s;
}
.modal-overlay.open .modal-dialog {
    transform: translateY(0);
}
.modal-dialog h2 {
    margin: 0 0 20px;
    font-size: 17px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.modal-dialog h2 i {
    color: var(--fs-accent);
    font-size: 18px;
}

/* ════ FORM IN MODAL ════ */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 18px;
}
.form-group label {
    font-size: 11px;
    font-weight: 600;
    color: var(--fs-text-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
}
.form-group label .required {
    color: var(--fs-danger, #DC2626);
    margin-left: 2px;
}
.form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 14px;
    outline: none;
    transition: border-color .18s, box-shadow .18s, background .18s;
    box-sizing: border-box;
}
.form-input:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.form-input-color {
    width: 100%;
    height: 42px;
    padding: 4px 8px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    cursor: pointer;
    outline: none;
    transition: border-color .18s;
}
.form-input-color:focus {
    border-color: var(--fs-accent);
}
.form-error {
    font-size: 12px;
    color: var(--fs-danger, #DC2626);
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
}

/* Icon picker helper */
.icon-picker-row {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 8px;
}
.icon-option {
    width: 36px; height: 36px;
    border-radius: var(--fs-radius-sm);
    border: 1.5px solid var(--fs-border);
    background: var(--fs-surface-2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    color: var(--fs-text-muted);
    transition: all .15s;
}
.icon-option:hover {
    border-color: var(--fs-accent);
    color: var(--fs-accent);
    background: var(--fs-accent-muted);
}
.icon-option.selected {
    border-color: var(--fs-accent);
    color: #fff;
    background: var(--fs-accent);
}

/* Modal actions */
.modal-actions {
    display: flex;
    gap: 10px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--fs-border);
}

/* ════ TOAST ════ */
.toast-container {
    position: fixed;
    bottom: 24px; right: 24px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 8px;
    pointer-events: none;
}
.toast {
    min-width: 260px;
    max-width: 360px;
    padding: 12px 16px;
    border-radius: var(--fs-radius-sm);
    font-size: 13px;
    font-weight: 500;
    color: #fff;
    box-shadow: 0 4px 16px rgba(0,0,0,.18);
    display: flex;
    align-items: center;
    gap: 10px;
    pointer-events: all;
    animation: toastIn .3s ease forwards;
}
.toast.success { background: var(--fs-success, #059669); }
.toast.danger  { background: var(--fs-danger, #DC2626); }
@keyframes toastIn  { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
@keyframes toastOut { to { opacity:0; transform:translateY(12px); } }

/* ════ DELETE MODAL ════ */
.delete-modal .modal-dialog { max-width: 400px; }
</style>

{{-- ══ HEADER ══ --}}
<div class="cat-header">
    <div>
        <h1>Catégories</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Gestion des catégories d'intervention</p>
    </div>
    <button class="btn btn-sm" style="background:var(--fs-success);border-color:var(--fs-success);" onclick="openCreateModal()">
        <i class="ti ti-plus"></i> Nouvelle catégorie
    </button>
</div>

{{-- ══ KPIs ══ --}}
<div class="cat-kpi-row">
    <div class="cat-kpi">
        <div class="cat-kpi-icon blue"><i class="ti ti-category"></i></div>
        <div>
            <div class="cat-kpi-label">Total catégories</div>
            <div class="cat-kpi-val" id="kpiTotal">—</div>
        </div>
    </div>
    <div class="cat-kpi">
        <div class="cat-kpi-icon green"><i class="ti ti-clipboard-list"></i></div>
        <div>
            <div class="cat-kpi-label">Total interventions</div>
            <div class="cat-kpi-val" id="kpiInterventions">—</div>
        </div>
    </div>
    <div class="cat-kpi">
        <div class="cat-kpi-icon purple"><i class="ti ti-palette"></i></div>
        <div>
            <div class="cat-kpi-label">Couleurs utilisées</div>
            <div class="cat-kpi-val" id="kpiColors">—</div>
        </div>
    </div>
</div>

{{-- ══ CATEGORIES GRID ══ --}}
<div class="cat-grid" id="catGrid">
    @forelse($categories as $cat)
    <div class="cat-card" data-id="{{ $cat->id }}">
        <div class="cat-icon-preview" style="background: {{ $cat->couleur ?? '#2563eb' }}">
            <i class="ti {{ $cat->icone ?? 'ti-tag' }}"></i>
        </div>
        <div class="cat-info">
            <div class="cat-name">{{ $cat->nom }}</div>
            <div class="cat-meta">
                <i class="ti ti-clipboard-list"></i>
                <span>{{ $cat->interventions_count ?? 0 }} intervention(s)</span>
            </div>
        </div>
        <div class="cat-actions">
            <button class="btn-icon" onclick="openEditModal({{ $cat->id }}, '{{ $cat->nom }}', '{{ $cat->couleur ?? '#2563eb' }}', '{{ $cat->icone ?? 'ti-tag' }}')" title="Modifier">
                <i class="ti ti-edit"></i>
            </button>
            <button class="btn-icon danger" onclick="openDeleteModal({{ $cat->id }}, '{{ $cat->nom }}')" title="Supprimer">
                <i class="ti ti-trash"></i>
            </button>
        </div>
    </div>
    @empty
    <div class="cat-empty">
        <i class="ti ti-category"></i>
        <p>Aucune catégorie enregistrée</p>
        <button class="btn btn-sm" onclick="openCreateModal()">
            <i class="ti ti-plus"></i> Ajouter une catégorie
        </button>
    </div>
    @endforelse
</div>

{{-- ══ CREATE / EDIT MODAL ══ --}}
<div class="modal-overlay" id="categoryModal">
    <div class="modal-dialog">
        <h2 id="modalTitle">
            <i class="ti ti-category"></i>
            <span>Nouvelle catégorie</span>
        </h2>
        <form id="categoryForm" method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div id="methodField"></div>

            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" id="inputNom" class="form-input" placeholder="Ex: Plomberie" required>
                <div class="form-error" id="errorNom" style="display:none"></div>
            </div>

            <div class="form-group">
                <label>Icône</label>
                <input type="hidden" name="icone" id="inputIcone" value="ti-tag">
                <div class="icon-picker-row" id="iconPicker">
                    <button type="button" class="icon-option selected" data-icon="ti-tag"><i class="ti ti-tag"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-tool"><i class="ti ti-tool"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-wrench"><i class="ti ti-wrench"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-plug-connected"><i class="ti ti-plug-connected"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-bolt"><i class="ti ti-bolt"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-droplet"><i class="ti ti-droplet"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-home"><i class="ti ti-home"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-building"><i class="ti ti-building"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-settings"><i class="ti ti-settings"></i></button>
                    <button type="button" class="icon-option" data-icon="ti-devices"><i class="ti ti-devices"></i></button>
                </div>
            </div>

            <div class="form-group">
                <label>Couleur</label>
                <input type="color" name="couleur" id="inputCouleur" class="form-input-color" value="#2563eb">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn" style="background:var(--fs-success);border-color:var(--fs-success);">
                    <i class="ti ti-device-floppy"></i> <span id="submitLabel">Créer</span>
                </button>
                <button type="button" class="btn btn-ghost" onclick="closeCategoryModal()">
                    <i class="ti ti-x"></i> Annuler
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══ DELETE CONFIRMATION MODAL ══ --}}
<div class="modal-overlay delete-modal" id="deleteModal">
    <div class="modal-dialog">
        <h2><i class="ti ti-alert-triangle" style="color:#DC2626"></i> Confirmer la suppression</h2>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:0 0 20px;line-height:1.5">
            Êtes-vous sûr de vouloir supprimer la catégorie <strong id="deleteCatName"></strong> ? Cette action est irréversible.
        </p>
        <div class="modal-actions" style="border-top:none;padding-top:0;margin-top:0">
            <form id="deleteForm" method="POST" style="margin:0">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="ti ti-trash"></i> Supprimer
                </button>
            </form>
            <button type="button" class="btn btn-ghost btn-sm" onclick="closeDeleteModal()">Annuler</button>
        </div>
    </div>
</div>

{{-- ══ TOAST CONTAINER ══ --}}
<div class="toast-container" id="toastContainer"></div>

@push('scripts')
<script>
(function () {
'use strict';

const $ = (s, ctx = document) => ctx.querySelector(s);
const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];

/* ── Toast helper ── */
function showToast(msg, type = 'info') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    const icon = type === 'success' ? 'ti-circle-check' : type === 'danger' ? 'ti-alert-circle' : 'ti-info-circle';
    t.innerHTML = `<i class="ti ${icon}"></i><span>${msg}</span>`;
    $('#toastContainer').appendChild(t);
    setTimeout(() => {
        t.style.animation = 'toastOut .3s ease forwards';
        setTimeout(() => t.remove(), 300);
    }, 3500);
}

/* ── UPDATE KPIs ── */
function updateKPIs() {
    const cards = $$('.cat-card[data-id]');
    let total = cards.length;
    let totalInterventions = 0;
    const colorsSet = new Set();

    cards.forEach(card => {
        const metaText = card.querySelector('.cat-meta span')?.textContent || '0';
        const count = parseInt(metaText) || 0;
        totalInterventions += count;

        const iconEl = card.querySelector('.cat-icon-preview');
        if (iconEl) {
            const bg = iconEl.style.background;
            if (bg) colorsSet.add(bg);
        }
    });

    $('#kpiTotal').textContent = total;
    $('#kpiInterventions').textContent = totalInterventions;
    $('#kpiColors').textContent = colorsSet.size;
}

/* ── CATEGORY MODAL ── */
let isEditMode = false;
let editCategoryId = null;

function openCreateModal() {
    isEditMode = false;
    editCategoryId = null;

    $('#modalTitle span').textContent = 'Nouvelle catégorie';
    $('#submitLabel').textContent = 'Créer';
    $('#categoryForm').action = '{{ route("admin.categories.store") }}';
    $('#methodField').innerHTML = '';

    $('#inputNom').value = '';
    $('#inputCouleur').value = '#2563eb';
    $('#inputIcone').value = 'ti-tag';

    // Reset icon selection
    $$('#iconPicker .icon-option').forEach(btn => btn.classList.remove('selected'));
    const defaultIcon = $('#iconPicker [data-icon="ti-tag"]');
    if (defaultIcon) defaultIcon.classList.add('selected');

    $('#errorNom').style.display = 'none';

    $('#categoryModal').classList.add('open');
    $('#inputNom').focus();
}

function openEditModal(id, nom, couleur, icone) {
    isEditMode = true;
    editCategoryId = id;

    $('#modalTitle span').textContent = 'Modifier la catégorie';
    $('#submitLabel').textContent = 'Enregistrer';
    $('#categoryForm').action = `/admin/categories/${id}`;
    $('#methodField').innerHTML = '@method("PUT")';

    $('#inputNom').value = nom;
    $('#inputCouleur').value = couleur || '#2563eb';
    $('#inputIcone').value = icone || 'ti-tag';

    // Set icon selection
    $$('#iconPicker .icon-option').forEach(btn => {
        btn.classList.toggle('selected', btn.dataset.icon === (icone || 'ti-tag'));
    });

    $('#errorNom').style.display = 'none';

    $('#categoryModal').classList.add('open');
    $('#inputNom').focus();
}

function closeCategoryModal() {
    $('#categoryModal').classList.remove('open');
    isEditMode = false;
    editCategoryId = null;
}

/* ── ICON PICKER ── */
$$('#iconPicker .icon-option').forEach(btn => {
    btn.addEventListener('click', () => {
        $$('#iconPicker .icon-option').forEach(b => b.classList.remove('selected'));
        btn.classList.add('selected');
        $('#inputIcone').value = btn.dataset.icon;
    });
});

/* ── CLOSE MODAL ON BACKDROP CLICK ── */
$('#categoryModal').addEventListener('click', e => {
    if (e.target === $('#categoryModal')) closeCategoryModal();
});

/* ── CLOSE MODAL ON ESCAPE ── */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        if ($('#categoryModal').classList.contains('open')) closeCategoryModal();
        if ($('#deleteModal').classList.contains('open')) closeDeleteModal();
    }
});

/* ── DELETE MODAL ── */
let deleteCatId = null;

function openDeleteModal(id, nom) {
    deleteCatId = id;
    $('#deleteCatName').textContent = nom;
    $('#deleteForm').action = `/admin/categories/${id}`;
    $('#deleteModal').classList.add('open');
}

function closeDeleteModal() {
    $('#deleteModal').classList.remove('open');
    deleteCatId = null;
}

$('#deleteModal').addEventListener('click', e => {
    if (e.target === $('#deleteModal')) closeDeleteModal();
});

/* ── SHOW TOASTS FROM SESSION ── */
@if(session('success'))
    showToast('{{ session('success') }}', 'success');
@endif
@if(session('error'))
    showToast('{{ session('error') }}', 'danger');
@endif

/* ── VALIDATION ERRORS ── */
@if($errors->any())
    @if($errors->has('nom'))
        openCreateModal();
        $('#inputNom').value = '{{ old('nom') }}';
        $('#inputIcone').value = '{{ old('icone', 'ti-tag') }}';
        $('#inputCouleur').value = '{{ old('couleur', '#2563eb') }}';
        $('#errorNom').textContent = '{{ $errors->first('nom') }}';
        $('#errorNom').style.display = 'flex';
    @endif
@endif

/* ── INIT ── */
updateKPIs();

// Expose functions to global scope for onclick handlers
window.openCreateModal = openCreateModal;
window.openEditModal = openEditModal;
window.closeCategoryModal = closeCategoryModal;
window.openDeleteModal = openDeleteModal;
window.closeDeleteModal = closeDeleteModal;

})();
</script>
@endpush
@endsection
