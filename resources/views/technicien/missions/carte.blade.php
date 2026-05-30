{{-- resources/views/technicien/missions/carte.blade.php --}}
@extends('layouts.technicien')

@section('title', 'Carte — ' . $intervention->numero)

@section('content')

{{-- ══════ TOUT LE CSS DIRECTEMENT DANS LA PAGE ══════ --}}
<style>
    #map { height: 50vh; min-height: 320px; width: 100%; border-radius: var(--fs-radius-sm, 10px); }
    .client-info-card {
        background: var(--fs-surface, #fff);
        border: 1px solid var(--fs-border, #e2e8f0);
        border-radius: var(--fs-radius, 14px);
        padding: 18px 20px;
        margin-bottom: 14px;
        box-shadow: var(--fs-shadow, 0 2px 12px rgba(0,0,0,.06));
    }
    .client-info-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
    }
    .client-name { font-size: 17px; font-weight: 700; color: var(--fs-text-primary, #111827); }
    .client-detail { font-size: 13px; color: var(--fs-text-muted, #6b7280); display: flex; align-items: center; gap: 6px; margin-top: 4px; }
    .client-detail i { font-size: 14px; opacity: .6; width: 18px; text-align: center; }
    .client-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .mission-detail-card {
        background: var(--fs-surface, #fff);
        border: 1px solid var(--fs-border, #e2e8f0);
        border-radius: var(--fs-radius, 14px);
        padding: 18px 20px;
        margin-bottom: 14px;
        box-shadow: var(--fs-shadow, 0 2px 12px rgba(0,0,0,.06));
    }
    .mission-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 14px;
    }
    .mission-detail-item label {
        font-size: 10px; font-weight: 600; text-transform: uppercase;
        letter-spacing: .04em; color: var(--fs-text-muted, #6b7280);
        margin-bottom: 3px; display: block;
    }
    .mission-detail-item span { font-size: 14px; font-weight: 500; color: var(--fs-text-primary, #111827); }
    .description-box {
        margin-top: 12px; padding: 12px;
        background: var(--fs-surface-2, #f8fafc); border-radius: var(--fs-radius-sm, 10px);
        font-size: 13px; color: var(--fs-text-muted, #6b7280); line-height: 1.6;
    }
    .instruction-box {
        margin-top: 10px; padding: 12px;
        border-left: 4px solid var(--fs-accent, #2057E3);
        background: var(--fs-accent-muted, rgba(32,87,227,.10));
        border-radius: var(--fs-radius-sm, 10px);
        font-size: 13px; color: var(--fs-text-primary, #111827);
    }
    .instruction-box strong { color: var(--fs-accent, #2057E3); }
    .map-card {
        background: var(--fs-surface, #fff);
        border: 1px solid var(--fs-border, #e2e8f0);
        border-radius: var(--fs-radius, 14px);
        overflow: hidden;
        margin-bottom: 14px;
        box-shadow: var(--fs-shadow, 0 2px 12px rgba(0,0,0,.06));
    }
    .map-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--fs-border, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 600;
    }
    .gps-status {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; padding: 3px 8px; border-radius: 50px;
    }
    .gps-status.active   { background: #ECFDF5; color: #059669; }
    .gps-status.inactive { background: #FEF2F2; color: #DC2626; }
    .gps-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

    .btn-block { width: 100%; justify-content: center; padding: 14px; font-size: 15px; border-radius: var(--fs-radius, 14px); }
    .btn-start { background: var(--fs-success, #059669); color: #fff; }
    .btn-start:hover { background: #047857; }
    .btn-report { background: #F59E0B; color: #fff; }
    .btn-report:hover { background: #D97706; }
    .success-msg {
        display: none; margin-top: 10px; padding: 14px;
        background: #ECFDF5; border-radius: var(--fs-radius-sm, 10px);
        color: #065F46; text-align: center; font-weight: 600;
        border: 1px solid #A7F3D0;
    }
    .in-progress-badge {
        padding: 12px; background: #FFFBEB; border-radius: var(--fs-radius-sm, 10px);
        color: #92400E; text-align: center; margin-bottom: 12px;
        font-weight: 600; border: 1px solid #FCD34D;
    }

    @media (max-width: 480px) {
        .client-actions { flex-direction: column; width: 100%; }
        .client-actions .btn { width: 100%; justify-content: center; }
    }
</style>

{{-- ══ HEADER ══ --}}
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 style="font-family:var(--fs-font-display);font-size:20px;font-weight:700;margin:0;">
            Intervention {{ $intervention->numero }}
        </h1>
        <p style="color:var(--fs-text-muted);font-size:13px;margin:4px 0 0;">Carte d'accès et détails</p>
    </div>
    <a href="{{ route('technicien.missions.index') }}" class="btn btn-outline btn-sm">
        <i class="ti ti-arrow-left"></i> Retour aux missions
    </a>
</div>

{{-- ══ CLIENT INFO ══ --}}
<div class="client-info-card">
    <div class="client-info-top">
        <div>
            <div class="client-name">{{ $intervention->client->nom_complet }}</div>
            <div class="client-detail">
                <i class="ti ti-phone"></i> {{ $intervention->client->telephone }}
            </div>
            <div class="client-detail">
                <i class="ti ti-map-pin"></i> {{ $intervention->adresse_intervention ?? $intervention->client->adresse ?? $intervention->client->ville ?? 'Adresse non spécifiée' }}
            </div>
        </div>
        <div class="client-actions">
            <a href="tel:{{ $intervention->client->telephone }}" class="btn btn-success btn-sm">
                <i class="ti ti-phone"></i> Appeler
            </a>
            <button id="btnItineraire" class="btn btn-primary btn-sm">
                <i class="ti ti-directions"></i> Itinéraire GPS
            </button>
        </div>
    </div>
</div>

{{-- ══ MISSION DETAILS ══ --}}
<div class="mission-detail-card">
    <div class="mission-detail-grid">
        <div class="mission-detail-item">
            <label>Type</label>
            <span>{{ $intervention->category->nom ?? $intervention->type_intervention ?? 'N/A' }}</span>
        </div>
        <div class="mission-detail-item">
            <label>Priorité</label>
            <span>{{ ucfirst($intervention->priorite) }}</span>
        </div>
        <div class="mission-detail-item">
            <label>Date</label>
            <span>{{ \Carbon\Carbon::parse($intervention->date_intervention)->format('d/m/Y') }}</span>
        </div>
        <div class="mission-detail-item">
            <label>Heure</label>
            <span>{{ $intervention->heure_souhaitee ? substr($intervention->heure_souhaitee, 0, 5) : '—' }}</span>
        </div>
        <div class="mission-detail-item">
            <label>Statut</label>
            <span>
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
    </div>
    @if($intervention->description_probleme)
    <div class="description-box">
        <strong style="display:block;margin-bottom:6px;color:var(--fs-text-primary)">Description du problème</strong>
        {{ $intervention->description_probleme }}
    </div>
    @endif
    @if($intervention->instructions_admin)
    <div class="instruction-box">
        <strong>Instructions de l'administrateur :</strong><br>
        {{ $intervention->instructions_admin }}
    </div>
    @endif
</div>

{{-- ══ MAP ══ --}}
<div class="map-card">
    <div class="map-header">
        <span><i class="ti ti-map-2" style="margin-right:6px;color:var(--fs-accent)"></i>Position du client</span>
        <span class="gps-status active" id="gpsStatus">
            <span class="gps-dot"></span> GPS actif
        </span>
    </div>
    <div id="map"></div>
</div>

{{-- ══ ACTIONS ══ --}}
@if($intervention->statut === 'acceptee')
    <button type="button" id="btnDemarrer" class="btn btn-block btn-start">
        ▶️ Démarrer l'intervention
    </button>
    <div id="msgDemarrer" class="success-msg">
        ✅ Intervention démarrée avec succès ! Actualisation...
    </div>
@endif

@if($intervention->statut === 'en_cours')
    <div class="in-progress-badge">
        ⚡ Intervention en cours
    </div>
    <a href="{{ route('technicien.missions.rapport', $intervention) }}" class="btn btn-block btn-report">
        📋 Terminer l'intervention — Remplir le rapport
    </a>
@endif

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const clientLat = {{ $intervention->client_lat ?? 33.5731 }};
const clientLng = {{ $intervention->client_lng ?? -7.5898 }};

// Initialisation de la carte centrée sur le client
const map = L.map('map').setView([clientLat, clientLng], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Marqueur client
const clientIcon = L.divIcon({
    html: '<div style="background:#DC2626;color:#fff;padding:6px 12px;border-radius:20px;font-size:12px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.3);white-space:nowrap"><i class="ti ti-map-pin" style="margin-right:4px;font-size:14px"></i>Client</div>',
    className: '', iconAnchor: [30, 15]
});
L.marker([clientLat, clientLng], { icon: clientIcon })
    .addTo(map)
    .bindPopup('<b>{{ $intervention->client->nom_complet }}</b><br>{{ $intervention->client->telephone }}');

// Variables pour la position du technicien
let techMarker = null;
let routeLine = null;
let firstPosition = true; // Pour ne recentrer qu'une fois

// Icône du technicien
const techIcon = L.divIcon({
    html: '<div style="background:#2057E3;color:#fff;width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 2px 8px rgba(0,0,0,.3)"><i class="ti ti-user"></i></div>',
    className: '', iconAnchor: [18, 18]
});

// Mise à jour de l'indicateur GPS
function updateGpsStatus(active) {
    const el = document.getElementById('gpsStatus');
    if (!el) return;
    if (active) {
        el.className = 'gps-status active';
        el.innerHTML = '<span class="gps-dot"></span> GPS actif';
    } else {
        el.className = 'gps-status inactive';
        el.innerHTML = '<span class="gps-dot"></span> GPS inactif';
    }
}

// Lancement du suivi GPS
function startTracking() {
    if (!navigator.geolocation) {
        updateGpsStatus(false);
        console.warn('Géolocalisation non supportée');
        return;
    }

    navigator.geolocation.watchPosition(
        function(pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;

            updateGpsStatus(true);

            // Mise à jour ou création du marqueur technicien
            if (techMarker) {
                techMarker.setLatLng([lat, lng]);
            } else {
                techMarker = L.marker([lat, lng], { icon: techIcon })
                    .addTo(map)
                    .bindPopup('<b>Votre position</b>');
            }

            // Ligne de route
            if (routeLine) {
                map.removeLayer(routeLine);
            }
            routeLine = L.polyline([[lat, lng], [clientLat, clientLng]], {
                color: '#2057E3',
                weight: 3,
                dashArray: '8,6'
            }).addTo(map);

            // Ajuster la vue uniquement à la première position
            if (firstPosition) {
                map.fitBounds(
                    L.latLngBounds([[lat, lng], [clientLat, clientLng]]),
                    { padding: [40, 40] }
                );
                firstPosition = false;
            }
        },
        function(err) {
            console.error('Erreur GPS:', err.message);
            updateGpsStatus(false);
            if (err.code === 1) { // Permission refusée
                alert('Veuillez autoriser l\'accès à la localisation dans les paramètres de votre appareil pour voir votre position sur la carte.');
            }
        },
        {
            enableHighAccuracy: true,
            maximumAge: 10000,
            timeout: 10000
        }
    );
}

startTracking();

// Itinéraire GPS externe
document.getElementById('btnItineraire').addEventListener('click', function() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                window.open(
                    `https://www.google.com/maps/dir/${pos.coords.latitude},${pos.coords.longitude}/${clientLat},${clientLng}`,
                    '_blank'
                );
            },
            function() {
                // Si échec, ouvre juste la position du client
                window.open(
                    `https://www.google.com/maps?q=${clientLat},${clientLng}`,
                    '_blank'
                );
            }
        );
    } else {
        window.open(`https://www.google.com/maps?q=${clientLat},${clientLng}`, '_blank');
    }
});

// Bouton "Démarrer"
const btnDemarrer = document.getElementById('btnDemarrer');
if (btnDemarrer) {
    btnDemarrer.addEventListener('click', function() {
        btnDemarrer.disabled = true;
        btnDemarrer.textContent = '⏳ Démarrage en cours...';

        fetch('{{ route("technicien.missions.demarrer", $intervention) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({})
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                document.getElementById('msgDemarrer').style.display = 'block';
                btnDemarrer.style.display = 'none';
                setTimeout(() => window.location.reload(), 1500);
            } else {
                btnDemarrer.disabled = false;
                btnDemarrer.textContent = '▶️ Démarrer l\'intervention';
                alert('Erreur : ' + (data.message || 'Veuillez réessayer'));
            }
        })
        .catch(() => {
            btnDemarrer.disabled = false;
            btnDemarrer.textContent = '▶️ Démarrer l\'intervention';
            alert('Erreur de connexion');
        });
    });
}
</script>
@endpush
