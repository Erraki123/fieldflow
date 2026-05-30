<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function show(string $token)
    {
        $evaluation = Evaluation::with(['intervention', 'technicien'])
            ->where('token', $token)
            ->firstOrFail();

        if ($evaluation->complete) {
            return view('evaluation.deja-fait');
        }

        if ($evaluation->isExpired()) {
            return view('evaluation.expire');
        }

        return view('evaluation.form', compact('evaluation'));
    }

    public function store(Request $request, string $token)
    {
        $evaluation = Evaluation::where('token', $token)->firstOrFail();

        if ($evaluation->complete || $evaluation->isExpired()) {
            return redirect()->back()->with('error', 'Lien invalide');
        }

        $request->validate([
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $evaluation->update([
            'note'        => $request->note,
            'commentaire' => $request->commentaire,
            'complete'    => true,
        ]);

        return view('evaluation.merci');
    }
}
