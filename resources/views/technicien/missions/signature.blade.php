{{-- resources/views/technicien/missions/signature.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Signature — ' . $intervention->numero)

@section('content')

{{-- ══════ TOUT LE CSS EN INLINE (pas de @push) ══════ --}}
<style>
.sign-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 22px;
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow);
}
.sign-card h2 {
    font-size: 15px; font-weight: 700; margin: 0 0 16px;
    display: flex; align-items: center; gap: 8px;
}
.sign-card h2 i { color: var(--fs-accent); font-size: 16px; }
canvas.sig-pad {
    width: 100%; max-width: 100%; height: 200px;
    border: 2px dashed var(--fs-border-2); border-radius: var(--fs-radius-sm);
    background: #FAFBFC; cursor: crosshair; display: block;
    touch-action: none;
}
canvas.sig-pad.signed { border-color: var(--fs-success); border-style: solid; background: #fff; }
.sig-hint {
    font-size: 11px; color: var(--fs-text-light);
    text-align: center; margin-top: 8px;
}
.form-group { margin-bottom: 16px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--fs-text-muted); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 6px; }
.form-control {
    width: 100%; padding: 10px 14px;
    border: 1px solid var(--fs-border-2); border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2); color: var(--fs-text-primary);
    font-size: 14px; outline: none; transition: all .18s;
    box-sizing: border-box;
}
.form-control:focus { border-color: var(--fs-accent); box-shadow: 0 0 0 3px var(--fs-accent-muted); }
</style>

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;">
            Signature — {{ $intervention->numero }}
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">Validation finale du rapport</p>
    </div>
    <a href="{{ route('technicien.missions.rapport', $intervention) }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Retour au rapport
    </a>
</div>

<form method="POST" action="{{ route('technicien.missions.signature.store', $intervention) }}" id="signForm">
    @csrf

    <div class="sign-card">
        <h2><i class="ti ti-pencil"></i> Signature du technicien</h2>
        <canvas id="padTech" class="sig-pad" width="600" height="200"></canvas>
        <p class="sig-hint">Signez dans le cadre ci-dessus (souris ou doigt)</p>
        <input id="sigTechData" type="hidden" name="signature_technicien" />
        <button type="button" class="btn btn-outline btn-sm" style="margin-top:10px" onclick="clearPad('padTech','sigTechData')">
            <i class="ti ti-eraser"></i> Effacer
        </button>
    </div>

    <div class="sign-card">
        <h2><i class="ti ti-user-check"></i> Signature du client</h2>
        <div class="form-group">
            <label class="form-label">Nom du signataire client <span style="color:#DC2626">*</span></label>
            <input type="text" name="nom_signataire_client" class="form-control" placeholder="Nom complet du client" required>
        </div>
        <canvas id="padClient" class="sig-pad" width="600" height="200"></canvas>
        <p class="sig-hint">Faites signer le client dans le cadre ci-dessus</p>
        <input id="sigClientData" type="hidden" name="signature_client" />
        <button type="button" class="btn btn-outline btn-sm" style="margin-top:10px" onclick="clearPad('padClient','sigClientData')">
            <i class="ti ti-eraser"></i> Effacer
        </button>
    </div>

    <button type="submit" class="btn btn-success btn-block" style="width:100%;padding:16px;font-size:15px;justify-content:center;border-radius:var(--fs-radius)">
        <i class="ti ti-send"></i> Envoyer le rapport à l'administrateur
    </button>
</form>

@endsection

@push('scripts')
<script>
function initPad(canvasId, inputId) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext('2d');
    let drawing = false;

    // Set canvas internal resolution
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width * 2;
    canvas.height = 200 * 2;
    ctx.scale(2, 2);

    ctx.lineWidth = 2;
    ctx.strokeStyle = '#1A365D';
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / (2 * rect.width);
        const scaleY = canvas.height / (2 * rect.height);
        const evt = e.touches ? e.touches[0] : e;
        return {
            x: (evt.clientX - rect.left) * scaleX,
            y: (evt.clientY - rect.top) * scaleY
        };
    }

    function start(e) {
        e.preventDefault();
        drawing = true;
        const p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    }

    function draw(e) {
        if (!drawing) return;
        e.preventDefault();
        const p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
    }

    function end() {
        drawing = false;
        document.getElementById(inputId).value = canvas.toDataURL();
        canvas.classList.add('signed');
    }

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', end);
    canvas.addEventListener('mouseleave', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    canvas.addEventListener('touchend', end);
}

function clearPad(canvasId, inputId) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    document.getElementById(inputId).value = '';
    canvas.classList.remove('signed');
}

initPad('padTech', 'sigTechData');
initPad('padClient', 'sigClientData');

document.getElementById('signForm').addEventListener('submit', function(e) {
    const sigTech = document.getElementById('sigTechData').value;
    const sigClient = document.getElementById('sigClientData').value;
    if (!sigTech || !sigClient) {
        e.preventDefault();
        alert('Veuillez signer vous-même et faire signer le client avant d\'envoyer le rapport.');
    }
});
</script>
@endpush
