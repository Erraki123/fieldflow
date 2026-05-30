<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Intervention;
use App\Models\Notification;
use App\Models\PieceUtilisee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterventionController extends Controller
{
    public function index()
    {
        $interventions = Intervention::where('technicien_id', Auth::id())
            ->with(['client', 'category'])
            ->latest()->get();

        return view('technicien.interventions.index', compact('interventions'));
    }

    public function create()
    {
        $categories = Auth::user()->categories()->where('actif', true)->get();
        $clients = Client::all();

        return view('technicien.interventions.create', compact('categories', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'required|exists:categories,id',
            'type_intervention' => 'required|string',
            'description_probleme' => 'required|string',
            'date_intervention' => 'required|date',
            'priorite' => 'required|in:normal,urgent,critique',
        ]);

        $intervention = Intervention::create([
            ...$request->all(),
            'technicien_id' => Auth::id(),
            'statut' => 'en_cours',
        ]);

        if ($request->pieces) {
            foreach ($request->pieces as $piece) {
                if (!empty($piece['designation'])) {
                    PieceUtilisee::create([
                        'intervention_id' => $intervention->id,
                        'designation' => $piece['designation'],
                        'quantite' => $piece['quantite'] ?? 1,
                        'prix_unitaire' => $piece['prix_unitaire'] ?? 0,
                        'total' => ($piece['quantite'] ?? 1) * ($piece['prix_unitaire'] ?? 0),
                    ]);
                }
            }
        }

        return redirect()->route('technicien.interventions.signature', $intervention->id);
    }

    public function show(Intervention $intervention)
    {
        return view('technicien.interventions.show', compact('intervention'));
    }

    public function terminer(Intervention $intervention)
    {
        $intervention->update([
            'statut' => 'termine',
            'heure_fin' => now()->format('H:i'),
        ]);

        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'titre' => 'Nouvelle intervention à valider',
                'message' => 'L\'intervention ' . $intervention->numero . ' est en attente de validation',
                'type' => 'info',
                'intervention_id' => $intervention->id,
            ]);
        }

        return redirect()->route('technicien.interventions.index')
            ->with('success', 'Intervention envoyée à l\'admin');
    }
}
