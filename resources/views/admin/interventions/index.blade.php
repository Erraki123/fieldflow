@extends('layouts.admin')
@section('title','Interventions')
@section('content')

<style>
/* ════ PAGE HEADER ════ */
.int-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 24px;
}
.int-header h1 { margin: 0; }
.int-header-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }

/* ════ STAT PILLS (mini KPIs) ════ */
.stat-pills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.stat-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    color: var(--fs-text-muted);
    cursor: pointer;
    transition: all .18s;
    text-decoration: none;
    white-space: nowrap;
    user-select: none;
}
.stat-pill:hover {
    border-color: var(--fs-accent);
    color: var(--fs-accent);
    background: var(--fs-accent-muted);
}
.stat-pill.active {
    background: var(--fs-accent);
    border-color: var(--fs-accent);
    color: #fff;
}
.stat-pill .pill-count {
    background: rgba(255,255,255,.22);
    border-radius: 50px;
    padding: 1px 7px;
    font-size: 11px;
    font-weight: 700;
}
.stat-pill:not(.active) .pill-count {
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
}

/* ════ TOOLBAR ════ */
.int-toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    padding: 14px 18px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
}
.int-search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
}
.int-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light);
    font-size: 15px;
    pointer-events: none;
}
.int-search {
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
.int-search:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.int-select {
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
.int-select:focus { border-color: var(--fs-accent); }

/* ════ BULK ACTION BAR ════ */
.bulk-bar {
    display: none;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 10px 18px;
    background: var(--fs-accent-muted);
    border: 1px solid var(--fs-accent);
    border-radius: var(--fs-radius);
    margin-bottom: 14px;
    animation: slideDown .2s ease;
}
.bulk-bar.visible { display: flex; }
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
}
.bulk-count {
    font-size: 13px;
    font-weight: 600;
    color: var(--fs-accent);
    flex: 1;
}

/* ════ TABLE CARD ════ */
.int-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
}
.int-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.int-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.int-table thead tr {
    background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border);
}
.int-table th {
    padding: 11px 14px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fs-text-muted);
    white-space: nowrap;
}
.int-table th.sortable { cursor: pointer; user-select: none; }
.int-table th.sortable:hover { color: var(--fs-accent); }
.int-table th.sortable .sort-icon { margin-left: 4px; opacity: .4; font-size: 10px; }
.int-table th.sorted { color: var(--fs-accent); }
.int-table th.sorted .sort-icon { opacity: 1; }

.int-table tbody tr {
    border-bottom: 1px solid var(--fs-border);
    transition: background .14s;
}
.int-table tbody tr:last-child { border-bottom: none; }
.int-table tbody tr:hover { background: var(--fs-surface-2); }
.int-table tbody tr.selected { background: var(--fs-accent-muted); }

.int-table td {
    padding: 13px 14px;
    color: var(--fs-text-primary);
    vertical-align: middle;
}
.int-table td.text-muted { color: var(--fs-text-muted); }
.int-table td.text-light { color: var(--fs-text-light); font-size: 12px; }

/* Numero badge */
.num-badge {
    font-family: 'SF Mono','Fira Code',monospace;
    font-size: 11.5px;
    background: var(--fs-surface-2);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid var(--fs-border);
    color: var(--fs-text-primary);
    display: inline-block;
    white-space: nowrap;
}

/* Priority badge */
.prio-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 50px;
    white-space: nowrap;
}
.prio-badge.normal   { background: var(--fs-surface-2); color: var(--fs-text-muted); }
.prio-badge.urgent   { background: var(--fs-warning-bg); color: var(--fs-warning-text); }
.prio-badge.critique { background: var(--fs-danger-bg, #FEF2F2); color: var(--fs-danger, #DC2626); }
.prio-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

/* Action buttons */
.action-group { display: flex; gap: 6px; align-items: center; }
.btn-icon {
    width: 30px; height: 30px;
    border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border-2);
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
.btn-icon.success:hover{ border-color: var(--fs-success); color: var(--fs-success); background: var(--fs-success-bg); }

/* Checkbox */
.cb-row { width: 16px; height: 16px; accent-color: var(--fs-accent); cursor: pointer; }

/* Empty state */
.empty-state {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
}
.empty-state i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .5; }
.empty-state p { font-size: 13px; margin: 0; }

/* ════ PAGINATION ════ */
.int-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px 18px;
    border-top: 1px solid var(--fs-border);
}
.pagination-info { font-size: 12px; color: var(--fs-text-muted); }
.pagination-links { display: flex; gap: 4px; }
.page-btn {
    min-width: 32px; height: 32px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border);
    background: var(--fs-surface);
    color: var(--fs-text-muted);
    font-size: 12px; font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all .15s;
    padding: 0 8px;
}
.page-btn:hover      { border-color: var(--fs-accent); color: var(--fs-accent); }
.page-btn.active     { background: var(--fs-accent); border-color: var(--fs-accent); color: #fff; }
.page-btn[disabled]  { opacity: .35; cursor: not-allowed; pointer-events: none; }

/* ════ LOADING OVERLAY ════ */
.table-loading {
    position: relative;
}
.table-loading::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,.6);
    border-radius: var(--fs-radius);
    z-index: 10;
    display: none;
}
[data-theme="dark"] .table-loading::after { background: rgba(0,0,0,.4); }
.table-loading.is-loading::after { display: block; }

/* Spinner inside loading */
.load-spinner {
    display: none;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 11;
    width: 32px;
    height: 32px;
    border: 3px solid var(--fs-border);
    border-top-color: var(--fs-accent);
    border-radius: 50%;
    animation: spin .7s linear infinite;
}
.table-loading.is-loading .load-spinner { display: block; }
@keyframes spin { to { transform: translate(-50%, -50%) rotate(360deg); } }

/* ════ QUICK VIEW DRAWER ════ */
.drawer-backdrop {
    position: fixed; inset: 0;
    background: rgba(0,0,0,.3);
    backdrop-filter: blur(2px);
    z-index: 1000;
    opacity: 0;
    pointer-events: none;
    transition: opacity .25s;
}
.drawer-backdrop.open { opacity: 1; pointer-events: all; }
.quick-drawer {
    position: fixed;
    top: 0; right: 0;
    width: min(440px, 100vw);
    height: 100%;
    background: var(--fs-surface);
    border-left: 1px solid var(--fs-border);
    box-shadow: -8px 0 40px rgba(0,0,0,.12);
    z-index: 1001;
    transform: translateX(100%);
    transition: transform .28s cubic-bezier(.4,0,.2,1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.quick-drawer.open { transform: translateX(0); }
.drawer-header {
    padding: 18px 20px;
    border-bottom: 1px solid var(--fs-border);
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}
.drawer-header h3 { flex: 1; margin: 0; font-size: 15px; }
.drawer-body { flex: 1; overflow-y: auto; padding: 20px; }
.drawer-field { margin-bottom: 16px; }
.drawer-field label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); display: block; margin-bottom: 4px; }
.drawer-field p { margin: 0; font-size: 13px; color: var(--fs-text-primary); line-height: 1.5; }
.drawer-footer {
    padding: 16px 20px;
    border-top: 1px solid var(--fs-border);
    display: flex;
    gap: 10px;
    flex-shrink: 0;
}
.drawer-footer a, .drawer-footer button { flex: 1; text-align: center; }

/* ════ RESPONSIVE ════ */
@media (max-width: 768px) {
    .hide-md { display: none !important; }
    .int-table th, .int-table td { padding: 10px 10px; }
    .int-toolbar { gap: 8px; }
    .int-search-wrap { min-width: 140px; }
}
@media (max-width: 480px) {
    .hide-sm { display: none !important; }
    .stat-pills { gap: 6px; }
    .stat-pill  { font-size: 11px; padding: 7px 11px; }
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
.toast.info    { background: var(--fs-accent); }
@keyframes toastIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
@keyframes toastOut { to { opacity:0; transform:translateY(12px); } }
</style>

{{-- ══ PAGE HEADER ══ --}}
<div class="int-header">
    <div>
        <h1>Interventions</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Gestion complète des missions terrain</p>
    </div>
    <div class="int-header-actions">
        <button class="btn btn-outline btn-sm" id="btnExport">
            <i class="ti ti-download"></i> Exporter
        </button>
        <a href="{{ route('admin.interventions.create') }}" class="btn btn-sm" style="background:var(--fs-success);border-color:var(--fs-success);">
            <i class="ti ti-plus"></i> Nouvelle intervention
        </a>
    </div>
</div>

{{-- ══ STAT PILLS ══ --}}
<div class="stat-pills" id="filterPills">
    @php
    $pillesData = [
        ''         => ['label' => 'Tout',       'icon' => 'ti-list',         'count' => $interventions->count()],
        'envoyee'  => ['label' => 'Envoyées',   'icon' => 'ti-send',         'count' => $interventions->where('statut','envoyee')->count()],
        'en_cours' => ['label' => 'En cours',   'icon' => 'ti-refresh',      'count' => $interventions->where('statut','en_cours')->count()],
        'termine'  => ['label' => 'Terminées',  'icon' => 'ti-clock',        'count' => $interventions->where('statut','termine')->count()],
        'valide'   => ['label' => 'Validées',   'icon' => 'ti-circle-check', 'count' => $interventions->where('statut','valide')->count()],
        'rejete'   => ['label' => 'Rejetées',   'icon' => 'ti-x',            'count' => $interventions->where('statut','rejete')->count()],
    ];
    $activeStatut = request('statut','');
    @endphp
    @foreach($pillesData as $val => $pill)
    <button class="stat-pill {{ $activeStatut === $val ? 'active' : '' }}"
            data-statut="{{ $val }}"
            type="button">
        <i class="ti {{ $pill['icon'] }}" style="font-size:13px"></i>
        {{ $pill['label'] }}
        <span class="pill-count" id="pill-count-{{ $val ?: 'all' }}">{{ $pill['count'] }}</span>
    </button>
    @endforeach
</div>

{{-- ══ TOOLBAR ══ --}}
<div class="int-toolbar">
    <div class="int-search-wrap">
        <i class="ti ti-search"></i>
        <input id="intSearch"
               class="int-search"
               type="text"
               placeholder="Rechercher par N°, client, technicien…"
               value="{{ request('search') }}"
               autocomplete="off">
    </div>
    <select id="filterTech" class="int-select">
        <option value="">Tous les techniciens</option>
        @foreach($techniciens as $t)
            <option value="{{ $t->id }}" {{ request('technicien_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
        @endforeach
    </select>
    <select id="filterPrio" class="int-select">
        <option value="">Toutes priorités</option>
        <option value="normal"   {{ request('priorite') === 'normal'   ? 'selected' : '' }}>Normal</option>
        <option value="urgent"   {{ request('priorite') === 'urgent'   ? 'selected' : '' }}>Urgent</option>
        <option value="critique" {{ request('priorite') === 'critique' ? 'selected' : '' }}>Critique</option>
    </select>
    <input type="date" id="filterDate" class="int-select" value="{{ request('date') }}" title="Filtrer par date">
    <button class="btn btn-ghost btn-sm" id="btnReset" type="button" title="Réinitialiser les filtres">
        <i class="ti ti-filter-off"></i>
    </button>
</div>

{{-- ══ BULK ACTION BAR ══ --}}
<div class="bulk-bar" id="bulkBar">
    <span class="bulk-count" id="bulkCount">0 sélectionné(s)</span>
    <button class="btn btn-sm btn-success" id="bulkValidate" type="button">
        <i class="ti ti-circle-check"></i> Valider
    </button>
    <button class="btn btn-sm btn-danger" id="bulkReject" type="button">
        <i class="ti ti-x"></i> Rejeter
    </button>
    <button class="btn btn-ghost btn-sm" id="bulkCancel" type="button">Annuler</button>
</div>

{{-- ══ TABLE ══ --}}
<div class="int-card table-loading" id="tableWrap" style="position:relative">
    <div class="load-spinner" id="loadSpinner"></div>
    <div class="int-table-wrap">
        <table class="int-table" id="intTable">
            <thead>
                <tr>
                    <th style="width:36px;padding-left:16px">
                        <input type="checkbox" class="cb-row" id="checkAll" title="Tout sélectionner">
                    </th>
                    <th class="sortable sorted" data-col="numero">N° Dossier <span class="sort-icon ti ti-chevron-up"></span></th>
                    <th class="sortable" data-col="client">Client <span class="sort-icon ti ti-selector"></span></th>
                    <th class="sortable hide-md" data-col="technicien">Technicien <span class="sort-icon ti ti-selector"></span></th>
                    <th class="hide-md">Catégorie</th>
                    <th class="sortable hide-md" data-col="date">Date <span class="sort-icon ti ti-selector"></span></th>
                    <th>Priorité</th>
                    <th class="sortable" data-col="statut">Statut <span class="sort-icon ti ti-selector"></span></th>
                    <th style="width:100px;text-align:center">Actions</th>
                </tr>
            </thead>
            <tbody id="intTbody">
                @forelse($interventions as $i)
                <tr data-id="{{ $i->id }}"
                    data-statut="{{ $i->statut }}"
                    data-numero="{{ strtolower($i->numero) }}"
                    data-client="{{ strtolower($i->client->nom_complet ?? '') }}"
                    data-technicien="{{ strtolower($i->technicien->name ?? '') }}"
                    data-prio="{{ $i->priorite }}"
                    data-tech-id="{{ $i->technicien_id }}"
                    data-date="{{ $i->date_intervention }}">
                    <td style="padding-left:16px">
                        <input type="checkbox" class="cb-row cb-item" value="{{ $i->id }}">
                    </td>
                    <td><span class="num-badge">{{ $i->numero }}</span></td>
                    <td style="font-weight:500">
                        {{ $i->client->nom_complet ?? 'N/A' }}
                        <div style="font-size:11px;color:var(--fs-text-light)">{{ $i->client->telephone ?? '' }}</div>
                    </td>
                    <td class="text-muted hide-md">
                        <div style="display:flex;align-items:center;gap:7px">
                            <span style="width:26px;height:26px;border-radius:50%;background:var(--fs-accent-muted);color:var(--fs-accent);display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0">
                                {{ strtoupper(substr($i->technicien->name ?? '?', 0, 1)) }}
                            </span>
                            {{ $i->technicien->name ?? 'Non assigné' }}
                        </div>
                    </td>
                    <td class="text-muted hide-md">{{ $i->category->nom ?? 'N/A' }}</td>
                    <td class="text-light hide-md">
                        <i class="ti ti-calendar-event" style="font-size:12px;margin-right:3px"></i>
                        {{ \Carbon\Carbon::parse($i->date_intervention)->format('d/m/Y') }}
                        @if($i->heure_souhaitee)
                        <div style="font-size:11px;margin-top:2px;color:var(--fs-text-light)">
                            <i class="ti ti-clock" style="font-size:11px"></i> {{ substr($i->heure_souhaitee, 0, 5) }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <span class="prio-badge {{ $i->priorite }}">
                            <span class="prio-dot"></span>
                            {{ ucfirst($i->priorite) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $i->statut }}">
                            {{ ucfirst(str_replace('_', ' ', $i->statut)) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-group" style="justify-content:center">
                            <a href="{{ route('admin.interventions.show', $i) }}"
                               class="btn-icon" title="Voir le détail">
                                <i class="ti ti-eye"></i>
                            </a>
                            <button class="btn-icon btn-quick"
                                    data-id="{{ $i->id }}"
                                    title="Aperçu rapide"
                                    type="button">
                                <i class="ti ti-layout-sidebar-right"></i>
                            </button>
                            @if($i->statut === 'termine')
                            <button class="btn-icon success btn-validate"
                                    data-id="{{ $i->id }}"
                                    title="Valider"
                                    type="button">
                                <i class="ti ti-circle-check"></i>
                            </button>
                            @endif
                            @if($i->document)
                            <a href="{{ asset('storage/'.$i->document->chemin_pdf) }}"
                               class="btn-icon" target="_blank" title="PDF">
                                <i class="ti ti-file-type-pdf"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="ti ti-inbox"></i>
                            <p>Aucune intervention à afficher</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination info --}}
    <div class="int-pagination">
        <div class="pagination-info" id="paginationInfo">
            Affichage de <strong id="visibleCount">{{ $interventions->count() }}</strong>
            sur <strong>{{ $interventions->count() }}</strong> intervention(s)
        </div>
        <div class="pagination-links" id="paginationLinks">
            {{-- dynamic via JS --}}
        </div>
    </div>
</div>

{{-- ══ QUICK VIEW DRAWER ══ --}}
<div class="drawer-backdrop" id="drawerBackdrop"></div>
<div class="quick-drawer" id="quickDrawer">
    <div class="drawer-header">
        <i class="ti ti-clipboard-list" style="font-size:18px;color:var(--fs-accent)"></i>
        <h3 id="drawerTitle">Aperçu de l'intervention</h3>
        <button class="btn-icon" id="drawerClose" type="button"><i class="ti ti-x"></i></button>
    </div>
    <div class="drawer-body" id="drawerBody">
        <div style="text-align:center;padding:40px;color:var(--fs-text-light)">
            <div class="load-spinner" style="position:static;transform:none;display:inline-block;margin:0 auto 12px;"></div>
            <p style="font-size:13px;margin-top:12px">Chargement…</p>
        </div>
    </div>
    <div class="drawer-footer" id="drawerFooter">
        <a href="#" class="btn btn-outline btn-sm" id="drawerFullLink">Voir complet</a>
        <button class="btn btn-ghost btn-sm" id="drawerCloseBtn" type="button">Fermer</button>
    </div>
</div>

{{-- ══ TOAST CONTAINER ══ --}}
<div class="toast-container" id="toastContainer"></div>

@push('scripts')
<script>
(function () {
'use strict';

/* ── Helpers ── */
const $ = (s, ctx = document) => ctx.querySelector(s);
const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];
const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function showToast(msg, type = 'info') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<i class="ti ${type === 'success' ? 'ti-circle-check' : type === 'danger' ? 'ti-alert-circle' : 'ti-info-circle'}"></i><span>${msg}</span>`;
    $('#toastContainer').appendChild(t);
    setTimeout(() => {
        t.style.animation = 'toastOut .3s ease forwards';
        setTimeout(() => t.remove(), 300);
    }, 3500);
}

function setLoading(on) {
    $('#tableWrap').classList.toggle('is-loading', on);
}

/* ── State ── */
let currentStatut = '{{ $activeStatut }}';
let currentSearch = '';
let currentTech   = '';
let currentPrio   = '';
let currentDate   = '';
let sortCol = 'numero', sortDir = 'asc';
const PER_PAGE = 20;
let currentPage = 1;

/* ── All rows (original data, never removed from DOM) ── */
const allRows = () => $$('#intTbody tr[data-id]');

/* ── Filter + sort + paginate ── */
function applyFilters() {
    const rows = allRows();
    let visible = rows.filter(r => {
        if (currentStatut && r.dataset.statut !== currentStatut) return false;
        if (currentTech   && r.dataset.techId !== currentTech)   return false;
        if (currentPrio   && r.dataset.prio  !== currentPrio)    return false;
        if (currentDate   && !r.dataset.date?.startsWith(currentDate)) return false;
        if (currentSearch) {
            const q = currentSearch.toLowerCase();
            if (!r.dataset.numero.includes(q) &&
                !r.dataset.client.includes(q) &&
                !r.dataset.technicien.includes(q)) return false;
        }
        return true;
    });

    // Sort
    visible.sort((a, b) => {
        let va = '', vb = '';
        if (sortCol === 'numero')     { va = a.dataset.numero;     vb = b.dataset.numero; }
        if (sortCol === 'client')     { va = a.dataset.client;     vb = b.dataset.client; }
        if (sortCol === 'technicien') { va = a.dataset.technicien; vb = b.dataset.technicien; }
        if (sortCol === 'date')       { va = a.dataset.date;       vb = b.dataset.date; }
        if (sortCol === 'statut')     { va = a.dataset.statut;     vb = b.dataset.statut; }
        return sortDir === 'asc' ? va.localeCompare(vb) : vb.localeCompare(va);
    });

    // Pagination
    const total   = visible.length;
    const start   = (currentPage - 1) * PER_PAGE;
    const pageRows = visible.slice(start, start + PER_PAGE);

    // Hide all, show page
    rows.forEach(r => r.style.display = 'none');
    pageRows.forEach(r => r.style.display = '');

    // Empty row
    const empty = $('#emptyRow');
    if (empty) empty.style.display = total === 0 ? '' : 'none';

    // Info
    $('#visibleCount').textContent = Math.min(start + PER_PAGE, total) - start;
    $('#paginationInfo').innerHTML = `Affichage de <strong>${pageRows.length}</strong> sur <strong>${total}</strong> intervention(s)`;

    renderPagination(total);
    updatePillCounts();
}

function renderPagination(total) {
    const pages = Math.ceil(total / PER_PAGE);
    const links = $('#paginationLinks');
    links.innerHTML = '';
    if (pages <= 1) return;

    const mkBtn = (label, page, active = false, disabled = false) => {
        const b = document.createElement('button');
        b.className = `page-btn${active ? ' active' : ''}`;
        b.innerHTML = label;
        if (disabled) b.setAttribute('disabled', true);
        b.addEventListener('click', () => { currentPage = page; applyFilters(); });
        return b;
    };

    links.appendChild(mkBtn('<i class="ti ti-chevron-left"></i>', currentPage - 1, false, currentPage === 1));
    for (let p = 1; p <= pages; p++) {
        if (pages > 7 && Math.abs(p - currentPage) > 2 && p !== 1 && p !== pages) {
            if (p === 2 || p === pages - 1) { const e = document.createElement('span'); e.className = 'page-btn'; e.textContent = '…'; e.style.cursor = 'default'; links.appendChild(e); }
            continue;
        }
        links.appendChild(mkBtn(p, p, p === currentPage));
    }
    links.appendChild(mkBtn('<i class="ti ti-chevron-right"></i>', currentPage + 1, false, currentPage === pages));
}

function updatePillCounts() {
    const rows = allRows();
    const counts = {};
    rows.forEach(r => {
        const s = r.dataset.statut;
        counts[s] = (counts[s] || 0) + 1;
    });
    const total = rows.length;
    const allEl = $('#pill-count-all');
    if (allEl) allEl.textContent = total;
    Object.keys(counts).forEach(s => {
        const el = $(`#pill-count-${s}`);
        if (el) el.textContent = counts[s];
    });
}

/* ── Status filter pills ── */
$$('.stat-pill').forEach(pill => {
    pill.addEventListener('click', () => {
        $$('.stat-pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        currentStatut = pill.dataset.statut;
        currentPage = 1;
        applyFilters();
    });
});

/* ── Search ── */
let searchTimer;
$('#intSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        currentSearch = e.target.value.trim().toLowerCase();
        currentPage = 1;
        applyFilters();
    }, 250);
});

/* ── Selects ── */
$('#filterTech').addEventListener('change', e => { currentTech = e.target.value; currentPage = 1; applyFilters(); });
$('#filterPrio').addEventListener('change', e => { currentPrio = e.target.value; currentPage = 1; applyFilters(); });
$('#filterDate').addEventListener('change', e => { currentDate = e.target.value; currentPage = 1; applyFilters(); });

/* ── Reset ── */
$('#btnReset').addEventListener('click', () => {
    currentStatut = ''; currentSearch = ''; currentTech = ''; currentPrio = ''; currentDate = '';
    currentPage = 1;
    $('#intSearch').value   = '';
    $('#filterTech').value  = '';
    $('#filterPrio').value  = '';
    $('#filterDate').value  = '';
    $$('.stat-pill').forEach(p => p.classList.toggle('active', p.dataset.statut === ''));
    applyFilters();
});

/* ── Sort ── */
$$('.int-table th.sortable').forEach(th => {
    th.addEventListener('click', () => {
        const col = th.dataset.col;
        if (sortCol === col) { sortDir = sortDir === 'asc' ? 'desc' : 'asc'; }
        else { sortCol = col; sortDir = 'asc'; }
        $$('.int-table th.sortable').forEach(t => {
            t.classList.remove('sorted');
            const ic = t.querySelector('.sort-icon');
            if (ic) { ic.className = 'sort-icon ti ti-selector'; }
        });
        th.classList.add('sorted');
        const icon = th.querySelector('.sort-icon');
        if (icon) icon.className = `sort-icon ti ${sortDir === 'asc' ? 'ti-chevron-up' : 'ti-chevron-down'}`;
        currentPage = 1;
        applyFilters();
    });
});

/* ── Checkboxes & bulk ── */
function updateBulkBar() {
    const sel = $$('.cb-item:checked');
    const bar = $('#bulkBar');
    if (sel.length > 0) {
        bar.classList.add('visible');
        $('#bulkCount').textContent = `${sel.length} sélectionné(s)`;
    } else {
        bar.classList.remove('visible');
    }
}
$('#checkAll').addEventListener('change', function () {
    const visible = $$('#intTbody tr[data-id]').filter(r => r.style.display !== 'none');
    visible.forEach(r => {
        const cb = r.querySelector('.cb-item');
        if (cb) cb.checked = this.checked;
        r.classList.toggle('selected', this.checked);
    });
    updateBulkBar();
});
document.addEventListener('change', e => {
    if (e.target.classList.contains('cb-item')) {
        e.target.closest('tr').classList.toggle('selected', e.target.checked);
        updateBulkBar();
        const all  = $$('.cb-item').length;
        const chkd = $$('.cb-item:checked').length;
        $('#checkAll').indeterminate = chkd > 0 && chkd < all;
        $('#checkAll').checked = chkd === all && all > 0;
    }
});
$('#bulkCancel').addEventListener('click', () => {
    $$('.cb-item').forEach(cb => { cb.checked = false; cb.closest('tr').classList.remove('selected'); });
    $('#checkAll').checked = false;
    $('#bulkBar').classList.remove('visible');
});

/* ── Inline validate (AJAX) ── */
async function validateIntervention(id, btn) {
    btn.disabled = true;
    try {
        const res = await fetch(`/admin/interventions/${id}/valider`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (!res.ok) throw new Error();
        const row = $(`tr[data-id="${id}"]`);
        if (row) {
            row.dataset.statut = 'valide';
            const badge = row.querySelector('.badge');
            if (badge) { badge.className = 'badge badge-valide'; badge.textContent = 'Validée'; }
            btn.remove();
            // flash row
            row.style.transition = 'background .5s';
            row.style.background = 'var(--fs-success-bg)';
            setTimeout(() => row.style.background = '', 1200);
        }
        showToast('Intervention validée avec succès', 'success');
        updatePillCounts();
    } catch {
        showToast('Erreur lors de la validation', 'danger');
        btn.disabled = false;
    }
}

document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-validate');
    if (btn) validateIntervention(btn.dataset.id, btn);
});

/* ── Bulk validate ── */
$('#bulkValidate').addEventListener('click', async () => {
    const ids = $$('.cb-item:checked').map(cb => cb.value);
    if (!ids.length) return;
    setLoading(true);
    for (const id of ids) {
        const btn = $(`.btn-validate[data-id="${id}"]`);
        if (btn) await validateIntervention(id, btn);
    }
    setLoading(false);
    $('#bulkCancel').click();
});

/* ── Quick Drawer ── */
const drawer   = $('#quickDrawer');
const backdrop = $('#drawerBackdrop');

function openDrawer(id) {
    drawer.classList.add('open');
    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
    const row = $(`tr[data-id="${id}"]`);
    const num = row?.querySelector('.num-badge')?.textContent.trim() ?? `#${id}`;
    $('#drawerTitle').textContent = num;
    $('#drawerFullLink').href = `/admin/interventions/${id}`;
    loadDrawerContent(id);
}

function closeDrawer() {
    drawer.classList.remove('open');
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
}

async function loadDrawerContent(id) {
    $('#drawerBody').innerHTML = `
        <div style="text-align:center;padding:40px;color:var(--fs-text-light)">
            <div style="width:28px;height:28px;border:3px solid var(--fs-border);border-top-color:var(--fs-accent);border-radius:50%;animation:spin .7s linear infinite;margin:0 auto 12px"></div>
            <p style="font-size:13px;margin:0">Chargement…</p>
        </div>`;
    try {
        const res  = await fetch(`/admin/interventions/${id}?ajax=1`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        // If controller returns JSON for ajax, use it; else parse from row data
        const row = $(`tr[data-id="${id}"]`);
        const cells = row ? $$('td', row) : [];

        // Build from row data (no extra endpoint needed)
        const numero     = row?.querySelector('.num-badge')?.textContent.trim() ?? '—';
        const client     = cells[2]?.querySelector('div')?.previousSibling?.textContent.trim() ?? cells[2]?.textContent.trim() ?? '—';
        const clientTel  = cells[2]?.querySelector('div')?.textContent.trim() ?? '';
        const technicien = cells[3]?.textContent.trim() ?? '—';
        const categorie  = cells[4]?.textContent.trim() ?? '—';
        const date       = cells[5]?.textContent.trim() ?? '—';
        const prio       = row?.dataset.prio ?? '—';
        const statut     = row?.dataset.statut ?? '—';

        $('#drawerBody').innerHTML = `
            <div class="drawer-field">
                <label>N° Dossier</label>
                <p><span class="num-badge">${numero}</span></p>
            </div>
            <div class="drawer-field">
                <label>Statut</label>
                <p><span class="badge badge-${statut}">${statut.replace('_',' ')}</span></p>
            </div>
            <div class="drawer-field">
                <label>Client</label>
                <p style="font-weight:500">${client}<br><span style="color:var(--fs-text-light);font-size:12px">${clientTel}</span></p>
            </div>
            <div class="drawer-field">
                <label>Technicien</label>
                <p>${technicien}</p>
            </div>
            <div class="drawer-field">
                <label>Catégorie</label>
                <p>${categorie}</p>
            </div>
            <div class="drawer-field">
                <label>Date</label>
                <p>${date}</p>
            </div>
            <div class="drawer-field">
                <label>Priorité</label>
                <p><span class="prio-badge ${prio}"><span class="prio-dot"></span>${prio}</span></p>
            </div>
        `;
    } catch {
        $('#drawerBody').innerHTML = `<p style="color:var(--fs-text-light);text-align:center;padding:24px">Impossible de charger les détails.</p>`;
    }
}

document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-quick');
    if (btn) openDrawer(btn.dataset.id);
});
$('#drawerClose').addEventListener('click', closeDrawer);
$('#drawerCloseBtn').addEventListener('click', closeDrawer);
$('#drawerBackdrop').addEventListener('click', closeDrawer);
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });

/* ── Export CSV ── */
$('#btnExport').addEventListener('click', () => {
    const rows = $$('#intTbody tr[data-id]').filter(r => r.style.display !== 'none');
    const header = ['N°','Client','Technicien','Catégorie','Date','Priorité','Statut'];
    const lines  = [header];
    rows.forEach(r => {
        const cells = $$('td', r);
        lines.push([
            r.querySelector('.num-badge')?.textContent.trim() ?? '',
            cells[2]?.textContent.trim().replace(/\s+/g,' ') ?? '',
            cells[3]?.textContent.trim().replace(/\s+/g,' ') ?? '',
            cells[4]?.textContent.trim() ?? '',
            cells[5]?.textContent.trim().replace(/\s+/g,' ') ?? '',
            r.dataset.prio ?? '',
            r.dataset.statut ?? '',
        ]);
    });
    const csv  = lines.map(l => l.map(v => `"${v.replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href = url; a.download = `interventions_${new Date().toISOString().split('T')[0]}.csv`;
    a.click(); URL.revokeObjectURL(url);
    showToast('Export CSV prêt', 'success');
});

/* ── Initial render ── */
applyFilters();

})();
</script>
@endpush
@endsection
