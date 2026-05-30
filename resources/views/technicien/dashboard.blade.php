@extends('layouts.technicien')

@section('title', 'Tableau de bord')
@section('content')

<style>
.welcome-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 20px 24px;
    box-shadow: var(--fs-shadow);
}
.welcome-info h1 {
    font-family: var(--fs-font-display);
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 4px;
    color: var(--fs-text-primary);
}
.welcome-info p {
    color: var(--fs-text-muted);
    font-size: 13px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.welcome-actions { position: relative; }
.notif-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--fs-surface-2);
    border: 1px solid var(--fs-border);
    color: var(--fs-text-muted);
    font-size: 18px;
    cursor: pointer;
    transition: all var(--fs-transition);
    text-decoration: none;
}
.notif-btn:hover { background: var(--fs-accent-muted); color: var(--fs-accent); border-color: var(--fs-accent); }
.notif-badge {
    position: absolute;
    top: -2px;
    right: -2px;
    background: var(--fs-danger);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--fs-surface);
}

.notif-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    box-shadow: var(--fs-shadow-lg);
    width: 340px;
    max-width: 90vw;
    z-index: 50;
    overflow: hidden;
}
.notif-dropdown.open { display: block; animation: popIn .15s ease; }
@keyframes popIn { from { opacity:0; transform: scale(.95) translateY(-6px); } to { opacity:1; transform: scale(1) translateY(0); } }
.notif-dropdown-header {
    padding: 14px 16px;
    border-bottom: 1px solid var(--fs-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
    font-weight: 600;
}
.notif-dropdown-body { max-height: 300px; overflow-y: auto; }
.notif-item {
    display: flex; gap: 10px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--fs-border);
    font-size: 12.5px;
    transition: background .15s;
    align-items: flex-start;
}
.notif-item:hover { background: var(--fs-surface-2); }
.notif-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--fs-accent);
    flex-shrink: 0;
    margin-top: 5px;
}
.notif-empty { padding: 24px; text-align: center; color: var(--fs-text-light); font-size: 13px; }
.mark-read-btn {
    background: none; border: none; color: var(--fs-accent);
    font-size: 16px; cursor: pointer; padding: 2px 5px;
    border-radius: 4px; flex-shrink: 0;
}
.mark-read-btn:hover { background: var(--fs-accent-muted); }

.alert-mission {
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    border-radius: var(--fs-radius);
    padding: 14px 18px;
    margin-bottom: 20px;
    color: #1E40AF;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 500;
}
.alert-mission i { font-size: 18px; }
.alert-mission a { color: inherit; font-weight: 700; text-decoration: underline; }
</style>

{{-- Bienvenue --}}
<div class="welcome-section">
    <div class="welcome-info">
        <h1>Bonjour, {{ auth()->user()->name }} 👋</h1>
        <p>
            <i class="ti ti-calendar"></i>
            {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
        </p>
    </div>
    <div class="welcome-actions">
        <button class="notif-btn" id="notifBtn" onclick="toggleNotifDropdown()" title="Notifications">
            <i class="ti ti-bell"></i>
            @if($notifs->count() > 0)
                <span class="notif-badge">{{ $notifs->count() }}</span>
            @endif
        </button>
        <div class="notif-dropdown" id="notifDropdown">
            <div class="notif-dropdown-header">
                <span>Notifications non lues</span>
                <a href="{{ route('technicien.notifications.index') }}" style="font-size:11px;color:var(--fs-accent);font-weight:500">Tout voir</a>
            </div>
            <div class="notif-dropdown-body">
                @forelse($notifs as $notif)
                    <div class="notif-item">
                        <span class="notif-dot"></span>
                        <div style="flex:1">
                            <div style="font-weight:500;margin-bottom:2px">{{ $notif->titre ?? 'Notification' }}</div>
                            <div style="color:var(--fs-text-muted);font-size:11px">{{ $notif->message ?? '' }}</div>
                            <div style="color:var(--fs-text-light);font-size:10px;margin-top:4px">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>
                        <form method="POST" action="{{ route('technicien.notifications.markRead', $notif) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="mark-read-btn" title="Marquer comme lu">
                                <i class="ti ti-check"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="notif-empty">
                        <i class="ti ti-bell-off" style="font-size:24px;display:block;margin-bottom:8px;opacity:.3"></i>
                        Aucune notification
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Nouvelles missions (juste une alerte) --}}
@if($nouvelles->count() > 0)
    <div class="alert-mission">
        <i class="ti ti-inbox"></i>
        <span>
            Vous avez <strong>{{ $nouvelles->count() }}</strong> nouvelle(s) mission(s) en attente.
            <a href="{{ route('technicien.missions.index') }}">Voir mes missions</a>
        </span>
    </div>
@endif

{{-- Autres messages éventuels --}}
@if($stats['termine'] > 0 && $stats['valide'] == 0)
    <div class="alert-mission" style="background:#FFFBEB; border-color:#FCD34D; color:#92400E;">
        <i class="ti ti-clock"></i>
        <span>Vous avez <strong>{{ $stats['termine'] }}</strong> intervention(s) en attente de validation.</span>
    </div>
@endif

<script>
function toggleNotifDropdown() {
    document.getElementById('notifDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    const btn = document.getElementById('notifBtn');
    const dropdown = document.getElementById('notifDropdown');
    if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('open');
    }
});
</script>
@endsection
