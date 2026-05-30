@extends('layouts.admin')
@section('title', 'Clients')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.client-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.client-header h1 { margin: 0; }
.client-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

/* ════ KPI ROW ════ */
.client-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
@media (max-width: 900px)  { .client-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .client-kpi-row { grid-template-columns: 1fr 1fr; gap:8px; } }

.client-kpi {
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
.client-kpi:hover { box-shadow: var(--fs-shadow); }
.client-kpi-icon {
    width: 38px; height: 38px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.client-kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text, #0284C7); }
.client-kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success); }
.client-kpi-icon.amber  { background: var(--fs-warning-bg);   color: var(--fs-warning-text); }
.client-kpi-icon.purple { background: #F3E8FF;                color: #7C3AED; }
.client-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); }
.client-kpi-val   { font-size: 24px; font-weight: 700; color: var(--fs-text-primary); line-height: 1; font-family: var(--fs-font-display); }
.client-kpi-val.green  { color: var(--fs-success); }
.client-kpi-val.amber  { color: var(--fs-warning-text); }

/* ════ TOOLBAR ════ */
.client-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 18px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow-sm);
}
.client-search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
}
.client-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light);
    font-size: 15px;
    pointer-events: none;
}
.client-search {
    width: 100%;
    padding: 9px 12px 9px 36px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 13px;
    outline: none;
    transition: border-color .18s, box-shadow .18s;
}
.client-search:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.client-select {
    padding: 9px 12px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-muted);
    font-size: 13px;
    outline: none;
    cursor: pointer;
    transition: border-color .18s;
}
.client-select:focus { border-color: var(--fs-accent); }

/* ════ TABLE CARD ════ */
.client-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
}
.client-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.client-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.client-table thead tr {
    background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border);
}
.client-table th {
    padding: 11px 14px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fs-text-muted);
    white-space: nowrap;
}
.client-table th.sortable { cursor: pointer; user-select: none; }
.client-table th.sortable:hover { color: var(--fs-accent); }
.client-table th.sortable .sort-icon { margin-left: 4px; opacity: .4; font-size: 10px; }
.client-table th.sorted { color: var(--fs-accent); }
.client-table th.sorted .sort-icon { opacity: 1; }

.client-table tbody tr {
    border-bottom: 1px solid var(--fs-border);
    transition: background .14s;
}
.client-table tbody tr:last-child { border-bottom: none; }
.client-table tbody tr:hover { background: var(--fs-surface-2); }

.client-table td {
    padding: 13px 14px;
    color: var(--fs-text-primary);
    vertical-align: middle;
}

/* Client avatar */
.client-avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: var(--fs-accent-muted);
    color: var(--fs-accent);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
    margin-right: 10px;
}

/* Action buttons */
.action-group { display: flex; gap: 6px; align-items: center; }
.btn-icon {
    width: 30px; height: 30px;
    border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border-2, var(--fs-border));
    background: var(--fs-surface);
    color: var(--fs-text-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    transition: all .15s;
}
.btn-icon:hover        { border-color: var(--fs-accent);  color: var(--fs-accent);  background: var(--fs-accent-muted); }
.btn-icon.danger:hover { border-color: var(--fs-danger, #DC2626); color: var(--fs-danger, #DC2626); background: #FEF2F2; }

/* Intervention count badge */
.intervention-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    background: var(--fs-info-bg);
    color: var(--fs-info-text, #0284C7);
    white-space: nowrap;
}
.intervention-badge.zero {
    background: var(--fs-surface-2);
    color: var(--fs-text-light);
}

/* ════ EMPTY STATE ════ */
.client-empty {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
}
.client-empty i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .5; }
.client-empty p { font-size: 13px; margin: 0 0 16px; }

/* ════ PAGINATION ════ */
.client-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px 18px;
    border-top: 1px solid var(--fs-border);
}
.pagination-info { font-size: 12px; color: var(--fs-text-muted); }

/* ════ DELETE MODAL ════ */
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
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal-dialog {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 24px;
    max-width: 420px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: translateY(8px);
    transition: transform .25s;
}
.modal-overlay.open .modal-dialog { transform: translateY(0); }
.modal-dialog h3 { margin: 0 0 8px; font-size: 16px; }
.modal-dialog p { color: var(--fs-text-muted); font-size: 13px; margin: 0 0 20px; line-height: 1.5; }
.modal-actions { display: flex; gap: 10px; justify-content: flex-end; }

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
.toast.info    { background: var(--fs-accent); }
@keyframes toastIn  { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
@keyframes toastOut { to { opacity:0; transform:translateY(12px); } }

/* ════ RESPONSIVE ════ */
@media (max-width: 768px) {
    .hide-md { display: none !important; }
    .client-table th, .client-table td { padding: 10px 10px; }
}
</style>

{{-- ══ HEADER ══ --}}
<div class="client-header">
    <div>
        <h1>Clients</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Gestion des clients et suivi des interventions</p>
    </div>
    <div class="client-header-actions">
        <button class="btn btn-outline btn-sm" id="btnExport">
            <i class="ti ti-download"></i> Exporter
        </button>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-sm" style="background:var(--fs-success);border-color:var(--fs-success);">
            <i class="ti ti-plus"></i> Nouveau client
        </a>
    </div>
</div>

{{-- ══ KPIs ══ --}}
<div class="client-kpi-row">
    <div class="client-kpi">
        <div class="client-kpi-icon blue"><i class="ti ti-users"></i></div>
        <div>
            <div class="client-kpi-label">Total clients</div>
            <div class="client-kpi-val" id="kpiTotal">—</div>
        </div>
    </div>
    <div class="client-kpi">
        <div class="client-kpi-icon purple"><i class="ti ti-map-pin"></i></div>
        <div>
            <div class="client-kpi-label">Villes couvertes</div>
            <div class="client-kpi-val" id="kpiVilles">—</div>
        </div>
    </div>
    <div class="client-kpi">
        <div class="client-kpi-icon amber"><i class="ti ti-clipboard-list"></i></div>
        <div>
            <div class="client-kpi-label">Total interventions</div>
            <div class="client-kpi-val amber" id="kpiInterventions">—</div>
        </div>
    </div>
    <div class="client-kpi">
        <div class="client-kpi-icon green"><i class="ti ti-phone"></i></div>
        <div>
            <div class="client-kpi-label">Avec téléphone</div>
            <div class="client-kpi-val green" id="kpiPhone">—</div>
        </div>
    </div>
</div>

{{-- ══ TOOLBAR ══ --}}
<div class="client-toolbar">
    <div class="client-search-wrap">
        <i class="ti ti-search"></i>
        <input type="text" id="clientSearch" class="client-search" placeholder="Rechercher par nom, CIN, téléphone, ville…" autocomplete="off" value="{{ request('search') }}">
    </div>
    <select id="filterVille" class="client-select">
        <option value="">Toutes les villes</option>
        @foreach($villes as $ville)
            <option value="{{ $ville }}" {{ request('ville') == $ville ? 'selected' : '' }}>{{ $ville }}</option>
        @endforeach
    </select>
    <button id="btnReset" class="btn btn-ghost btn-sm" type="button" title="Réinitialiser les filtres">
        <i class="ti ti-filter-off"></i>
    </button>
</div>

{{-- ══ TABLE ══ --}}
<div class="client-card">
    <div class="client-table-wrap">
        <table class="client-table" id="clientTable">
            <thead>
                <tr>
                    <th class="sortable sorted" data-col="nom">Client <span class="sort-icon ti ti-chevron-up"></span></th>
                    <th class="sortable hide-md" data-col="cin">CIN <span class="sort-icon ti ti-selector"></span></th>
                    <th class="hide-md">Téléphone</th>
                    <th class="sortable hide-md" data-col="ville">Ville <span class="sort-icon ti ti-selector"></span></th>
                    <th class="sortable" data-col="interventions">Interventions <span class="sort-icon ti ti-selector"></span></th>
                    <th style="width:100px;text-align:center">Actions</th>
                </tr>
            </thead>
            <tbody id="clientTbody">
                @forelse($clients as $client)
                <tr data-id="{{ $client->id }}"
                    data-nom="{{ strtolower($client->nom_complet) }}"
                    data-cin="{{ strtolower($client->cin ?? '') }}"
                    data-tel="{{ $client->telephone ?? '' }}"
                    data-ville="{{ strtolower($client->ville ?? '') }}"
                    data-interventions="{{ $client->interventions_count ?? 0 }}">
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <span class="client-avatar">{{ strtoupper(substr($client->nom_complet, 0, 1)) }}</span>
                            <div>
                                <div style="font-weight:600">{{ $client->nom_complet }}</div>
                                @if($client->email)
                                <div style="color:var(--fs-text-light);font-size:12px">{{ $client->email }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="hide-md">
                        <span style="font-family:monospace;font-size:12px;color:var(--fs-text-muted)">{{ $client->cin ?? '—' }}</span>
                    </td>
                    <td class="hide-md">
                        @if($client->telephone)
                            <span style="display:inline-flex;align-items:center;gap:4px;font-size:12px">
                                <i class="ti ti-phone" style="font-size:12px;color:var(--fs-text-light)"></i>
                                {{ $client->telephone }}
                            </span>
                        @else
                            <span style="color:var(--fs-text-light)">—</span>
                        @endif
                    </td>
                    <td class="hide-md">{{ $client->ville ?? '—' }}</td>
                    <td>
                        <span class="intervention-badge {{ ($client->interventions_count ?? 0) === 0 ? 'zero' : '' }}">
                            <i class="ti ti-clipboard-list" style="font-size:11px"></i>
                            {{ $client->interventions_count ?? 0 }}
                        </span>
                    </td>
                    <td>
                        <div class="action-group" style="justify-content:center">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn-icon" title="Modifier">
                                <i class="ti ti-edit"></i>
                            </a>
                            <button class="btn-icon danger btn-delete" data-id="{{ $client->id }}" data-name="{{ $client->nom_complet }}" title="Supprimer" type="button">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="6">
                        <div class="client-empty">
                            <i class="ti ti-user-off"></i>
                            <p>Aucun client enregistré</p>
                            <a href="{{ route('admin.clients.create') }}" class="btn btn-sm">
                                <i class="ti ti-plus"></i> Ajouter un client
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination info --}}
    <div class="client-pagination">
        <div class="pagination-info" id="paginationInfo">
            Affichage de <strong id="visibleCount">{{ $clients->count() }}</strong>
            sur <strong>{{ $clients->count() }}</strong> client(s)
        </div>
    </div>
</div>

{{-- ══ DELETE CONFIRMATION MODAL ══ --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-dialog">
        <h3><i class="ti ti-alert-triangle" style="color:#DC2626;margin-right:6px"></i>Confirmer la suppression</h3>
        <p>Êtes-vous sûr de vouloir supprimer le client <strong id="deleteClientName"></strong> ? Cette action est irréversible et supprimera également toutes ses interventions associées.</p>
        <div class="modal-actions">
            <button class="btn btn-ghost btn-sm" id="btnCancelDelete" type="button">Annuler</button>
            <form id="deleteForm" method="POST" style="margin:0">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" type="submit">
                    <i class="ti ti-trash"></i> Supprimer
                </button>
            </form>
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

let searchQuery = '{{ request('search') }}';
let filterVille = '{{ request('ville') }}';
let sortCol = 'nom', sortDir = 'asc';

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

/* ── FILTER & SORT ── */
function applyFilters() {
    const rows = $$('#clientTbody tr[data-id]');
    let visibleCount = 0;
    let totalInterventions = 0;
    const villesSet = new Set();
    let phoneCount = 0;

    // Filter
    const filteredRows = rows.filter(r => {
        const nom  = r.dataset.nom || '';
        const cin  = r.dataset.cin || '';
        const tel  = r.dataset.tel || '';
        const ville = r.dataset.ville || '';

        if (searchQuery) {
            const q = searchQuery.toLowerCase();
            if (!nom.includes(q) && !cin.includes(q) && !tel.includes(q) && !ville.includes(q)) return false;
        }
        if (filterVille && ville !== filterVille.toLowerCase()) return false;
        return true;
    });

    // Sort
    filteredRows.sort((a, b) => {
        let va = '', vb = '';
        switch (sortCol) {
            case 'nom':           va = a.dataset.nom;           vb = b.dataset.nom;           break;
            case 'cin':           va = a.dataset.cin;           vb = b.dataset.cin;           break;
            case 'ville':         va = a.dataset.ville;         vb = b.dataset.ville;         break;
            case 'interventions': va = a.dataset.interventions; vb = b.dataset.interventions; break;
        }
        if (sortCol === 'interventions') {
            return sortDir === 'asc' ? parseInt(va) - parseInt(vb) : parseInt(vb) - parseInt(va);
        }
        return sortDir === 'asc' ? va.localeCompare(vb) : vb.localeCompare(va);
    });

    // Hide all, show filtered
    rows.forEach(r => r.style.display = 'none');
    filteredRows.forEach(r => {
        r.style.display = '';
        visibleCount++;
        totalInterventions += parseInt(r.dataset.interventions || 0);
        if (r.dataset.ville) villesSet.add(r.dataset.ville);
        if (r.dataset.tel && r.dataset.tel !== '—') phoneCount++;
    });

    // Update empty state
    const emptyRow = $('#emptyRow');
    if (emptyRow) emptyRow.style.display = filteredRows.length === 0 ? '' : 'none';

    // Update KPIs
    $('#kpiTotal').textContent = rows.length;
    $('#kpiVilles').textContent = villesSet.size;
    $('#kpiInterventions').textContent = totalInterventions;
    $('#kpiPhone').textContent = phoneCount;
    $('#visibleCount').textContent = filteredRows.length;

    // Update pagination info
    $('#paginationInfo').innerHTML = `Affichage de <strong>${filteredRows.length}</strong> sur <strong>${rows.length}</strong> client(s)`;
}

/* ── SEARCH ── */
let searchTimer;
$('#clientSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        searchQuery = e.target.value.trim();
        applyFilters();
    }, 250);
});

/* ── FILTER VILLE ── */
$('#filterVille').addEventListener('change', e => {
    filterVille = e.target.value;
    applyFilters();
});

/* ── RESET ── */
$('#btnReset').addEventListener('click', () => {
    searchQuery = ''; filterVille = '';
    $('#clientSearch').value = '';
    $('#filterVille').value = '';
    applyFilters();
});

/* ── SORT ── */
$$('.client-table th.sortable').forEach(th => {
    th.addEventListener('click', () => {
        const col = th.dataset.col;
        if (sortCol === col) {
            sortDir = sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            sortCol = col;
            sortDir = 'asc';
        }
        // Update header icons
        $$('.client-table th.sortable').forEach(t => {
            t.classList.remove('sorted');
            const icon = t.querySelector('.sort-icon');
            if (icon) icon.className = 'sort-icon ti ti-selector';
        });
        th.classList.add('sorted');
        const icon = th.querySelector('.sort-icon');
        if (icon) icon.className = `sort-icon ti ${sortDir === 'asc' ? 'ti-chevron-up' : 'ti-chevron-down'}`;

        applyFilters();
    });
});

/* ── DELETE MODAL ── */
let deleteClientId = null;
const modal = $('#deleteModal');

document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-delete');
    if (btn) {
        deleteClientId = btn.dataset.id;
        $('#deleteClientName').textContent = btn.dataset.name;
        modal.classList.add('open');
    }
});

$('#btnCancelDelete').addEventListener('click', () => {
    modal.classList.remove('open');
    deleteClientId = null;
});

modal.addEventListener('click', e => {
    if (e.target === modal) {
        modal.classList.remove('open');
        deleteClientId = null;
    }
});

// Update delete form action
modal.addEventListener('open', () => {
    // This is handled in the click event
});
const deleteFormObserver = new MutationObserver(() => {
    if (deleteClientId && modal.classList.contains('open')) {
        $('#deleteForm').action = `/admin/clients/${deleteClientId}`;
    }
});
if ($('#deleteForm')) {
    deleteFormObserver.observe($('#deleteForm'), { attributes: true, childList: true, subtree: true });
}

// Override: set form action when opening modal
const originalOpen = modal.classList.add;
// Simple approach: update form action on delete button click
document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-delete');
    if (btn) {
        const id = btn.dataset.id;
        $('#deleteForm').action = `/admin/clients/${id}`;
    }
});

/* ── EXPORT CSV ── */
$('#btnExport').addEventListener('click', () => {
    const rows = $$('#clientTbody tr[data-id]').filter(r => r.style.display !== 'none');
    const header = ['Nom complet','Email','CIN','Téléphone','Ville','Interventions'];
    const lines = [header];

    rows.forEach(r => {
        const nameCell = r.querySelector('td:first-child');
        const name = nameCell?.querySelector('div > div:first-child')?.textContent.trim() ?? '';
        const email = nameCell?.querySelector('div > div:last-child')?.textContent.trim() ?? '';
        const cin = r.querySelector('td:nth-child(2)')?.textContent.trim() ?? '';
        const tel = r.querySelector('td:nth-child(3)')?.textContent.trim() ?? '';
        const ville = r.querySelector('td:nth-child(4)')?.textContent.trim() ?? '';
        const interventions = r.dataset.interventions ?? '0';

        lines.push([name, email, cin, tel, ville, interventions]);
    });

    const csv = lines.map(l => l.map(v => `"${v.replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `clients_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    showToast('Export CSV prêt', 'success');
});

/* ── SHOW SUCCESS/ERROR TOASTS FROM SESSION ── */
@if(session('success'))
    showToast('{{ session('success') }}', 'success');
@endif
@if(session('error'))
    showToast('{{ session('error') }}', 'danger');
@endif

/* ── INIT ── */
applyFilters();

})();
</script>
@endpush
@endsection
