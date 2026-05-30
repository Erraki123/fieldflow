@extends('layouts.admin')
@section('title', 'Modifier pièce')

@section('content')

<style>
.form-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 24px; }
.form-header h1 { margin: 0; }
.form-card { background: var(--fs-surface); border: 1px solid var(--fs-border); border-radius: var(--fs-radius); padding: 28px; max-width: 760px; box-shadow: var(--fs-shadow-sm); }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
@media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
.form-grid .full-width { grid-column: 1 / -1; }
.form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px; }
.form-group label { font-size: 11px; font-weight: 600; color: var(--fs-text-muted); text-transform: uppercase; letter-spacing: .05em; }
.form-group label .required { color: #DC2626; margin-left: 2px; }
.form-input { width: 100%; padding: 10px 14px; border: 1px solid var(--fs-border); border-radius: var(--fs-radius-sm); background: var(--fs-surface-2); color: var(--fs-text-primary); font-size: 14px; outline: none; transition: border-color .18s, box-shadow .18s; box-sizing: border-box; }
.form-input:focus { border-color: var(--fs-accent); box-shadow: 0 0 0 3px var(--fs-accent-muted); background: var(--fs-surface); }
textarea.form-input { resize: vertical; min-height: 100px; }
.form-error { font-size: 12px; color: #DC2626; display: flex; align-items: center; gap: 4px; margin-top: 2px; }
.form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 24px; border-top: 1px solid var(--fs-border); }
.form-section-title { font-size: 14px; font-weight: 700; color: var(--fs-text-primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.form-section-title i { color: var(--fs-accent); font-size: 16px; }
.info-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: var(--fs-accent-muted); border: 1px solid var(--fs-accent); border-radius: var(--fs-radius-sm); font-size: 12px; color: var(--fs-accent); font-weight: 500; margin-right: 8px; }
</style>

<div class="form-header">
    <div>
        <h1>Modifier — {{ $stock->designation }}</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">
            <span class="info-badge"><i class="ti ti-barcode"></i> {{ $stock->reference }}</span>
            <span class="info-badge"><i class="ti ti-package"></i> Stock : {{ $stock->quantite_stock }}</span>
        </p>
    </div>
    <a href="{{ route('admin.stock.index') }}" class="btn btn-ghost btn-sm">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.stock.update', $stock) }}">
        @csrf
        @method('PUT')

        <div class="form-section-title"><i class="ti ti-info-circle"></i> Informations générales</div>
        <div class="form-grid">
            <div class="form-group">
                <label>Référence</label>
                <input type="text" class="form-input" value="{{ $stock->reference }}" readonly style="background:var(--fs-surface-2);color:var(--fs-text-muted);cursor:not-allowed">
                <span style="font-size:11px;color:var(--fs-text-light);margin-top:2px"><i class="ti ti-info-circle"></i> Non modifiable</span>
            </div>
            <div class="form-group">
                <label>Désignation <span class="required">*</span></label>
                <input type="text" name="designation" class="form-input" value="{{ old('designation', $stock->designation) }}" required>
                @error('designation')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Catégorie</label>
                <input type="text" name="categorie" class="form-input" value="{{ old('categorie', $stock->categorie) }}">
            </div>
            <div class="form-group">
                <label>Fournisseur</label>
                <input type="text" name="fournisseur" class="form-input" value="{{ old('fournisseur', $stock->fournisseur) }}">
            </div>
        </div>

        <div class="form-section-title" style="margin-top:28px"><i class="ti ti-package"></i> Gestion du stock</div>
        <div class="form-grid">
            <div class="form-group">
                <label>Quantité en stock <span class="required">*</span></label>
                <input type="number" name="quantite_stock" class="form-input" value="{{ old('quantite_stock', $stock->quantite_stock) }}" min="0" required>
                @error('quantite_stock')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Seuil d'alerte <span class="required">*</span></label>
                <input type="number" name="seuil_alerte" class="form-input" value="{{ old('seuil_alerte', $stock->seuil_alerte) }}" min="0" required>
                @error('seuil_alerte')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Prix unitaire (DH) <span class="required">*</span></label>
                <input type="number" name="prix_unitaire" class="form-input" value="{{ old('prix_unitaire', $stock->prix_unitaire) }}" step="0.01" min="0" required>
                @error('prix_unitaire')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-section-title" style="margin-top:28px"><i class="ti ti-notes"></i> Notes</div>
        <div class="form-group full-width">
            <textarea name="description" class="form-input" placeholder="Notes ou description de la pièce...">{{ old('description', $stock->description) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--fs-success);border-color:var(--fs-success);">
                <i class="ti ti-device-floppy"></i> Enregistrer les modifications
            </button>
            <a href="{{ route('admin.stock.index') }}" class="btn btn-ghost"><i class="ti ti-x"></i> Annuler</a>
        </div>
    </form>
</div>
@endsection
