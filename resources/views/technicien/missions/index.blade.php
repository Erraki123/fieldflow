@extends('layouts.technicien')

@section('title', 'Mes Missions')
@section('content')

<style>
/* ════ PAGE HEADER ════ */
.missions-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.missions-header h1 {
    font-family: var(--fs-font-display);
    font-size: 22px;
    font-weight: 700;
    margin: 0 0 4px;
    color: var(--fs-text-primary);
}
.missions-header p { color: var(--fs-text-muted); font-size: 13px; margin: 0; }

/* ════ STATS OVERVIEW ════ */
.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: 10px;
    margin-bottom: 20px;
}
.stat-mini {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 14px 16px;
    text-align: center;
    box-shadow: var(--fs-shadow);
    transition: all .2s;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}
.stat-mini::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    transition: height .2s;
}
.stat-mini:hover { transform: translateY(-2px); box-shadow: var(--fs-shadow-lg); }
.stat-mini.active { border-color: var(--fs-accent); }
.stat-mini.active::before { height: 3px; }
.stat-mini.all::before      { background: var(--fs-accent); }
.stat-mini.envoyee::before  { background: #64748B; }
.stat-mini.en_cours::before { background: #D97706; }
.stat-mini.termine::before  { background: #0284C7; }
.stat-mini.valide::before   { background: #059669; }
.stat-mini.rejete::before   { background: #DC2626; }
.stat-mini-value {
    font-family: var(--fs-font-display);
    font-size: 26px;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 4px;
}
.stat-mini-label { font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: var(--fs-text-muted); }

/* ════ TOOLBAR ════ */
.missions-toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 12px 16px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow);
}
.search-wrap {
    flex: 1;
    min-width: 180px;
    position: relative;
}
.search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fs-text-light);
    font-size: 15px;
    pointer-events: none;
}
.search-input {
    width: 100%;
    padding: 9px 12px 9px 36px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 13px;
    outline: none;
    transition: all .18s;
}
.search-input:focus { border-color: var(--fs-accent); box-shadow: 0 0 0 3px var(--fs-accent-muted); background: var(--fs-surface); }
.sort-btn {
    padding: 9px 14px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-muted);
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all .15s;
    white-space: nowrap;
}
.sort-btn:hover { border-color: var(--fs-accent); color: var(--fs-accent); }
.sort-btn i { font-size: 14px; }
.result-count { font-size: 11px; color: var(--fs-text-light); white-space: nowrap; }

/* ════ MISSION LIST ════ */
.missions-list { display: grid; gap: 12px; }

.mission-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow);
    transition: all .2s;
    display: grid;
    grid-template-columns: 4px 1fr;
    gap: 0;
}
@media (min-width: 769px) { .mission-card:hover { box-shadow: var(--fs-shadow-lg); transform: translateY(-1px); } }
.mission-card:active { transform: scale(.99); }
.mission-card-stripe {
    width: 4px;
    height: 100%;
    border-radius: 4px 0 0 4px;
}
.mission-card-stripe.envoyee  { background: #64748B; }
.mission-card-stripe.acceptee { background: #EA580C; }
.mission-card-stripe.en_cours { background: #D97706; }
.mission-card-stripe.termine  { background: #0284C7; }
.mission-card-stripe.valide   { background: #059669; }
.mission-card-stripe.rejete   { background: #DC2626; }
.mission-card-body { padding: 16px 18px; }

.mission-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}
.mission-card-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--fs-text-primary);
}
.mission-card-badges { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
.numero-badge {
    font-family: 'SF Mono', 'Fira Code', monospace;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 5px;
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    border: 1px solid var(--fs-border);
}
.status-dot {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 50px;
}
.status-dot::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}
.status-dot.envoyee  { background: #F1F5F9; color: #475569; }
.status-dot.envoyee::before  { background: #64748B; }
.status-dot.acceptee { background: #FFF7ED; color: #EA580C; }
.status-dot.acceptee::before { background: #EA580C; }
.status-dot.en_cours { background: #FFFBEB; color: #D97706; }
.status-dot.en_cours::before { background: #D97706; }
.status-dot.termine  { background: #E0F2FE; color: #0284C7; }
.status-dot.termine::before  { background: #0284C7; }
.status-dot.valide   { background: #ECFDF5; color: #059669; }
.status-dot.valide::before   { background: #059669; }
.status-dot.rejete   { background: #FEF2F2; color: #DC2626; }
.status-dot.rejete::before   { background: #DC2626; }

.priority-tag {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    padding: 3px 8px;
    border-radius: 4px;
}
.priority-tag.critique { background: #FEF2F2; color: #DC2626; }
.priority-tag.urgent   { background: #FFF7ED; color: #EA580C; }
.priority-tag.normal   { background: #F1F5F9; color: #64748B; }

.mission-details {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 12px;
    font-size: 12px;
    color: var(--fs-text-muted);
}
.mission-detail {
    display: flex;
    align-items: center;
    gap: 5px;
}
.mission-detail i { font-size: 14px; opacity: .6; flex-shrink: 0; }
.mission-detail a { color: var(--fs-accent); text-decoration: none; }
.mission-detail a:hover { text-decoration: underline; }

.mission-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    padding-top: 12px;
    border-top: 1px solid var(--fs-border);
}
.btn-xs { padding: 6px 12px; font-size: 11.5px; border-radius: 6px; }

/* Empty */
.missions-empty {
    text-align: center;
    padding: 64px 24px;
    color: var(--fs-text-light);
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    box-shadow: var(--fs-shadow);
}
.missions-empty-icon {
    width: 64px; height: 64px;
    border-radius: 50%;
    background: var(--fs-surface-2);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    font-size: 28px;
    color: var(--fs-text-light);
}
.missions-empty p { font-size: 14px; margin: 0; font-weight: 500; }

/* Responsive */
@media (max-width: 768px) {
    .stats-overview { grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .stat-mini { padding: 12px 10px; }
    .stat-mini-value { font-size: 22px; }
    .mission-card-body { padding: 14px; }
    .mission-details { gap: 10px; }
}
@media (max-width: 480px) {
    .stats-overview { grid-template-columns: repeat(3, 1fr); gap: 6px; }
    .stat-mini { padding: 10px 6px; }
    .stat-mini-value { font-size: 18px; }
    .stat-mini-label { font-size: 9px; }
    .mission-actions { flex-direction: column; }
    .mission-actions .btn { width: 100%; justify-content: center; }
    .missions-toolbar { flex-direction: column; align-items: stretch; }
}
</style>

{{-- ══ HEADER ══ --}}
<div class="missions-header">
    <div>
        <h1>Mes missions</h1>
        <p>Gérez vos interventions en cours et à venir</p>
    </div>
    <a href="{{ route('technicien.dashboard') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Tableau de bord
    </a>
</div>

{{-- ══ STATS OVERVIEW ══ --}}
@php
    $all       = $missions->count();
    $envoyees  = $missions->where('statut','envoyee')->count();
    $enCours   = $missions->whereIn('statut',['acceptee','en_cours'])->count();
    $termines  = $missions->where('statut','termine')->count();
    $valides   = $missions->where('statut','valide')->count();
    $rejetes   = $missions->where('statut','rejete')->count();
@endphp
<div class="stats-overview" id="statsOverview">
    <div class="stat-mini all active" data-filter="all">
        <div class="stat-mini-value">{{ $all }}</div>
        <div class="stat-mini-label">Total</div>
    </div>
    <div class="stat-mini envoyee" data-filter="envoyee">
        <div class="stat-mini-value">{{ $envoyees }}</div>
        <div class="stat-mini-label">Nouvelles</div>
    </div>
    <div class="stat-mini en_cours" data-filter="en_cours">
        <div class="stat-mini-value">{{ $enCours }}</div>
        <div class="stat-mini-label">En cours</div>
    </div>
    <div class="stat-mini termine" data-filter="termine">
        <div class="stat-mini-value">{{ $termines }}</div>
        <div class="stat-mini-label">Terminées</div>
    </div>
    <div class="stat-mini valide" data-filter="valide">
        <div class="stat-mini-value">{{ $valides }}</div>
        <div class="stat-mini-label">Validées</div>
    </div>
    <div class="stat-mini rejete" data-filter="rejete">
        <div class="stat-mini-value">{{ $rejetes }}</div>
        <div class="stat-mini-label">Rejetées</div>
    </div>
</div>

{{-- ══ TOOLBAR ══ --}}
<div class="missions-toolbar">
    <div class="search-wrap">
        <i class="ti ti-search"></i>
        <input type="text" id="searchMissions" class="search-input" placeholder="Rechercher par N°, client, adresse..." autocomplete="off">
    </div>
    <button class="sort-btn" id="btnSort" data-sort="desc">
        <i class="ti ti-sort-descending"></i> Plus récent
    </button>
    <span class="result-count" id="resultCount">{{ $all }} résultat(s)</span>
</div>

{{-- ══ MISSIONS LIST ══ --}}
<div class="missions-list" id="missionsList">
    @forelse($missions as $m)
    <div class="mission-card"
         data-statut="{{ $m->statut }}"
         data-date="{{ $m->date_intervention }}"
         data-search="{{ strtolower($m->numero . ' ' . $m->client->nom_complet . ' ' . ($m->adresse_intervention ?? '') . ' ' . $m->client->telephone) }}">
        <div class="mission-card-stripe {{ $m->statut }}"></div>
        <div class="mission-card-body">
            <div class="mission-card-header">
                <div class="mission-card-title">{{ $m->client->nom_complet }}</div>
                <div class="mission-card-badges">
                    <span class="priority-tag {{ $m->priorite }}">
                        {{ $m->priorite === 'critique' ? 'Critique' : ($m->priorite === 'urgent' ? 'Urgent' : 'Normal') }}
                    </span>
                    <span class="status-dot {{ $m->statut }}">
                        @switch($m->statut)
                            @case('envoyee')  Envoyée @break
                            @case('acceptee') Acceptée @break
                            @case('en_cours') En cours @break
                            @case('termine')  Terminée @break
                            @case('valide')   Validée @break
                            @case('rejete')   Rejetée @break
                            @default {{ ucfirst($m->statut) }}
                        @endswitch
                    </span>
                </div>
            </div>

            <div class="mission-details">
                <div class="mission-detail">
                    <i class="ti ti-file-barcode"></i>
                    <span class="numero-badge">{{ $m->numero }}</span>
                </div>
                <div class="mission-detail">
                    <i class="ti ti-calendar-event"></i>
                    {{ \Carbon\Carbon::parse($m->date_intervention)->format('d/m/Y') }}
                    @if($m->heure_souhaitee) à {{ substr($m->heure_souhaitee, 0, 5) }} @endif
                </div>
                @if($m->adresse_intervention || $m->client->adresse)
                <div class="mission-detail">
                    <i class="ti ti-map-pin"></i>
                    {{ Str::limit($m->adresse_intervention ?? $m->client->adresse, 25) }}
                </div>
                @endif
                <div class="mission-detail">
                    <i class="ti ti-phone"></i>
                    <a href="tel:{{ $m->client->telephone }}">{{ $m->client->telephone ?? '—' }}</a>
                </div>
            </div>

            <div class="mission-actions">
                @if(in_array($m->statut, ['envoyee', 'acceptee', 'en_cours']))
                    <a href="{{ route('technicien.missions.carte', $m) }}" class="btn btn-primary btn-xs">
                        <i class="ti ti-map-2"></i> Voir l'itinéraire
                    </a>
                    <a href="tel:{{ $m->client->telephone }}" class="btn btn-outline btn-xs">
                        <i class="ti ti-phone"></i> Appeler
                    </a>
                @endif
                @if($m->statut === 'envoyee')
                    <form method="POST" action="{{ route('technicien.missions.accepter', $m) }}" style="margin:0">
                        @csrf
                        <button type="submit" class="btn btn-success btn-xs">
                            <i class="ti ti-check"></i> Accepter la mission
                        </button>
                    </form>
                @endif
                @if($m->statut === 'termine')
                    <span style="font-size:11px;color:#7C3AED;background:#F5F3FF;padding:5px 10px;border-radius:50px;font-weight:500;">
                        <i class="ti ti-clock"></i> En attente de validation
                    </span>
                @endif
                @if($m->statut === 'rejete' && $m->motif_rejet)
                    <span style="font-size:11px;color:#DC2626;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $m->motif_rejet }}">
                        <i class="ti ti-alert-circle"></i> {{ $m->motif_rejet }}
                    </span>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="missions-empty">
        <div class="missions-empty-icon"><i class="ti ti-clipboard-off"></i></div>
        <p>Aucune mission trouvée</p>
    </div>
    @endforelse
</div>

{{-- ══ SCRIPTS ══ --}}
<script>
(function() {
    const statMinis = document.querySelectorAll('#statsOverview .stat-mini');
    const cards     = document.querySelectorAll('#missionsList .mission-card');
    const search    = document.getElementById('searchMissions');
    const btnSort   = document.getElementById('btnSort');
    const resultCount = document.getElementById('resultCount');
    let activeFilter = 'all';
    let sortDir = 'desc';

    function filterAndSort() {
        const query = search.value.toLowerCase().trim();
        let visible = [];

        cards.forEach(card => {
            const statut = card.dataset.statut;
            const searchText = card.dataset.search || '';
            const matchFilter = activeFilter === 'all' || statut === activeFilter ||
                              (activeFilter === 'en_cours' && (statut === 'acceptee' || statut === 'en_cours'));
            const matchSearch = !query || searchText.includes(query);
            const visible_ = matchFilter && matchSearch;
            card.style.display = visible_ ? '' : 'none';
            if (visible_) visible.push(card);
        });

        // Sort
        visible.sort((a, b) => {
            const da = a.dataset.date || '';
            const db = b.dataset.date || '';
            return sortDir === 'desc' ? db.localeCompare(da) : da.localeCompare(db);
        });
        const list = document.getElementById('missionsList');
        visible.forEach(c => list.appendChild(c));

        resultCount.textContent = visible.length + ' résultat(s)';
    }

    statMinis.forEach(mini => {
        mini.addEventListener('click', function() {
            statMinis.forEach(m => m.classList.remove('active'));
            this.classList.add('active');
            activeFilter = this.dataset.filter;
            filterAndSort();
        });
    });

    search.addEventListener('input', filterAndSort);

    btnSort.addEventListener('click', function() {
        sortDir = sortDir === 'desc' ? 'asc' : 'desc';
        this.innerHTML = sortDir === 'desc'
            ? '<i class="ti ti-sort-descending"></i> Plus récent'
            : '<i class="ti ti-sort-ascending"></i> Plus ancien';
        filterAndSort();
    });
})();
</script>

@endsection
