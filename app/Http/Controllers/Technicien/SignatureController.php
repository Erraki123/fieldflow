<?php

namespace App\Http\Controllers\Technicien;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Intervention;
use App\Models\Notification;
use App\Models\Signature;
use App\Models\User;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SignatureController extends Controller
{
    public function show(Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === Auth::id(), 403);
        $intervention->load(['client','pieces']);
        return view('technicien.missions.signature', compact('intervention'));
    }

    public function store(Request $request, Intervention $intervention)
    {
        abort_unless($intervention->technicien_id === Auth::id(), 403);

        $request->validate([
            'signature_technicien'  => 'required|string',
            'signature_client'      => 'required|string',
            'nom_signataire_client' => 'required|string|max:255',
        ]);

        Signature::updateOrCreate(
            ['intervention_id' => $intervention->id],
            [
                'signature_technicien'  => $request->signature_technicien,
                'signature_client'      => $request->signature_client,
                'nom_signataire_client' => $request->nom_signataire_client,
                'signed_at'             => now(),
            ]
        );

        $intervention->update([
            'statut'      => 'termine',
            'finished_at' => now(),
        ]);

        // Generate PDF
        $intervention->load(['client','technicien','category','pieces','signature']);
        $html = view('pdf.bon_intervention', compact('intervention'))->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'bon_' . $intervention->numero . '.pdf';
        $path     = 'pdfs/' . $filename;
        file_put_contents(storage_path('app/public/' . $path), $dompdf->output());

        Document::updateOrCreate(
            ['intervention_id' => $intervention->id],
            ['chemin_pdf' => $path, 'generated_at' => now()]
        );

        // Notify admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id'         => $admin->id,
                'titre'           => '📋 تقرير جديد للمراجعة',
                'message'         => 'التدخل ' . $intervention->numero . ' جاهز للمراجعة',
                'type'            => 'warning',
                'intervention_id' => $intervention->id,
            ]);
        }

        return redirect()->route('technicien.dashboard')
                         ->with('success', 'تم إرسال التقرير للمسؤول بنجاح ✅');
    }
}

