<?php

namespace App\Services;

use App\Models\Intervention;
use Dompdf\Dompdf;

class PdfService
{
    public function generer(Intervention $intervention): string
    {
        $intervention->load([
            'client', 'technicien', 'category',
            'pieces', 'signature',
        ]);

        $html = view('pdf.bon_intervention', compact('intervention'))->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $nomFichier = 'bon_' . $intervention->numero . '.pdf';
        $chemin = 'pdfs/' . $nomFichier;
        file_put_contents(storage_path('app/public/' . $chemin), $dompdf->output());

        return $chemin;
    }
}
