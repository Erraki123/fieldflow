<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; }
        .header { background: #1e3a5f; color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .section { margin-bottom: 18px; }
        .section h3 { background: #f1f5f9; padding: 6px 10px; font-size: 13px; border-left: 4px solid #2563eb; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 7px 10px; border: 1px solid #dee2e6; }
        th { background: #f8fafc; font-weight: bold; }
        .sig { border: 1px solid #dee2e6; padding: 10px; text-align: center; }
        .sig img { max-height: 80px; }
        .footer { text-align: center; color: #6c757d; font-size: 10px; border-top: 1px solid #dee2e6; padding-top: 10px; margin-top: 20px; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 11px; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Bon d'intervention</h1>
        <p>{{ $intervention->numero }}</p>
    </div>

    <div class="section">
        <table>
            <tr><th>N° Bon</th><td>{{ $intervention->numero }}</td></tr>
            <tr><th>Date</th><td>{{ \Carbon\Carbon::parse($intervention->date_intervention)->format('d/m/Y') }}</td></tr>
            <tr><th>Type</th><td>{{ $intervention->type_intervention }}</td></tr>
            <tr><th>Priorité</th><td>{{ ucfirst($intervention->priorite) }}</td></tr>
            <tr><th>Catégorie</th><td>{{ $intervention->category->nom }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Client</h3>
        <table>
            <tr><th>Nom complet</th><td>{{ $intervention->client->nom_complet }}</td></tr>
            <tr><th>Téléphone</th><td>{{ $intervention->client->telephone }}</td></tr>
            <tr><th>CIN</th><td>{{ $intervention->client->cin }}</td></tr>
            <tr><th>Ville</th><td>{{ $intervention->client->ville ?? '—' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Technicien</h3>
        <table>
            <tr><th>Nom</th><td>{{ $intervention->technicien->name }}</td></tr>
            <tr><th>Email</th><td>{{ $intervention->technicien->email }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Description du problème</h3>
        <p>{{ $intervention->description_probleme }}</p>
    </div>

    @if($intervention->pieces->count())
        <div class="section">
            <h3>Pièces utilisées</h3>
            <table>
                <thead>
                    <tr><th>Désignation</th><th>Qté</th><th>P.U. (MAD)</th><th>Total (MAD)</th></tr>
                </thead>
                <tbody>
                    @foreach($intervention->pieces as $p)
                        <tr>
                            <td>{{ $p->designation }}</td>
                            <td>{{ $p->quantite }}</td>
                            <td>{{ number_format($p->prix_unitaire,2) }}</td>
                            <td>{{ number_format($p->total,2) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <th colspan="3" style="text-align:right;">Total général</th>
                        <th>{{ number_format($intervention->total,2) }} MAD</th>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    @if($intervention->signature)
        <div class="section">
            <h3>Signatures</h3>
            <table>
                <tr>
                    <th>Technicien</th>
                    <th>Client</th>
                </tr>
                <tr>
                    <td class="sig">
                        <img src="{{ $intervention->signature->signature_technicien }}" alt="Signature technicien" /><br>
                        {{ $intervention->technicien->name }}
                    </td>
                    <td class="sig">
                        <img src="{{ $intervention->signature->signature_client }}" alt="Signature client" /><br>
                        {{ $intervention->signature->nom_signataire_client }}
                    </td>
                </tr>
            </table>
        </div>
    @endif

    <div class="footer">Document généré le {{ now()->format('d/m/Y à H:i') }} — Field Service Management System</div>
</body>
</html>
