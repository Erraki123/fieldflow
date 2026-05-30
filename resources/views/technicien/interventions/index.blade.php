{{-- resources/views/technicien/interventions/index.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Mes interventions')

{{-- ══════ STYLES (inline pour éviter toute dépendance au layout) ══════ --}}
<style>
/* ════ STATS ════ */
.stats-mini-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
@media (max-width: 768px) { .stats-mini-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px) { .stats-mini-grid { grid-template-columns: 1fr 1fr; gap: 8px; } }

.stat-mini-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 16px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: var(--fs-shadow);
    transition: all .2s;
}
.stat-mini-card:hover { box-shadow: var(--fs-shadow-lg); transform: translateY(-1px); }
.stat-mini-info { flex: 1; }
.stat-mini-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--fs-text-muted); margin-bottom: 4px; }
.stat-mini-value { font-family: var(--fs-font-display); font-size: 22px; font-weight: 700; line-height: 1; }
.stat-mini-bar {
    width: 5px; height: 40px;
    border-radius: 3px; flex-shrink: 0;
}

/* ════ FILTER PILLS ════ */
.filter-pills {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    overflow-x: auto;
    scrollbar-width: none;
}
.filter-pills::-webkit-scrollbar { display: none; }
.filter-pill {
    padding: 7px 14px;
    border-radius: 50px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    color: var(--fs-text-muted);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all .18s;
}
.filter-pill:hover { border-color: var(--fs-accent); color: var(--fs-accent); background: var(--fs-accent-muted); }
.filter-pill.active { background: var(--fs-accent); border-color: var(--fs-accent); color: #fff; }
.filter-pill .pill-count {
    background: rgba(255,255,255,.2);
    border-radius: 20px;
    padding: 1px 7px;
    font-size: 11px;
    margin-left: 4px;
}
.filter-pill:not(.active) .pill-count { background: var(--fs-surface-2); color: var(--fs-text-primary); }

/* ════ SEARCH ════ */
.search-wrap {
    position: relative;
    margin-bottom: 16px;
}
.search-wrap i {
    position: absolute; left: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light); font-size: 15px; pointer-events: none;
}
.search-input {
    width: 100%; padding: 10px 12px 10px 38px;
    border: 1px solid var(--fs-border); border-radius: var(--fs-radius-sm);
    background: var(--fs-surface); color: var(--fs-text-primary);
    font-size: 13px; outline: none;
    box-shadow: var(--fs-shadow); transition: all .18s;
}
.search-input:focus { border-color: var(--fs-accent); box-shadow: 0 0 0 3px var(--fs-accent-muted); }

/* ════ TABLE ════ */
.table-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    box-shadow: var(--fs-shadow);
    overflow: hidden;
}
.table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.interventions-table {
    width: 100%; border-collapse: collapse; font-size: 13px;
    min-width: 650px;
}
.interventions-table thead th {
    padding: 11px 14px; background: var(--fs-surface-2);
    font-size: 10px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .06em; color: var(--fs-text-muted);
    text-align: left; white-space: nowrap;
    border-bottom: 1px solid var(--fs-border);
}
.interventions-table tbody td {
    padding: 12px 14px; border-bottom: 1px solid var(--fs-border);
    color: var(--fs-text-primary); vertical-align: middle;
}
.interventions-table tbody tr:last-child td { border-bottom: none; }
.interventions-table tbody tr:hover td { background: var(--fs-surface-2); }

/* Badges */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 50px;
    font-size: 11px; font-weight: 600; white-space: nowrap;
}
.status-badge.envoyee  { background: #F1F5F9; color: #475569; }
.status-badge.acceptee { background: #FFF7ED; color: #EA580C; }
.status-badge.en_cours { background: #FFFBEB; color: #D97706; }
.status-badge.termine  { background: #E0F2FE; color: #0284C7; }
.status-badge.valide   { background: #ECFDF5; color: #059669; }
.status-badge.rejete   { background: #FEF2F2; color: #DC2626; }

.prio-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 8px; border-radius: 4px;
    font-size: 10px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .03em;
}
.prio-badge.critique { background: #FEF2F2; color: #DC2626; }
.prio-badge.urgent   { background: #FFF7ED; color: #EA580C; }
.prio-badge.normal   { background: #F1F5F9; color: #475569; }

/* Actions */
.action-cell { display: flex; gap: 6px; flex-wrap: wrap; }
.btn-terminate {
    background: var(--fs-success); color: #fff;
    padding: 5px 10px; border-radius: 6px;
    font-size: 11px; font-weight: 600; text-decoration: none;
    border: none; cursor: pointer;
    transition: opacity .2s;
}
.btn-terminate:hover { opacity: .85; }
.rejet-motif {
    font-size: 11px; color: #DC2626; max-width: 180px;
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    display: inline-block;
}

/* Empty */
.empty-row td {
    text-align: center; padding: 40px !important;
    color: var(--fs-text-light);
}
.empty-row i { font-size: 32px; display: block; margin-bottom: 8px; opacity: .4; }

/* Responsive */
@media (max-width: 480px) {
    .filter-pill { font-size: 11px; padding: 5px 10px; }
    .interventions-table thead th, .interventions-table tbody td { padding: 10px 10px; }
}
</style>

@section('content')

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;">
            <i class="ti ti-clipboard-list" style="color:var(--fs-accent);margin-right:8px"></i>Mes interventions
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">Suivi de toutes vos missions</p>
    </div>
</div>

{{-- ══ STATS ══ --}}
@php
    $enCours  = $interventions->where('statut', 'en_cours')->count();
    $termines = $interventions->where('statut', 'termine')->count();
    $valides  = $interventions->where('statut', 'valide')->count();
    $rejetes  = $interventions->where('statut', 'rejete')->count();
@endphp
<div class="stats-mini-grid">
    <div class="stat-mini-card">
        <div class="stat-mini-info">
            <div class="stat-mini-label">En cours</div>
            <div class="stat-mini-value" style="color:#EA580C">{{ $enCours }}</div>
        </div>
        <div class="stat-mini-bar" style="background:#EA580C"></div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-info">
            <div class="stat-mini-label">Terminées</div>
            <div class="stat-mini-value" style="color:#0284C7">{{ $termines }}</div>
        </div>
        <div class="stat-mini-bar" style="background:#0284C7"></div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-info">
            <div class="stat-mini-label">Validées</div>
            <div class="stat-mini-value" style="color:#059669">{{ $valides }}</div>
        </div>
        <div class="stat-mini-bar" style="background:#059669"></div>
    </div>
    <div class="stat-mini-card">
        <div class="stat-mini-info">
            <div class="stat-mini-label">Rejetées</div>
            <div class="stat-mini-value" style="color:#DC2626">{{ $rejetes }}</div>
        </div>
        <div class="stat-mini-bar" style="background:#DC2626"></div>
    </div>
</div>

{{-- ══ FILTRES + RECHERCHE ══ --}}
<div class="filter-pills" id="filterPills">
    <button class="filter-pill active" data-filter="all">
        Toutes <span class="pill-count">{{ $interventions->count() }}</span>
    </button>
    <button class="filter-pill" data-filter="en_cours">
        En cours <span class="pill-count">{{ $enCours }}</span>
    </button>
    <button class="filter-pill" data-filter="termine">
        Terminées <span class="pill-count">{{ $termines }}</span>
    </button>
    <button class="filter-pill" data-filter="valide">
        Validées <span class="pill-count">{{ $valides }}</span>
    </button>
    <button class="filter-pill" data-filter="rejete">
        Rejetées <span class="pill-count">{{ $rejetes }}</span>
    </button>
</div>

<div class="search-wrap">
    <i class="ti ti-search"></i>
    <input type="text" id="searchInput" class="search-input" placeholder="Rechercher par N°, client, catégorie..." autocomplete="off">
</div>

{{-- ══ TABLE ══ --}}
<div class="table-card">
    <div class="table-wrap">
        <table class="interventions-table" id="interventionsTable">
            <thead>
                <tr>
                    <th>N° dossier</th>
                    <th>Client</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($interventions as $i)
                <tr data-statut="{{ $i->statut }}" data-search="{{ strtolower($i->numero . ' ' . $i->client->nom_complet . ' ' . ($i->category->nom ?? '')) }}">
                    <td><span style="font-family:monospace;font-weight:600">{{ $i->numero }}</span></td>
                    <td style="font-weight:500">{{ $i->client->nom_complet }}</td>
                    <td>{{ $i->category->nom ?? '—' }}</td>
                    <td style="font-size:12px;color:var(--fs-text-muted)">{{ \Carbon\Carbon::parse($i->date_intervention)->format('d/m/Y') }}</td>
                    <td>
                        <span class="prio-badge {{ $i->priorite }}">
                            @if($i->priorite === 'critique') Critique
                            @elseif($i->priorite === 'urgent') Urgent
                            @else Normal
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="status-badge {{ $i->statut }}">
                            @switch($i->statut)
                                @case('envoyee')  Envoyée @break
                                @case('acceptee') Acceptée @break
                                @case('en_cours') En cours @break
                                @case('termine')  Terminée @break
                                @case('valide')   Validée @break
                                @case('rejete')   Rejetée @break
                                @default {{ ucfirst(str_replace('_', ' ', $i->statut)) }}
                            @endswitch
                        </span>
                    </td>
                    <td class="action-cell">
                        @if($i->statut === 'en_cours')
                            <form method="POST" action="{{ route('technicien.interventions.terminer', $i) }}" style="margin:0">
                                @csrf
                                <button type="submit" class="btn-terminate">
                                    <i class="ti ti-check"></i> Terminer
                                </button>
                            </form>
                        @endif
                        @if($i->statut === 'rejete' && $i->motif_rejet)
                            <span class="rejet-motif" title="{{ $i->motif_rejet }}">
                                <i class="ti ti-alert-circle"></i> {{ $i->motif_rejet }}
                            </span>
                        @endif
                        @if(!in_array($i->statut, ['en_cours','rejete']))
                            <span style="color:var(--fs-text-light);font-size:12px">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="7">
                        <i class="ti ti-inbox"></i>
                        Aucune intervention trouvée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ══ SCRIPTS ══ --}}
<script>
(function() {
    const pills = document.querySelectorAll('#filterPills .filter-pill');
    const rows = document.querySelectorAll('#interventionsTable tbody tr[data-statut]');
    const search = document.getElementById('searchInput');
    let activeFilter = 'all';

    function filter() {
        const query = search.value.toLowerCase().trim();
        rows.forEach(row => {
            const statut = row.dataset.statut;
            const text = row.dataset.search || '';
            const matchFilter = activeFilter === 'all' || statut === activeFilter;
            const matchSearch = !query || text.includes(query);
            row.style.display = (matchFilter && matchSearch) ? '' : 'none';
        });
    }

    pills.forEach(pill => {
        pill.addEventListener('click', function() {
            pills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            activeFilter = this.dataset.filter;
            filter();
        });
    });

    search.addEventListener('input', filter);
})();
</script>
@endsection
