<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with(['intervention', 'client', 'technicien'])
            ->where('complete', true)
            ->latest()
            ->get();

        $techniciens = User::where('role', 'technicien')->orderBy('name')->get();

        $stats = [
            'moyenne'  => round($evaluations->avg('note'), 1),
            'total'    => $evaluations->count(),
            'cinq'     => $evaluations->where('note', 5)->count(),
            'un_deux'  => $evaluations->whereIn('note', [1, 2])->count(),
        ];

        return view('admin.evaluations.index', compact('evaluations', 'stats', 'techniciens'));
    }

    public function sendWhatsapp(Intervention $intervention)
    {
        $evaluation = Evaluation::updateOrCreate([
            'intervention_id' => $intervention->id,
        ], [
            'client_id'        => $intervention->client_id,
            'technicien_id'    => $intervention->technicien_id,
            'token'            => Str::random(40),
            'token_expires_at' => now()->addDays(2),
            'complete'         => false,
        ]);

        $lien = route('evaluation.show', $evaluation->token);
        $techNom = $intervention->technicien->name;
        $btNum   = $intervention->numero;

        $message = "Bonjour {$intervention->client->nom_complet},\n\n"
            . "Merci d'avoir choisi nos services.\n"
            . "L'intervention n° *{$btNum}* a été réalisée par le technicien *{$techNom}*.\n\n"
            . "Nous vous invitons à évaluer la prestation via le lien suivant :\n"
            . "{$lien}\n\n"
            . "⏳ Ce lien est valable 48 heures uniquement.\n"
            . "Merci beaucoup 🌟";

        $telephone = preg_replace('/[^0-9]/', '', $intervention->client->telephone);
        if (str_starts_with($telephone, '0')) {
            $telephone = '212' . substr($telephone, 1);
        }

        $whatsappUrl = 'https://wa.me/' . $telephone
            . '?text=' . urlencode($message);

        return response()->json([
            'whatsapp_url' => $whatsappUrl,
            'lien_eval'    => $lien,
        ]);
    }
}
