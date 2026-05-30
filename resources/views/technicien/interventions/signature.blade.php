{{-- resources/views/technicien/interventions/signature.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Signatures — ' . $intervention->numero)

@section('content')

<style>
/* ════ SIGNATURE CARD ════ */
.sign-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 22px;
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow);
}
.sign-card h2 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--fs-text-primary);
}
.sign-card h2 i {
    color: var(--fs-accent);
    font-size: 18px;
}
.sign-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 20px;
}
@media (max-width: 768px) {
    .sign-grid { grid-template-columns: 1fr; }
}

/* ════ CANVAS ════ */
.canvas-container {
    position: relative;
    background: #FAFBFC;
    border: 2px dashed var(--fs-border-2);
    border-radius: var(--fs-radius-sm);
    transition: border-color 0.2s;
    cursor: crosshair;
    touch-action: none;
}
.canvas-container.signed {
    border-color: var(--fs-success);
    border-style: solid;
    background: #fff;
}
.canvas-container canvas {
    display: block;
    width: 100%;
    height: auto;
    border-radius: var(--fs-radius-sm);
}
.canvas-hint {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: var(--fs-text-light);
    font-size: 13px;
    pointer-events: none;
    white-space: nowrap;
}
.canvas-container.signed .canvas-hint {
    display: none;
}

/* ════ FORM ELEMENTS ════ */
.form-group {
    margin-bottom: 14px;
}
.form-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--fs-text-muted);
    margin-bottom: 6px;
}
.form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--fs-border-2);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 14px;
    outline: none;
    transition: all .18s;
    box-sizing: border-box;
    font-family: inherit;
}
.form-input:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}

/* ════ BUTTONS ════ */
.btn-erase {
    margin-top: 10px;
    font-size: 12px;
    padding: 6px 14px;
}
.submit-section {
    display: flex;
    justify-content: flex-end;
    margin-top: 8px;
}

/* Responsive */
@media (max-width: 480px) {
    .sign-card { padding: 16px; }
    .canvas-hint { font-size: 11px; }
}
</style>

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;display:flex;align-items:center;gap:8px">
            <i class="ti ti-pencil" style="color:var(--fs-accent)"></i>
            Signatures — {{ $intervention->numero }}
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">
            Client : {{ $intervention->client->nom_complet }}
        </p>
    </div>
    <a href="{{ route('technicien.interventions.index') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</div>

<form method="POST" action="{{ route('technicien.interventions.signature.store', $intervention) }}" id="signatureForm">
    @csrf

    <div class="sign-grid">
        {{-- Signature technicien --}}
        <div class="sign-card">
            <h2><i class="ti ti-user"></i> Votre signature</h2>
            <div class="canvas-container" id="techContainer">
                <canvas id="sigTech" width="700" height="200"></canvas>
                <span class="canvas-hint">Signez ici (souris ou doigt)</span>
            </div>
            <input type="hidden" id="sigTechData" name="signature_technicien" />
            <button type="button" class="btn btn-outline btn-sm btn-erase" onclick="clearPad('sigTech','sigTechData','techContainer')">
                <i class="ti ti-eraser"></i> Effacer
            </button>
        </div>

        {{-- Signature client --}}
        <div class="sign-card">
            <h2><i class="ti ti-user-check"></i> Signature du client</h2>
            <div class="form-group">
                <label class="form-label">Nom du signataire <span style="color:#DC2626">*</span></label>
                <input type="text" name="nom_signataire_client" class="form-input"
                       value="{{ old('nom_signataire_client') }}" placeholder="Nom complet du client" required>
            </div>
            <div class="canvas-container" id="clientContainer">
                <canvas id="sigClient" width="700" height="200"></canvas>
                <span class="canvas-hint">Faites signer le client ici</span>
            </div>
            <input type="hidden" id="sigClientData" name="signature_client" />
            <button type="button" class="btn btn-outline btn-sm btn-erase" onclick="clearPad('sigClient','sigClientData','clientContainer')">
                <i class="ti ti-eraser"></i> Effacer
            </button>
        </div>
    </div>

    <div class="submit-section">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="ti ti-check"></i> Valider et finaliser l'intervention
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
// Initialisation des pads de signature
function initPad(canvasId, inputId, containerId) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext('2d');
    const container = document.getElementById(containerId);
    let drawing = false;

    // Style du trait
    ctx.lineWidth = 2.5;
    ctx.strokeStyle = '#1A365D';
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;   // ratio interne / CSS
        const scaleY = canvas.height / rect.height;
        const evt = e.touches ? e.touches[0] : e;
        return {
            x: (evt.clientX - rect.left) * scaleX,
            y: (evt.clientY - rect.top) * scaleY
        };
    }

    function start(e) {
        e.preventDefault();
        drawing = true;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function move(e) {
        if (!drawing) return;
        e.preventDefault();
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function end() {
        drawing = false;
        // Enregistrer l'image et marquer comme signé
        document.getElementById(inputId).value = canvas.toDataURL();
        container.classList.add('signed');
    }

    // Événements souris
    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    canvas.addEventListener('mouseup', end);
    canvas.addEventListener('mouseleave', end);

    // Événements tactiles
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    canvas.addEventListener('touchend', end);

    // Empêcher le scroll sur le canvas
    canvas.addEventListener('touchstart', function(e) {
        if (e.target === canvas) e.preventDefault();
    }, { passive: false });
}

function clearPad(canvasId, inputId, containerId) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    document.getElementById(inputId).value = '';
    document.getElementById(containerId).classList.remove('signed');
}

// Initialiser les deux pads
initPad('sigTech', 'sigTechData', 'techContainer');
initPad('sigClient', 'sigClientData', 'clientContainer');

// Validation avant soumission
document.getElementById('signatureForm').addEventListener('submit', function(e) {
    const techSig = document.getElementById('sigTechData').value;
    const clientSig = document.getElementById('sigClientData').value;
    if (!techSig || !clientSig) {
        e.preventDefault();
        alert('Veuillez signer vous-même et faire signer le client avant de continuer.');
    }
});
</script>
@endpush
