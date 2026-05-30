<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\PieceUtilisee;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function show(Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === auth()->id(), 403);
        $intervention->load(['client','category','pieces']);
        return view('technicien.missions.rapport', compact('intervention'));
    }

    public function store(Request $request, Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === auth()->id(), 403);

        $request->validate([
            'notes_technicien'     => 'nullable|string',
            'montant_main_oeuvre'  => 'nullable|numeric|min:0',
            'pieces'               => 'nullable|array',
            'pieces.*.designation' => 'required_with:pieces|string',
            'pieces.*.quantite'    => 'required_with:pieces|integer|min:1',
            'pieces.*.prix_unitaire' => 'required_with:pieces|numeric|min:0',
        ]);

        $intervention->update([
            'notes_technicien'    => $request->notes_technicien,
            'montant_main_oeuvre' => $request->montant_main_oeuvre ?? 0,
        ]);

        // Delete old pieces and re-add
        $intervention->pieces()->delete();

        if ($request->pieces) {
            foreach ($request->pieces as $p) {
                if (!empty($p['designation'])) {
                    PieceUtilisee::create([
                        'intervention_id' => $intervention->id,
                        'designation'     => $p['designation'],
                        'quantite'        => $p['quantite'] ?? 1,
                        'prix_unitaire'   => $p['prix_unitaire'] ?? 0,
                        'total'           => ($p['quantite'] ?? 1) * ($p['prix_unitaire'] ?? 0),
                    ]);
                }
            }
        }

        return redirect()->route('technicien.missions.signature', $intervention);
    }
}
