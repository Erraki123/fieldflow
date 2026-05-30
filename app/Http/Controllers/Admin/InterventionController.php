<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Intervention;
use App\Models\Notification;
use App\Models\User;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterventionController extends Controller
{
    public function index(Request $request)
    {
        $q = Intervention::with(['client', 'technicien', 'category'])->latest();

        if ($request->statut) {
            $q->where('statut', $request->statut);
        }
        if ($request->technicien_id) {
            $q->where('technicien_id', $request->technicien_id);
        }

        $interventions = $q->latest()->get();
        $techniciens   = User::where('role','technicien')->get();

        return view('admin.interventions.index', compact('interventions','techniciens'));
    }

    public function create()
    {
        $clients     = Client::orderBy('nom')->get();
        $techniciens = User::where('role','technicien')->where('actif',true)->get();
        $categories  = Category::where('actif',true)->get();

        return view('admin.interventions.create', compact('clients','techniciens','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id'            => 'required|exists:clients,id',
            'technicien_id'        => 'required|exists:users,id',
            'category_id'          => 'required|exists:categories,id',
            'type_intervention'    => 'required|string',
            'description_probleme' => 'required|string',
            'date_intervention'    => 'required|date',
            'priorite'             => 'required|in:normal,urgent,critique',
            'adresse_intervention' => 'nullable|string',
            'client_lat'           => 'nullable|numeric',
            'client_lng'           => 'nullable|numeric',
            'heure_souhaitee'      => 'nullable',
            'instructions_admin'   => 'nullable|string',
        ]);

        $intervention = Intervention::create([
            ...$request->all(),
            'created_by' => Auth::id(),
            'statut'     => 'envoyee',
        ]);

        // Notification for technician
        Notification::create([
            'user_id'         => $request->technicien_id,
            'titre'           => '📋 مهمة جديدة',
            'message'         => 'تم إسناد مهمة جديدة لك: ' . $intervention->numero,
            'type'            => 'info',
            'intervention_id' => $intervention->id,
        ]);

        return redirect()->route('admin.interventions.index')
                         ->with('success', 'تم إرسال المهمة للتقني بنجاح');
    }

    public function show(Intervention $intervention)
    {
        $intervention->load(['client','technicien','category','pieces','signature','document','createdBy']);
        return view('admin.interventions.show', compact('intervention'));
    }

    public function valider(Intervention $intervention)
    {
        $intervention->update(['statut' => 'valide']);

        Notification::create([
            'user_id'         => $intervention->technicien_id,
            'titre'           => '✅ تم التحقق من مهمتك',
            'message'         => 'تم قبول التقرير الخاص بـ ' . $intervention->numero,
            'type'            => 'success',
            'intervention_id' => $intervention->id,
        ]);

        return redirect()->back()->with('success', 'تم التحقق من التدخل');
    }

    public function rejeter(Request $request, Intervention $intervention)
    {
        $request->validate(['motif_rejet' => 'required|string']);

        $intervention->update([
            'statut'      => 'rejete',
            'motif_rejet' => $request->motif_rejet,
        ]);

        Notification::create([
            'user_id'         => $intervention->technicien_id,
            'titre'           => '❌ تم رفض التقرير',
            'message'         => $request->motif_rejet,
            'type'            => 'danger',
            'intervention_id' => $intervention->id,
        ]);

        return redirect()->back()->with('success', 'تم رفض التدخل');
    }

    public function pdf(Intervention $intervention)
    {
        $intervention->load(['client','technicien','category','pieces','signature']);
        $html = view('pdf.bon_intervention', compact('intervention'))->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="BT-' . $intervention->numero . '.pdf"',
        ]);
    }
}
