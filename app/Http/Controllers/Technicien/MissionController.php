<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Models\Intervention;

class MissionController extends Controller
{
    public function index()
    {
        $missions = Intervention::where('technicien_id', auth()->id())
            ->with(['client','category'])
            ->latest()->get();
        return view('technicien.missions.index', compact('missions'));
    }

    public function accepter(Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === auth()->id(), 403);
        abort_unless($intervention->statut === 'envoyee', 400);

        $intervention->update([
            'statut'      => 'acceptee',
            'accepted_at' => now(),
        ]);

        return redirect()->route('technicien.missions.carte', $intervention)
                         ->with('success', 'قبلت المهمة، إليك موقع العميل');
    }

    public function demarrer(Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === auth()->id(), 403);

        $intervention->update([
            'statut'     => 'en_cours',
            'started_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function carte(Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === auth()->id(), 403);
        $intervention->load(['client','category']);
        return view('technicien.missions.carte', compact('intervention'));
    }
}
