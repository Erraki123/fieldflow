@extends('layouts.admin')
@section('title','Détail — '.$intervention->numero)
@section('content')

<style>
/* ════ LAYOUT ════ */
.show-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    align-items: start;
}
@media (max-width: 1100px) { .show-grid { grid-template-columns: 1fr; } }

/* ════ DETAIL CARD ════ */
.detail-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
    margin-bottom: 18px;
}
.detail-card-header {
    padding: 16px 22px;
    border-bottom: 1px solid var(--fs-border);
    background: var(--fs-surface-2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.detail-card-header-left { display: flex; align-items: center; gap: 10px; }
.detail-card-header h2   { margin: 0; font-size: 14px; font-weight: 700; }
.detail-card-header i    { font-size: 17px; color: var(--fs-accent); }
.detail-card-body { padding: 22px; }

/* ════ INFO GRID ════ */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 18px;
}
.info-field {}
.info-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fs-text-muted);
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 5px;
}
.info-val {
    font-size: 13px;
    color: var(--fs-text-primary);
    font-weight: 500;
    line-height: 1.5;
}
.info-val.muted { font-weight: 400; color: var(--fs-text-muted); }

/* ════ DESCRIPTION BLOCK ════ */
.desc-block {
    background: var(--fs-surface-2);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    padding: 14px 16px;
    font-size: 13px;
    color: var(--fs-text-primary);
    line-height: 1.6;
    white-space: pre-wrap;
}

/* ════ PRIORITY BADGE ════ */
.prio-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 700;
    padding: 4px 10px; border-radius: 50px;
}
.prio-badge.normal   { background:var(--fs-surface-2); color:#6B7280; }
.prio-badge.urgent   { background:var(--fs-warning-bg); color:var(--fs-warning-text); }
.prio-badge.critique { background:#FEF2F2; color:#DC2626; }
[data-theme="dark"] .prio-badge.critique { background:rgba(220,38,38,.12); }
.prio-dot { width:6px;height:6px;border-radius:50%;background:currentColor; }

/* ════ TABLE PIECES ════ */
.pieces-table { width:100%; border-collapse:collapse; font-size:13px; }
.pieces-table th {
    padding: 10px 14px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--fs-text-muted);
    background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border);
}
.pieces-table td { padding: 12px 14px; border-bottom: 1px solid var(--fs-border); color:var(--fs-text-primary); }
.pieces-table tbody tr:last-child td { border-bottom:none; }
.pieces-table tbody tr:hover { background:var(--fs-surface-2); }
.pieces-table .total-row td {
    font-weight: 700;
    border-top: 2px solid var(--fs-border);
    background: var(--fs-surface-2);
}
.total-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--fs-success-bg); color: var(--fs-success);
    padding: 4px 12px; border-radius: 6px;
    font-size: 14px; font-weight: 700;
}

/* ════ SIGNATURE CARDS ════ */
.sig-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media (max-width: 600px) { .sig-grid { grid-template-columns: 1fr; } }
.sig-card {
    border: 1.5px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    overflow: hidden;
    text-align: center;
}
.sig-card-head {
    padding: 10px 14px;
    background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border);
    font-size: 12px; font-weight: 700; color: var(--fs-text-muted);
}
.sig-card-body { padding: 16px; }
.sig-card img { max-height: 100px; max-width: 100%; object-fit: contain; }
.sig-card-name { font-size: 12px; color: var(--fs-text-muted); margin-top: 10px; }

/* ════ TIMELINE ════ */
.timeline { position: relative; padding-left: 28px; }
.timeline::before {
    content: '';
    position: absolute;
    left: 9px; top: 6px; bottom: 6px;
    width: 2px;
    background: var(--fs-border);
    border-radius: 1px;
}
.tl-item { position: relative; margin-bottom: 18px; }
.tl-item:last-child { margin-bottom: 0; }
.tl-dot {
    position: absolute;
    left: -22px; top: 3px;
    width: 16px; height: 16px;
    border-radius: 50%;
    border: 2px solid var(--fs-border);
    background: var(--fs-surface);
    display: flex; align-items: center; justify-content: center;
}
.tl-dot.active { border-color: var(--fs-accent); background: var(--fs-accent); }
.tl-dot.done   { border-color: var(--fs-success); background: var(--fs-success); }
.tl-dot i { font-size: 8px; color: #fff; }
.tl-title { font-size: 12px; font-weight: 700; color: var(--fs-text-primary); }
.tl-date  { font-size: 11px; color: var(--fs-text-light); margin-top: 2px; }

/* ════ SIDEBAR ════ */
.sidebar-sticky { position: sticky; top: 20px; }
.action-panel {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
    margin-bottom: 16px;
}
.action-panel-head {
    padding: 14px 18px;
    border-bottom: 1px solid var(--fs-border);
    background: var(--fs-surface-2);
    font-size: 13px; font-weight: 700; color: var(--fs-text-primary);
    display: flex; align-items: center; gap: 8px;
}
.action-panel-body { padding: 16px 18px; display: flex; flex-direction: column; gap: 10px; }
.action-btn { width: 100%; text-align: center; display: flex; align-items: center; justify-content: center; gap: 7px; }

/* Status badge large */
.status-badge-lg {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 7px 14px; border-radius: 8px;
    font-size: 13px; font-weight: 700;
}

/* Reject form */
.reject-form-wrap { display: none; }
.reject-form-wrap.open { display: block; animation: fadeIn .2s ease; }
@keyframes fadeIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }

.form-control-sm {
    width: 100%;
    padding: 9px 12px;
    border: 1.5px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface);
    color: var(--fs-text-primary);
    font-size: 13px;
    font-family: inherit;
    outline: none;
    resize: vertical;
    min-height: 80px;
    transition: border-color .18s, box-shadow .18s;
    box-sizing: border-box;
}
.form-control-sm:focus { border-color: var(--fs-danger,#DC2626); box-shadow: 0 0 0 3px rgba(220,38,38,.1); }

/* WhatsApp eval box */
.eval-box {
    display: none;
    background: var(--fs-surface-2);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    padding: 12px;
    margin-top: 8px;
}
.eval-box label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing:.05em; color:var(--fs-text-muted); display:block; margin-bottom:6px; }
.eval-url-wrap { display:flex; gap:8px; }
.eval-url-input {
    flex: 1;
    padding: 8px 10px;
    border: 1.5px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface);
    color: var(--fs-text-primary);
    font-size: 12px;
    outline: none;
    font-family: 'SF Mono','Fira Code',monospace;
}

/* Num header */
.num-mono {
    font-family: 'SF Mono','Fira Code',monospace;
    background: var(--fs-surface-2);
    border: 1px solid var(--fs-border);
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 13px;
    color: var(--fs-text-muted);
}

/* ════ TOAST ════ */
.toast-container { position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none; }
.toast { min-width:240px;max-width:340px;padding:11px 15px;border-radius:var(--fs-radius-sm);font-size:13px;font-weight:500;color:#fff;box-shadow:0 4px 16px rgba(0,0,0,.18);display:flex;align-items:center;gap:9px;pointer-events:all;animation:toastIn .3s ease forwards; }
.toast.success { background:var(--fs-success,#059669); }
.toast.danger  { background:var(--fs-danger,#DC2626); }
.toast.info    { background:var(--fs-accent); }
@keyframes toastIn  { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
@keyframes toastOut { to{opacity:0;transform:translateY(10px)} }
</style>

{{-- ══ PAGE HEADER ══ --}}
<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:14px;margin-bottom:22px">
    <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
            <a href="{{ route('admin.interventions.index') }}" style="color:var(--fs-text-muted);font-size:13px;text-decoration:none;display:flex;align-items:center;gap:4px">
                <i class="ti ti-arrow-left" style="font-size:14px"></i> Interventions
            </a>
            <span style="color:var(--fs-border-2)">/</span>
            <span class="num-mono">{{ $intervention->numero }}</span>
        </div>
        <h1 style="margin:0">Détail de l'intervention</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">
            Créée le {{ \Carbon\Carbon::parse($intervention->created_at)->format('d/m/Y à H:i') }}
            @if($intervention->createdBy) par <strong>{{ $intervention->createdBy->name }}</strong>@endif
        </p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        @if($intervention->document)
        <a class="btn btn-outline btn-sm" href="{{ asset('storage/'.$intervention->document->chemin_pdf) }}" target="_blank">
            <i class="ti ti-file-type-pdf"></i> Voir PDF
        </a>
        @endif
        <span class="badge badge-{{ $intervention->statut }}" style="padding:8px 14px;border-radius:8px;font-size:13px;font-weight:700">
            {{ ucfirst(str_replace('_',' ',$intervention->statut)) }}
        </span>
    </div>
</div>

<div class="show-grid">

    {{-- ══ MAIN COLUMN ══ --}}
    <div>

        {{-- Core details --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-header-left">
                    <i class="ti ti-clipboard-list"></i>
                    <h2>Informations de l'intervention</h2>
                </div>
                <span class="prio-badge {{ $intervention->priorite }}">
                    <span class="prio-dot"></span>{{ ucfirst($intervention->priorite) }}
                </span>
            </div>
            <div class="detail-card-body">
                <div class="info-grid" style="margin-bottom:20px">
                    <div class="info-field">
                        <div class="info-label"><i class="ti ti-user" style="font-size:12px"></i> Client</div>
                        <div class="info-val">{{ $intervention->client->nom_complet }}</div>
                        <div style="font-size:12px;color:var(--fs-text-muted);margin-top:2px">{{ $intervention->client->telephone }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-label"><i class="ti ti-tool" style="font-size:12px"></i> Technicien</div>
                        <div style="display:flex;align-items:center;gap:8px">
                            <span style="width:28px;height:28px;border-radius:50%;background:var(--fs-accent-muted);color:var(--fs-accent);display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">
                                {{ strtoupper(substr($intervention->technicien->name, 0, 1)) }}
                            </span>
                            <div class="info-val">{{ $intervention->technicien->name }}</div>
                        </div>
                    </div>
                    <div class="info-field">
                        <div class="info-label"><i class="ti ti-category" style="font-size:12px"></i> Catégorie</div>
                        <div class="info-val">{{ $intervention->category->nom }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-label"><i class="ti ti-tag" style="font-size:12px"></i> Type</div>
                        <div class="info-val">{{ $intervention->type_intervention }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-label"><i class="ti ti-calendar" style="font-size:12px"></i> Date prévue</div>
                        <div class="info-val">{{ \Carbon\Carbon::parse($intervention->date_intervention)->format('d/m/Y') }}</div>
                        @if($intervention->heure_souhaitee)
                        <div style="font-size:12px;color:var(--fs-text-muted);margin-top:2px">
                            <i class="ti ti-clock" style="font-size:11px"></i> {{ substr($intervention->heure_souhaitee, 0, 5) }}
                        </div>
                        @endif
                    </div>
                    @if($intervention->adresse_intervention)
                    <div class="info-field">
                        <div class="info-label"><i class="ti ti-map-pin" style="font-size:12px"></i> Adresse</div>
                        <div class="info-val muted" style="font-size:12px">{{ $intervention->adresse_intervention }}</div>
                    </div>
                    @endif
                </div>

                <div style="margin-bottom:18px">
                    <div class="info-label" style="margin-bottom:8px"><i class="ti ti-file-description" style="font-size:12px"></i> Description du problème</div>
                    <div class="desc-block">{{ $intervention->description_probleme }}</div>
                </div>

                @if($intervention->instructions_admin)
                <div style="margin-bottom:18px">
                    <div class="info-label" style="margin-bottom:8px"><i class="ti ti-note" style="font-size:12px"></i> Instructions admin</div>
                    <div class="desc-block" style="border-left:3px solid var(--fs-accent)">{{ $intervention->instructions_admin }}</div>
                </div>
                @endif

                @if($intervention->notes_technicien)
                <div>
                    <div class="info-label" style="margin-bottom:8px"><i class="ti ti-message" style="font-size:12px"></i> Notes du technicien</div>
                    <div class="desc-block" style="border-left:3px solid var(--fs-success)">{{ $intervention->notes_technicien }}</div>
                </div>
                @endif

                @if($intervention->motif_rejet)
                <div style="margin-top:18px">
                    <div class="info-label" style="margin-bottom:8px;color:var(--fs-danger,#DC2626)"><i class="ti ti-alert-circle" style="font-size:12px"></i> Motif du rejet</div>
                    <div class="desc-block" style="border-left:3px solid #DC2626;background:#FEF2F2;color:#7F1D1D">{{ $intervention->motif_rejet }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Pieces --}}
        @if($intervention->pieces->count())
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-header-left">
                    <i class="ti ti-package"></i>
                    <h2>Pièces utilisées</h2>
                </div>
                <span class="total-chip">
                    <i class="ti ti-receipt" style="font-size:14px"></i>
                    {{ number_format($intervention->total, 2) }} MAD
                </span>
            </div>
            <div style="overflow-x:auto">
                <table class="pieces-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Désignation</th>
                            <th style="text-align:center">Qté</th>
                            <th style="text-align:right">P.U.</th>
                            <th style="text-align:right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($intervention->pieces as $idx => $p)
                        <tr>
                            <td style="color:var(--fs-text-light);font-size:11px">{{ $idx + 1 }}</td>
                            <td style="font-weight:500">{{ $p->designation }}</td>
                            <td style="text-align:center">
                                <span style="background:var(--fs-surface-2);border:1px solid var(--fs-border);padding:2px 8px;border-radius:5px;font-size:12px">{{ $p->quantite }}</span>
                            </td>
                            <td style="text-align:right;color:var(--fs-text-muted)">{{ number_format($p->prix_unitaire, 2) }} MAD</td>
                            <td style="text-align:right;font-weight:600">{{ number_format($p->total, 2) }} MAD</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="4" style="text-align:right">Total général</td>
                            <td style="text-align:right;color:var(--fs-success)">{{ number_format($intervention->total, 2) }} MAD</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @endif

        {{-- Signatures --}}
        @if($intervention->signature)
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="detail-card-header-left">
                    <i class="ti ti-signature"></i>
                    <h2>Signatures</h2>
                </div>
                <span class="badge badge-valide" style="font-size:11px">Signé</span>
            </div>
            <div class="detail-card-body">
                <div class="sig-grid">
                    <div class="sig-card">
                        <div class="sig-card-head"><i class="ti ti-tool" style="font-size:13px;margin-right:5px"></i>Technicien</div>
                        <div class="sig-card-body">
                            <img src="{{ $intervention->signature->signature_technicien }}" alt="Signature technicien" />
                            <div class="sig-card-name">{{ $intervention->technicien->name }}</div>
                        </div>
                    </div>
                    <div class="sig-card">
                        <div class="sig-card-head"><i class="ti ti-user" style="font-size:13px;margin-right:5px"></i>Client</div>
                        <div class="sig-card-body">
                            <img src="{{ $intervention->signature->signature_client }}" alt="Signature client" />
                            <div class="sig-card-name">{{ $intervention->signature->nom_signataire_client }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- ══ SIDEBAR ══ --}}
    <div class="sidebar-sticky">

        {{-- Actions panel --}}
        <div class="action-panel">
            <div class="action-panel-head">
                <i class="ti ti-settings" style="font-size:15px;color:var(--fs-accent)"></i>
                Actions
            </div>
            <div class="action-panel-body">

                @if($intervention->statut === 'termine')
                {{-- Validate --}}
                <form method="POST" action="{{ route('admin.interventions.valider', $intervention) }}" id="formValider">
                    @csrf
                    <button class="btn action-btn" type="submit" id="btnValider">
                        <i class="ti ti-circle-check"></i> Valider l'intervention
                    </button>
                </form>

                {{-- Reject toggle --}}
                <button class="btn btn-outline action-btn" type="button" id="btnToggleReject" style="border-color:var(--fs-danger,#DC2626);color:var(--fs-danger,#DC2626)">
                    <i class="ti ti-x"></i> Rejeter
                </button>
                @endif

                @if(in_array($intervention->statut, ['valide','termine']))
                {{-- WhatsApp eval --}}
                <button class="btn btn-outline action-btn" type="button" id="btnWhatsapp"
                        style="border-color:#25D366;color:#25D366">
                    <i class="ti ti-brand-whatsapp"></i> Envoyer évaluation
                </button>
                <div class="eval-box" id="evalBox">
                    <label>Lien d'évaluation</label>
                    <div class="eval-url-wrap">
                        <input id="evalUrl" type="text" readonly class="eval-url-input" />
                        <button class="btn btn-ghost btn-sm" type="button" id="btnCopyEval" title="Copier">
                            <i class="ti ti-copy"></i>
                        </button>
                    </div>
                </div>
                @endif

                @if($intervention->document)
                <a class="btn btn-outline action-btn" href="{{ asset('storage/'.$intervention->document->chemin_pdf) }}" target="_blank">
                    <i class="ti ti-file-type-pdf"></i> Voir le PDF
                </a>
                @endif

                <a class="btn btn-ghost action-btn" href="{{ route('admin.interventions.index') }}">
                    <i class="ti ti-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>

        {{-- Reject form panel --}}
        @if($intervention->statut === 'termine')
        <div class="action-panel reject-form-wrap" id="rejectPanel">
            <div class="action-panel-head" style="color:var(--fs-danger,#DC2626)">
                <i class="ti ti-alert-circle" style="font-size:15px;color:var(--fs-danger,#DC2626)"></i>
                Motif du rejet
            </div>
            <div class="action-panel-body">
                <form method="POST" action="{{ route('admin.interventions.rejeter', $intervention) }}" id="formRejeter">
                    @csrf
                    <textarea name="motif_rejet" required class="form-control-sm" placeholder="Expliquez le motif du rejet au technicien…"></textarea>
                    <div style="display:flex;gap:8px;margin-top:10px">
                        <button class="btn btn-ghost btn-sm" type="button" id="btnCancelReject" style="flex:1">Annuler</button>
                        <button class="btn btn-sm action-btn" type="submit" style="flex:1;background:var(--fs-danger,#DC2626);border-color:var(--fs-danger,#DC2626)">
                            <i class="ti ti-check"></i> Confirmer
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- Timeline --}}
        <div class="action-panel">
            <div class="action-panel-head">
                <i class="ti ti-timeline" style="font-size:15px;color:var(--fs-accent)"></i>
                Historique
            </div>
            <div class="action-panel-body">
                <div class="timeline">
                    @php
                    $steps = [
                        'envoyee'  => ['Intervention créée',  'ti-send',         'done'],
                        'acceptee' => ['Acceptée par le tech','ti-thumb-up',      $intervention->statut !== 'envoyee' ? 'done' : ''],
                        'en_cours' => ['En cours',            'ti-refresh',       in_array($intervention->statut,['en_cours','termine','valide','rejete']) ? 'done' : ''],
                        'termine'  => ['Travaux terminés',    'ti-check',         in_array($intervention->statut,['termine','valide','rejete']) ? 'done' : ''],
                        'valide'   => ['Validée',             'ti-circle-check',  $intervention->statut === 'valide' ? 'done' : ($intervention->statut === 'rejete' ? '' : '')],
                    ];
                    if ($intervention->statut === 'rejete') {
                        $steps['rejete'] = ['Rejetée', 'ti-x', 'done'];
                    }
                    @endphp
                    @foreach($steps as $key => $step)
                    <div class="tl-item">
                        <div class="tl-dot {{ $step[2] === 'done' ? 'done' : ($intervention->statut === $key ? 'active' : '') }}">
                            <i class="ti {{ $step[1] }}"></i>
                        </div>
                        <div class="tl-title">{{ $step[0] }}</div>
                        @if($intervention->statut === $key)
                        <div class="tl-date">Statut actuel</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

<div class="toast-container" id="toastContainer"></div>

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    function showToast(msg, type = 'info') {
        const t = document.createElement('div');
        t.className = `toast ${type}`;
        t.innerHTML = `<i class="ti ${type==='success'?'ti-circle-check':type==='danger'?'ti-alert-circle':'ti-info-circle'}"></i><span>${msg}</span>`;
        document.getElementById('toastContainer').appendChild(t);
        setTimeout(() => { t.style.animation='toastOut .3s forwards'; setTimeout(()=>t.remove(),300); }, 3500);
    }

    /* ── Validate AJAX ── */
    const formValider = document.getElementById('formValider');
    formValider?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('btnValider');
        btn.disabled = true;
        btn.innerHTML = '<div style="width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;margin-right:6px"></div>Validation…';
        try {
            const res = await fetch(formValider.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            });
            if (!res.ok) throw new Error();
            showToast('Intervention validée avec succès', 'success');
            setTimeout(() => window.location.reload(), 1200);
        } catch {
            showToast('Erreur lors de la validation', 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="ti ti-circle-check"></i> Valider l\'intervention';
        }
    });

    /* ── Reject toggle ── */
    document.getElementById('btnToggleReject')?.addEventListener('click', () => {
        document.getElementById('rejectPanel').classList.add('open');
    });
    document.getElementById('btnCancelReject')?.addEventListener('click', () => {
        document.getElementById('rejectPanel').classList.remove('open');
    });

    /* ── WhatsApp ── */
    const whatsappRoute = "{{ route('admin.interventions.send-evaluation', $intervention) }}";
    document.getElementById('btnWhatsapp')?.addEventListener('click', async function () {
        this.disabled = true;
        this.innerHTML = '<div style="width:14px;height:14px;border:2px solid rgba(0,0,0,.2);border-top-color:#25D366;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;margin-right:6px"></div>Génération…';
        try {
            const res  = await fetch(whatsappRoute, { method:'POST', headers:{'X-CSRF-TOKEN':csrf,'Content-Type':'application/json'} });
            const data = await res.json();
            document.getElementById('evalUrl').value = data.lien_eval;
            document.getElementById('evalBox').style.display = 'block';
            window.open(data.whatsapp_url, '_blank');
            this.innerHTML = '<i class="ti ti-brand-whatsapp"></i> Envoyé ✅';
            showToast('Lien d\'évaluation généré', 'success');
        } catch {
            this.disabled = false;
            this.innerHTML = '<i class="ti ti-brand-whatsapp"></i> Envoyer évaluation';
            showToast('Erreur lors de l\'envoi', 'danger');
        }
    });

    /* ── Copy eval URL ── */
    document.getElementById('btnCopyEval')?.addEventListener('click', function () {
        const input = document.getElementById('evalUrl');
        input.select();
        navigator.clipboard.writeText(input.value).then(() => showToast('Lien copié !', 'success'));
    });

})();
</script>
@endpush
@endsection
