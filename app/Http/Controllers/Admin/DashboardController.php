<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\Evaluation;
use App\Models\Notification;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // ── الإحصائيات العامة ──
        $stats = [
            'total' => Intervention::count(),
            'envoyees' => Intervention::where('statut','envoyee')->count(),
            'en_cours' => Intervention::whereIn('statut',['acceptee','en_cours'])->count(),
            'termine'  => Intervention::where('statut','termine')->count(),
            'valide'   => Intervention::where('statut','valide')->count(),
            'rejete'   => Intervention::where('statut','rejete')->count(),
        ];

        // ── بيانات Chart — التدخلات حسب الشهر (السنة الحالية) ──
        $chartMois = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartMois[] = Intervention::whereYear('date_intervention', now()->year)
                ->whereMonth('date_intervention', $m)
                ->count();
        }

        // ── أفضل التقنيين ──
        $topTechniciens = User::where('role', 'technicien')
            ->withCount(['interventions as total' => fn($q) =>
                $q->whereYear('date_intervention', now()->year)
            ])
            ->withCount(['interventions as valide' => fn($q) =>
                $q->where('statut', 'valide')
            ])
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function($t) {
                $t->note_moyenne = round(
                    Evaluation::where('technicien_id', $t->id)
                        ->where('complete', true)
                        ->avg('note') ?? 0, 1
                );
                return $t;
            });

        // ── التدخلات حسب الحالة للـ Donut ──
        $chartStatuts = [
            $stats['valide'],
            $stats['en_cours'],
            $stats['termine'],
            $stats['rejete'],
            $stats['envoyees'],
        ];

        // ── آخر 8 تدخلات ──
        $dernieres = Intervention::with(['client','technicien','category'])
            ->latest()->take(8)->get();

        // ── التدخلات الجارية مع مواقع العملاء ──
        $interventionsEnCours = Intervention::whereIn('statut',['acceptee','en_cours'])
            ->whereNotNull('client_lat')
            ->whereNotNull('client_lng')
            ->with(['client','technicien','category'])
            ->get();

        // ── إشعارات غير مقروءة ──
        $notifs = Notification::where('user_id', auth()->id())
            ->where('lu', false)->latest()->take(5)->get();

        // ── إجمالي رقم الأعمال هذا الشهر ──
        $caThisMois = Intervention::whereYear('date_intervention', now()->year)
            ->whereMonth('date_intervention', now()->month)
            ->where('statut', 'valide')
            ->with('pieces')
            ->get()
            ->sum(fn($i) => $i->pieces->sum('total') + $i->montant_main_oeuvre);

        return view('admin.dashboard', compact(
            'stats', 'chartMois', 'chartStatuts',
            'topTechniciens', 'dernieres',
            'interventionsEnCours', 'notifs', 'caThisMois'
        ));
    }
}

