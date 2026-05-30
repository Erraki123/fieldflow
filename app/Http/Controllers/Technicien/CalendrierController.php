<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CalendrierController extends Controller
{
    public function index()
    {
        return view('technicien.calendrier.index');
    }

    public function data(Request $request)
    {
        try {
            $debut = $request->debut
                ? Carbon::parse(str_replace(' ', '+', $request->debut))->startOfDay()
                : now()->startOfMonth();

            $fin = $request->fin
                ? Carbon::parse(str_replace(' ', '+', $request->fin))->endOfDay()
                : now()->endOfMonth();

            Log::info('Calendrier data', [
                'user' => Auth::id(),
                'debut' => $debut->toDateTimeString(),
                'fin'   => $fin->toDateTimeString(),
            ]);

            $missions = Intervention::where('technicien_id', Auth::id())
                ->whereBetween('date_intervention', [$debut->toDateString(), $fin->toDateString()])
                ->with(['client', 'category'])
                ->get();

            Log::info('Missions trouvées', ['count' => $missions->count()]);

            $events = $missions->map(function ($m) {
                $colors = [
                    'envoyee'  => '#64748B',
                    'acceptee' => '#2563EB',
                    'en_cours' => '#EA580C',
                    'termine'  => '#0891B2',
                    'valide'   => '#059669',
                    'rejete'   => '#DC2626',
                ];
                $color = $colors[$m->statut] ?? '#6B7280';

                return [
                    'id'              => $m->id,
                    'title'           => optional($m->client)->nom_complet ?? 'Client inconnu',
                    'start'           => $m->date_intervention,
                    'allDay'          => true,
                    'backgroundColor' => $color,
                    'borderColor'     => $color,
                    'textColor'       => '#fff',
                    'extendedProps'   => [
                        'numero'      => $m->numero,
                        'client'      => optional($m->client)->nom_complet ?? 'N/A',
                        'telephone'   => optional($m->client)->telephone ?? '',
                        'category'    => optional($m->category)->nom ?? 'N/A',
                        'statut'      => $m->statut,
                        'priorite'    => $m->priorite ?? 'normal',
                        'description' => $m->description_probleme ?? '',
                        'adresse'     => $m->adresse_intervention ?? optional($m->client)->ville ?? '',
                        'carte_url'   => route('technicien.missions.carte', $m->id),
                    ],
                ];
            });

            // Conflits simples (juste pour info)
            $conflicts = [];
            $list = $events->toArray();
            for ($i = 0; $i < count($list); $i++) {
                for ($j = $i + 1; $j < count($list); $j++) {
                    if ($list[$i]['start'] === $list[$j]['start']) {
                        $conflicts[] = [
                            $list[$i]['extendedProps']['numero'],
                            $list[$j]['extendedProps']['numero'],
                        ];
                    }
                }
            }

            return response()->json([
                'events'    => $events->values(),
                'conflicts' => $conflicts,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur calendrier data', ['error' => $e->getMessage()]);
            return response()->json(['events' => [], 'conflicts' => []], 500);
        }
    }
}
