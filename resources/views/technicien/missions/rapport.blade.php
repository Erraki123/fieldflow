{{-- resources/views/technicien/missions/rapport.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Rapport — ' . $intervention->numero)

@section('content')

{{-- ══════ TOUT LE CSS EN INLINE (pas de @push) ══════ --}}
<style>
.rapport-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 22px;
    margin-bottom: 16px;
    box-shadow: var(--fs-shadow);
}
.rapport-card h2 {
    font-size: 15px; font-weight: 700; margin: 0 0 16px;
    display: flex; align-items: center; gap: 8px;
}
.rapport-card h2 i { color: var(--fs-accent); font-size: 16px; }
.form-group { margin-bottom: 16px; }
.form-label { display: block; font-size: 12px; font-weight: 600; color: var(--fs-text-muted); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 6px; }
.form-control {
    width: 100%; padding: 10px 14px;
    border: 1px solid var(--fs-border-2); border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2); color: var(--fs-text-primary);
    font-size: 14px; outline: none; transition: all .18s; font-family: inherit;
    box-sizing: border-box;
}
.form-control:focus { border-color: var(--fs-accent); box-shadow: 0 0 0 3px var(--fs-accent-muted); background: var(--fs-surface); }
textarea.form-control { resize: vertical; min-height: 100px; }

.pieces-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    margin-bottom: 16px;
}
.pieces-table th {
    font-size: 10px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .04em; color: var(--fs-text-muted);
    padding: 8px 10px; background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border); text-align: left;
}
.pieces-table td { padding: 8px 10px; border-bottom: 1px solid var(--fs-border); }
.pieces-table input {
    width: 100%; padding: 8px 10px;
    border: 1px solid var(--fs-border); border-radius: 6px;
    background: var(--fs-surface); font-size: 13px; outline: none;
    box-sizing: border-box;
}
.pieces-table input:focus { border-color: var(--fs-accent); }
.btn-remove-piece {
    background: none; border: none; color: #DC2626; font-size: 16px;
    cursor: pointer; padding: 4px 8px; border-radius: 6px;
}
.btn-remove-piece:hover { background: #FEF2F2; }
.total-box {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 16px; background: var(--fs-accent-muted);
    border-radius: var(--fs-radius-sm); font-size: 16px; font-weight: 700;
}

@media (max-width: 768px) {
    .pieces-table { display: block; overflow-x: auto; }
    .pieces-table input { min-width: 80px; }
}
</style>

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;">
            Rapport — {{ $intervention->numero }}
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">Client : {{ $intervention->client->nom_complet }}</p>
    </div>
    <a href="{{ route('technicien.missions.carte', $intervention) }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</div>

<form method="POST" action="{{ route('technicien.missions.rapport.store', $intervention ) }}">
    @csrf

    <div class="rapport-card">
        <h2><i class="ti ti-notes"></i> Observations techniques</h2>
        <div class="form-group">
            <label class="form-label">Notes du technicien</label>
            <textarea name="notes_technicien" class="form-control" rows="4" placeholder="Décrivez le travail effectué, les observations...">{{ old('notes_technicien', $intervention->notes_technicien) }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Coût main d'œuvre (DH)</label>
            <input type="number" name="montant_main_oeuvre" class="form-control" step="0.01" min="0" value="{{ old('montant_main_oeuvre', $intervention->montant_main_oeuvre ?? 0) }}">
        </div>
    </div>

    <div class="rapport-card">
        <h2><i class="ti ti-tool"></i> Pièces détachées utilisées</h2>
        <div style="overflow-x:auto">
            <table class="pieces-table" id="piecesTable">
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th style="width:80px">Qté</th>
                        <th style="width:100px">Prix unitaire</th>
                        <th style="width:40px"></th>
                    </tr>
                </thead>
                <tbody id="piecesBody">
                    <tr class="piece-row">
                        <td><input type="text" name="pieces[0][designation]" placeholder="Ex: Joint silicone"></td>
                        <td><input type="number" name="pieces[0][quantite]" min="1" value="1" class="qty"></td>
                        <td><input type="number" name="pieces[0][prix_unitaire]" min="0" step="0.01" value="0" class="price"></td>
                        <td><button type="button" class="btn-remove-piece" onclick="removePiece(this)" title="Supprimer"><i class="ti ti-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-outline btn-sm" id="btnAddPiece" style="margin-bottom:14px">
            <i class="ti ti-plus"></i> Ajouter une pièce
        </button>
        <div class="total-box">
            <span>Total pièces</span>
            <span id="grandTotal">0.00 DH</span>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-block" style="width:100%;padding:16px;font-size:15px;justify-content:center;border-radius:var(--fs-radius)">
        <i class="ti ti-arrow-right"></i> Continuer vers la signature
    </button>
</form>

@endsection

@push('scripts')
<script>
let pieceIndex = 1;

function calcTotals() {
    let grand = 0;
    document.querySelectorAll('.piece-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty')?.value) || 0;
        const price = parseFloat(row.querySelector('.price')?.value) || 0;
        grand += qty * price;
    });
    document.getElementById('grandTotal').textContent = grand.toFixed(2) + ' DH';
}

function addPieceRow(index) {
    const tbody = document.getElementById('piecesBody');
    const tr = document.createElement('tr');
    tr.className = 'piece-row';
    tr.innerHTML = `
        <td><input type="text" name="pieces[${index}][designation]" placeholder="Désignation"></td>
        <td><input type="number" name="pieces[${index}][quantite]" min="1" value="1" class="qty"></td>
        <td><input type="number" name="pieces[${index}][prix_unitaire]" min="0" step="0.01" value="0" class="price"></td>
        <td><button type="button" class="btn-remove-piece" onclick="removePiece(this)" title="Supprimer"><i class="ti ti-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function removePiece(btn) {
    const row = btn.closest('.piece-row');
    const tbody = document.getElementById('piecesBody');
    if (tbody.querySelectorAll('.piece-row').length > 1) {
        row.remove();
        calcTotals();
    }
}

document.getElementById('btnAddPiece').addEventListener('click', function() {
    addPieceRow(pieceIndex++);
});

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
        calcTotals();
    }
});

calcTotals();
</script>
@endpush
