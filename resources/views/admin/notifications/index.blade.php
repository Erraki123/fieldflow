@extends('layouts.admin')

@section('title','Notifications')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h1>Notifications</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn">Tableau de bord</a>
    </div>

    <div class="card" style="padding:22px;">
        @forelse($notifications as $notification)
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; padding:16px 0; border-bottom:1px solid #e2e8f0;">
                <div>
                    <div style="font-weight:700;">{{ $notification->titre }}</div>
                    <div style="color:#64748b;">{{ $notification->message }}</div>
                    <div style="color:#94a3b8; font-size:13px; margin-top:6px;">{{ $notification->created_at->diffForHumans() }}</div>
                </div>
                @if(!$notification->lu)
                    <form method="POST" action="{{ route('admin.notifications.lu', $notification) }}">
                        @csrf
                        <button class="btn" type="submit">Marquer lu</button>
                    </form>
                @endif
            </div>
        @empty
            <div style="text-align:center; padding:40px 0; color:#64748b;">Aucune notification</div>
        @endforelse

        <div style="margin-top:18px;">{{ $notifications->links() }}</div>
    </div>
@endsection
