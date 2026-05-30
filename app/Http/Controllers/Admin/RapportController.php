<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Intervention;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $mois  = $request->mois  ?? now()->month;
        $annee = $request->annee ?? now()->year;

        $data = $this->getData($mois, $annee);

        return view('admin.rapport.mensuel', compact('data', 'mois', 'annee'));
    }

    public function pdf(Request $request)
    {
        $mois  = $request->mois  ?? now()->month;
        $annee = $request->annee ?? now()->year;

        $data = $this->getData($mois, $annee);
        $html = view('pdf.rapport_mensuel', compact('data', 'mois', 'annee'))->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('a4', 'portrait');
        $dompdf->render();

        $nomFichier = 'rapport_' . $annee . '_' . str_pad($mois, 2, '0', STR_PAD_LEFT) . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nomFichier . '"',
        ]);
    }

    private function getData(int $mois, int $annee): array
    {
        $debut = Carbon::create($annee, $mois, 1)->startOfMonth();
        $fin   = Carbon::create($annee, $mois, 1)->endOfMonth();

        $interventions = Intervention::with(['client', 'technicien', 'category', 'pieces'])
            ->whereBetween('date_intervention', [$debut, $fin])
            ->latest('date_intervention')
            ->get();

        $caTotal = $interventions->sum(function ($i) {
            return $i->pieces->sum('total') + $i->montant_main_oeuvre;
        });

        $parTechnicien = $interventions->groupBy('technicien_id')->map(function ($group) {
            $tech = $group->first()->technicien;

            return [
                'nom'          => $tech->name ?? 'N/A',
                'total'        => $group->count(),
                'valide'       => $group->where('statut', 'valide')->count(),
                'ca'           => $group->sum(fn ($i) => $i->pieces->sum('total') + $i->montant_main_oeuvre),
                'moyenne_note' => round(
                    Evaluation::where('technicien_id', $tech->id ?? 0)
                        ->where('complete', true)
                        ->avg('note') ?? 0,
                    1
                ),
            ];
        })->values();

        $statuts = [
            'total'    => $interventions->count(),
            'valide'   => $interventions->where('statut', 'valide')->count(),
            'rejete'   => $interventions->where('statut', 'rejete')->count(),
            'en_cours' => $interventions->whereIn('statut', ['acceptee', 'en_cours', 'envoyee'])->count(),
        ];

        $evaluations = Evaluation::whereBetween('created_at', [$debut, $fin])
            ->where('complete', true)
            ->get();

        return [
            'interventions'  => $interventions,
            'ca_total'       => $caTotal,
            'par_technicien' => $parTechnicien,
            'statuts'        => $statuts,
            'evaluations'    => $evaluations,
            'note_moyenne'   => round($evaluations->avg('note') ?? 0, 1),
            'nb_clients'     => $interventions->pluck('client_id')->unique()->count(),
        ];
    }
}
