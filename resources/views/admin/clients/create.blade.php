@extends('layouts.admin')
@section('title', 'Nouveau client')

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
textarea.form-input {
    resize: vertical;
    min-height: 100px;
}
.form-error {
    font-size: 12px;
    color: var(--fs-danger, #DC2626);
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
}
.form-error i { font-size: 13px; }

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
</style>

{{-- ══ HEADER ══ --}}
<div class="form-header">
    <div>
        <h1>Nouveau client</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Ajouter un nouveau client dans la base de données</p>
    </div>
    <a href="{{ route('admin.clients.index') }}" class="btn btn-ghost btn-sm">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</div>

{{-- ══ FORM ══ --}}
<div class="form-card">
    <form method="POST" action="{{ route('admin.clients.store') }}">
        @csrf

        {{-- Informations personnelles --}}
        <div class="form-section-title">
            <i class="ti ti-user"></i> Informations personnelles
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Prénom <span class="required">*</span></label>
                <input type="text" name="prenom" class="form-input" value="{{ old('prenom') }}" placeholder="Ex: Mohammed" required>
                @error('prenom')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Nom <span class="required">*</span></label>
                <input type="text" name="nom" class="form-input" value="{{ old('nom') }}" placeholder="Ex: El Amrani" required>
                @error('nom')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>CIN <span class="required">*</span></label>
                <input type="text" name="cin" class="form-input" value="{{ old('cin') }}" placeholder="Ex: AB123456" required>
                @error('cin')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Téléphone <span class="required">*</span></label>
                <input type="text" name="telephone" class="form-input" value="{{ old('telephone') }}" placeholder="Ex: 06 12 34 56 78" required>
                @error('telephone')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Contact --}}
        <div class="form-section-title" style="margin-top:28px">
            <i class="ti ti-mail"></i> Contact
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="Ex: mohammed@example.com">
                @error('email')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Adresse --}}
        <div class="form-section-title" style="margin-top:28px">
            <i class="ti ti-map-pin"></i> Adresse
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="adresse" class="form-input" value="{{ old('adresse') }}" placeholder="Ex: 123 Rue Hassan II">
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" class="form-input" value="{{ old('ville') }}" placeholder="Ex: Casablanca">
            </div>
            <div class="form-group">
                <label>Pays</label>
                <input type="text" name="pays" class="form-input" value="{{ old('pays', 'Maroc') }}" placeholder="Ex: Maroc">
            </div>
        </div>

        {{-- Notes --}}
        <div class="form-section-title" style="margin-top:28px">
            <i class="ti ti-notes"></i> Notes
        </div>
        <div class="form-group full-width">
            <textarea name="notes" class="form-input" placeholder="Notes ou remarques concernant ce client...">{{ old('notes') }}</textarea>
            @error('notes')<div class="form-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
        </div>

        {{-- Actions --}}
        <div class="form-actions">
            <button type="submit" class="btn" style="background:var(--fs-success);border-color:var(--fs-success);">
                <i class="ti ti-device-floppy"></i> Enregistrer
            </button>
            <a href="{{ route('admin.clients.index') }}" class="btn btn-ghost">
                <i class="ti ti-x"></i> Annuler
            </a>
        </div>
    </form>
</div>

@endsection
