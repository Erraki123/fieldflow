{{-- resources/views/technicien/interventions/create.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Nouvelle intervention')

@section('content')

{{-- ══════ STYLES INLINE ══════ --}}
<style>
.form-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: var(--fs-shadow);
}
.form-section-title {
    font-size: 15px; font-weight: 700;
    margin: 0 0 16px;
    display: flex; align-items: center; gap: 8px;
    color: var(--fs-text-primary);
}
.form-section-title i { color: var(--fs-accent); font-size: 16px; }
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}
@media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
.form-grid .full-width { grid-column: 1 / -1; }
.form-group { margin-bottom: 16px; }
.form-group label {
    display: block;
    font-size: 11px; font-weight: 600;
    text-transform: uppercase; letter-spacing: .05em;
    color: var(--fs-text-muted);
    margin-bottom: 6px;
}
.form-group label .required { color: #DC2626; margin-left: 2px; }
.form-control {
    width: 100%; padding: 10px 14px;
    border: 1px solid var(--fs-border-2);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 14px; outline: none;
    transition: all .18s;
    box-sizing: border-box;
    font-family: inherit;
}
.form-control:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
textarea.form-control { min-height: 100px; resize: vertical; }
select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 40px; }
.form-error {
    font-size: 12px; color: #DC2626;
    display: flex; align-items: center; gap: 4px; margin-top: 4px;
}
.form-actions {
    display: flex; gap: 12px; justify-content: flex-end;
    padding-top: 20px; border-top: 1px solid var(--fs-border);
    margin-top: 24px;
}

/* ════ PIECES TABLE ════ */
.pieces-table {
    width: 100%; border-collapse: collapse;
    font-size: 13px; margin-bottom: 12px;
}
.pieces-table th {
    font-size: 10px; font-weight: 600; text-transform: uppercase;
    letter-spacing: .04em; color: var(--fs-text-muted);
    padding: 8px 10px; background: var(--fs-surface-2);
    border-bottom: 1px solid var(--fs-border); text-align: left;
}
.pieces-table td { padding: 6px 10px; border-bottom: 1px solid var(--fs-border); }
.pieces-table input {
    width: 100%; padding: 7px 8px;
    border: 1px solid var(--fs-border); border-radius: 6px;
    background: var(--fs-surface); font-size: 12px; outline: none;
    box-sizing: border-box;
}
.pieces-table input:focus { border-color: var(--fs-accent); }
.btn-remove-piece {
    background: none; border: none; color: #DC2626; font-size: 15px;
    cursor: pointer; padding: 4px 6px; border-radius: 4px;
}
.btn-remove-piece:hover { background: #FEF2F2; }

.recap-box {
    background: var(--fs-surface-2);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
</style>

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;">
            <i class="ti ti-plus-circle" style="color:var(--fs-accent);margin-right:8px"></i>Nouvelle intervention
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">Créer une intervention directement depuis le terrain</p>
    </div>
    <a href="{{ route('technicien.dashboard') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</div>

{{-- ══ FORMULAIRE ══ --}}
<form method="POST" action="{{ route('technicien.interventions.store') }}">
    @csrf

    {{-- Informations générales --}}
    <div class="form-card">
        <div class="form-section-title">
            <i class="ti ti-info-circle"></i> Informations générales
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Client <span class="required">*</span></label>
                <select name="client_id" class="form-control" required>
                    <option value="">Sélectionner un client</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->nom_complet }} — {{ $c->telephone }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Catégorie <span class="required">*</span></label>
                <select name="category_id" class="form-control" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Type d'intervention <span class="required">*</span></label>
                <input type="text" name="type_intervention" class="form-control" value="{{ old('type_intervention') }}" placeholder="Ex: Réparation, Installation..." required>
                @error('type_intervention')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Priorité <span class="required">*</span></label>
                <select name="priorite" class="form-control" required>
                    <option value="normal" {{ old('priorite') == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="urgent" {{ old('priorite') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="critique" {{ old('priorite') == 'critique' ? 'selected' : '' }}>Critique</option>
                </select>
            </div>
            <div class="form-group">
                <label>Date d'intervention <span class="required">*</span></label>
                <input type="date" name="date_intervention" class="form-control" value="{{ old('date_intervention', now()->format('Y-m-d')) }}" required>
                @error('date_intervention')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group full-width">
                <label>Adresse d'intervention</label>
                <input type="text" name="adresse_intervention" class="form-control" value="{{ old('adresse_intervention') }}" placeholder="Adresse où se déroule l'intervention">
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="form-card">
        <div class="form-section-title">
            <i class="ti ti-notes"></i> Détails du problème
        </div>
        <div class="form-group">
            <label>Description du problème <span class="required">*</span></label>
            <textarea name="description_probleme" class="form-control" rows="4" placeholder="Décrivez le problème rencontré..." required>{{ old('description_probleme') }}</textarea>
            @error('description_probleme')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Notes technicien</label>
            <textarea name="notes_technicien" class="form-control" rows="3" placeholder="Observations supplémentaires...">{{ old('notes_technicien') }}</textarea>
        </div>
    </div>

    {{-- Pièces détachées (optionnel) --}}
    <div class="form-card">
        <div class="form-section-title">
            <i class="ti ti-tool"></i> Pièces détachées utilisées <span style="font-size:12px;color:var(--fs-text-light);font-weight:400">(optionnel)</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="pieces-table" id="piecesTable">
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th style="width:70px">Qté</th>
                        <th style="width:90px">Prix unit.</th>
                        <th style="width:40px"></th>
                    </tr>
                </thead>
                <tbody id="piecesBody">
                    <tr class="piece-row">
                        <td><input type="text" name="pieces[0][designation]" placeholder="Ex: Joint silicone"></td>
                        <td><input type="number" name="pieces[0][quantite]" min="1" value="1" class="qty"></td>
                        <td><input type="number" name="pieces[0][prix_unitaire]" min="0" step="0.01" value="0" class="price"></td>
                        <td><button type="button" class="btn-remove-piece" onclick="removePiece(this)"><i class="ti ti-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-outline btn-sm" id="btnAddPiece">
            <i class="ti ti-plus"></i> Ajouter une pièce
        </button>
    </div>

    {{-- Récapitulatif & soumission --}}
    <div class="recap-box">
        <div>
            <strong style="font-size:14px">Prêt à continuer ?</strong>
            <p style="color:var(--fs-text-muted);font-size:12px;margin:4px 0 0">
                Après validation, vous serez redirigé vers la page de signature.
            </p>
        </div>
        <button type="submit" class="btn btn-success">
            <i class="ti ti-arrow-right"></i> Continuer vers la signature
        </button>
    </div>
</form>

{{-- ══ SCRIPTS ══ --}}
<script>
let pieceIndex = 1;

document.getElementById('btnAddPiece').addEventListener('click', function() {
    const tbody = document.getElementById('piecesBody');
    const tr = document.createElement('tr');
    tr.className = 'piece-row';
    tr.innerHTML = `
        <td><input type="text" name="pieces[${pieceIndex}][designation]" placeholder="Désignation"></td>
        <td><input type="number" name="pieces[${pieceIndex}][quantite]" min="1" value="1"></td>
        <td><input type="number" name="pieces[${pieceIndex}][prix_unitaire]" min="0" step="0.01" value="0"></td>
        <td><button type="button" class="btn-remove-piece" onclick="removePiece(this)"><i class="ti ti-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
    pieceIndex++;
});

function removePiece(btn) {
    const row = btn.closest('.piece-row');
    const tbody = document.getElementById('piecesBody');
    if (tbody.querySelectorAll('.piece-row').length > 1) {
        row.remove();
    }
}
</script>
@endsection
