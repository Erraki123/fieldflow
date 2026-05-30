<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Intervention;

class MapController extends Controller
{
    public function index()
    {
        return view('admin.map.index');
    }

    public function data()
    {
        // التقنيين النشطين
        $techniciens = User::where('role', 'technicien')
            ->where('actif', true)
            ->whereNotNull('current_lat')
            ->whereNotNull('current_lng')
            ->get()
            ->map(function ($t) {
                // المهمة الجارية
                $mission = Intervention::where('technicien_id', $t->id)
                    ->whereIn('statut', ['acceptee', 'en_cours'])
                    ->with(['client', 'category'])
                    ->latest()
                    ->first();

                // هل موقعه حديث (آخر 5 دقائق)
                $actif = $t->location_updated_at
                    && now()->diffInMinutes($t->location_updated_at) < 5;

                return [
                    'id'                  => $t->id,
                    'name'                => $t->name,
                    'lat'                 => (float) $t->current_lat,
                    'lng'                 => (float) $t->current_lng,
                    'location_updated_at' => $t->location_updated_at
                        ? $t->location_updated_at->diffForHumans()
                        : null,
                    'actif'   => $actif,
                    'mission' => $mission ? [
                        'numero'  => $mission->numero,
                        'client'  => $mission->client->nom_complet,
                        'statut'  => $mission->statut,
                        'adresse' => $mission->adresse_intervention
                            ?? $mission->client->ville,
                    ] : null,
                ];
            });

        // التدخلات الجارية مع مواقع العملاء
        $interventions = Intervention::whereIn('statut', ['acceptee', 'en_cours'])
            ->whereNotNull('client_lat')
            ->whereNotNull('client_lng')
            ->with(['client', 'technicien', 'category'])
            ->get()
            ->map(fn($i) => [
                'numero'   => $i->numero,
                'statut'   => $i->statut,
                'client'   => $i->client->nom_complet,
                'tech'     => $i->technicien->name,
                'category' => $i->category->nom,
                'lat'      => (float) $i->client_lat,
                'lng'      => (float) $i->client_lng,
                'adresse'  => $i->adresse_intervention ?? $i->client->ville,
            ]);

        return response()->json([
            'techniciens'   => $techniciens,
            'interventions' => $interventions,
        ]);
    }
}
