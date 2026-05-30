@extends('layouts.admin')
@section('title', 'Modifier technicien')

@section('content')

<style>
/* ════ PAGE HEADER ════ */
.form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 24px;
}
.form-header h1 { margin: 0; }

/* ════ FORM CARD ════ */
.form-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    padding: 28px;
    max-width: 760px;
    box-shadow: var(--fs-shadow-sm);
}

/* ════ FORM GRID ════ */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
}
.form-grid .full-width { grid-column: 1 / -1; }

/* ════ FORM GROUP ════ */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.form-group label {
    font-size: 12px;
    font-weight: 600;
    color: var(--fs-text-muted);
    text-transform: uppercase;
    letter-spacing: .05em;
}
.form-group label .required {
    color: var(--fs-danger, #DC2626);
    margin-left: 2px;
}
.form-input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 14px;
    outline: none;
    transition: border-color .18s, box-shadow .18s, background .18s;
    box-sizing: border-box;
}
.form-input:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.form-input::placeholder { color: var(--fs-text-light); }
.form-error {
    font-size: 12px;
    color: var(--fs-danger, #DC2626);
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
}
.form-error i { font-size: 13px; }

/* ════ SELECT ════ */
.form-select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
    color: var(--fs-text-primary);
    font-size: 14px;
    outline: none;
    cursor: pointer;
    transition: border-color .18s, box-shadow .18s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 40px;
}
.form-select:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background-color: var(--fs-surface);
}

/* ════ CHECKBOX GROUP ════ */
.checkbox-group {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 10px;
    padding: 14px;
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface-2);
}
.checkbox-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: var(--fs-radius-sm);
    cursor: pointer;
    transition: background .15s;
    font-size: 13px;
    color: var(--fs-text-primary);
    font-weight: 500;
}
.checkbox-item:hover {
    background: var(--fs-surface);
}
.checkbox-item input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: var(--fs-accent);
    cursor: pointer;
    flex-shrink: 0;
}

/* ════ FORM ACTIONS ════ */
.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1px solid var(--fs-border);
}

/* ════ SECTION TITLE ════ */
.form-section-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--fs-text-primary);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.form-section-title i {
    color: var(--fs-accent);
    font-size: 16px;
}

/* ════ USER INFO BADGE ════ */
.user-info-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    background: var(--fs-accent-muted);
    border: 1px solid var(--fs-accent);
    border-radius: var(--fs-radius-sm);
    font-size: 13px;
    color: var(--fs-accent);
    font-weight: 500;
    margin-bottom: 4px;
}
</style>

{{-- ══ HEADER ══ --}}
<div class="form-header">
    <div>
        <h1>Modifier — {{ $technicien->nom_complet }}</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">
            <span class="user-info-badge">
                <i class="ti ti-mail"></i> {{ $technicien->email }}
            </span>
            <span class="user-info-badge" style="margin-left:8px">
                <i class="ti ti-id"></i> {{ $technicien->cin }}
            </span>
        </p>
    </div>
    <a href="{{ route('admin.techniciens.index') }}" class="btn btn-ghost btn-sm">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</div>

{{-- ══ FORM ══ --}}
<div class="form-card">
    <form method="POST" action="{{ route('admin.techniciens.update', $technicien) }}">
        @csrf
        @method('PUT')

        {{-- Informations personnelles --}}
        <div class="form-section-title">
            <i class="ti ti-user"></i> Informations personnelles
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Prénom <span class="required">*</span></label>
                <input type="text" name="prenom" class="form-input" value="{{ old('prenom', $technicien->prenom) }}" required>
                @error('prenom')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" class="form-input" value="{{ old('nom', $technicien->nom) }}" required>
                @error('nom')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Téléphone <span class="required">*</span></label>
                <input type="text" name="telephone" class="form-input" value="{{ old('telephone', $technicien->telephone) }}" required>
                @error('telephone')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" class="form-input" value="{{ old('ville', $technicien->ville) }}" placeholder="Ex: Casablanca">
            </div>
        </div>

        {{-- Statut et sécurité --}}
        <div class="form-section-title" style="margin-top:28px">
            <i class="ti ti-shield"></i> Statut et sécurité
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Statut</label>
                <select name="actif" class="form-select">
                    <option value="1" {{ old('actif', $technicien->actif) ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ !old('actif', $technicien->actif) ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nouveau mot de passe</label>
                <input type="password" name="password" class="form-input" placeholder="Laisser vide pour ne pas changer">
                @error('password')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Informations complémentaires --}}
        <div class="form-section-title" style="margin-top:28px">
            <i class="ti ti-calendar"></i> Informations complémentaires
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Date d'embauche</label>
                <input type="date" name="date_embauche" class="form-input" value="{{ old('date_embauche', $technicien->date_embauche) }}">
            </div>
        </div>

        {{-- Catégories --}}
        <div class="form-section-title" style="margin-top:28px">
            <i class="ti ti-category"></i> Catégories d'intervention <span class="required">*</span>
        </div>
        <div class="form-group full-width">
            <div class="checkbox-group">
                @foreach($categories as $cat)
                    <label class="checkbox-item">
                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ in_array($cat->id, old('categories', $selectedCats)) ? 'checked' : '' }}>
                        <span>{{ $cat->nom }}</span>
                    </label>
                @endforeach
            </div>
            @error('categories')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--fs-success);border-color:var(--fs-success);">
                <i class="ti ti-device-floppy"></i> Enregistrer les modifications
            </button>
            <a href="{{ route('admin.techniciens.index') }}" class="btn btn-ghost">
                <i class="ti ti-x"></i> Annuler
            </a>
        </div>
    </form>
</div>

@endsection
