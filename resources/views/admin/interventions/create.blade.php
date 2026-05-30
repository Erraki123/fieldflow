@extends('layouts.admin')
@section('title','Nouvelle Intervention')
@section('content')

<style>
/* ════ LAYOUT ════ */
.create-grid {
    display: grid;
    grid-template-columns: 1.3fr .7fr;
    gap: 20px;
    align-items: start;
}
@media (max-width: 1024px) { .create-grid { grid-template-columns: 1fr; } }

/* ════ FORM CARD ════ */
.form-card {
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
    box-shadow: var(--fs-shadow-sm);
    margin-bottom: 18px;
}
.form-card-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--fs-border);
    background: var(--fs-surface-2);
    display: flex;
    align-items: center;
    gap: 10px;
}
.form-card-header h2 { margin: 0; font-size: 15px; font-weight: 700; }
.form-card-header i  { font-size: 18px; color: var(--fs-accent); }
.form-card-body { padding: 22px; }

/* ════ FIELDS ════ */
.field-group { margin-bottom: 18px; }
.field-group:last-child { margin-bottom: 0; }
.field-row {
    display: grid;
    gap: 16px;
    margin-bottom: 18px;
}
.field-row.col2 { grid-template-columns: 1fr 1fr; }
.field-row.col3 { grid-template-columns: 1fr 1fr 1fr; }
@media (max-width: 600px) {
    .field-row.col2, .field-row.col3 { grid-template-columns: 1fr; }
}

.field-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--fs-text-muted);
    margin-bottom: 7px;
}
.field-label .req { color: var(--fs-danger, #DC2626); font-size: 14px; line-height: 1; }

.form-control {
    width: 100%;
    padding: 10px 13px;
    border: 1.5px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    background: var(--fs-surface);
    color: var(--fs-text-primary);
    font-size: 13px;
    font-family: inherit;
    outline: none;
    transition: border-color .18s, box-shadow .18s, background .18s;
    box-sizing: border-box;
    appearance: none;
    -webkit-appearance: none;
}
.form-control:focus {
    border-color: var(--fs-accent);
    box-shadow: 0 0 0 3px var(--fs-accent-muted);
    background: var(--fs-surface);
}
.form-control::placeholder { color: var(--fs-text-light); }
.form-control.is-invalid { border-color: var(--fs-danger, #DC2626); }
.form-control.is-invalid:focus { box-shadow: 0 0 0 3px rgba(220,38,38,.12); }
textarea.form-control { resize: vertical; min-height: 90px; }
select.form-control {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
    cursor: pointer;
}

.field-hint { font-size: 11px; color: var(--fs-text-light); margin-top: 4px; }
.field-error { font-size: 11px; color: var(--fs-danger, #DC2626); margin-top: 4px; display: flex; align-items: center; gap: 4px; }

/* ════ PRIORITY SELECTOR ════ */
.prio-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}
.prio-opt { display: none; }
.prio-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    padding: 12px 8px;
    border: 2px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    cursor: pointer;
    transition: all .18s;
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    color: var(--fs-text-muted);
    user-select: none;
}
.prio-label i { font-size: 20px; }
.prio-label:hover { border-color: var(--fs-accent); color: var(--fs-accent); background: var(--fs-accent-muted); }
.prio-opt:checked + .prio-label {
    border-color: currentColor;
    background: currentColor;
    color: #fff !important;
}
.prio-opt[value="normal"]:checked + .prio-label  { --prio-c:#6B7280; border-color:#6B7280; background:#6B7280; }
.prio-opt[value="urgent"]:checked + .prio-label  { --prio-c:#D97706; border-color:#D97706; background:#D97706; }
.prio-opt[value="critique"]:checked + .prio-label{ --prio-c:#DC2626; border-color:#DC2626; background:#DC2626; }

/* ════ MAP ════ */
#adminMap {
    height: 280px;
    width: 100%;
    border: 1.5px solid var(--fs-border);
    border-radius: var(--fs-radius-sm);
    overflow: hidden;
    transition: border-color .18s;
}
#adminMap:hover { border-color: var(--fs-accent); }
.map-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    color: var(--fs-text-light);
    margin-top: 6px;
}

/* ════ SUMMARY CARD ════ */
.summary-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 180px;
    text-align: center;
    color: var(--fs-text-light);
    gap: 10px;
}
.summary-placeholder i { font-size: 36px; opacity: .4; }
.summary-placeholder p { font-size: 13px; margin: 0; }

.client-summary { display: none; }
.cs-avatar {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: var(--fs-accent-muted);
    color: var(--fs-accent);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; font-weight: 700;
    margin: 0 auto 14px;
    flex-shrink: 0;
}
.cs-name { font-size: 15px; font-weight: 700; text-align: center; margin-bottom: 14px; color: var(--fs-text-primary); }
.cs-row {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid var(--fs-border);
    font-size: 13px;
}
.cs-row:last-child { border-bottom: none; padding-bottom: 0; }
.cs-row i { font-size: 15px; color: var(--fs-accent); flex-shrink: 0; margin-top: 1px; }
.cs-row-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--fs-text-muted); display: block; margin-bottom: 2px; }
.cs-row-val { color: var(--fs-text-primary); line-height: 1.4; }

/* ════ STICKY SIDEBAR ════ */
.sidebar-sticky { position: sticky; top: 20px; }

/* ════ STEP INDICATOR ════ */
.step-bar {
    display: flex;
    gap: 0;
    margin-bottom: 24px;
    background: var(--fs-surface);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    overflow: hidden;
}
.step-item {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    font-size: 12px;
    font-weight: 600;
    color: var(--fs-text-muted);
    border-right: 1px solid var(--fs-border);
    position: relative;
    transition: all .18s;
}
.step-item:last-child { border-right: none; }
.step-item.active { color: var(--fs-accent); background: var(--fs-accent-muted); }
.step-item.done   { color: var(--fs-success); }
.step-num {
    width: 22px; height: 22px;
    border-radius: 50%;
    background: var(--fs-surface-2);
    color: var(--fs-text-muted);
    display: flex; align-items: center; justify-content: center;
    font-size: 10px; font-weight: 700; flex-shrink: 0;
    border: 1.5px solid var(--fs-border);
}
.step-item.active .step-num { background: var(--fs-accent); color: #fff; border-color: var(--fs-accent); }
.step-item.done   .step-num { background: var(--fs-success); color: #fff; border-color: var(--fs-success); }
@media (max-width: 640px) { .step-bar { display: none; } }

/* ════ SUBMIT BTN ════ */
.submit-btn {
    width: 100%;
    padding: 13px;
    font-size: 14px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.submit-btn .btn-spinner {
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin .7s linear infinite;
    display: none;
}
.submit-btn.loading .btn-spinner { display: block; }
.submit-btn.loading .btn-text { opacity: .7; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ════ VALIDATION ERRORS ════ */
.alert-errors {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    border-radius: var(--fs-radius-sm);
    padding: 14px 16px;
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
}
[data-theme="dark"] .alert-errors { background: rgba(220,38,38,.1); border-color: rgba(220,38,38,.3); }
.alert-errors i { font-size: 16px; color: #DC2626; flex-shrink: 0; margin-top: 1px; }
.alert-errors ul { margin: 0; padding: 0 0 0 14px; font-size: 12px; color: #DC2626; }
</style>

{{-- ══ PAGE HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px">
            <a href="{{ route('admin.interventions.index') }}" style="color:var(--fs-text-muted);font-size:13px;text-decoration:none;display:flex;align-items:center;gap:4px">
                <i class="ti ti-arrow-left" style="font-size:14px"></i> Interventions
            </a>
            <span style="color:var(--fs-border-2)">/</span>
            <span style="color:var(--fs-text-muted);font-size:13px">Nouvelle</span>
        </div>
        <h1 style="margin:0">Nouvelle intervention</h1>
        <p style="color:var(--fs-text-muted);margin:4px 0 0;font-size:13px">Créer et assigner une mission à un technicien</p>
    </div>
    <a href="{{ route('admin.interventions.index') }}" class="btn btn-ghost btn-sm">
        <i class="ti ti-x"></i> Annuler
    </a>
</div>

{{-- ══ STEP BAR ══ --}}
<div class="step-bar">
    <div class="step-item active" id="step1">
        <div class="step-num">1</div> Mission
    </div>
    <div class="step-item" id="step2">
        <div class="step-num">2</div> Localisation
    </div>
    <div class="step-item" id="step3">
        <div class="step-num">3</div> Envoi
    </div>
</div>

{{-- ══ ERRORS ══ --}}
@if($errors->any())
<div class="alert-errors">
    <i class="ti ti-alert-circle"></i>
    <ul>
        @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.interventions.store') }}" id="createForm">
    @csrf
    <div class="create-grid">

        {{-- ══ LEFT COLUMN ══ --}}
        <div>

            {{-- Assignment --}}
            <div class="form-card">
                <div class="form-card-header">
                    <i class="ti ti-users"></i>
                    <h2>Assignation</h2>
                </div>
                <div class="form-card-body">
                    <div class="field-row col2">
                        <div>
                            <div class="field-label"><i class="ti ti-tool" style="font-size:13px"></i> Technicien <span class="req">*</span></div>
                            <select name="technicien_id" required class="form-control {{ $errors->has('technicien_id') ? 'is-invalid' : '' }}">
                                <option value="">Choisir un technicien</option>
                                @foreach($techniciens as $t)
                                    <option value="{{ $t->id }}" {{ old('technicien_id') == $t->id ? 'selected' : '' }}>
                                        {{ $t->name }}@if($t->technicien) — {{ $t->technicien->telephone }}@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('technicien_id')<div class="field-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <div class="field-label"><i class="ti ti-user" style="font-size:13px"></i> Client <span class="req">*</span></div>
                            <select id="clientSelect" name="client_id" required class="form-control {{ $errors->has('client_id') ? 'is-invalid' : '' }}">
                                <option value="">Choisir un client</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}"
                                        data-lat="{{ $c->lat ?? '' }}"
                                        data-lng="{{ $c->lng ?? '' }}"
                                        data-ville="{{ $c->ville }}"
                                        data-adresse="{{ $c->adresse }}"
                                        data-tel="{{ $c->telephone }}"
                                        data-nom="{{ $c->nom_complet }}"
                                        {{ old('client_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->nom_complet }} — {{ $c->telephone }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')<div class="field-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="field-group">
                        <div class="field-label"><i class="ti ti-category" style="font-size:13px"></i> Catégorie <span class="req">*</span></div>
                        <select name="category_id" required class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                            <option value="">Choisir une catégorie</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="field-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Mission Details --}}
            <div class="form-card">
                <div class="form-card-header">
                    <i class="ti ti-clipboard-list"></i>
                    <h2>Détails de la mission</h2>
                </div>
                <div class="form-card-body">
                    <div class="field-row col2">
                        <div>
                            <div class="field-label"><i class="ti ti-calendar" style="font-size:13px"></i> Date <span class="req">*</span></div>
                            <input type="date" name="date_intervention" value="{{ old('date_intervention') }}" required class="form-control {{ $errors->has('date_intervention') ? 'is-invalid' : '' }}" />
                            @error('date_intervention')<div class="field-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <div class="field-label"><i class="ti ti-clock" style="font-size:13px"></i> Heure souhaitée</div>
                            <input type="time" name="heure_souhaitee" value="{{ old('heure_souhaitee') }}" class="form-control" />
                        </div>
                    </div>

                    <div class="field-group">
                        <div class="field-label"><i class="ti ti-tag" style="font-size:13px"></i> Type d'intervention <span class="req">*</span></div>
                        <input type="text" name="type_intervention" value="{{ old('type_intervention') }}" required
                               placeholder="Ex: Installation, Réparation, Maintenance…"
                               class="form-control {{ $errors->has('type_intervention') ? 'is-invalid' : '' }}" />
                        @error('type_intervention')<div class="field-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
                    </div>

                    <div class="field-group">
                        <div class="field-label"><i class="ti ti-file-description" style="font-size:13px"></i> Description du problème <span class="req">*</span></div>
                        <textarea name="description_probleme" rows="4" required
                                  placeholder="Décrivez le problème en détail…"
                                  class="form-control {{ $errors->has('description_probleme') ? 'is-invalid' : '' }}">{{ old('description_probleme') }}</textarea>
                        @error('description_probleme')<div class="field-error"><i class="ti ti-alert-circle"></i>{{ $message }}</div>@enderror
                    </div>

                    <div class="field-group">
                        <div class="field-label"><i class="ti ti-note" style="font-size:13px"></i> Instructions pour le technicien</div>
                        <textarea name="instructions_admin" rows="3"
                                  placeholder="Notes internes, consignes spéciales…"
                                  class="form-control">{{ old('instructions_admin') }}</textarea>
                    </div>

                    <div class="field-group">
                        <div class="field-label"><i class="ti ti-alert-triangle" style="font-size:13px"></i> Priorité <span class="req">*</span></div>
                        <div class="prio-grid">
                            @foreach(['normal' => ['ti-circle','Normal'], 'urgent' => ['ti-flame','Urgent'], 'critique' => ['ti-alert-octagon','Critique']] as $val => $info)
                            <div>
                                <input type="radio" name="priorite" id="prio_{{ $val }}" value="{{ $val }}" class="prio-opt"
                                       {{ (old('priorite', 'normal') === $val) ? 'checked' : '' }}>
                                <label for="prio_{{ $val }}" class="prio-label">
                                    <i class="ti {{ $info[0] }}"></i>
                                    {{ $info[1] }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Location --}}
            <div class="form-card">
                <div class="form-card-header">
                    <i class="ti ti-map-pin"></i>
                    <h2>Localisation</h2>
                </div>
                <div class="form-card-body">
                    <div class="field-group">
                        <div class="field-label"><i class="ti ti-home" style="font-size:13px"></i> Adresse d'intervention</div>
                        <input id="adresseInput" type="text" name="adresse_intervention"
                               value="{{ old('adresse_intervention') }}"
                               placeholder="Cliquez sur la carte ou saisissez une adresse…"
                               class="form-control" />
                        <div class="field-hint"><i class="ti ti-info-circle" style="font-size:12px"></i> Sélectionner un client remplit automatiquement l'adresse</div>
                    </div>

                    <input id="hidLat" type="hidden" name="client_lat" value="{{ old('client_lat') }}">
                    <input id="hidLng" type="hidden" name="client_lng" value="{{ old('client_lng') }}">

                    <div id="adminMap"></div>
                    <div class="map-hint">
                        <i class="ti ti-hand-click" style="font-size:13px"></i>
                        Cliquez sur la carte pour positionner précisément le lieu d'intervention
                    </div>
                </div>
            </div>

        </div>

        {{-- ══ RIGHT SIDEBAR ══ --}}
        <div class="sidebar-sticky">

            {{-- Client summary --}}
            <div class="form-card" style="margin-bottom:16px">
                <div class="form-card-header">
                    <i class="ti ti-id-badge"></i>
                    <h2>Fiche client</h2>
                </div>
                <div class="form-card-body">
                    <div id="summaryPlaceholder" class="summary-placeholder">
                        <i class="ti ti-user-search"></i>
                        <p>Sélectionnez un client pour afficher sa fiche</p>
                    </div>
                    <div id="clientSummary" class="client-summary">
                        <div class="cs-avatar" id="csAvatar">?</div>
                        <div class="cs-name" id="csName">—</div>
                        <div class="cs-row">
                            <i class="ti ti-phone"></i>
                            <div>
                                <span class="cs-row-label">Téléphone</span>
                                <span class="cs-row-val" id="csTel">—</span>
                            </div>
                        </div>
                        <div class="cs-row">
                            <i class="ti ti-map-pin"></i>
                            <div>
                                <span class="cs-row-label">Adresse</span>
                                <span class="cs-row-val" id="csAddr">—</span>
                            </div>
                        </div>
                        <div class="cs-row">
                            <i class="ti ti-building"></i>
                            <div>
                                <span class="cs-row-label">Ville</span>
                                <span class="cs-row-val" id="csVille">—</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recap --}}
            <div class="form-card" style="margin-bottom:16px">
                <div class="form-card-header">
                    <i class="ti ti-list-check"></i>
                    <h2>Récapitulatif</h2>
                </div>
                <div class="form-card-body" id="recapBody">
                    <div style="font-size:12px;color:var(--fs-text-light);text-align:center;padding:12px 0">Complétez le formulaire pour voir le récapitulatif</div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="form-card">
                <div class="form-card-body">
                    <button class="btn submit-btn" type="submit" id="submitBtn">
                        <div class="btn-spinner"></div>
                        <i class="ti ti-send btn-icon-send"></i>
                        <span class="btn-text">Envoyer au technicien</span>
                    </button>
                    <a href="{{ route('admin.interventions.index') }}" class="btn btn-ghost" style="width:100%;margin-top:10px;text-align:center;">
                        Annuler
                    </a>
                </div>
            </div>

        </div>
    </div>
</form>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
/* ── Map ── */
const map = L.map('adminMap').setView([33.5731, -7.5898], 11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 19 }).addTo(map);

let marker = null;

function setMarker(lat, lng, label) {
    if (marker) map.removeLayer(marker);
    const icon = L.divIcon({
        html: `<div style="background:var(--fs-accent,#2057E3);color:#fff;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600;box-shadow:0 2px 8px rgba(0,0,0,.25);white-space:nowrap;max-width:180px;overflow:hidden;text-overflow:ellipsis">${label}</div>`,
        className: '',
        iconAnchor: [60, 13]
    });
    marker = L.marker([lat, lng], { icon }).addTo(map);
    document.getElementById('hidLat').value = lat;
    document.getElementById('hidLng').value = lng;
    map.setView([lat, lng], 14);
}

map.on('click', function (e) {
    const { lat, lng } = e.latlng;
    setMarker(lat, lng, 'Lieu d\'intervention');
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
        .then(r => r.json())
        .then(d => {
            if (d.display_name) document.getElementById('adresseInput').value = d.display_name;
        }).catch(() => {});
});

/* ── Client select ── */
document.getElementById('clientSelect').addEventListener('change', function () {
    const opt  = this.options[this.selectedIndex];
    const lat  = opt.dataset.lat;
    const lng  = opt.dataset.lng;
    const city = opt.dataset.ville  || '';
    const addr = opt.dataset.adresse || city;
    const tel  = opt.dataset.tel  || '';
    const nom  = opt.dataset.nom  || opt.text.split('—')[0].trim();

    // Summary card
    if (opt.value) {
        document.getElementById('summaryPlaceholder').style.display = 'none';
        const cs = document.getElementById('clientSummary');
        cs.style.display = 'block';
        document.getElementById('csAvatar').textContent = nom.charAt(0).toUpperCase();
        document.getElementById('csName').textContent   = nom;
        document.getElementById('csTel').textContent    = tel || '—';
        document.getElementById('csAddr').textContent   = addr || '—';
        document.getElementById('csVille').textContent  = city || '—';
    } else {
        document.getElementById('summaryPlaceholder').style.display = '';
        document.getElementById('clientSummary').style.display = 'none';
    }

    // Adresse auto-fill
    const addrInput = document.getElementById('adresseInput');
    if (!addrInput.value && addr) addrInput.value = addr;

    // Map
    if (lat && lng) {
        setMarker(parseFloat(lat), parseFloat(lng), nom);
    } else if (city) {
        fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(city + ' Maroc')}&format=json&limit=1`)
            .then(r => r.json())
            .then(d => { if (d.length) setMarker(parseFloat(d[0].lat), parseFloat(d[0].lon), nom); })
            .catch(() => {});
    }

    updateRecap();
});

/* ── Live recap ── */
function updateRecap() {
    const clientSel = document.querySelector('[name="client_id"]');
    const techSel   = document.querySelector('[name="technicien_id"]');
    const dateInput = document.querySelector('[name="date_intervention"]');
    const typeInput = document.querySelector('[name="type_intervention"]');
    const prio      = document.querySelector('[name="priorite"]:checked');

    const client = clientSel?.options[clientSel.selectedIndex]?.text?.split('—')[0]?.trim() || '—';
    const tech   = techSel?.options[techSel.selectedIndex]?.text?.split('—')[0]?.trim() || '—';
    const date   = dateInput?.value ? new Date(dateInput.value).toLocaleDateString('fr-FR') : '—';
    const type   = typeInput?.value || '—';
    const prioVal= prio?.value || '—';
    const prioColor = {normal:'#6B7280',urgent:'#D97706',critique:'#DC2626'}[prioVal] || 'var(--fs-text-muted)';

    document.getElementById('recapBody').innerHTML = `
        <div style="display:flex;flex-direction:column;gap:10px;font-size:12px">
            ${[
                ['ti-user','Client', client],
                ['ti-tool','Technicien', tech],
                ['ti-calendar','Date', date],
                ['ti-tag','Type', type],
            ].map(([icon, label, val]) => `
                <div style="display:flex;align-items:center;gap:8px;padding:8px 0;border-bottom:1px solid var(--fs-border)">
                    <i class="ti ${icon}" style="font-size:14px;color:var(--fs-accent);flex-shrink:0"></i>
                    <span style="color:var(--fs-text-muted);flex:0 0 80px">${label}</span>
                    <span style="font-weight:600;color:var(--fs-text-primary);flex:1;text-align:right;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${val}</span>
                </div>
            `).join('')}
            <div style="display:flex;align-items:center;gap:8px;padding:8px 0">
                <i class="ti ti-alert-triangle" style="font-size:14px;color:${prioColor};flex-shrink:0"></i>
                <span style="color:var(--fs-text-muted);flex:0 0 80px">Priorité</span>
                <span style="font-weight:700;color:${prioColor};flex:1;text-align:right">${prioVal}</span>
            </div>
        </div>
    `;
}

// Update recap on all relevant inputs
['technicien_id','category_id','date_intervention','type_intervention','priorite'].forEach(name => {
    document.querySelectorAll(`[name="${name}"]`).forEach(el => {
        el.addEventListener('change', updateRecap);
        el.addEventListener('input', updateRecap);
    });
});

/* ── Step bar progress ── */
function updateSteps() {
    const filled = [
        document.querySelector('[name="technicien_id"]')?.value &&
        document.querySelector('[name="client_id"]')?.value &&
        document.querySelector('[name="category_id"]')?.value,
        document.querySelector('[name="adresse_intervention"]')?.value ||
        document.getElementById('hidLat')?.value,
    ];
    document.getElementById('step1').classList.toggle('done',  !!filled[0]);
    document.getElementById('step2').classList.toggle('done',  !!filled[0] && !!filled[1]);
    document.getElementById('step3').classList.toggle('active', !!filled[0]);
}
document.getElementById('createForm').addEventListener('input', updateSteps);
document.getElementById('createForm').addEventListener('change', updateSteps);

/* ── Submit loading state ── */
document.getElementById('createForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');
    btn.classList.add('loading');
    btn.querySelector('.btn-icon-send').style.display = 'none';
    btn.disabled = true;
});

/* ── Restore old values on page load ── */
const oldClient = document.querySelector('[name="client_id"]')?.value;
if (oldClient) document.getElementById('clientSelect').dispatchEvent(new Event('change'));
updateRecap();
updateSteps();

})();
</script>
@endpush
@endsection
