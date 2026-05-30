{{-- resources/views/technicien/interventions/show.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Intervention ' . $intervention->numero)

@section('content')

<style>
/* ════ DETAIL CARDS ════ */
.detail-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 20px;
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow);
}
.detail-card h2 {
    font-size: 15px;
    font-weight: 700;
    margin: 0 0 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--fs-text-primary);
}
.detail-card h2 i {
    color: var(--fs-accent);
    font-size: 16px;
}
.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
}
.detail-item label {
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--fs-text-muted);
    display: block;
    margin-bottom: 4px;
}
.detail-item span {
    font-size: 14px;
    font-weight: 500;
    color: var(--fs-text-primary);
    word-break: break-word;
}

/* ════ BADGES ════ */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 50px;
    font-size: 11px; font-weight: 600;
}
.status-badge.envoyee  { background: #F1F5F9; color: #475569; }
.status-badge.acceptee { background: #FFF7ED; color: #EA580C; }
.status-badge.en_cours { background: #FFFBEB; color: #D97706; }
.status-badge.termine  { background: #E0F2FE; color: #0284C7; }
.status-badge.valide   { background: #ECFDF5; color: #059669; }
.status-badge.rejete   { background: #FEF2F2; color: #DC2626; }
.prio-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 8px; border-radius: 4px;
    font-size: 10px; font-weight: 700; text-transform: uppercase;
}
.prio-badge.critique { background: #FEF2F2; color: #DC2626; }
.prio-badge.urgent   { background: #FFF7ED; color: #EA580C; }
.prio-badge.normal   { background: #F1F5F9; color: #475569; }

/* ════ PIECES TABLE ════ */
.pieces-table-wrap { overflow-x: auto; }
.pieces-table {
    width: 100%; border-collapse: collapse; font-size: 13px;
}
.pieces-table thead th {
    padding: 10px 12px;
    background: var(--fs-surface-2);
    font-size: 10px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em;
    color: var(--fs-text-muted); text-align: left;
    border-bottom: 1px solid var(--fs-border);
}
.pieces-table tbody td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--fs-border);
    color: var(--fs-text-primary);
}
.pieces-table tbody tr:last-child td { border-bottom: none; }
.pieces-table .total-row td {
    font-weight: 700;
    background: var(--fs-accent-muted);
}

/* ════ SIGNATURES ════ */
.signature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 14px;
}
.signature-box {
    text-align: center;
    padding: 18px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
}
.signature-box strong {
    display: block;
    margin-bottom: 12px;
    font-size: 13px;
    color: var(--fs-text-primary);
}
.signature-img {
    max-height: 100px;
    border-radius: 8px;
    border: 1px solid var(--fs-border);
    background: #fff;
    padding: 8px;
}
.signataire-name {
    margin-top: 8px;
    font-size: 12px;
    color: var(--fs-text-muted);
    font-weight: 500;
}

/* ════ DESCRIPTION BOX ════ */
.description-box {
    margin-top: 12px;
    padding: 12px 14px;
    background: var(--fs-surface-2);
    border-radius: var(--fs-radius-sm);
    font-size: 13px;
    color: var(--fs-text-primary);
    line-height: 1.6;
    white-space: pre-wrap;
}

/* Responsive */
@media (max-width: 480px) {
    .detail-card { padding: 16px; }
}
</style>

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;display:flex;align-items:center;gap:8px">
            <i class="ti ti-file-text" style="color:var(--fs-accent)"></i>
            Intervention {{ $intervention->numero }}
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">Détail complet de la mission</p>
    </div>
    <a href="{{ route('technicien.interventions.index') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Retour à la liste
    </a>
</div>

{{-- ══ INFORMATIONS PRINCIPALES ══ --}}
<div class="detail-card">
    <h2><i class="ti ti-info-circle"></i> Informations générales</h2>
    <div class="detail-grid">
        <div class="detail-item">
            <label>Client</label>
            <span>{{ $intervention->client->nom_complet }}<br>
                <a href="tel:{{ $intervention->client->telephone }}" style="color:var(--fs-accent);font-size:13px">
                    <i class="ti ti-phone"></i> {{ $intervention->client->telephone }}
                </a>
            </span>
        </div>
        <div class="detail-item">
            <label>Catégorie</label>
            <span>{{ $intervention->category->nom ?? 'N/A' }}</span>
        </div>
        <div class="detail-item">
            <label>Date</label>
            <span>{{ \Carbon\Carbon::parse($intervention->date_intervention)->format('d/m/Y') }}</span>
        </div>
        <div class="detail-item">
            <label>Priorité</label>
            <span class="prio-badge {{ $intervention->priorite }}">
                {{ ucfirst($intervention->priorite) }}
            </span>
        </div>
        <div class="detail-item">
            <label>Statut</label>
            <span class="status-badge {{ $intervention->statut }}">
                @switch($intervention->statut)
                    @case('envoyee')  Envoyée @break
                    @case('acceptee') Acceptée @break
                    @case('en_cours') En cours @break
                    @case('termine')  Terminée @break
                    @case('valide')   Validée @break
                    @case('rejete')   Rejetée @break
                    @default {{ ucfirst($intervention->statut) }}
                @endswitch
            </span>
        </div>
        @if($intervention->adresse_intervention)
        <div class="detail-item" style="grid-column: span 2;">
            <label>Adresse d'intervention</label>
            <span>{{ $intervention->adresse_intervention }}</span>
        </div>
        @endif
    </div>

    <div class="description-box">
        <strong style="display:block;margin-bottom:6px;font-size:11px;text-transform:uppercase;color:var(--fs-text-muted)">Description du problème</strong>
        {{ $intervention->description_probleme ?? 'Aucune description' }}
    </div>

    @if($intervention->notes_technicien)
    <div class="description-box" style="margin-top:12px; border-left:3px solid var(--fs-accent);">
        <strong style="display:block;margin-bottom:6px;font-size:11px;text-transform:uppercase;color:var(--fs-text-muted)">Notes technicien</strong>
        {{ $intervention->notes_technicien }}
    </div>
    @endif
</div>

{{-- ══ PIÈCES UTILISÉES ══ --}}
@if($intervention->pieces->count())
<div class="detail-card">
    <h2><i class="ti ti-tool"></i> Pièces utilisées</h2>
    <div class="pieces-table-wrap">
        <table class="pieces-table">
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Qté</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($intervention->pieces as $p)
                <tr>
                    <td>{{ $p->designation }}</td>
                    <td>{{ $p->quantite }}</td>
                    <td>{{ number_format($p->prix_unitaire, 2) }} DH</td>
                    <td style="font-weight:500">{{ number_format($p->total, 2) }} DH</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" style="text-align:right;">Total pièces</td>
                    <td>{{ number_format($intervention->total, 2) }} DH</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- ══ SIGNATURES ══ --}}
@if($intervention->signature)
<div class="detail-card">
    <h2><i class="ti ti-pencil"></i> Signatures</h2>
    <div class="signature-grid">
        <div class="signature-box">
            <strong>Technicien</strong>
            @if($intervention->signature->signature_technicien)
                <img src="{{ $intervention->signature->signature_technicien }}" alt="Signature technicien" class="signature-img">
            @else
                <span style="color:var(--fs-text-light)">Non signé</span>
            @endif
        </div>
        <div class="signature-box">
            <strong>Client</strong>
            @if($intervention->signature->signature_client)
                <img src="{{ $intervention->signature->signature_client }}" alt="Signature client" class="signature-img">
                <div class="signataire-name">{{ $intervention->signature->nom_signataire_client }}</div>
            @else
                <span style="color:var(--fs-text-light)">Non signé</span>
            @endif
        </div>
    </div>
</div>
@endif

@endsection
