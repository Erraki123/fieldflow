@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('breadcrumb', 'Tableau de bord')

@section('content')
@php
$moisNoms = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
if (!isset($stats))            { $stats = ['total'=>0,'envoyees'=>0,'en_cours'=>0,'termine'=>0,'valide'=>0,'rejete'=>0]; }
if (!isset($caThisMois))       { $caThisMois = 0; }
if (!isset($chartMois) || !is_array($chartMois))       { $chartMois = array_fill(0,12,0); }
if (!isset($chartStatuts) || !is_array($chartStatuts)) { $chartStatuts = [$stats['valide']??0,$stats['en_cours']??0,$stats['termine']??0,$stats['rejete']??0,$stats['envoyees']??0]; }
if (!isset($topTechniciens))       { $topTechniciens = collect(); }
if (!isset($interventionsEnCours)) { $interventionsEnCours = collect(); }
if (!isset($dernieres))            { $dernieres = collect(); }
$statusMap = [
    'envoyee'  => ['label'=>'Envoyée',  'cls'=>'badge-nouveau'],
    'acceptee' => ['label'=>'Acceptée', 'cls'=>'badge-en_cours'],
    'en_cours' => ['label'=>'En cours', 'cls'=>'badge-en_cours'],
    'termine'  => ['label'=>'Terminée', 'cls'=>'badge-termine'],
    'valide'   => ['label'=>'Validée',  'cls'=>'badge-valide'],
    'rejete'   => ['label'=>'Rejetée',  'cls'=>'badge-rejete'],
];
@endphp

{{-- ══ CSS INLINE — contourne l'absence de @stack('styles') dans le layout ══ --}}
<style>
/* ════ KPI GRID ════ */
.kpi-grid {
    display: grid !important;
    grid-template-columns: repeat(6, 1fr) !important;
    gap: 14px;
    margin-bottom: 24px;
    min-width: 0;
}
.kpi-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-top: 3px solid transparent;
    border-radius: var(--fs-radius);
    padding: 18px 16px;
    display: flex !important;
    flex-direction: column !important;
    gap: 10px;
    transition: box-shadow var(--fs-transition);
    min-width: 0;
    overflow: hidden;
}
.kpi-card:hover { box-shadow: var(--fs-shadow); }
.kpi-icon {
    width: 36px; height: 36px;
    border-radius: var(--fs-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.kpi-icon.blue   { background: var(--fs-info-bg);      color: var(--fs-info-text); }
.kpi-icon.amber  { background: var(--fs-warning-bg);   color: var(--fs-warning-text); }
.kpi-icon.green  { background: var(--fs-success-bg);   color: var(--fs-success-text); }
.kpi-icon.purple { background: var(--fs-accent-muted); color: var(--fs-accent-text); }
.kpi-label {
    font-size: 11px; font-weight: 600;
    letter-spacing: .07em; text-transform: uppercase;
    color: var(--fs-text-muted);
}
.kpi-value {
    font-family: var(--fs-font-display);
    font-size: clamp(18px, 2vw, 28px);
    font-weight: 700; color: var(--fs-text-primary);
    line-height: 1; letter-spacing: -.5px;
}
.kpi-sub { font-size: 11px; color: var(--fs-text-light); }

/* ════ CHARTS ROW ════ */
.charts-row {
    display: grid !important;
    grid-template-columns: 2fr 1fr !important;
    gap: 14px;
    margin-bottom: 24px;
    min-width: 0;
}
.charts-row > .card { min-width: 0; overflow: hidden; }
.bar-chart-wrap { position: relative; height: 200px; width: 100%; }

/* Donut wrapper — fixe les dimensions, empêche le débordement */
.donut-wrap {
    position: relative;
    width: 160px; height: 160px;
    margin: 0 auto 16px;
}
.donut-center {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    pointer-events: none;
}
.donut-center-val {
    font-family: var(--fs-font-display);
    font-size: 24px; font-weight: 700;
    color: var(--fs-text-primary); line-height: 1;
}
.donut-center-lbl {
    font-size: 10px; color: var(--fs-text-light);
    text-transform: uppercase; letter-spacing: .07em; margin-top: 2px;
}
.leg-row { display: flex; align-items: center; gap: 8px; padding: 4px 0; }
.leg-dot { width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; }
.leg-lbl { font-size: 12px; color: var(--fs-text-muted); flex: 1; }
.leg-cnt { font-size: 12px; font-weight: 600; color: var(--fs-text-primary); }

/* ════ MID ROW ════ */
.mid-row {
    display: grid !important;
    grid-template-columns: 1fr 2fr !important;
    gap: 14px;
    margin-bottom: 24px;
    min-width: 0;
}
.mid-row > .card { min-width: 0; overflow: hidden; }

#mapDashboard {
    height: 272px !important;
    width: 100% !important;
    display: block;
}

/* ════ TECHNICIENS ════ */
.tech-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 0; border-bottom: 1px solid var(--fs-border);
}
.tech-item:first-child { padding-top: 0; }
.tech-item:last-child  { border-bottom: none; padding-bottom: 0; }
.rank-badge {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 600; flex-shrink: 0;
    border: 1.5px solid var(--fs-border-2);
    color: var(--fs-text-muted); background: var(--fs-surface-2);
}
.rank-badge.r1 { border-color: var(--fs-warning); color: var(--fs-warning); background: var(--fs-warning-bg); }
.rank-badge.r2 { border-color: var(--fs-text-muted); }
.rank-badge.r3 { border-color: #B45309; color: #B45309; background: #FFF7ED; }
[data-theme="dark"] .rank-badge.r3 { border-color: #F59E0B; color: #F59E0B; background: rgba(245,158,11,.12); }
.tech-info { flex: 1; min-width: 0; }
.tech-name { font-size: 13px; font-weight: 500; color: var(--fs-text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tech-bar-wrap { height: 4px; background: var(--fs-surface-2); border-radius: 2px; margin: 5px 0 3px; }
.tech-bar  { height: 4px; border-radius: 2px; }
.tech-meta { font-size: 11px; color: var(--fs-text-light); }
.tech-star { font-size: 11px; font-weight: 600; color: var(--fs-warning); white-space: nowrap; }

/* ════ TABLE ════ */
.table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.db-mono {
    font-family: 'SF Mono','Fira Mono',monospace; font-size: 11.5px;
    background: var(--fs-surface-2); padding: 2px 7px; border-radius: 5px;
    border: 1px solid var(--fs-border); color: var(--fs-text-primary); display: inline-block;
}
.db-btn-eye {
    width: 30px; height: 30px; border-radius: var(--fs-radius-sm);
    border: 1px solid var(--fs-border-2);
    background: var(--fs-surface); color: var(--fs-text-muted);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 14px; text-decoration: none; transition: all var(--fs-transition);
}
.db-btn-eye:hover { border-color: var(--fs-accent); color: var(--fs-accent); background: var(--fs-accent-muted); }

/* ════ RESPONSIVE ════ */
@media (max-width: 1400px) { .kpi-grid { grid-template-columns: repeat(3, 1fr) !important; } }
@media (max-width: 1100px) { .charts-row { grid-template-columns: 1fr !important; } .mid-row { grid-template-columns: 1fr !important; } }
@media (max-width: 768px)  { .kpi-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 10px; } .hide-sm { display: none; } .donut-wrap { width: 130px; height: 130px; } .bar-chart-wrap { height: 160px; } }
@media (max-width: 480px)  { .kpi-grid { grid-template-columns: 1fr 1fr !important; gap: 8px; } .kpi-card { padding: 14px 10px; } }
</style>

{{-- ══ PAGE HEADER ══ --}}
<div class="page-header">
    <h1>Tableau de bord</h1>
    <p>Vue d'ensemble de votre activité &mdash; {{ now()->translatedFormat('l d F Y') }}</p>
</div>

{{-- ══ KPIs ══ --}}
<div class="kpi-grid">
    <div class="kpi-card" style="border-top-color:var(--fs-accent)">
        <div class="kpi-icon blue"><i class="ti ti-clipboard-list"></i></div>
        <div class="kpi-label">Total</div>
        <div class="kpi-value">{{ $stats['total'] }}</div>
        <div class="kpi-sub">Interventions</div>
    </div>
    <div class="kpi-card" style="border-top-color:var(--fs-text-muted)">
        <div class="kpi-icon" style="background:var(--fs-surface-2);color:var(--fs-text-muted)"><i class="ti ti-send"></i></div>
        <div class="kpi-label">Envoyées</div>
        <div class="kpi-value">{{ $stats['envoyees'] }}</div>
        <div class="kpi-sub">En attente</div>
    </div>
    <div class="kpi-card" style="border-top-color:var(--fs-warning)">
        <div class="kpi-icon amber"><i class="ti ti-refresh"></i></div>
        <div class="kpi-label">En cours</div>
        <div class="kpi-value">{{ $stats['en_cours'] }}</div>
        <div class="kpi-sub">Actives</div>
    </div>
    <div class="kpi-card" style="border-top-color:var(--fs-info)">
        <div class="kpi-icon blue"><i class="ti ti-clock"></i></div>
        <div class="kpi-label">Terminées</div>
        <div class="kpi-value">{{ $stats['termine'] }}</div>
        <div class="kpi-sub">À valider</div>
    </div>
    <div class="kpi-card" style="border-top-color:var(--fs-success)">
        <div class="kpi-icon green"><i class="ti ti-circle-check"></i></div>
        <div class="kpi-label">Validées</div>
        <div class="kpi-value">{{ $stats['valide'] }}</div>
        <div class="kpi-sub">Clôturées</div>
    </div>
    <div class="kpi-card" style="border-top-color:var(--fs-accent)">
        <div class="kpi-icon purple"><i class="ti ti-chart-line"></i></div>
        <div class="kpi-label">CA ce mois</div>
        <div class="kpi-value" style="font-size:clamp(15px,1.5vw,20px)">{{ number_format($caThisMois,0,',',' ') }}</div>
        <div class="kpi-sub">DH</div>
    </div>
</div>

{{-- ══ CHARTS ROW ══ --}}
<div class="charts-row">
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Interventions par mois</h3>
                <p class="text-muted" style="font-size:12px;margin-top:2px">Année {{ now()->year }} &mdash; {{ $stats['total'] }} au total</p>
            </div>
        </div>
        <div class="card-body" style="padding-bottom:16px">
            <div class="bar-chart-wrap">
                <canvas id="chartMois"></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Répartition des statuts</h3></div>
        <div class="card-body">
            <div class="donut-wrap">
                <canvas id="chartStatuts"></canvas>
                <div class="donut-center">
                    <div class="donut-center-val">{{ $stats['total'] }}</div>
                    <div class="donut-center-lbl">Total</div>
                </div>
            </div>
            @php
            $donutLegend = [
                ['Validées',  '#059669', $stats['valide']   ?? 0],
                ['En cours',  '#D97706', $stats['en_cours'] ?? 0],
                ['Terminées', '#0284C7', $stats['termine']  ?? 0],
                ['Rejetées',  '#DC2626', $stats['rejete']   ?? 0],
                ['Envoyées',  '#6B7280', $stats['envoyees'] ?? 0],
            ];
            @endphp
            @foreach($donutLegend as $d)
            <div class="leg-row">
                <div class="leg-dot" style="background:{{ $d[1] }}"></div>
                <span class="leg-lbl">{{ $d[0] }}</span>
                <span class="leg-cnt">{{ $d[2] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══ MID ROW ══ --}}
<div class="mid-row">
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Meilleurs techniciens</h3>
                <p class="text-muted" style="font-size:12px;margin-top:2px">Classement {{ now()->year }}</p>
            </div>
        </div>
        <div class="card-body">
            @php $maxTotal = $topTechniciens->max('total') ?: 1; @endphp
            @forelse($topTechniciens as $idx => $t)
            <div class="tech-item">
                <div class="rank-badge {{ $idx===0?'r1':($idx===1?'r2':($idx===2?'r3':'')) }}">{{ $idx+1 }}</div>
                <div class="tech-info">
                    <div class="tech-name">{{ $t->name ?? 'Technicien' }}</div>
                    <div class="tech-bar-wrap">
                        <div class="tech-bar" style="width:{{ round(($t->total??0)/$maxTotal*100) }}%;background:{{ $idx===0?'#D97706':($idx===1?'#6B7280':($idx===2?'#B45309':'var(--fs-accent)')) }}"></div>
                    </div>
                    <div class="tech-meta">{{ $t->total??0 }} intervention(s) &middot; {{ $t->valide??0 }} validée(s)</div>
                </div>
                @if(!empty($t->note_moyenne))<div class="tech-star">&#9733; {{ $t->note_moyenne }}</div>@endif
            </div>
            @empty
            <div style="text-align:center;padding:24px 0;color:var(--fs-text-light);font-size:13px">
                <i class="ti ti-user-off" style="font-size:24px;display:block;margin-bottom:8px"></i>Aucune donnée disponible
            </div>
            @endforelse
        </div>
    </div>

    <div class="card" style="display:flex;flex-direction:column">
        <div class="card-header" style="flex-shrink:0">
            <div>
                <h3>Interventions en cours &mdash; Carte</h3>
                <p class="text-muted" style="font-size:12px;margin-top:2px">Géolocalisation en temps réel</p>
            </div>
            <span class="badge badge-en_cours">
                <i class="ti ti-map-pin" style="font-size:12px"></i>
                {{ $interventionsEnCours->count() }} actives
            </span>
        </div>
        <div id="mapDashboard"></div>
        @if($interventionsEnCours->isEmpty())
        <div style="padding:12px 20px;text-align:center;font-size:12px;color:var(--fs-text-light)">
            <i class="ti ti-map-off" style="font-size:20px;display:block;margin-bottom:5px"></i>
            Aucune intervention en cours avec coordonnées
        </div>
        @endif
    </div>
</div>

{{-- ══ DERNIÈRES INTERVENTIONS ══ --}}
<div class="card">
    <div class="card-header">
        <h3>Dernières interventions</h3>
        <a href="{{ route('admin.interventions.index') }}" class="btn btn-outline btn-sm">
            <i class="ti ti-arrow-right"></i> Voir tout
        </a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>N° Dossier</th><th>Client</th>
                    <th class="hide-sm">Technicien</th><th class="hide-sm">Catégorie</th>
                    <th class="hide-sm">Date</th><th>Statut</th>
                    <th style="width:44px;text-align:center"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($dernieres as $i)
                @php $sk=$i->statut??'envoyee'; $s=$statusMap[$sk]??['label'=>ucfirst($sk),'cls'=>'badge-nouveau']; @endphp
                <tr>
                    <td><span class="db-mono">{{ $i->numero??'N/A' }}</span></td>
                    <td style="font-weight:500">{{ $i->client->nom_complet??($i->client_nom??'N/A') }}</td>
                    <td class="hide-sm" style="color:var(--fs-text-muted)">{{ $i->technicien->name??($i->technicien_nom??'Non assigné') }}</td>
                    <td class="hide-sm" style="color:var(--fs-text-muted)">{{ $i->category->nom??($i->categorie_nom??'N/A') }}</td>
                    <td class="hide-sm" style="color:var(--fs-text-light);font-size:12px">
                        {{ isset($i->date_intervention) ? \Carbon\Carbon::parse($i->date_intervention)->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td><span class="badge {{ $s['cls'] }}">{{ $s['label'] }}</span></td>
                    <td style="text-align:center">
                        <a href="{{ route('admin.interventions.show',$i->id??0) }}" class="db-btn-eye" title="Voir">
                            <i class="ti ti-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:32px;color:var(--fs-text-light);font-size:13px">
                        <i class="ti ti-inbox" style="font-size:24px;display:block;margin-bottom:8px"></i>Aucune intervention à afficher
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    function css(v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim(); }
    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.font.size   = 11;
    var accent      = css('--fs-accent')       || '#2057E3';
    var accentMuted = css('--fs-accent-muted') || 'rgba(32,87,227,.10)';
    var textMuted   = css('--fs-text-muted')   || '#6B7280';
    var gridColor   = css('--fs-surface-2')    || '#F0F2F9';
    var surface     = css('--fs-surface')      || '#FFFFFF';
    var textPrimary = css('--fs-text-primary') || '#111827';

    var ctxMois = document.getElementById('chartMois');
    if (ctxMois) {
        new Chart(ctxMois, {
            type: 'bar',
            data: {
                labels: @json($moisNoms),
                datasets: [{ data: @json($chartMois), backgroundColor: accentMuted, borderColor: accent, borderWidth: 1.5, borderRadius: 6, borderSkipped: false, hoverBackgroundColor: accent }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: textPrimary, titleColor: '#fff', bodyColor: textMuted, padding: 10, cornerRadius: 8, displayColors: false, callbacks: { label: function(c){ return c.parsed.y+' intervention(s)'; } } } },
                scales: { y: { beginAtZero: true, ticks: { stepSize:1, color:textMuted, maxTicksLimit:6 }, grid: { color:gridColor, drawBorder:false } }, x: { ticks: { color:textMuted }, grid: { display:false } } }
            }
        });
    }

    var ctxStatuts = document.getElementById('chartStatuts');
    if (ctxStatuts) {
        new Chart(ctxStatuts, {
            type: 'doughnut',
            data: { labels: ['Validées','En cours','Terminées','Rejetées','Envoyées'], datasets: [{ data: @json($chartStatuts), backgroundColor: ['#059669','#D97706','#0284C7','#DC2626','#6B7280'], borderWidth: 3, borderColor: surface, hoverOffset: 6 }] },
            options: { cutout: '72%', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { backgroundColor: textPrimary, titleColor: '#fff', bodyColor: textMuted, padding: 10, cornerRadius: 8 } } }
        });
    }

    var mapEl = document.getElementById('mapDashboard');
    if (mapEl && typeof L !== 'undefined') {
        var map = L.map('mapDashboard', { zoomControl: true }).setView([33.5731,-7.5898], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap', maxZoom: 18 }).addTo(map);
        setTimeout(function(){ map.invalidateSize(); }, 300);

        @php $hasMarkers = false; @endphp
        @foreach($interventionsEnCours as $i)
            @if(isset($i->client_lat,$i->client_lng) && $i->client_lat && $i->client_lng)
                @php $hasMarkers = true; @endphp
                L.marker([{{ $i->client_lat }},{{ $i->client_lng }}], {
                    icon: L.divIcon({ html: '<div style="background:'+accent+';color:#fff;padding:3px 8px;border-radius:5px;font-size:11px;font-weight:600;box-shadow:0 2px 6px rgba(0,0,0,.25);white-space:nowrap">{{ $i->numero ?? "N°" }}</div>', className: '', iconAnchor:[30,13] })
                }).addTo(map).bindPopup('<div style="font-size:12px;line-height:1.8;min-width:160px"><strong>{{ $i->numero ?? "N/A" }}</strong><br><span style="color:#6B7280">Client :</span> {{ $i->client->nom_complet ?? ($i->client_nom ?? "N/A") }}<br><span style="color:#6B7280">Technicien :</span> {{ $i->technicien->name ?? ($i->technicien_nom ?? "Non assigné") }}</div>',{ maxWidth:230 });
            @endif
        @endforeach
    }
})();
</script>
@endpush
