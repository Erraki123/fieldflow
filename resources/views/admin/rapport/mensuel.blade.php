@extends('layouts.admin')
@section('title', 'Rapport Mensuel')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.rapport-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.rapport-header h1 { margin: 0; font-size: 22px; }
.rapport-header-subtitle { color: var(--fs-text-muted); margin: 4px 0 0; font-size: 13px; }
.rapport-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

/* ════ FILTER BAR ════ */
.rapport-filter {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 16px 20px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    margin-bottom: 24px;
    box-shadow: var(--fs-shadow-sm);
}
.rapport-filter-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--fs-text-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
    display: flex;
    align-items: center;
    gap: 6px;
}
.rapport-filter select {
    padding: 10px 40px 10px 14px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 14px;
    font-weight: 500;
    outline: none;
    cursor: pointer;
    transition: all .18s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    min-width: 140px;
}
.rapport-filter select:hover { border-color: var(--fs-accent); }
.rapport-filter select:focus { border-color: var(--fs-accent); box-shadow: 0 0 0 3px var(--fs-accent-muted); background: var(--fs-surface); }
.filter-separator { width: 1px; height: 24px; background: var(--fs-border); margin: 0 4px; }

/* ════ KPI ROW ════ */
.rapport-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
@media (max-width: 1000px) { .rapport-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 500px)  { .rapport-kpi-row { grid-template-columns: 1fr; } }

.rapport-kpi {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: var(--fs-shadow-sm);
    transition: all .2s;
    cursor: default;
}
.rapport-kpi:hover {
    box-shadow: var(--fs-shadow);
    transform: translateY(-1px);
}
.rapport-kpi-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
}
.rapport-kpi-icon.blue   { background: #EFF6FF; color: #2563EB; }
.rapport-kpi-icon.green  { background: #ECFDF5; color: #059669; }
.rapport-kpi-icon.amber  { background: #FFFBEB; color: #D97706; }
.rapport-kpi-icon.purple { background: #F5F3FF; color: #7C3AED; }
.rapport-kpi-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fs-text-muted);
    margin-bottom: 4px;
}
.rapport-kpi-val {
    font-size: 26px;
    font-weight: 700;
    color: var(--fs-text-primary);
    line-height: 1;
    font-family: var(--fs-font-display, 'Inter', sans-serif);
}
.rapport-kpi-val.green  { color: #059669; }
.rapport-kpi-val.amber  { color: #D97706; }
.rapport-kpi-sub {
    font-size: 11px;
    color: var(--fs-text-light);
    margin-top: 2px;
}

/* ════ SECTION CARD ════ */
.section-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: var(--fs-shadow-sm);
}
.section-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--fs-border);
}
.section-card h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--fs-text-primary);
}
.section-card h2 i {
    color: var(--fs-accent);
    font-size: 18px;
    width: 32px; height: 32px;
    background: var(--fs-accent-muted);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.section-badge {
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 50px;
    background: var(--fs-surface-2);
    color: var(--fs-text-muted);
}

/* ════ STATUT BARS ════ */
.statut-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}
@media (max-width: 700px) { .statut-grid { grid-template-columns: 1fr; } }

.statut-card {
    padding: 18px;
    border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border);
    background: var(--fs-surface-2);
    text-align: center;
    transition: all .2s;
}
.statut-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.06); }
.statut-card-value {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 4px;
    line-height: 1;
}
.statut-card-label {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
}
.statut-card-bar {
    height: 4px;
    border-radius: 2px;
    margin-top: 12px;
    background: var(--fs-border);
    overflow: hidden;
}
.statut-card-bar-inner {
    height: 100%;
    border-radius: 2px;
    transition: width .6s ease;
}
.statut-card.valide  { border-color: #A7F3D0; }
.statut-card.encours { border-color: #93C5FD; }
.statut-card.rejete  { border-color: #FECACA; }
.statut-card.valide  .statut-card-value { color: #059669; }
.statut-card.encours .statut-card-value { color: #2563EB; }
.statut-card.rejete  .statut-card-value { color: #DC2626; }
.statut-card.valide  .statut-card-label { color: #059669; }
.statut-card.encours .statut-card-label { color: #2563EB; }
.statut-card.rejete  .statut-card-label { color: #DC2626; }
.statut-card.valide  .statut-card-bar-inner { background: #059669; }
.statut-card.encours .statut-card-bar-inner { background: #2563EB; }
.statut-card.rejete  .statut-card-bar-inner { background: #DC2626; }

.statut-card-percent {
    font-size: 11px;
    color: var(--fs-text-light);
    margin-top: 6px;
}

/* ════ TABLE ════ */
.rapport-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: var(--fs-radius-sm);
}
.rapport-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.rapport-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--fs-text-muted);
    background: var(--fs-surface-2);
    border-bottom: 2px solid var(--fs-border);
    white-space: nowrap;
}
.rapport-table tbody td {
    padding: 14px 16px;
    color: var(--fs-text-primary);
    vertical-align: middle;
    border-bottom: 1px solid var(--fs-border);
}
.rapport-table tbody tr:last-child td { border-bottom: none; }
.rapport-table tbody tr:hover { background: var(--fs-surface-2); }
.rapport-table tbody tr.total-row {
    background: var(--fs-accent-muted);
    font-weight: 700;
    border-top: 2px solid var(--fs-accent);
}
.rapport-table tbody tr.total-row td {
    padding: 16px;
    font-size: 14px;
}

/* Tech avatar */
.tech-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
    background: var(--fs-accent-muted);
    color: var(--fs-accent);
}

/* Badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}
.status-badge.valide    { background: #ECFDF5; color: #059669; }
.status-badge.en_cours  { background: #EFF6FF; color: #2563EB; }
.status-badge.rejete    { background: #FEF2F2; color: #DC2626; }
.status-badge.termine   { background: #F5F3FF; color: #7C3AED; }
.status-badge.envoyee   { background: #FFFBEB; color: #D97706; }

/* Numero */
.num-badge {
    font-family: 'SF Mono', 'Fira Code', monospace;
    font-size: 12px;
    background: var(--fs-surface-2);
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid var(--fs-border);
    color: var(--fs-text-primary);
    font-weight: 600;
}

/* Stars */
.rating-stars { color: #F59E0B; font-weight: 600; }

/* Empty */
.rapport-empty {
    text-align: center;
    padding: 48px 24px;
    color: var(--fs-text-light);
}
.rapport-empty i { font-size: 40px; display: block; margin-bottom: 12px; opacity: .4; }
.rapport-empty p { font-size: 14px; margin: 0; font-weight: 500; }

/* ════ RESPONSIVE ════ */
@media (max-width: 768px) {
    .hide-md { display: none !important; }
    .rapport-table th, .rapport-table td { padding: 10px 12px; }
    .section-card { padding: 16px; }
}
</style>

@php
    $moisNoms = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    $nomMois = $moisNoms[$mois] ?? '';
    $total = $data['statuts']['total'] ?? 0;
    $maxCount = max($total, 1);
@endphp

{{-- ══ HEADER ══ --}}
<div class="rapport-header">
    <div>
        <h1>Rapport mensuel</h1>
        <p class="rapport-header-subtitle">{{ $nomMois }} {{ $annee }} — Statistiques et analyse des interventions</p>
    </div>
    <div class="rapport-header-actions">
        <a href="{{ route('admin.rapport.mensuel.pdf', ['mois' => $mois, 'annee' => $annee]) }}"
           class="btn btn-sm"
           style="background:#DC2626;border-color:#DC2626;padding:10px 18px;">
            <i class="ti ti-file-type-pdf"></i> Télécharger PDF
        </a>
    </div>
</div>

{{-- ══ FILTER BAR ══ --}}
<form method="GET" action="{{ route('admin.rapport.mensuel') }}" class="rapport-filter">
    <span class="rapport-filter-label">
        <i class="ti ti-calendar"></i> Période
    </span>
    <select name="mois">
        @foreach(range(1, 12) as $m)
            <option value="{{ $m }}" {{ $m == $mois ? 'selected' : '' }}>{{ $moisNoms[$m] }}</option>
        @endforeach
    </select>
    <select name="annee">
        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
            <option value="{{ $y }}" {{ $y == $annee ? 'selected' : '' }}>{{ $y }}</option>
        @endfor
    </select>
    <span class="filter-separator"></span>
    <button type="submit" class="btn btn-sm" style="background:var(--fs-accent);border-color:var(--fs-accent);padding:10px 18px;">
        <i class="ti ti-eye"></i> Afficher le rapport
    </button>
</form>

{{-- ══ KPIs ══ --}}
<div class="rapport-kpi-row">
    <div class="rapport-kpi">
        <div class="rapport-kpi-icon blue"><i class="ti ti-clipboard-list"></i></div>
        <div>
            <div class="rapport-kpi-label">Total interventions</div>
            <div class="rapport-kpi-val">{{ $total }}</div>
            <div class="rapport-kpi-sub">{{ $nomMois }} {{ $annee }}</div>
        </div>
    </div>
    <div class="rapport-kpi">
        <div class="rapport-kpi-icon green"><i class="ti ti-cash"></i></div>
        <div>
            <div class="rapport-kpi-label">Chiffre d'affaires</div>
            <div class="rapport-kpi-val green">{{ number_format($data['ca_total'], 0) }} <span style="font-size:14px">DH</span></div>
            <div class="rapport-kpi-sub">Montant total facturé</div>
        </div>
    </div>
    <div class="rapport-kpi">
        <div class="rapport-kpi-icon amber"><i class="ti ti-star-filled"></i></div>
        <div>
            <div class="rapport-kpi-label">Satisfaction client</div>
            <div class="rapport-kpi-val amber">
                @if($data['note_moyenne'])
                    {{ $data['note_moyenne'] }} <span style="font-size:16px">/5</span>
                @else
                    —
                @endif
            </div>
            <div class="rapport-kpi-sub">Note moyenne</div>
        </div>
    </div>
    <div class="rapport-kpi">
        <div class="rapport-kpi-icon purple"><i class="ti ti-users"></i></div>
        <div>
            <div class="rapport-kpi-label">Clients uniques</div>
            <div class="rapport-kpi-val">{{ $data['nb_clients'] }}</div>
            <div class="rapport-kpi-sub">Clients servis ce mois</div>
        </div>
    </div>
</div>

{{-- ══ STATUT DES INTERVENTIONS ══ --}}
<div class="section-card">
    <div class="section-card-header">
        <h2><i class="ti ti-chart-pie"></i> Répartition par statut</h2>
        <span class="section-badge">{{ $total }} intervention(s)</span>
    </div>
    <div class="statut-grid">
        @php
            $valide   = $data['statuts']['valide'] ?? 0;
            $enCours  = $data['statuts']['en_cours'] ?? 0;
            $rejete   = $data['statuts']['rejete'] ?? 0;
        @endphp
        <div class="statut-card valide">
            <div class="statut-card-value">{{ $valide }}</div>
            <div class="statut-card-label"><i class="ti ti-circle-check" style="margin-right:4px"></i> Validées</div>
            <div class="statut-card-bar"><div class="statut-card-bar-inner" style="width:{{ ($valide/$maxCount)*100 }}%"></div></div>
            <div class="statut-card-percent">{{ $total > 0 ? round(($valide/$total)*100) : 0 }}% du total</div>
        </div>
        <div class="statut-card encours">
            <div class="statut-card-value">{{ $enCours }}</div>
            <div class="statut-card-label"><i class="ti ti-refresh" style="margin-right:4px"></i> En cours</div>
            <div class="statut-card-bar"><div class="statut-card-bar-inner" style="width:{{ ($enCours/$maxCount)*100 }}%"></div></div>
            <div class="statut-card-percent">{{ $total > 0 ? round(($enCours/$total)*100) : 0 }}% du total</div>
        </div>
        <div class="statut-card rejete">
            <div class="statut-card-value">{{ $rejete }}</div>
            <div class="statut-card-label"><i class="ti ti-x" style="margin-right:4px"></i> Rejetées</div>
            <div class="statut-card-bar"><div class="statut-card-bar-inner" style="width:{{ ($rejete/$maxCount)*100 }}%"></div></div>
            <div class="statut-card-percent">{{ $total > 0 ? round(($rejete/$total)*100) : 0 }}% du total</div>
        </div>
    </div>
</div>

{{-- ══ PERFORMANCE TECHNICIENS ══ --}}
<div class="section-card">
    <div class="section-card-header">
        <h2><i class="ti ti-users-group"></i> Performance par technicien</h2>
        <span class="section-badge">{{ $data['par_technicien']->count() }} technicien(s)</span>
    </div>
    <div class="rapport-table-wrap">
        <table class="rapport-table">
            <thead>
                <tr>
                    <th>Technicien</th>
                    <th style="text-align:center">Total</th>
                    <th style="text-align:center">Validées</th>
                    <th style="text-align:right">C.A. généré</th>
                    <th style="text-align:center">Note moy.</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['par_technicien'] as $t)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <span class="tech-avatar">{{ strtoupper(substr($t['nom'], 0, 1)) }}</span>
                                <strong>{{ $t['nom'] }}</strong>
                            </div>
                        </td>
                        <td style="text-align:center;font-weight:600">{{ $t['total'] }}</td>
                        <td style="text-align:center">
                            <span class="status-badge valide">{{ $t['valide'] }}</span>
                        </td>
                        <td style="text-align:right;font-weight:600">{{ number_format($t['ca'], 0) }} DH</td>
                        <td style="text-align:center">
                            @if($t['moyenne_note'] > 0)
                                <span class="rating-stars">★ {{ number_format($t['moyenne_note'], 1) }}</span>
                            @else
                                <span style="color:var(--fs-text-light)">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="rapport-empty">
                                <i class="ti ti-user-off"></i>
                                <p>Aucune donnée technicien pour cette période</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ══ LISTE DES INTERVENTIONS ══ --}}
<div class="section-card">
    <div class="section-card-header">
        <h2><i class="ti ti-list-details"></i> Détail des interventions</h2>
        <span class="section-badge">{{ $data['interventions']->count() }} intervention(s)</span>
    </div>
    <div class="rapport-table-wrap">
        <table class="rapport-table">
            <thead>
                <tr>
                    <th>N° dossier</th>
                    <th>Client</th>
                    <th class="hide-md">Technicien</th>
                    <th class="hide-md" style="text-align:center">Date</th>
                    <th style="text-align:center">Statut</th>
                    <th style="text-align:right">Montant</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['interventions'] as $i)
                    <tr>
                        <td><span class="num-badge">{{ $i->numero }}</span></td>
                        <td style="font-weight:500">{{ $i->client->nom_complet ?? 'N/A' }}</td>
                        <td class="hide-md" style="color:var(--fs-text-muted)">{{ $i->technicien->name ?? 'Non assigné' }}</td>
                        <td class="hide-md" style="text-align:center;color:var(--fs-text-muted);font-size:12px">
                            {{ \Carbon\Carbon::parse($i->date_intervention)->format('d/m/Y') }}
                        </td>
                        <td style="text-align:center">
                            <span class="status-badge {{ $i->statut }}">
                                @switch($i->statut)
                                    @case('valide')   <i class="ti ti-check"></i> Validée @break
                                    @case('en_cours') <i class="ti ti-refresh"></i> En cours @break
                                    @case('rejete')   <i class="ti ti-x"></i> Rejetée @break
                                    @case('termine')  <i class="ti ti-clock"></i> Terminée @break
                                    @case('envoyee')  <i class="ti ti-send"></i> Envoyée @break
                                    @default          {{ ucfirst($i->statut) }}
                                @endswitch
                            </span>
                        </td>
                        <td style="text-align:right;font-weight:600">
                            {{ number_format($i->pieces->sum('total') + $i->montant_main_oeuvre, 0) }} DH
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="rapport-empty">
                                <i class="ti ti-inbox"></i>
                                <p>Aucune intervention pour cette période</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                @if($data['interventions']->count() > 0)
                    <tr class="total-row">
                        <td colspan="5" style="text-align:right;">TOTAL GÉNÉRAL</td>
                        <td style="text-align:right;">{{ number_format($data['ca_total'], 0) }} DH</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection
