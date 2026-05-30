@extends('layouts.admin')
@section('title', 'Stock')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.stock-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.stock-header h1 { margin: 0; }
.stock-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

/* ════ KPI ROW ════ */
.stock-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
@media (max-width: 900px)  { .stock-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .stock-kpi-row { grid-template-columns: 1fr 1fr; gap:8px; } }

.stock-kpi {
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
.stock-kpi:hover { box-shadow: var(--fs-shadow); }
.stock-kpi-icon {
    width: 38px; height: 38px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.stock-kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text, #0284C7); }
.stock-kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success); }
.stock-kpi-icon.red    { background: #FEF2F2;                color: #DC2626; }
.stock-kpi-icon.amber  { background: var(--fs-warning-bg);   color: var(--fs-warning-text); }
.stock-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); }
.stock-kpi-val   { font-size: 24px; font-weight: 700; color: var(--fs-text-primary); line-height: 1; font-family: var(--fs-font-display); }
.stock-kpi-val.green { color: var(--fs-success); }
.stock-kpi-val.red   { color: #DC2626; }
.stock-kpi-val.amber { color: var(--fs-warning-text); }

/* ════ ALERT BANNER ════ */
.alert-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    border-left: 4px solid #DC2626;
    border-radius: var(--fs-radius);
    margin-bottom: 16px;
    font-size: 13px;
    color: #991B1B;
    font-weight: 500;
}
.alert-banner i { font-size: 18px; flex-shrink: 0; }

/* ════ TOOLBAR ════ */
.stock-toolbar {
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
.stock-search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
}
.stock-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light);
    font-size: 15px;
    pointer-events: none;
}
.stock-search {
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
.stock-search:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.stock-select {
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
.stock-select:focus { border-color: var(--fs-accent); }

/* ════ TABLE CARD ════ */
.stock-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
}
.stock-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.stock-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.stock-table thead tr {
    background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border);
}
.stock-table th {
    padding: 11px 14px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fs-text-muted);
    white-space: nowrap;
}
.stock-table th.sortable { cursor: pointer; user-select: none; }
.stock-table th.sortable:hover { color: var(--fs-accent); }
.stock-table th.sortable .sort-icon { margin-left: 4px; opacity: .4; font-size: 10px; }
.stock-table th.sorted { color: var(--fs-accent); }
.stock-table th.sorted .sort-icon { opacity: 1; }

.stock-table tbody tr {
    border-bottom: 1px solid var(--fs-border);
    transition: background .14s;
}
.stock-table tbody tr:last-child { border-bottom: none; }
.stock-table tbody tr:hover { background: var(--fs-surface-2); }
.stock-table tbody tr.row-alert {
    background: #FFF5F5;
    border-left: 3px solid #DC2626;
}
.stock-table tbody tr.row-alert:hover { background: #FEE2E2; }

.stock-table td {
    padding: 13px 14px;
    color: var(--fs-text-primary);
    vertical-align: middle;
}

/* Stock status badge */
.stock-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}
.stock-status.normal  { background: var(--fs-success-bg); color: var(--fs-success); }
.stock-status.alert   { background: #FEF2F2;              color: #DC2626; }
.stock-status.rupture { background: #FEF2F2;              color: #991B1B; }

.stock-qty { font-weight: 700; font-size: 14px; }
.stock-qty.normal  { color: var(--fs-success); }
.stock-qty.alert   { color: #DC2626; }
.stock-qty.rupture { color: #991B1B; }

/* Action buttons */
.action-group { display: flex; gap: 6px; align-items: center; }
.btn-icon {
    width: 30px; height: 30px;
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
.btn-icon.success:hover{ border-color: var(--fs-success); color: var(--fs-success); background: var(--fs-success-bg); }

/* ════ EMPTY STATE ════ */
.stock-empty {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
}
.stock-empty i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .5; }
.stock-empty p { font-size: 13px; margin: 0 0 16px; }

/* ════ PAGINATION ════ */
.stock-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px 18px;
    border-top: 1px solid var(--fs-border);
}
.pagination-info { font-size: 12px; color: var(--fs-text-muted); }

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
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal-dialog {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 28px;
    max-width: 440px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: translateY(8px);
    transition: transform .25s;
}
.modal-overlay.open .modal-dialog { transform: translateY(0); }
.modal-dialog h2 {
    margin: 0 0 20px;
    font-size: 17px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.modal-dialog h2 i { color: var(--fs-accent); font-size: 18px; }

/* Form in modal */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}
.form-group label {
    font-size: 11px;
    font-weight: 600;
    color: var(--fs-text-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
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
    transition: border-color .18s;
    box-sizing: border-box;
}
.form-input:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
}
.modal-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid var(--fs-border);
}
.operation-btns {
    display: flex;
    gap: 8px;
    margin-bottom: 12px;
}
.op-btn {
    flex: 1;
    padding: 10px;
    border: 2px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-muted);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .15s;
    text-align: center;
}
.op-btn:hover { border-color: var(--fs-accent); color: var(--fs-accent); }
.op-btn.active.add    { border-color: var(--fs-success); background: var(--fs-success-bg); color: var(--fs-success); }
.op-btn.active.remove { border-color: #DC2626; background: #FEF2F2; color: #DC2626; }

/* Current stock info */
.current-stock-info {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    background: var(--fs-surface-2);
    border-radius: var(--fs-radius-sm);
    font-size: 13px;
    color: var(--fs-text-muted);
    margin-bottom: 16px;
}
.current-stock-info strong { color: var(--fs-text-primary); }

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

@media (max-width: 768px) {
    .hide-md { display: none !important; }
    .stock-table th, .stock-table td { padding: 10px 10px; }
}
</style>

{{-- ══ HEADER ══ --}}
<div class="stock-header">
    <div>
        <h1>Gestion du stock</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Suivi des pièces détachées et niveaux d'alerte</p>
    </div>
    <div class="stock-header-actions">
        <button class="btn btn-outline btn-sm" id="btnExport">
            <i class="ti ti-download"></i> Exporter
        </button>
        <a href="{{ route('admin.stock.create') }}" class="btn btn-sm" style="background:var(--fs-success);border-color:var(--fs-success);">
            <i class="ti ti-plus"></i> Nouvelle pièce
        </a>
    </div>
</div>

{{-- ══ KPIs ══ --}}
<div class="stock-kpi-row">
    <div class="stock-kpi">
        <div class="stock-kpi-icon blue"><i class="ti ti-package"></i></div>
        <div>
            <div class="stock-kpi-label">Total pièces</div>
            <div class="stock-kpi-val" id="kpiTotal">—</div>
        </div>
    </div>
    <div class="stock-kpi">
        <div class="stock-kpi-icon green"><i class="ti ti-check"></i></div>
        <div>
            <div class="stock-kpi-label">Stock normal</div>
            <div class="stock-kpi-val green" id="kpiNormal">—</div>
        </div>
    </div>
    <div class="stock-kpi">
        <div class="stock-kpi-icon red"><i class="ti ti-alert-triangle"></i></div>
        <div>
            <div class="stock-kpi-label">En alerte</div>
            <div class="stock-kpi-val red" id="kpiAlert">—</div>
        </div>
    </div>
    <div class="stock-kpi">
        <div class="stock-kpi-icon amber"><i class="ti ti-coin"></i></div>
        <div>
            <div class="stock-kpi-label">Valeur totale</div>
            <div class="stock-kpi-val amber" id="kpiValeur">—</div>
        </div>
    </div>
</div>

{{-- ══ ALERT BANNER ══ --}}
@php $alertesPieces = $pieces->filter(fn($p) => $p->isEnAlerte()); @endphp
@if($alertesPieces->count())
<div class="alert-banner" id="alertBanner">
    <i class="ti ti-alert-triangle"></i>
    <span>
        <strong>Alerte stock !</strong>
        {{ $alertesPieces->count() }} pièce(s) en alerte :
        {{ $alertesPieces->pluck('designation')->join(', ') }}
    </span>
</div>
@endif

{{-- ══ TOOLBAR ══ --}}
<div class="stock-toolbar">
    <div class="stock-search-wrap">
        <i class="ti ti-search"></i>
        <input type="text" id="stockSearch" class="stock-search" placeholder="Rechercher par référence, désignation, fournisseur…" autocomplete="off">
    </div>
    <select id="filterStatus" class="stock-select">
        <option value="">Tous les statuts</option>
        <option value="normal">Stock normal</option>
        <option value="alert">En alerte</option>
        <option value="rupture">Rupture de stock</option>
    </select>
    <button id="btnReset" class="btn btn-ghost btn-sm" type="button" title="Réinitialiser les filtres">
        <i class="ti ti-filter-off"></i>
    </button>
</div>

{{-- ══ TABLE ══ --}}
<div class="stock-card">
    <div class="stock-table-wrap">
        <table class="stock-table" id="stockTable">
            <thead>
                <tr>
                    <th class="sortable sorted" data-col="reference">Référence <span class="sort-icon ti ti-chevron-up"></span></th>
                    <th class="sortable" data-col="designation">Désignation <span class="sort-icon ti ti-selector"></span></th>
                    <th class="hide-md">Catégorie</th>
                    <th class="sortable" data-col="quantite">En stock <span class="sort-icon ti ti-selector"></span></th>
                    <th class="hide-md">Seuil alerte</th>
                    <th class="sortable hide-md" data-col="prix">Prix unitaire <span class="sort-icon ti ti-selector"></span></th>
                    <th>Statut</th>
                    <th style="width:130px;text-align:center">Actions</th>
                </tr>
            </thead>
            <tbody id="stockTbody">
                @forelse($pieces as $p)
                @php
                    $statusClass = '';
                    $qtyClass = '';
                    if ($p->quantite_stock <= 0) {
                        $statusClass = 'rupture';
                        $qtyClass = 'rupture';
                    } elseif ($p->isEnAlerte()) {
                        $statusClass = 'alert';
                        $qtyClass = 'alert';
                    } else {
                        $statusClass = 'normal';
                        $qtyClass = 'normal';
                    }
                @endphp
                <tr data-id="{{ $p->id }}"
                    data-reference="{{ strtolower($p->reference) }}"
                    data-designation="{{ strtolower($p->designation) }}"
                    data-fournisseur="{{ strtolower($p->fournisseur ?? '') }}"
                    data-quantite="{{ $p->quantite_stock }}"
                    data-prix="{{ $p->prix_unitaire }}"
                    data-status="{{ $statusClass }}"
                    data-route-ajuster="{{ route('admin.stock.ajuster', $p) }}"
                    class="{{ $statusClass === 'alert' || $statusClass === 'rupture' ? 'row-alert' : '' }}">
                    <td>
                        <span style="font-family:monospace;font-size:12px;font-weight:500">{{ $p->reference }}</span>
                    </td>
                    <td>
                        <div style="font-weight:600">{{ $p->designation }}</div>
                        @if($p->fournisseur)
                            <div style="font-size:11px;color:var(--fs-text-light)">{{ $p->fournisseur }}</div>
                        @endif
                    </td>
                    <td class="hide-md">{{ $p->categorie ?? '—' }}</td>
                    <td>
                        <span class="stock-qty {{ $qtyClass }}">{{ $p->quantite_stock }}</span>
                    </td>
                    <td class="hide-md">{{ $p->seuil_alerte }}</td>
                    <td class="hide-md">{{ number_format($p->prix_unitaire, 2) }} DH</td>
                    <td>
                        <span class="stock-status {{ $statusClass }}">
                            @if($statusClass === 'normal')
                                <i class="ti ti-check"></i> Normal
                            @elseif($statusClass === 'alert')
                                <i class="ti ti-alert-triangle"></i> Alerte
                            @else
                                <i class="ti ti-alert-circle"></i> Rupture
                            @endif
                        </span>
                    </td>
                    <td>
                        <div class="action-group" style="justify-content:center">
                            <button class="btn-icon success btn-ajuster" data-id="{{ $p->id }}" title="Ajuster le stock" type="button">
                                <i class="ti ti-arrows-exchange"></i>
                            </button>
                            <a href="{{ route('admin.stock.edit', $p) }}" class="btn-icon" title="Modifier">
                                <i class="ti ti-edit"></i>
                            </a>
                            <button class="btn-icon danger btn-delete" data-id="{{ $p->id }}" data-name="{{ $p->designation }}" title="Supprimer" type="button">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="8">
                        <div class="stock-empty">
                            <i class="ti ti-package-off"></i>
                            <p>Aucune pièce en stock</p>
                            <a href="{{ route('admin.stock.create') }}" class="btn btn-sm">
                                <i class="ti ti-plus"></i> Ajouter une pièce
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="stock-pagination">
        <div class="pagination-info" id="paginationInfo">
            Affichage de <strong id="visibleCount">{{ $pieces->count() }}</strong>
            sur <strong>{{ $pieces->count() }}</strong> pièce(s)
        </div>
    </div>
</div>

{{-- ══ AJUSTER STOCK MODAL ══ --}}
<div class="modal-overlay" id="ajusterModal">
    <div class="modal-dialog">
        <h2><i class="ti ti-arrows-exchange"></i> Ajuster le stock</h2>
        <form id="ajusterForm" method="POST" action="">
            @csrf
            <input type="hidden" name="operation" id="operationField" value="ajouter">

            <div class="current-stock-info">
                <i class="ti ti-package"></i>
                <span>Stock actuel : <strong id="currentStockQty">—</strong></span>
            </div>

            <div class="operation-btns">
                <button type="button" class="op-btn add active" id="btnAdd" onclick="setOperation('ajouter')">
                    <i class="ti ti-plus"></i> Ajouter
                </button>
                <button type="button" class="op-btn remove" id="btnRemove" onclick="setOperation('retirer')">
                    <i class="ti ti-minus"></i> Retirer
                </button>
            </div>

            <div class="form-group">
                <label>Quantité</label>
                <input type="number" name="quantite" id="quantiteInput" class="form-input" min="1" value="1" required>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn" style="background:var(--fs-success);border-color:var(--fs-success);">
                    <i class="ti ti-device-floppy"></i> Confirmer
                </button>
                <button type="button" class="btn btn-ghost" onclick="closeAjusterModal()">
                    <i class="ti ti-x"></i> Annuler
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══ DELETE MODAL ══ --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-dialog">
        <h2><i class="ti ti-alert-triangle" style="color:#DC2626"></i> Confirmer la suppression</h2>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:0 0 20px;line-height:1.5">
            Êtes-vous sûr de vouloir supprimer la pièce <strong id="deletePieceName"></strong> ? Cette action est irréversible.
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

{{-- ══ TOAST ══ --}}
<div class="toast-container" id="toastContainer"></div>

@push('scripts')
<script>
(function () {
'use strict';

const $ = (s, ctx = document) => ctx.querySelector(s);
const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];

let searchQuery = '';
let filterStatus = '';
let sortCol = 'reference', sortDir = 'asc';

function showToast(msg, type = 'info') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    const icon = type === 'success' ? 'ti-circle-check' : type === 'danger' ? 'ti-alert-circle' : 'ti-info-circle';
    t.innerHTML = `<i class="ti ${icon}"></i><span>${msg}</span>`;
    $('#toastContainer').appendChild(t);
    setTimeout(() => { t.style.animation = 'toastOut .3s ease forwards'; setTimeout(() => t.remove(), 300); }, 3500);
}

/* ── AJUSTER MODAL ── */
function openAjusterModal(row) {
    const route = row.dataset.routeAjuster;
    const qty = row.dataset.quantite;

    $('#ajusterForm').action = route;
    $('#currentStockQty').textContent = qty;
    $('#quantiteInput').value = 1;
    $('#operationField').value = 'ajouter';
    $('#btnAdd').classList.add('active', 'add');
    $('#btnRemove').classList.remove('active', 'remove');
    $('#ajusterModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeAjusterModal() {
    $('#ajusterModal').classList.remove('open');
    document.body.style.overflow = '';
}

function setOperation(op) {
    $('#operationField').value = op;
    if (op === 'ajouter') {
        $('#btnAdd').classList.add('active', 'add');
        $('#btnRemove').classList.remove('active', 'remove');
    } else {
        $('#btnRemove').classList.add('active', 'remove');
        $('#btnAdd').classList.remove('active', 'add');
    }
    $('#quantiteInput').focus();
}

/* ── DELETE MODAL ── */
function openDeleteModal(id, name) {
    $('#deletePieceName').textContent = name;
    $('#deleteForm').action = `/admin/stock/${id}`;
    $('#deleteModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    $('#deleteModal').classList.remove('open');
    document.body.style.overflow = '';
}

// Events
document.addEventListener('click', e => {
    const btnAjuster = e.target.closest('.btn-ajuster');
    if (btnAjuster) {
        const row = btnAjuster.closest('tr[data-id]');
        if (row) openAjusterModal(row);
    }

    const btnDelete = e.target.closest('.btn-delete');
    if (btnDelete) {
        openDeleteModal(btnDelete.dataset.id, btnDelete.dataset.name);
    }
});

$('#ajusterModal').addEventListener('click', e => { if (e.target === $('#ajusterModal')) closeAjusterModal(); });
$('#deleteModal').addEventListener('click', e => { if (e.target === $('#deleteModal')) closeDeleteModal(); });
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        if ($('#ajusterModal').classList.contains('open')) closeAjusterModal();
        if ($('#deleteModal').classList.contains('open')) closeDeleteModal();
    }
});

/* ── FILTER & SORT ── */
function applyFilters() {
    const rows = $$('#stockTbody tr[data-id]');
    let total = rows.length, countNormal = 0, countAlert = 0;
    let totalValue = 0;

    const filteredRows = rows.filter(r => {
        const reference    = r.dataset.reference || '';
        const designation  = r.dataset.designation || '';
        const fournisseur  = r.dataset.fournisseur || '';
        const status       = r.dataset.status || '';

        if (searchQuery) {
            const q = searchQuery.toLowerCase();
            if (!reference.includes(q) && !designation.includes(q) && !fournisseur.includes(q)) return false;
        }
        if (filterStatus && status !== filterStatus) return false;
        return true;
    });

    filteredRows.sort((a, b) => {
        let va = '', vb = '';
        switch (sortCol) {
            case 'reference':   va = a.dataset.reference;   vb = b.dataset.reference;   break;
            case 'designation': va = a.dataset.designation; vb = b.dataset.designation; break;
            case 'quantite':    va = a.dataset.quantite;    vb = b.dataset.quantite;    break;
            case 'prix':        va = a.dataset.prix;        vb = b.dataset.prix;        break;
        }
        if (sortCol === 'quantite' || sortCol === 'prix') {
            return sortDir === 'asc' ? parseFloat(va) - parseFloat(vb) : parseFloat(vb) - parseFloat(va);
        }
        return sortDir === 'asc' ? va.localeCompare(vb) : vb.localeCompare(va);
    });

    rows.forEach(r => r.style.display = 'none');
    filteredRows.forEach(r => {
        r.style.display = '';
        const status = r.dataset.status;
        if (status === 'normal') countNormal++;
        if (status === 'alert' || status === 'rupture') countAlert++;
        totalValue += parseFloat(r.dataset.prix || 0) * parseInt(r.dataset.quantite || 0);
    });

    const emptyRow = $('#emptyRow');
    if (emptyRow) emptyRow.style.display = filteredRows.length === 0 ? '' : 'none';

    $('#kpiTotal').textContent = total;
    $('#kpiNormal').textContent = countNormal;
    $('#kpiAlert').textContent = countAlert;
    $('#kpiValeur').textContent = totalValue.toFixed(0) + ' DH';
    $('#visibleCount').textContent = filteredRows.length;
    $('#paginationInfo').innerHTML = `Affichage de <strong>${filteredRows.length}</strong> sur <strong>${total}</strong> pièce(s)`;
}

/* ── SEARCH ── */
let searchTimer;
$('#stockSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { searchQuery = e.target.value.trim(); applyFilters(); }, 250);
});

$('#filterStatus').addEventListener('change', e => { filterStatus = e.target.value; applyFilters(); });

$('#btnReset').addEventListener('click', () => {
    searchQuery = ''; filterStatus = '';
    $('#stockSearch').value = '';
    $('#filterStatus').value = '';
    applyFilters();
});

/* ── SORT ── */
$$('.stock-table th.sortable').forEach(th => {
    th.addEventListener('click', () => {
        const col = th.dataset.col;
        if (sortCol === col) { sortDir = sortDir === 'asc' ? 'desc' : 'asc'; }
        else { sortCol = col; sortDir = 'asc'; }
        $$('.stock-table th.sortable').forEach(t => {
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

/* ── EXPORT CSV ── */
$('#btnExport').addEventListener('click', () => {
    const rows = $$('#stockTbody tr[data-id]').filter(r => r.style.display !== 'none');
    const header = ['Référence','Désignation','Catégorie','Stock','Seuil alerte','Prix unitaire','Fournisseur','Statut'];
    const lines = [header];
    rows.forEach(r => {
        const cells = r.querySelectorAll('td');
        lines.push([
            cells[0]?.textContent.trim() ?? '',
            r.dataset.designation ?? '',
            cells[2]?.textContent.trim() ?? '',
            r.dataset.quantite ?? '',
            cells[4]?.textContent.trim() ?? '',
            r.dataset.prix ?? '',
            r.dataset.fournisseur ?? '',
            r.dataset.status ?? '',
        ]);
    });
    const csv = lines.map(l => l.map(v => `"${v.replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = `stock_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    showToast('Export CSV prêt', 'success');
});

@if(session('success')) showToast('{{ session('success') }}', 'success'); @endif
@if(session('error')) showToast('{{ session('error') }}', 'danger'); @endif

applyFilters();

})();
</script>
@endpush
@endsection
