@extends('layouts.admin')
@section('title', 'Carte des techniciens')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.map-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 20px;
}
.map-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

/* ════ KPI ROW ════ */
.map-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 16px;
}
@media (max-width: 900px)  { .map-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .map-kpi-row { grid-template-columns: 1fr 1fr; gap:8px; } }

.map-kpi {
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
.map-kpi:hover { box-shadow: var(--fs-shadow); }
.map-kpi-icon {
    width: 38px; height: 38px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.map-kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text, #0284C7); }
.map-kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success); }
.map-kpi-icon.amber  { background: var(--fs-warning-bg);   color: var(--fs-warning-text); }
.map-kpi-icon.gray   { background: var(--fs-surface-2);    color: var(--fs-text-muted); }
.map-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); }
.map-kpi-val   { font-size: 24px; font-weight: 700; color: var(--fs-text-primary); line-height: 1; font-family: var(--fs-font-display); }
.map-kpi-val.green  { color: var(--fs-success); }
.map-kpi-val.amber  { color: var(--fs-warning-text); }
.map-kpi-val.gray   { color: var(--fs-text-muted); }

/* ════ TOOLBAR ════ */
.map-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 12px 16px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    margin-bottom: 14px;
    box-shadow: var(--fs-shadow-sm);
}
.map-legend { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
.legend-item {
    display: flex; align-items: center; gap: 6px;
    font-size: 12px; font-weight: 500; color: var(--fs-text-muted);
}
.legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.legend-line {
    width: 26px; height: 2px;
    border-top: 2px dashed #ef4444;
    flex-shrink: 0;
}
.map-toolbar-right { display: flex; align-items: center; gap: 10px; }

/* ════ LAST UPDATE ════ */
.last-update {
    font-size: 11px;
    color: var(--fs-text-light);
    display: flex;
    align-items: center;
    gap: 5px;
}
.update-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--fs-success);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: .5; transform: scale(.8); }
}

/* ════ AUTO-REFRESH TOGGLE ════ */
.auto-toggle {
    display: flex; align-items: center; gap: 7px;
    font-size: 12px; color: var(--fs-text-muted); cursor: pointer; user-select: none;
}
.toggle-track {
    width: 32px; height: 18px;
    background: var(--fs-surface-2);
    border: 1.5px solid var(--fs-border);
    border-radius: 9px;
    position: relative;
    transition: background .2s, border-color .2s;
}
.toggle-track.on { background: var(--fs-success); border-color: var(--fs-success); }
.toggle-thumb {
    position: absolute;
    top: 2px; left: 2px;
    width: 12px; height: 12px;
    border-radius: 50%;
    background: white;
    transition: transform .2s;
    box-shadow: 0 1px 3px rgba(0,0,0,.2);
}
.toggle-track.on .toggle-thumb { transform: translateX(14px); }

/* ════ MAP WRAPPER ════ */
.map-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 14px;
    align-items: start;
}
@media (max-width: 1100px) { .map-layout { grid-template-columns: 1fr; } }

.map-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
}
#map {
    height: calc(100vh - 340px);
    min-height: 480px;
    width: 100%;
    display: block;
}

/* ════ SIDEBAR LIST ════ */
.tech-list-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
    position: sticky;
    top: 16px;
    max-height: calc(100vh - 200px);
    display: flex;
    flex-direction: column;
}
.tech-list-head {
    padding: 14px 16px;
    border-bottom: 1px solid var(--fs-border);
    background: var(--fs-surface-2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}
.tech-list-head h3 { margin: 0; font-size: 13px; font-weight: 700; }
.tech-list-search {
    flex-shrink: 0;
    padding: 10px 14px;
    border-bottom: 1px solid var(--fs-border);
    position: relative;
}
.tech-list-search i {
    position: absolute; left: 24px; top: 50%; transform: translateY(-50%);
    color: var(--fs-text-light); font-size: 13px; pointer-events: none;
}
.tech-search-input {
    width: 100%;
    padding: 8px 10px 8px 30px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface);
    color: var(--fs-text-primary);
    font-size: 12px;
    outline: none;
    box-sizing: border-box;
    transition: border-color .18s;
}
.tech-search-input:focus { border-color: var(--fs-accent); }
.tech-list-body { flex: 1; overflow-y: auto; padding: 8px 0; }

.tech-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    cursor: pointer;
    transition: background .14s;
    border-bottom: 1px solid var(--fs-border);
}
.tech-item:last-child { border-bottom: none; }
.tech-item:hover { background: var(--fs-surface-2); }
.tech-item.active { background: var(--fs-accent-muted); }

.tech-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; flex-shrink: 0;
    position: relative;
}
.tech-avatar.online  { background: var(--fs-success-bg); color: var(--fs-success); }
.tech-avatar.offline { background: var(--fs-surface-2);  color: var(--fs-text-muted); }
.status-dot {
    position: absolute; bottom: 0; right: 0;
    width: 9px; height: 9px; border-radius: 50%;
    border: 2px solid var(--fs-surface);
}
.status-dot.online  { background: var(--fs-success); }
.status-dot.offline { background: var(--fs-text-light); }

.tech-info { flex: 1; min-width: 0; }
.tech-name  { font-size: 12px; font-weight: 600; color: var(--fs-text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tech-meta  { font-size: 11px; color: var(--fs-text-muted); margin-top: 2px; }
.tech-badge {
    font-size: 10px; font-weight: 700; padding: 2px 6px;
    border-radius: 4px; flex-shrink: 0;
}
.tech-badge.mission { background: var(--fs-info-bg); color: var(--fs-info-text,#0284C7); }
.tech-badge.free    { background: var(--fs-surface-2); color: var(--fs-text-light); }

/* ════ ZOOM BTN ════ */
.btn-locate {
    width: 28px; height: 28px;
    border-radius: 6px;
    border: 1px solid var(--fs-border);
    background: var(--fs-surface);
    color: var(--fs-text-muted);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 13px; cursor: pointer; transition: all .15s; flex-shrink: 0;
}
.btn-locate:hover { border-color: var(--fs-accent); color: var(--fs-accent); background: var(--fs-accent-muted); }

/* ════ SPINNER ════ */
.spin { animation: spin .7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ════ EMPTY STATE ════ */
.map-empty {
    text-align: center; padding: 32px 16px;
    color: var(--fs-text-light); font-size: 12px;
}
.map-empty i { font-size: 28px; display: block; margin-bottom: 8px; opacity: .4; }

/* ════ TOAST ════ */
.toast-container { position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none; }
.toast { min-width:220px;max-width:320px;padding:10px 14px;border-radius:var(--fs-radius-sm);font-size:13px;font-weight:500;color:#fff;box-shadow:0 4px 16px rgba(0,0,0,.18);display:flex;align-items:center;gap:8px;pointer-events:all;animation:toastIn .3s ease forwards; }
.toast.success { background:var(--fs-success,#059669); }
.toast.info    { background:var(--fs-accent); }
@keyframes toastIn  { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
@keyframes toastOut { to{opacity:0;transform:translateY(8px)} }
</style>

{{-- ══ HEADER ══ --}}
<div class="map-header">
    <div>
        <h1 style="margin:0">Carte des techniciens</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Suivi en temps réel — positions et missions actives</p>
    </div>
    <div class="map-header-actions">
        <div class="last-update" id="lastUpdate">
            <span class="update-dot" id="updateDot" style="background:var(--fs-text-light)"></span>
            En attente…
        </div>
        <label class="auto-toggle" id="autoToggleLabel" title="Actualisation automatique toutes les 30s">
            <div class="toggle-track on" id="toggleTrack">
                <div class="toggle-thumb"></div>
            </div>
            Auto
        </label>
        <button class="btn btn-sm" id="btnRefresh" type="button">
            <i class="ti ti-refresh" id="refreshIcon"></i> Actualiser
        </button>
    </div>
</div>

{{-- ══ KPIs ══ --}}
<div class="map-kpi-row">
    <div class="map-kpi">
        <div class="map-kpi-icon blue"><i class="ti ti-users"></i></div>
        <div>
            <div class="map-kpi-label">Total techniciens</div>
            <div class="map-kpi-val" id="statTotal">—</div>
        </div>
    </div>
    <div class="map-kpi">
        <div class="map-kpi-icon green"><i class="ti ti-wifi"></i></div>
        <div>
            <div class="map-kpi-label">En ligne</div>
            <div class="map-kpi-val green" id="statActif">—</div>
        </div>
    </div>
    <div class="map-kpi">
        <div class="map-kpi-icon amber"><i class="ti ti-clipboard-list"></i></div>
        <div>
            <div class="map-kpi-label">Missions actives</div>
            <div class="map-kpi-val amber" id="statMissions">—</div>
        </div>
    </div>
    <div class="map-kpi">
        <div class="map-kpi-icon gray"><i class="ti ti-wifi-off"></i></div>
        <div>
            <div class="map-kpi-label">Hors ligne</div>
            <div class="map-kpi-val gray" id="statOffline">—</div>
        </div>
    </div>
</div>

{{-- ══ TOOLBAR / LEGEND ══ --}}
<div class="map-toolbar">
    <div class="map-legend">
        <div class="legend-item">
            <span class="legend-dot" style="background:#059669"></span>
            Technicien actif
        </div>
        <div class="legend-item">
            <span class="legend-dot" style="background:#6B7280"></span>
            Technicien hors ligne
        </div>
        <div class="legend-item">
            <span class="legend-dot" style="background:var(--fs-accent,#2057E3)"></span>
            Lieu d'intervention
        </div>
        <div class="legend-item">
            <span class="legend-line"></span>
            Trajet vers client
        </div>
    </div>
    <div class="map-toolbar-right">
        <button class="btn btn-ghost btn-sm" id="btnFitAll" type="button" title="Ajuster la vue à tous les marqueurs">
            <i class="ti ti-maximize"></i> Tout afficher
        </button>
    </div>
</div>

{{-- ══ MAP LAYOUT ══ --}}
<div class="map-layout">

    {{-- Map card --}}
    <div class="map-card">
        <div id="map"></div>
    </div>

    {{-- Tech list sidebar --}}
    <div class="tech-list-card">
        <div class="tech-list-head">
            <h3><i class="ti ti-list" style="font-size:14px;color:var(--fs-accent);margin-right:6px"></i>Techniciens</h3>
            <span class="badge badge-en_cours" id="techCount" style="font-size:11px">—</span>
        </div>
        <div class="tech-list-search">
            <i class="ti ti-search"></i>
            <input type="text" class="tech-search-input" id="techSearchInput" placeholder="Rechercher…">
        </div>
        <div class="tech-list-body" id="techListBody">
            <div class="map-empty">
                <i class="ti ti-loader spin"></i>
                <p>Chargement…</p>
            </div>
        </div>
    </div>

</div>

<div class="toast-container" id="toastContainer"></div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
'use strict';

/* ── Toast helper ── */
function showToast(msg, type = 'info') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<i class="ti ${type === 'success' ? 'ti-circle-check' : 'ti-info-circle'}"></i><span>${msg}</span>`;
    document.getElementById('toastContainer').appendChild(t);
    setTimeout(() => { t.style.animation = 'toastOut .3s forwards'; setTimeout(() => t.remove(), 300); }, 3000);
}

/* ── Map init ── */
const map = L.map('map', { zoomControl: true }).setView([33.5731, -7.5898], 7);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap', maxZoom: 19
}).addTo(map);

let techMarkers    = {};
let clientMarkers  = [];
let routeLines     = [];
let lastData       = null;
let autoTimer      = null;
let autoEnabled    = true;
let activeTechId   = null;
let techSearchQ    = '';

/* ── Custom icons ── */
function techIcon(actif, name) {
    const bg = actif ? '#059669' : '#6B7280';
    const initial = name ? name.charAt(0).toUpperCase() : '?';
    return L.divIcon({
        html: `<div style="background:${bg};color:#fff;padding:5px 10px 5px 8px;border-radius:7px;font-size:11px;font-weight:700;white-space:nowrap;box-shadow:0 2px 8px rgba(0,0,0,.25);display:flex;align-items:center;gap:5px;">
                   <span style="width:18px;height:18px;border-radius:50%;background:rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:800">${initial}</span>
                   ${name}
                   ${actif ? '<span style="width:6px;height:6px;border-radius:50%;background:#fff;opacity:.9;margin-left:2px"></span>' : ''}
               </div>`,
        className: '',
        iconAnchor: [0, 14]
    });
}

function clientIcon(numero) {
    const accent = getComputedStyle(document.documentElement).getPropertyValue('--fs-accent').trim() || '#2057E3';
    return L.divIcon({
        html: `<div style="background:${accent};color:#fff;padding:4px 9px;border-radius:6px;font-size:10px;font-weight:700;box-shadow:0 2px 6px rgba(0,0,0,.22);white-space:nowrap;display:flex;align-items:center;gap:4px">
                   <i class="ti ti-map-pin" style="font-size:11px"></i>${numero}
               </div>`,
        className: '',
        iconAnchor: [0, 13]
    });
}

/* ── Load data ── */
function loadData() {
    const icon = document.getElementById('refreshIcon');
    icon.classList.add('spin');
    document.getElementById('updateDot').style.background = 'var(--fs-warning-text, #D97706)';

    fetch('{{ route("admin.map.data") }}')
        .then(r => r.json())
        .then(data => {
            lastData = data;
            updateMap(data);
            updateStats(data);
            renderSidebar(data);
            const now = new Date().toLocaleTimeString('fr-FR', { hour:'2-digit', minute:'2-digit', second:'2-digit' });
            document.getElementById('lastUpdate').innerHTML =
                `<span class="update-dot" id="updateDot"></span> Mis à jour à ${now}`;
        })
        .catch(() => {
            showToast('Erreur de chargement des données', 'danger');
            document.getElementById('updateDot').style.background = '#DC2626';
        })
        .finally(() => {
            icon.classList.remove('spin');
        });
}

/* ── Update map ── */
function updateMap(data) {
    // Clear client markers & routes
    clientMarkers.forEach(m => map.removeLayer(m));
    routeLines.forEach(l => map.removeLayer(l));
    clientMarkers = [];
    routeLines    = [];

    // Client / intervention markers
    data.interventions.forEach(i => {
        if (!i.lat || !i.lng) return;
        const m = L.marker([i.lat, i.lng], { icon: clientIcon(i.numero) })
            .addTo(map)
            .bindPopup(buildClientPopup(i), { maxWidth: 240 });
        clientMarkers.push(m);
    });

    // Technician markers
    const existingIds = Object.keys(techMarkers).map(Number);
    const newIds      = data.techniciens.map(t => t.id);
    existingIds.forEach(id => {
        if (!newIds.includes(id)) { map.removeLayer(techMarkers[id]); delete techMarkers[id]; }
    });

    data.techniciens.forEach(t => {
        if (!t.lat || !t.lng) return;
        const popup = buildTechPopup(t);
        if (techMarkers[t.id]) {
            techMarkers[t.id].setLatLng([t.lat, t.lng]).setIcon(techIcon(t.actif, t.name)).setPopupContent(popup);
        } else {
            techMarkers[t.id] = L.marker([t.lat, t.lng], { icon: techIcon(t.actif, t.name) })
                .addTo(map)
                .bindPopup(popup, { maxWidth: 260 });
            techMarkers[t.id].on('click', () => highlightTech(t.id));
        }

        // Route line
        if (t.mission) {
            const ci = data.interventions.find(i => i.numero === t.mission.numero);
            if (ci?.lat && ci?.lng) {
                const line = L.polyline([[t.lat, t.lng], [ci.lat, ci.lng]], {
                    color: '#ef4444', weight: 2, dashArray: '7,5', opacity: .75
                }).addTo(map);
                routeLines.push(line);
            }
        }
    });
}

/* ── Popups ── */
function buildClientPopup(i) {
    const accent = getComputedStyle(document.documentElement).getPropertyValue('--fs-accent').trim() || '#2057E3';
    const statusColor = i.statut === 'en_cours' ? '#D97706' : accent;
    const statusLabel = i.statut === 'en_cours' ? 'En cours' : 'Acceptée';
    return `<div style="font-size:12px;line-height:1.7;min-width:180px">
        <div style="font-weight:700;margin-bottom:8px;display:flex;align-items:center;gap:6px">
            <span style="background:${accent};color:#fff;padding:2px 8px;border-radius:5px;font-family:monospace;font-size:11px">${i.numero}</span>
            <span style="background:${statusColor};color:#fff;padding:2px 7px;border-radius:5px;font-size:10px">${statusLabel}</span>
        </div>
        <div style="display:grid;gap:3px">
            <div><span style="color:#6B7280">Client :</span> <strong>${i.client}</strong></div>
            <div><span style="color:#6B7280">Technicien :</span> ${i.tech}</div>
            <div><span style="color:#6B7280">Catégorie :</span> ${i.category}</div>
            ${i.adresse ? `<div style="color:#9CA3AF;font-size:11px;margin-top:4px"><i class="ti ti-map-pin" style="font-size:10px"></i> ${i.adresse}</div>` : ''}
        </div>
    </div>`;
}

function buildTechPopup(t) {
    const bg      = t.actif ? '#059669' : '#6B7280';
    const statusHtml = t.actif
        ? `<span style="background:#D1FAE5;color:#065F46;padding:3px 8px;border-radius:5px;font-size:11px">● En ligne</span>`
        : `<span style="background:#F3F4F6;color:#6B7280;padding:3px 8px;border-radius:5px;font-size:11px">● Hors ligne${t.location_updated_at ? ' — ' + t.location_updated_at : ''}</span>`;
    const missionHtml = t.mission
        ? `<div style="background:#F0F9FF;padding:8px 10px;border-radius:6px;border-left:3px solid #0284C7;margin-top:8px;font-size:11px">
               <div style="font-weight:700;margin-bottom:3px;color:#0284C7"><i class="ti ti-clipboard-list" style="font-size:11px"></i> Mission en cours</div>
               <strong>${t.mission.numero}</strong> — ${t.mission.client}
               ${t.mission.adresse ? `<div style="color:#9CA3AF;margin-top:2px"><i class="ti ti-map-pin" style="font-size:10px"></i> ${t.mission.adresse}</div>` : ''}
           </div>`
        : `<div style="color:#9CA3AF;font-size:11px;margin-top:8px;font-style:italic">Aucune mission en cours</div>`;
    return `<div style="font-size:12px;line-height:1.7;min-width:200px">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
            <span style="width:30px;height:30px;border-radius:50%;background:${bg};color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">${t.name.charAt(0).toUpperCase()}</span>
            <strong style="font-size:13px">${t.name}</strong>
        </div>
        ${statusHtml}
        ${missionHtml}
    </div>`;
}

/* ── Stats ── */
function updateStats(data) {
    const total    = data.techniciens.length;
    const online   = data.techniciens.filter(t => t.actif).length;
    const missions = data.techniciens.filter(t => t.mission).length;
    document.getElementById('statTotal').textContent    = total;
    document.getElementById('statActif').textContent    = online;
    document.getElementById('statMissions').textContent = missions;
    document.getElementById('statOffline').textContent  = total - online;
    document.getElementById('techCount').textContent    = total;
}

/* ── Sidebar list ── */
function renderSidebar(data) {
    const q     = techSearchQ.toLowerCase();
    const techs = data.techniciens.filter(t =>
        !q || t.name.toLowerCase().includes(q)
    );
    const body  = document.getElementById('techListBody');
    if (!techs.length) {
        body.innerHTML = `<div class="map-empty"><i class="ti ti-user-off"></i><p>Aucun technicien trouvé</p></div>`;
        return;
    }
    body.innerHTML = techs.map(t => `
        <div class="tech-item${activeTechId === t.id ? ' active' : ''}" data-id="${t.id}">
            <div class="tech-avatar ${t.actif ? 'online' : 'offline'}">
                ${t.name.charAt(0).toUpperCase()}
                <span class="status-dot ${t.actif ? 'online' : 'offline'}"></span>
            </div>
            <div class="tech-info">
                <div class="tech-name">${t.name}</div>
                <div class="tech-meta">${t.actif ? 'En ligne' : 'Hors ligne'}</div>
            </div>
            <span class="tech-badge ${t.mission ? 'mission' : 'free'}">${t.mission ? '1 mission' : 'Libre'}</span>
            ${t.lat && t.lng ? `<button class="btn-locate" data-id="${t.id}" title="Centrer"><i class="ti ti-map-pin"></i></button>` : ''}
        </div>
    `).join('');

    // Events
    body.querySelectorAll('.tech-item').forEach(el => {
        el.addEventListener('click', () => highlightTech(parseInt(el.dataset.id)));
    });
    body.querySelectorAll('.btn-locate').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            locateTech(parseInt(btn.dataset.id));
        });
    });
}

function highlightTech(id) {
    activeTechId = id;
    if (techMarkers[id]) {
        map.setView(techMarkers[id].getLatLng(), 14, { animate: true });
        techMarkers[id].openPopup();
    }
    if (lastData) renderSidebar(lastData);
}

function locateTech(id) {
    if (techMarkers[id]) {
        map.flyTo(techMarkers[id].getLatLng(), 15, { animate: true, duration: .8 });
        techMarkers[id].openPopup();
    }
}

/* ── Fit all ── */
document.getElementById('btnFitAll').addEventListener('click', () => {
    const allLatLng = [
        ...Object.values(techMarkers).map(m => m.getLatLng()),
        ...clientMarkers.map(m => m.getLatLng()),
    ];
    if (allLatLng.length > 0) {
        map.fitBounds(L.latLngBounds(allLatLng), { padding: [40, 40], animate: true });
    }
});

/* ── Refresh button ── */
document.getElementById('btnRefresh').addEventListener('click', loadData);

/* ── Auto-refresh toggle ── */
document.getElementById('autoToggleLabel').addEventListener('click', () => {
    autoEnabled = !autoEnabled;
    const track = document.getElementById('toggleTrack');
    track.classList.toggle('on', autoEnabled);
    if (autoEnabled) {
        autoTimer = setInterval(loadData, 30000);
        showToast('Actualisation automatique activée', 'success');
    } else {
        clearInterval(autoTimer);
        showToast('Actualisation automatique désactivée', 'info');
    }
});

/* ── Tech search ── */
document.getElementById('techSearchInput').addEventListener('input', function () {
    techSearchQ = this.value.trim();
    if (lastData) renderSidebar(lastData);
});

/* ── Init ── */
loadData();
autoTimer = setInterval(loadData, 30000);

})();
</script>
@endpush
@endsection
