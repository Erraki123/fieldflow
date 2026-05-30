<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $missions = Intervention::where('technicien_id', auth()->id())
            ->with(['client', 'category'])
            ->latest()
            ->get();

        $stats = [
            'envoyees'  => $missions->where('statut', 'envoyee')->count(),
            'en_cours'  => $missions->whereIn('statut', ['acceptee', 'en_cours'])->count(),
            'termine'   => $missions->where('statut', 'termine')->count(),
            'valide'    => $missions->where('statut', 'valide')->count(),
        ];

        $nouvelles = $missions->where('statut', 'envoyee');

        // ✅ UNIQUEMENT les notifications NON LUES, max 5
        $notifs = Notification::where('user_id', auth()->id())
                    ->where('lu', false)
                    ->latest()
                    ->take(5)
                    ->get();

        return view('technicien.dashboard', compact('missions', 'stats', 'nouvelles', 'notifs'));
    }
}
