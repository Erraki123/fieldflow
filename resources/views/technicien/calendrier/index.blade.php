{{-- resources/views/technicien/calendrier/index.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Mon Planning')

{{-- ══════ TOUT LE CSS EN INLINE ══════ --}}
<style>
/* ════ CALENDAR CUSTOM ════ */
.calendar-container {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 10px;
    box-shadow: var(--fs-shadow);
}
@media (min-width: 769px) {
    .calendar-container { padding: 18px; }
}

.fc {
    font-family: var(--fs-font-body);
    font-size: 12px;
    background: transparent;
    border-radius: var(--fs-radius);
}
.fc-toolbar-title {
    font-size: 16px !important;
    font-weight: 700 !important;
    color: var(--fs-text-primary);
    font-family: var(--fs-font-display);
}
.fc .fc-toolbar {
    flex-wrap: wrap !important;
    gap: 6px !important;
}
.fc .fc-toolbar-chunk {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}
.fc-button {
    background: var(--fs-surface-2) !important;
    border: 1px solid var(--fs-border) !important;
    color: var(--fs-text-muted) !important;
    border-radius: 6px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    padding: 5px 10px !important;
    text-transform: capitalize !important;
    transition: all .15s !important;
    box-shadow: none !important;
    line-height: 1.4 !important;
}
.fc-button:hover {
    background: var(--fs-surface) !important;
    border-color: var(--fs-accent) !important;
    color: var(--fs-accent) !important;
}
.fc-button-active {
    background: var(--fs-accent) !important;
    border-color: var(--fs-accent) !important;
    color: #fff !important;
}
.fc-button-active:hover {
    background: var(--fs-accent-hover) !important;
    color: #fff !important;
}
.fc-button-primary:not(:disabled).fc-button-active {
    background: var(--fs-accent) !important;
    border-color: var(--fs-accent) !important;
}

/* Events */
.fc-event {
    border-radius: 4px !important;
    padding: 2px 4px !important;
    cursor: pointer;
    font-size: 10px !important;
    font-weight: 500 !important;
    border: none !important;
    transition: transform .15s, box-shadow .15s;
    margin: 1px 2px !important;
}
@media (min-width: 769px) {
    .fc-event { font-size: 11px !important; padding: 3px 6px !important; }
}
.fc-event:hover { transform: scale(1.02); box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.fc-daygrid-event-dot { display: none; }
.fc-event-time { font-size: 9px !important; }
.fc-event-title { font-weight: 500 !important; }

/* Grid */
.fc-day-today { background: var(--fs-accent-muted) !important; }
.fc-scrollgrid { border-color: var(--fs-border) !important; }
.fc th {
    background: var(--fs-surface-2);
    color: var(--fs-text-muted);
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .04em;
    padding: 6px 2px !important;
}
.fc td { border-color: var(--fs-border) !important; }
.fc-daygrid-day-number {
    font-size: 11px;
    font-weight: 500;
    color: var(--fs-text-primary);
    padding: 4px 6px !important;
}
.fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
    background: var(--fs-accent);
    color: #fff;
    width: 24px; height: 24px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 2px;
}

/* ════ LEGEND ════ */
.legend-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 12px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 10px 14px;
    box-shadow: var(--fs-shadow);
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    color: var(--fs-text-muted);
    font-weight: 500;
    white-space: nowrap;
}
.leg-dot {
    width: 8px; height: 8px;
    border-radius: 2px;
    display: inline-block;
    flex-shrink: 0;
}
.legend-hint {
    font-size: 9px;
    color: var(--fs-text-light);
    margin-left: auto;
}

/* ════ MODAL ════ */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.5);
    z-index: 2000;
    align-items: flex-end;
    justify-content: center;
}
.modal-overlay.show { display: flex; }
.modal-dialog {
    background: var(--fs-surface);
    border-radius: var(--fs-radius-lg) var(--fs-radius-lg) 0 0;
    padding: 20px 16px;
    width: 100%;
    max-height: 85vh;
    overflow-y: auto;
    box-shadow: 0 -8px 40px rgba(0,0,0,.15);
    position: relative;
    animation: slideUp .3s ease;
}
@keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
.modal-close {
    position: absolute;
    top: 12px; right: 12px;
    background: var(--fs-surface-2);
    border: none; width: 30px; height: 30px;
    border-radius: 50%;
    font-size: 15px; color: var(--fs-text-muted);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: all .15s;
    z-index: 1;
}
.modal-header {
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 12px; padding-bottom: 10px;
    border-bottom: 1px solid var(--fs-border);
    flex-wrap: wrap;
}
.modal-numero {
    font-family: monospace;
    font-size: 11px;
    background: var(--fs-surface-2);
    padding: 3px 8px;
    border-radius: 5px;
    font-weight: 600;
}
.modal-client { font-size: 15px; font-weight: 700; }
.modal-badges { display: flex; gap: 5px; flex-wrap: wrap; margin-bottom: 12px; }
.modal-info { display: grid; gap: 8px; margin-bottom: 12px; font-size: 12px; }
.modal-info-row { display: flex; gap: 6px; flex-wrap: wrap; }
.modal-info-label { color: var(--fs-text-light); min-width: 65px; flex-shrink: 0; font-size: 11px; }
.modal-info-val { color: var(--fs-text-primary); font-weight: 500; word-break: break-all; }
.modal-description {
    padding: 10px; background: var(--fs-surface-2);
    border-radius: var(--fs-radius-sm); font-size: 12px;
    color: var(--fs-text-muted); line-height: 1.6; margin-bottom: 12px;
    word-break: break-word;
}
.modal-actions { display: flex; gap: 6px; flex-wrap: wrap; }
.modal-actions .btn { flex: 1; justify-content: center; min-width: 100px; }

/* Badge */
.mini-badge {
    display: inline-flex; align-items: center; gap: 3px;
    padding: 3px 7px; border-radius: 50px;
    font-size: 10px; font-weight: 600; white-space: nowrap;
}
.mini-badge.gray   { background: #F1F5F9; color: #475569; }
.mini-badge.blue   { background: #EFF6FF; color: #2563EB; }
.mini-badge.orange { background: #FFF7ED; color: #EA580C; }
.mini-badge.cyan   { background: #ECFEFF; color: #0891B2; }
.mini-badge.green  { background: #ECFDF5; color: #059669; }
.mini-badge.red    { background: #FEF2F2; color: #DC2626; }

/* Responsive */
@media (min-width: 769px) {
    .modal-overlay { align-items: center; padding: 20px; }
    .modal-dialog {
        border-radius: var(--fs-radius-lg);
        max-width: 440px;
        max-height: 90vh;
        animation: modalIn .25s ease;
    }
    @keyframes modalIn { from { opacity:0; transform: scale(.95) translateY(10px); } to { opacity:1; transform: scale(1) translateY(0); } }
    .modal-close:hover { background: var(--fs-surface-2); color: var(--fs-text-primary); }
    .fc-toolbar-title { font-size: 18px !important; }
    .fc-button { padding: 7px 14px !important; font-size: 12px !important; }
    .fc th { padding: 10px 8px !important; font-size: 11px; }
    .fc-daygrid-day-number { font-size: 13px; padding: 6px 8px !important; }
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number { width: 28px; height: 28px; }
}
@media (max-width: 480px) {
    .fc-toolbar { flex-direction: column !important; gap: 4px !important; }
    .fc-toolbar-chunk { justify-content: center; }
    .fc-toolbar-title { font-size: 14px !important; }
    .fc-button { padding: 4px 7px !important; font-size: 10px !important; border-radius: 4px !important; }
    .fc th { font-size: 9px; padding: 4px 1px !important; }
    .fc-daygrid-day-number { font-size: 10px; padding: 2px 4px !important; }
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number { width: 20px; height: 20px; font-size: 10px; }
    .fc-event { font-size: 9px !important; padding: 1px 3px !important; border-radius: 3px !important; }
    .legend-wrap { gap: 4px; padding: 8px 10px; }
    .legend-item { font-size: 9px; gap: 3px; }
    .leg-dot { width: 6px; height: 6px; }
    .legend-hint { display: none; }
    .calendar-container { padding: 6px; }
}

</style>

@section('content')

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:18px;font-weight:700;margin:0 0 2px;display:flex;align-items:center;gap:8px">
            <i class="ti ti-calendar" style="color:var(--fs-accent)"></i>Mon planning
        </h1>
        <p style="color:var(--fs-text-muted);font-size:12px;margin:0">Calendrier des interventions</p>
    </div>
    <div style="display:flex;gap:6px;flex-wrap:wrap">
        <span class="stat-badge" id="totalMissions">
            <i class="ti ti-clipboard-list"></i> — missions
        </span>
        <a href="{{ route('technicien.missions.index') }}" class="btn btn-outline btn-sm">
            <i class="ti ti-list"></i> Liste
        </a>
    </div>
</div>

{{-- ══ LEGEND ══ --}}
<div class="legend-wrap">
    <div class="legend-item"><span class="leg-dot" style="background:#64748B"></span> Envoyée</div>
    <div class="legend-item"><span class="leg-dot" style="background:#2563EB"></span> Acceptée</div>
    <div class="legend-item"><span class="leg-dot" style="background:#EA580C"></span> En cours</div>
    <div class="legend-item"><span class="leg-dot" style="background:#0891B2"></span> Terminée</div>
    <div class="legend-item"><span class="leg-dot" style="background:#059669"></span> Validée</div>
    <div class="legend-item"><span class="leg-dot" style="background:#DC2626"></span> Rejetée</div>
    <span class="legend-hint">💡 Appuyez sur une mission pour les détails</span>
</div>

{{-- ══ CALENDAR ══ --}}
<div class="calendar-container">
    <div id="calendar"></div>
</div>

{{-- ══ MISSION MODAL ══ --}}
<div class="modal-overlay" id="missionModal">
    <div class="modal-dialog">
        <button class="modal-close" onclick="closeModal()"><i class="ti ti-x"></i></button>
        <div class="modal-header">
            <span class="modal-numero" id="modalNumero"></span>
            <span class="modal-client" id="modalClient">—</span>
        </div>
        <div class="modal-badges" id="modalBadges"></div>
        <div class="modal-info" id="modalInfo"></div>
        <div class="modal-description" id="modalDescription" style="display:none"></div>
        <div class="modal-actions" id="modalActions"></div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/fr.global.min.js"></script>

<script>
const isMobile = window.innerWidth <= 768;

const statutConfig = {
    envoyee:  { label: 'Envoyée',  cls: 'gray',   bg: '#64748B' },
    acceptee: { label: 'Acceptée', cls: 'blue',   bg: '#2563EB' },
    en_cours: { label: 'En cours', cls: 'orange', bg: '#EA580C' },
    termine:  { label: 'Terminée', cls: 'cyan',   bg: '#0891B2' },
    valide:   { label: 'Validée',  cls: 'green',  bg: '#059669' },
    rejete:   { label: 'Rejetée',  cls: 'red',    bg: '#DC2626' },
};

const prioriteConfig = {
    normal:   { label: 'Normal',   cls: 'gray' },
    urgent:   { label: 'Urgent',   cls: 'orange' },
    critique: { label: 'Critique', cls: 'red' },
};

const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
    locale: 'fr',
    initialView: isMobile ? 'listWeek' : 'dayGridMonth',
    headerToolbar: {
        left:   'prev,next today',
        center: 'title',
        right:  isMobile ? 'listWeek,dayGridMonth' : 'dayGridMonth,timeGridWeek,listWeek'
    },
    buttonText: {
        today: 'Auj.',
        month: 'Mois',
        week:  'Sem.',
        day:   'Jour',
        list:  'Liste'
    },
    height: 'auto',
    contentHeight: 'auto',
    events: function(info, success, failure) {
        console.log('Chargement des événements...', info.startStr, info.endStr);
        const url = '{{ route("technicien.calendrier.data") }}?debut=' + encodeURIComponent(info.startStr) + '&fin=' + encodeURIComponent(info.endStr);
        console.log('Calendrier URL', url);
        fetch(url)
            .then(function(r) {
                if (!r.ok) throw new Error('Erreur HTTP ' + r.status);
                return r.json();
            })
            .then(function(data) {
                console.log('Événements reçus :', data.events);
                success(data.events);
                document.getElementById('totalMissions').innerHTML =
                    '<i class="ti ti-clipboard-list"></i> ' + data.events.length + ' mission(s)';
                if (data.conflicts && data.conflicts.length > 0) {
                    const alert = document.getElementById('conflictAlert');
                    alert.classList.add('show');
                    document.getElementById('conflictDetails').innerHTML = data.conflicts
                        .map(c => '<div>• Conflit : <strong>' + c[0] + '</strong> et <strong>' + c[1] + '</strong></div>')
                        .join('');
                }
            })
            .catch(function(err) {
                console.error('Erreur chargement planning:', err);
                alert('Impossible de charger les missions. Vérifiez votre connexion.');
                failure(err);
            });
    },
    eventClick: function(info) { showModal(info.event); },
    eventDidMount: function(info) {
        const p = info.event.extendedProps;
        info.el.title = (p.client || '') + ' — ' + (p.adresse || '');
    }
});

calendar.render();

function showModal(event) {
    const p = event.extendedProps;
    const s = statutConfig[p.statut] || statutConfig['envoyee'];
    const pr = prioriteConfig[p.priorite] || prioriteConfig['normal'];

    document.getElementById('modalNumero').textContent = p.numero;
    document.getElementById('modalClient').textContent = p.client;
    document.getElementById('modalBadges').innerHTML =
        '<span class="mini-badge ' + s.cls + '">' + s.label + '</span>' +
        '<span class="mini-badge ' + pr.cls + '">' + pr.label + '</span>';

    const start = event.start ? event.start.toLocaleDateString('fr-FR', {
        weekday: 'long', day: 'numeric', month: 'long'
    }) + ' à ' + event.start.toLocaleTimeString('fr-FR', {
        hour: '2-digit', minute: '2-digit'
    }) : '—';

    document.getElementById('modalInfo').innerHTML =
        '<div class="modal-info-row"><span class="modal-info-label">Téléphone</span><span class="modal-info-val"><a href="tel:' + (p.telephone || '') + '" style="color:var(--fs-accent);font-weight:600">' + (p.telephone || '—') + '</a></span></div>' +
        '<div class="modal-info-row"><span class="modal-info-label">Catégorie</span><span class="modal-info-val">' + (p.category || '—') + '</span></div>' +
        '<div class="modal-info-row"><span class="modal-info-label">Date</span><span class="modal-info-val">' + start + '</span></div>' +
        '<div class="modal-info-row"><span class="modal-info-label">Adresse</span><span class="modal-info-val">' + (p.adresse || 'Non spécifiée') + '</span></div>';

    const descEl = document.getElementById('modalDescription');
    if (p.description) {
        descEl.style.display = 'block';
        descEl.textContent = p.description;
    } else { descEl.style.display = 'none'; }

    let actions = '';
    if (['acceptee','en_cours'].includes(p.statut)) {
        actions += '<a href="' + p.carte_url + '" class="btn btn-primary btn-sm"><i class="ti ti-map-2"></i> Carte</a>';
    }
    if (p.telephone) {
        actions += '<a href="tel:' + p.telephone + '" class="btn btn-success btn-sm"><i class="ti ti-phone"></i> Appeler</a>';
    }
    document.getElementById('modalActions').innerHTML = actions;

    document.getElementById('missionModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('missionModal').classList.remove('show');
    document.body.style.overflow = '';
}

document.getElementById('missionModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>
@endpush
