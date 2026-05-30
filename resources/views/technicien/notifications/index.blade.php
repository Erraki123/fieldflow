{{-- resources/views/technicien/notifications/index.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Notifications')
@section('content')

<style>
.notif-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}
.notif-header h1 {
    font-family: var(--fs-font-display);
    font-size: 20px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.notif-header h1 i { color: var(--fs-accent); }

.notif-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 14px 18px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow);
}

.notif-list {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    box-shadow: var(--fs-shadow);
    overflow: hidden;
}
.notif-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--fs-border);
    transition: background .15s;
}
.notif-item:last-child { border-bottom: none; }
.notif-item:active { background: var(--fs-surface-2); }
.notif-item.unread { background: var(--fs-accent-muted); }
.notif-item.unread:active { background: rgba(32,87,227,.15); }
@media (min-width: 769px) {
    .notif-item:hover { background: var(--fs-surface-2); }
    .notif-item.unread:hover { background: rgba(32,87,227,.15); }
}

.notif-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    background: var(--fs-accent);
    flex-shrink: 0;
    margin-top: 5px;
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
}
.notif-content { flex: 1; min-width: 0; }
.notif-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--fs-text-primary);
    margin-bottom: 4px;
}
.notif-message {
    font-size: 13px;
    color: var(--fs-text-muted);
    line-height: 1.5;
    margin-bottom: 6px;
}
.notif-time {
    font-size: 11px;
    color: var(--fs-text-light);
    display: flex;
    align-items: center;
    gap: 4px;
}

.notif-empty {
    text-align: center;
    padding: 60px 24px;
    color: var(--fs-text-light);
}
.notif-empty i { font-size: 44px; display: block; margin-bottom: 14px; opacity: .35; }
.notif-empty p { font-size: 14px; margin: 0 0 16px; font-weight: 500; }

.notif-pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px 20px;
    border-top: 1px solid var(--fs-border);
    gap: 6px;
    flex-wrap: wrap;
}

@media (max-width: 480px) {
    .notif-item { padding: 14px 16px; gap: 10px; }
    .notif-title { font-size: 13px; }
    .notif-message { font-size: 12px; }
}
</style>

{{-- Header --}}
<div class="notif-header">
    <h1>
        <i class="ti ti-bell"></i>
        Notifications non lues
    </h1>
    <a href="{{ route('technicien.dashboard') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Tableau de bord
    </a>
</div>

{{-- Actions Bar --}}
@if($notifications->count() > 0)
<div class="notif-actions">
    <span style="font-size:12px;color:var(--fs-text-muted);flex:1">
        <strong>{{ $notifications->total() }}</strong> notification(s) non lue(s)
    </span>
    <form method="POST" action="{{ route('technicien.notifications.markAllRead') }}" style="margin:0">
        @csrf
        <button type="submit" class="btn btn-sm">
            <i class="ti ti-check-all"></i> Tout marquer comme lu
        </button>
    </form>
</div>
@endif

{{-- Notification List --}}
<div class="notif-list">
    @forelse($notifications as $notification)
        <div class="notif-item unread">
            <span class="notif-dot"></span>
            <div class="notif-content">
                <div class="notif-title">
                    {{ $notification->titre ?? 'Notification' }}
                </div>
                @if($notification->message)
                    <div class="notif-message">{{ $notification->message }}</div>
                @endif
                <div class="notif-time">
                    <i class="ti ti-clock"></i>
                    {{ $notification->created_at->diffForHumans() }}
                    <span style="margin:0 4px">•</span>
                    {{ $notification->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <form method="POST" action="{{ route('technicien.notifications.markRead', $notification) }}" style="margin:0;flex-shrink:0">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm" title="Marquer comme lu">
                    <i class="ti ti-check"></i>
                </button>
            </form>
        </div>
    @empty
        <div class="notif-empty">
            <i class="ti ti-bell-off"></i>
            <p>Aucune notification non lue</p>
            <a href="{{ route('technicien.dashboard') }}" class="btn btn-primary btn-sm">
                <i class="ti ti-home"></i> Retour au tableau de bord
            </a>
        </div>
    @endforelse

    @if($notifications->hasPages())
        <div class="notif-pagination">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
