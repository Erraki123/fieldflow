@extends('layouts.admin')
@section('title', 'Techniciens')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.tech-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.tech-header h1 { margin: 0; }
.tech-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

/* ════ KPI ROW ════ */
.tech-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
@media (max-width: 900px)  { .tech-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .tech-kpi-row { grid-template-columns: 1fr 1fr; gap:8px; } }

.tech-kpi {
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
.tech-kpi:hover { box-shadow: var(--fs-shadow); }
.tech-kpi-icon {
    width: 38px; height: 38px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.tech-kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text, #0284C7); }
.tech-kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success); }
.tech-kpi-icon.amber  { background: var(--fs-warning-bg);   color: var(--fs-warning-text); }
.tech-kpi-icon.gray   { background: var(--fs-surface-2);    color: var(--fs-text-muted); }
.tech-kpi-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--fs-text-muted); }
.tech-kpi-val   { font-size: 24px; font-weight: 700; color: var(--fs-text-primary); line-height: 1; font-family: var(--fs-font-display); }
.tech-kpi-val.green  { color: var(--fs-success); }
.tech-kpi-val.gray   { color: var(--fs-text-muted); }

/* ════ TOOLBAR ════ */
.tech-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 18px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    margin-bottom: 20px;
    box-shadow: var(--fs-shadow-sm);
}
.tech-search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
}
.tech-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light);
    font-size: 15px;
    pointer-events: none;
}
.tech-search {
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
.tech-search:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.tech-select {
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
.tech-select:focus { border-color: var(--fs-accent); }

/* ════ TECH LIST ════ */
.tech-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 14px;
}
@media (max-width: 480px) { .tech-grid { grid-template-columns: 1fr; } }

.tech-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 20px;
    box-shadow: var(--fs-shadow-sm);
    transition: box-shadow .18s, border-color .18s;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.tech-card:hover {
    box-shadow: var(--fs-shadow);
    border-color: var(--fs-accent-muted);
}
.tech-card-top {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}
.tech-avatar-lg {
    width: 48px; height: 48px;
    border-radius: var(--fs-radius);
    background: var(--fs-accent-muted);
    color: var(--fs-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 700;
    flex-shrink: 0;
}
.tech-card-info { flex: 1; min-width: 0; }
.tech-card-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--fs-text-primary);
    margin-bottom: 2px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.tech-card-email {
    font-size: 12px;
    color: var(--fs-text-light);
    margin-bottom: 6px;
    word-break: break-all;
}
.tech-card-status {
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 50px;
}
.tech-card-status.active   { background: var(--fs-success-bg); color: var(--fs-success); }
.tech-card-status.inactive { background: var(--fs-surface-2);  color: var(--fs-text-muted); }
.status-dot-card { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

.tech-card-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    font-size: 12px;
    color: var(--fs-text-muted);
}
.tech-detail-item {
    display: flex;
    align-items: center;
    gap: 6px;
}
.tech-detail-item i { font-size: 14px; opacity: .7; width: 18px; text-align: center; }

.tech-card-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.cat-tag {
    font-size: 11px;
    font-weight: 500;
    padding: 3px 10px;
    border-radius: 50px;
    background: var(--fs-info-bg);
    color: var(--fs-info-text, #0284C7);
    white-space: nowrap;
}
.cat-tag.empty {
    background: var(--fs-surface-2);
    color: var(--fs-text-light);
}

.tech-card-actions {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    border-top: 1px solid var(--fs-border);
    padding-top: 14px;
    margin-top: auto;
}
.btn-card-action {
    height: 34px;
    padding: 0 14px;
    border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border);
    background: var(--fs-surface);
    color: var(--fs-text-muted);
    font-size: 12px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: all .15s;
}
.btn-card-action:hover {
    border-color: var(--fs-accent);
    color: var(--fs-accent);
    background: var(--fs-accent-muted);
}
.btn-card-action.primary {
    background: var(--fs-accent);
    border-color: var(--fs-accent);
    color: #fff;
}
.btn-card-action.primary:hover {
    background: var(--fs-accent-hover, #1d4ed8);
    border-color: var(--fs-accent-hover, #1d4ed8);
}

/* ════ EMPTY STATE ════ */
.tech-empty {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
    grid-column: 1 / -1;
}
.tech-empty i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .5; }
.tech-empty p { font-size: 13px; margin: 0 0 16px; }

/* ════ RESPONSIVE ════ */
@media (max-width: 768px) {
    .tech-card-details { grid-template-columns: 1fr; }
}
</style>

{{-- ══ HEADER ══ --}}
<div class="tech-header">
    <div>
        <h1>Techniciens</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Gestion des profils, compétences et disponibilités</p>
    </div>
    <div class="tech-header-actions">
        <a href="{{ route('admin.techniciens.create') }}" class="btn btn-sm" style="background:var(--fs-success);border-color:var(--fs-success);">
            <i class="ti ti-plus"></i> Nouveau technicien
        </a>
    </div>
</div>

{{-- ══ KPIs ══ --}}
<div class="tech-kpi-row">
    <div class="tech-kpi">
        <div class="tech-kpi-icon blue"><i class="ti ti-users"></i></div>
        <div>
            <div class="tech-kpi-label">Total techniciens</div>
            <div class="tech-kpi-val" id="kpiTotal">—</div>
        </div>
    </div>
    <div class="tech-kpi">
        <div class="tech-kpi-icon green"><i class="ti ti-user-check"></i></div>
        <div>
            <div class="tech-kpi-label">Actifs</div>
            <div class="tech-kpi-val green" id="kpiActif">—</div>
        </div>
    </div>
    <div class="tech-kpi">
        <div class="tech-kpi-icon amber"><i class="ti ti-category"></i></div>
        <div>
            <div class="tech-kpi-label">Catégories couvertes</div>
            <div class="tech-kpi-val amber" id="kpiCatCount">—</div>
        </div>
    </div>
    <div class="tech-kpi">
        <div class="tech-kpi-icon gray"><i class="ti ti-user-off"></i></div>
        <div>
            <div class="tech-kpi-label">Inactifs</div>
            <div class="tech-kpi-val gray" id="kpiInactif">—</div>
        </div>
    </div>
</div>

{{-- ══ TOOLBAR ══ --}}
<div class="tech-toolbar">
    <div class="tech-search-wrap">
        <i class="ti ti-search"></i>
        <input type="text" id="techSearch" class="tech-search" placeholder="Rechercher par nom, email, téléphone…" autocomplete="off">
    </div>
    <select id="filterActif" class="tech-select">
        <option value="">Tous les statuts</option>
        <option value="1">Actifs</option>
        <option value="0">Inactifs</option>
    </select>
    <select id="filterCategorie" class="tech-select">
        <option value="">Toutes les catégories</option>
        @foreach($allCategories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
        @endforeach
    </select>
    <button id="btnReset" class="btn btn-ghost btn-sm" type="button" title="Réinitialiser les filtres">
        <i class="ti ti-filter-off"></i>
    </button>
</div>

{{-- ══ TECH LIST ══ --}}
<div class="tech-grid" id="techGrid">
    @forelse($techniciens as $tech)
    <div class="tech-card"
         data-name="{{ strtolower($tech->nom_complet) }}"
         data-email="{{ strtolower($tech->email) }}"
         data-tel="{{ $tech->telephone }}"
         data-actif="{{ $tech->actif ? '1' : '0' }}"
         data-cat-ids="{{ $tech->user->categories->pluck('id')->join(',') }}">
        <div class="tech-card-top">
            <div class="tech-avatar-lg">
                {{ strtoupper(substr($tech->nom_complet, 0, 1)) }}
            </div>
            <div class="tech-card-info">
                <div class="tech-card-name">
                    {{ $tech->nom_complet }}
                </div>
                <div class="tech-card-email">{{ $tech->email }}</div>
                <span class="tech-card-status {{ $tech->actif ? 'active' : 'inactive' }}">
                    <span class="status-dot-card"></span>
                    {{ $tech->actif ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>

        <div class="tech-card-details">
            <div class="tech-detail-item">
                <i class="ti ti-phone"></i>
                <span>{{ $tech->telephone ?? 'Non renseigné' }}</span>
            </div>
            @if($tech->user && $tech->user->categories->isNotEmpty())
            <div class="tech-detail-item">
                <i class="ti ti-tag"></i>
                <span>{{ $tech->user->categories->count() }} catégorie(s)</span>
            </div>
            @endif
        </div>

        <div class="tech-card-categories">
            @if($tech->user && $tech->user->categories->isNotEmpty())
                @foreach($tech->user->categories as $cat)
                    <span class="cat-tag">{{ $cat->nom }}</span>
                @endforeach
            @else
                <span class="cat-tag empty">Aucune catégorie</span>
            @endif
        </div>

        <div class="tech-card-actions">
            <a href="{{ route('admin.techniciens.edit', $tech) }}" class="btn-card-action primary">
                <i class="ti ti-edit"></i> Modifier
            </a>
        </div>
    </div>
    @empty
    <div class="tech-empty">
        <i class="ti ti-user-off"></i>
        <p>Aucun technicien enregistré pour le moment.</p>
        <a href="{{ route('admin.techniciens.create') }}" class="btn btn-sm">
            <i class="ti ti-plus"></i> Ajouter un technicien
        </a>
    </div>
    @endforelse
</div>

@push('scripts')
<script>
(function () {
'use strict';

const $ = (s, ctx = document) => ctx.querySelector(s);
const $$ = (s, ctx = document) => [...ctx.querySelectorAll(s)];

let searchQuery   = '';
let filterActif   = '';
let filterCat     = '';

/* ── FILTER CARDS ── */
function applyFilters() {
    const cards = $$('.tech-card');
    let total = 0, actifCount = 0, inactifCount = 0;
    const allCats = new Set();

    cards.forEach(card => {
        const name  = card.dataset.name || '';
        const email = card.dataset.email || '';
        const tel   = card.dataset.tel || '';
        const actif = card.dataset.actif;
        const catIds = card.dataset.catIds ? card.dataset.catIds.split(',') : [];

        // Gather stats from all cards regardless of visibility for accurate KPI
        total++;
        if (actif === '1') actifCount++; else inactifCount++;
        catIds.forEach(id => allCats.add(id));

        // Visibility logic
        let visible = true;

        if (searchQuery) {
            const q = searchQuery.toLowerCase();
            if (!name.includes(q) && !email.includes(q) && !tel.includes(q)) visible = false;
        }
        if (filterActif !== '' && actif !== filterActif) visible = false;
        if (filterCat !== '' && !catIds.includes(filterCat)) visible = false;

        card.style.display = visible ? '' : 'none';
    });

    // Update KPIs
    $('#kpiTotal').textContent   = total;
    $('#kpiActif').textContent   = actifCount;
    $('#kpiInactif').textContent = inactifCount;
    $('#kpiCatCount').textContent = allCats.size;
}

/* ── SEARCH ── */
let searchTimer;
$('#techSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        searchQuery = e.target.value.trim();
        applyFilters();
    }, 200);
});

/* ── SELECT FILTERS ── */
$('#filterActif').addEventListener('change', e => {
    filterActif = e.target.value;
    applyFilters();
});
$('#filterCategorie').addEventListener('change', e => {
    filterCat = e.target.value;
    applyFilters();
});

/* ── RESET ── */
$('#btnReset').addEventListener('click', () => {
    searchQuery = ''; filterActif = ''; filterCat = '';
    $('#techSearch').value = '';
    $('#filterActif').value = '';
    $('#filterCategorie').value = '';
    applyFilters();
});

/* ── INIT KPI ── */
applyFilters();

})();
</script>
@endpush
@endsection
