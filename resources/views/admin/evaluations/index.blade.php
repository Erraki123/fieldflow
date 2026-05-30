@extends('layouts.admin')
@section('title', 'Évaluations')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.eval-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.eval-header h1 { margin: 0; }
.eval-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

/* ════ KPI ROW ════ */
.eval-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
@media (max-width: 900px)  { .eval-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .eval-kpi-row { grid-template-columns: 1fr 1fr; gap:8px; } }

.eval-kpi {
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
.eval-kpi:hover { box-shadow: var(--fs-shadow); }
.eval-kpi-icon {
    width: 38px; height: 38px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.eval-kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text, #0284C7); }
.eval-kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success); }
.eval-kpi-icon.amber  { background: var(--fs-warning-bg);   color: var(--fs-warning-text); }
.eval-kpi-icon.red    { background: #FEF2F2;                color: #DC2626; }
.eval-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); }
.eval-kpi-val   { font-size: 24px; font-weight: 700; color: var(--fs-text-primary); line-height: 1; font-family: var(--fs-font-display); }
.eval-kpi-val.green { color: var(--fs-success); }
.eval-kpi-val.amber { color: var(--fs-warning-text); }
.eval-kpi-val.red   { color: #DC2626; }

/* ════ RATING STARS ════ */
.rating-stars {
    display: inline-flex;
    gap: 2px;
    font-size: 16px;
}
.rating-stars .star-filled { color: #f59e0b; }
.rating-stars .star-empty  { color: #cbd5e1; }

/* ════ TOOLBAR ════ */
.eval-toolbar {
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
.eval-search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
}
.eval-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light);
    font-size: 15px;
    pointer-events: none;
}
.eval-search {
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
.eval-search:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.eval-select {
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
.eval-select:focus { border-color: var(--fs-accent); }

/* ════ TABLE CARD ════ */
.eval-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
}
.eval-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.eval-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.eval-table thead tr {
    background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border);
}
.eval-table th {
    padding: 11px 14px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fs-text-muted);
    white-space: nowrap;
}
.eval-table th.sortable { cursor: pointer; user-select: none; }
.eval-table th.sortable:hover { color: var(--fs-accent); }
.eval-table th.sortable .sort-icon { margin-left: 4px; opacity: .4; font-size: 10px; }
.eval-table th.sorted { color: var(--fs-accent); }
.eval-table th.sorted .sort-icon { opacity: 1; }

.eval-table tbody tr {
    border-bottom: 1px solid var(--fs-border);
    transition: background .14s;
}
.eval-table tbody tr:last-child { border-bottom: none; }
.eval-table tbody tr:hover { background: var(--fs-surface-2); }

.eval-table td {
    padding: 13px 14px;
    color: var(--fs-text-primary);
    vertical-align: middle;
}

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

/* Commentaire */
.comment-cell {
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--fs-text-muted);
    font-style: italic;
}

/* Action button */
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
.btn-icon:hover {
    border-color: var(--fs-accent);
    color: var(--fs-accent);
    background: var(--fs-accent-muted);
}

/* ════ EMPTY STATE ════ */
.eval-empty {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
}
.eval-empty i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .5; }
.eval-empty p { font-size: 13px; margin: 0; }

/* ════ PAGINATION ════ */
.eval-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px 18px;
    border-top: 1px solid var(--fs-border);
}
.pagination-info { font-size: 12px; color: var(--fs-text-muted); }

/* ════ COMMENT MODAL ════ */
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
    max-width: 520px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: translateY(8px);
    transition: transform .25s;
}
.modal-overlay.open .modal-dialog {
    transform: translateY(0);
}
.modal-dialog h2 {
    margin: 0 0 8px;
    font-size: 17px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.modal-dialog h2 i {
    color: var(--fs-accent);
}
.modal-header-info {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--fs-border);
}
.modal-rating {
    display: flex;
    gap: 2px;
    font-size: 20px;
}
.modal-comment-box {
    background: var(--fs-surface-2);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    padding: 16px;
    font-size: 14px;
    color: var(--fs-text-primary);
    line-height: 1.7;
    margin-bottom: 20px;
    min-height: 60px;
    white-space: pre-wrap;
    word-break: break-word;
}
.modal-comment-box.empty {
    color: var(--fs-text-light);
    font-style: italic;
}
.modal-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 20px;
    font-size: 13px;
}
.modal-detail-item label {
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--fs-text-muted);
    display: block;
    margin-bottom: 2px;
}
.modal-detail-item span {
    color: var(--fs-text-primary);
    font-weight: 500;
}
.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    padding-top: 16px;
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
.toast.info    { background: var(--fs-accent); }
@keyframes toastIn  { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
@keyframes toastOut { to { opacity:0; transform:translateY(12px); } }

/* ════ RESPONSIVE ════ */
@media (max-width: 768px) {
    .hide-md { display: none !important; }
    .eval-table th, .eval-table td { padding: 10px 10px; }
    .modal-detail-grid { grid-template-columns: 1fr; }
}
</style>

{{-- ══ HEADER ══ --}}
<div class="eval-header">
    <div>
        <h1>Évaluations clients</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Suivi des retours et satisfaction des clients</p>
    </div>
    <div class="eval-header-actions">
        <button class="btn btn-outline btn-sm" id="btnExport">
            <i class="ti ti-download"></i> Exporter
        </button>
    </div>
</div>

{{-- ══ KPIs ══ --}}
<div class="eval-kpi-row">
    <div class="eval-kpi">
        <div class="eval-kpi-icon blue"><i class="ti ti-star"></i></div>
        <div>
            <div class="eval-kpi-label">Note moyenne</div>
            <div class="eval-kpi-val" id="kpiMoyenne">{{ $stats['moyenne'] ?: '0.0' }}</div>
        </div>
    </div>
    <div class="eval-kpi">
        <div class="eval-kpi-icon green"><i class="ti ti-checkbox"></i></div>
        <div>
            <div class="eval-kpi-label">Total évaluations</div>
            <div class="eval-kpi-val" id="kpiTotal">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="eval-kpi">
        <div class="eval-kpi-icon amber"><i class="ti ti-star-filled"></i></div>
        <div>
            <div class="eval-kpi-label">5 étoiles</div>
            <div class="eval-kpi-val amber" id="kpiCinq">{{ $stats['cinq'] }}</div>
        </div>
    </div>
    <div class="eval-kpi">
        <div class="eval-kpi-icon red"><i class="ti ti-alert-triangle"></i></div>
        <div>
            <div class="eval-kpi-label">Notes faibles (1-2)</div>
            <div class="eval-kpi-val red" id="kpiFaible">{{ $stats['un_deux'] }}</div>
        </div>
    </div>
</div>

{{-- ══ TOOLBAR ══ --}}
<div class="eval-toolbar">
    <div class="eval-search-wrap">
        <i class="ti ti-search"></i>
        <input type="text" id="evalSearch" class="eval-search" placeholder="Rechercher par N° BT, client, technicien…" autocomplete="off">
    </div>
    <select id="filterNote" class="eval-select">
        <option value="">Toutes les notes</option>
        <option value="5">★★★★★ (5)</option>
        <option value="4">★★★★☆ (4)</option>
        <option value="3">★★★☆☆ (3)</option>
        <option value="2">★★☆☆☆ (2)</option>
        <option value="1">★☆☆☆☆ (1)</option>
    </select>
    <select id="filterTechnicien" class="eval-select">
        <option value="">Tous les techniciens</option>
        @foreach($techniciens as $tech)
            <option value="{{ $tech->id }}">{{ $tech->name }}</option>
        @endforeach
    </select>
    <button id="btnReset" class="btn btn-ghost btn-sm" type="button" title="Réinitialiser les filtres">
        <i class="ti ti-filter-off"></i>
    </button>
</div>

{{-- ══ TABLE ══ --}}
<div class="eval-card">
    <div class="eval-table-wrap">
        <table class="eval-table" id="evalTable">
            <thead>
                <tr>
                    <th class="sortable sorted" data-col="numero">N° BT <span class="sort-icon ti ti-chevron-up"></span></th>
                    <th class="sortable" data-col="client">Client <span class="sort-icon ti ti-selector"></span></th>
                    <th class="sortable hide-md" data-col="technicien">Technicien <span class="sort-icon ti ti-selector"></span></th>
                    <th class="sortable" data-col="note">Note <span class="sort-icon ti ti-selector"></span></th>
                    <th class="hide-md">Commentaire</th>
                    <th class="sortable hide-md" data-col="date">Date <span class="sort-icon ti ti-selector"></span></th>
                    <th style="width:50px;text-align:center">Voir</th>
                </tr>
            </thead>
            <tbody id="evalTbody">
                @forelse($evaluations as $evaluation)
                <tr data-id="{{ $evaluation->id }}"
                    data-numero="{{ strtolower($evaluation->intervention->numero ?? '') }}"
                    data-client="{{ strtolower($evaluation->client->nom_complet ?? '') }}"
                    data-technicien="{{ strtolower($evaluation->technicien->name ?? '') }}"
                    data-tech-id="{{ $evaluation->technicien_id }}"
                    data-note="{{ $evaluation->note }}"
                    data-date="{{ $evaluation->created_at->format('Y-m-d') }}"
                    data-commentaire="{{ $evaluation->commentaire ?? '' }}"
                    data-client-tel="{{ $evaluation->client->telephone ?? '' }}"
                    data-date-full="{{ $evaluation->created_at->format('d/m/Y H:i') }}">
                    <td>
                        <span class="num-badge">{{ $evaluation->intervention->numero ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <div style="font-weight:500">{{ $evaluation->client->nom_complet ?? 'N/A' }}</div>
                        @if($evaluation->client->telephone ?? false)
                            <div style="font-size:11px;color:var(--fs-text-light)">{{ $evaluation->client->telephone }}</div>
                        @endif
                    </td>
                    <td class="hide-md">
                        <div style="display:flex;align-items:center;gap:7px">
                            <span style="width:26px;height:26px;border-radius:50%;background:var(--fs-accent-muted);color:var(--fs-accent);display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0">
                                {{ strtoupper(substr($evaluation->technicien->name ?? '?', 0, 1)) }}
                            </span>
                            {{ $evaluation->technicien->name ?? 'N/A' }}
                        </div>
                    </td>
                    <td>
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $evaluation->note ? 'star-filled' : 'star-empty' }}">★</span>
                            @endfor
                        </div>
                    </td>
                    <td class="hide-md">
                        @if($evaluation->commentaire)
                            <span class="comment-cell" title="{{ $evaluation->commentaire }}">{{ $evaluation->commentaire }}</span>
                        @else
                            <span style="color:var(--fs-text-light)">—</span>
                        @endif
                    </td>
                    <td class="hide-md" style="color:var(--fs-text-muted);font-size:12px">
                        <i class="ti ti-calendar-event" style="font-size:12px;margin-right:4px"></i>
                        {{ $evaluation->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td style="text-align:center">
                        <button class="btn-icon btn-view"
                                data-id="{{ $evaluation->id }}"
                                title="Voir le détail"
                                type="button">
                            <i class="ti ti-eye"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr id="emptyRow">
                    <td colspan="7">
                        <div class="eval-empty">
                            <i class="ti ti-star-off"></i>
                            <p>Aucune évaluation pour le moment</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination info --}}
    <div class="eval-pagination">
        <div class="pagination-info" id="paginationInfo">
            Affichage de <strong id="visibleCount">{{ $evaluations->count() }}</strong>
            sur <strong>{{ $evaluations->count() }}</strong> évaluation(s)
        </div>
    </div>
</div>

{{-- ══ COMMENT MODAL ══ --}}
<div class="modal-overlay" id="commentModal">
    <div class="modal-dialog">
        <h2>
            <i class="ti ti-message-circle"></i>
            Détail de l'évaluation
        </h2>

        <div class="modal-header-info">
            <span class="num-badge" id="modalNumero">—</span>
            <div class="modal-rating" id="modalRating"></div>
        </div>

        <div style="margin-bottom:20px">
            <label style="font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--fs-text-muted);display:block;margin-bottom:6px">Commentaire</label>
            <div class="modal-comment-box" id="modalCommentaire">—</div>
        </div>

        <div class="modal-detail-grid">
            <div class="modal-detail-item">
                <label>Client</label>
                <span id="modalClient">—</span>
            </div>
            <div class="modal-detail-item">
                <label>Téléphone</label>
                <span id="modalClientTel">—</span>
            </div>
            <div class="modal-detail-item">
                <label>Technicien</label>
                <span id="modalTechnicien">—</span>
            </div>
            <div class="modal-detail-item">
                <label>Date</label>
                <span id="modalDate">—</span>
            </div>
        </div>

        <div class="modal-actions">
            <button class="btn btn-ghost btn-sm" id="btnCloseModal" type="button">
                <i class="ti ti-x"></i> Fermer
            </button>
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

let searchQuery = '';
let filterNote = '';
let filterTech = '';
let sortCol = 'numero', sortDir = 'asc';

/* ── Toast helper ── */
function showToast(msg, type = 'info') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    const icon = type === 'success' ? 'ti-circle-check' : 'ti-info-circle';
    t.innerHTML = `<i class="ti ${icon}"></i><span>${msg}</span>`;
    $('#toastContainer').appendChild(t);
    setTimeout(() => {
        t.style.animation = 'toastOut .3s ease forwards';
        setTimeout(() => t.remove(), 300);
    }, 3500);
}

/* ── COMMENT MODAL ── */
function openCommentModal(row) {
    const numero = row.querySelector('.num-badge')?.textContent.trim() || 'N/A';
    const note = parseInt(row.dataset.note) || 0;
    const commentaire = row.dataset.commentaire || '';
    const client = row.dataset.client || 'N/A';
    const clientTel = row.dataset.clientTel || '—';
    const technicien = row.dataset.technicien || 'N/A';
    const date = row.dataset.dateFull || row.dataset.date || '—';

    // Set numero
    $('#modalNumero').textContent = numero;

    // Set rating stars
    let starsHtml = '';
    for (let i = 1; i <= 5; i++) {
        starsHtml += `<span style="color:${i <= note ? '#f59e0b' : '#cbd5e1'};font-size:20px">★</span>`;
    }
    $('#modalRating').innerHTML = starsHtml;

    // Set commentaire
    const commentBox = $('#modalCommentaire');
    if (commentaire) {
        commentBox.textContent = commentaire;
        commentBox.classList.remove('empty');
    } else {
        commentBox.textContent = 'Aucun commentaire laissé';
        commentBox.classList.add('empty');
    }

    // Set details
    $('#modalClient').textContent = client;
    $('#modalClientTel').textContent = clientTel;
    $('#modalTechnicien').textContent = technicien;
    $('#modalDate').textContent = date;

    // Open modal
    $('#commentModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeCommentModal() {
    $('#commentModal').classList.remove('open');
    document.body.style.overflow = '';
}

// Click on view button
document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-view');
    if (btn) {
        const row = btn.closest('tr[data-id]');
        if (row) openCommentModal(row);
    }
});

// Close modal
$('#btnCloseModal').addEventListener('click', closeCommentModal);
$('#commentModal').addEventListener('click', e => {
    if (e.target === $('#commentModal')) closeCommentModal();
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && $('#commentModal').classList.contains('open')) {
        closeCommentModal();
    }
});

/* ── FILTER & SORT ── */
function applyFilters() {
    const rows = $$('#evalTbody tr[data-id]');
    let visibleCount = 0;
    let totalNote = 0, countNotes = 0;
    let countCinq = 0, countFaible = 0;

    const filteredRows = rows.filter(r => {
        const numero     = r.dataset.numero || '';
        const client     = r.dataset.client || '';
        const technicien = r.dataset.technicien || '';
        const note       = r.dataset.note || '';
        const techId     = r.dataset.techId || '';

        if (searchQuery) {
            const q = searchQuery.toLowerCase();
            if (!numero.includes(q) && !client.includes(q) && !technicien.includes(q)) return false;
        }
        if (filterNote && note !== filterNote) return false;
        if (filterTech && techId !== filterTech) return false;
        return true;
    });

    // Sort
    filteredRows.sort((a, b) => {
        let va = '', vb = '';
        switch (sortCol) {
            case 'numero':     va = a.dataset.numero;     vb = b.dataset.numero;     break;
            case 'client':     va = a.dataset.client;     vb = b.dataset.client;     break;
            case 'technicien': va = a.dataset.technicien; vb = b.dataset.technicien; break;
            case 'note':       va = a.dataset.note;       vb = b.dataset.note;       break;
            case 'date':       va = a.dataset.date;       vb = b.dataset.date;       break;
        }
        if (sortCol === 'note') {
            return sortDir === 'asc' ? parseInt(va) - parseInt(vb) : parseInt(vb) - parseInt(va);
        }
        return sortDir === 'asc' ? va.localeCompare(vb) : vb.localeCompare(va);
    });

    // Hide all, show filtered
    rows.forEach(r => r.style.display = 'none');
    filteredRows.forEach(r => {
        r.style.display = '';
        visibleCount++;
        const note = parseInt(r.dataset.note) || 0;
        totalNote += note;
        countNotes++;
        if (note === 5) countCinq++;
        if (note === 1 || note === 2) countFaible++;
    });

    // Update empty state
    const emptyRow = $('#emptyRow');
    if (emptyRow) emptyRow.style.display = filteredRows.length === 0 ? '' : 'none';

    // Update KPIs
    const moyenne = countNotes > 0 ? (totalNote / countNotes).toFixed(1) : '0.0';
    $('#kpiMoyenne').textContent = moyenne;
    $('#kpiTotal').textContent = rows.length;
    $('#kpiCinq').textContent = countCinq;
    $('#kpiFaible').textContent = countFaible;

    // Update pagination info
    $('#visibleCount').textContent = filteredRows.length;
    $('#paginationInfo').innerHTML = `Affichage de <strong>${filteredRows.length}</strong> sur <strong>${rows.length}</strong> évaluation(s)`;
}

/* ── SEARCH ── */
let searchTimer;
$('#evalSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        searchQuery = e.target.value.trim();
        applyFilters();
    }, 250);
});

/* ── FILTERS ── */
$('#filterNote').addEventListener('change', e => {
    filterNote = e.target.value;
    applyFilters();
});
$('#filterTechnicien').addEventListener('change', e => {
    filterTech = e.target.value;
    applyFilters();
});

/* ── RESET ── */
$('#btnReset').addEventListener('click', () => {
    searchQuery = ''; filterNote = ''; filterTech = '';
    $('#evalSearch').value = '';
    $('#filterNote').value = '';
    $('#filterTechnicien').value = '';
    applyFilters();
});

/* ── SORT ── */
$$('.eval-table th.sortable').forEach(th => {
    th.addEventListener('click', () => {
        const col = th.dataset.col;
        if (sortCol === col) {
            sortDir = sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            sortCol = col;
            sortDir = 'asc';
        }
        $$('.eval-table th.sortable').forEach(t => {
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
    const rows = $$('#evalTbody tr[data-id]').filter(r => r.style.display !== 'none');
    const header = ['N° BT','Client','Technicien','Note','Commentaire','Date'];
    const lines = [header];

    rows.forEach(r => {
        const numero = r.querySelector('.num-badge')?.textContent.trim() ?? '';
        const client = r.querySelector('td:nth-child(2) div:first-child')?.textContent.trim() ?? '';
        const technicien = r.querySelector('td:nth-child(3)')?.textContent.trim() ?? '';
        const note = r.dataset.note ?? '';
        const comment = r.dataset.commentaire ?? '';
        const date = r.dataset.dateFull ?? r.dataset.date ?? '';

        lines.push([numero, client, technicien, note, comment, date]);
    });

    const csv = lines.map(l => l.map(v => `"${v.replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `evaluations_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    showToast('Export CSV prêt', 'success');
});

/* ── SHOW TOASTS FROM SESSION ── */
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
