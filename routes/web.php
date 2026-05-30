<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InterventionController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\TechnicienController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Technicien\DashboardController as TechnicienDashboardController;
use App\Http\Controllers\Technicien\InterventionController as TechnicienInterventionController;
use App\Http\Controllers\Technicien\MissionController;
use App\Http\Controllers\Technicien\CalendrierController;
use App\Http\Controllers\Technicien\LocationController;
use App\Http\Controllers\Technicien\NotificationController as TechnicienNotificationController;
use App\Http\Controllers\Technicien\RapportController;
use App\Http\Controllers\Technicien\SignatureController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluationController;
use App\Http\Controllers\Admin\RapportController as AdminRapportController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('technicien.dashboard');
    }
    return redirect()->route('login');
});

// Auth
Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/evaluation/{token}', [EvaluationController::class, 'show'])->name('evaluation.show');
Route::post('/evaluation/{token}', [EvaluationController::class, 'store'])->name('evaluation.store');

// ── ADMIN ──────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories',   CategoryController::class);
    Route::resource('clients',      ClientController::class);
    Route::resource('techniciens',  TechnicienController::class);

    // Interventions — Admin crée et envoie au technicien
    Route::get('interventions',                   [InterventionController::class, 'index'])->name('interventions.index');
    Route::get('interventions/create',            [InterventionController::class, 'create'])->name('interventions.create');
    Route::post('interventions',                  [InterventionController::class, 'store'])->name('interventions.store');
    Route::get('interventions/{intervention}',    [InterventionController::class, 'show'])->name('interventions.show');
    Route::post('interventions/{intervention}/valider', [InterventionController::class, 'valider'])->name('interventions.valider');
    Route::post('interventions/{intervention}/rejeter', [InterventionController::class, 'rejeter'])->name('interventions.rejeter');
    Route::get('interventions/{intervention}/pdf', [InterventionController::class, 'pdf'])->name('interventions.pdf');
    Route::post('interventions/{intervention}/send-evaluation', [AdminEvaluationController::class, 'sendWhatsapp'])
        ->name('interventions.send-evaluation');

    Route::get('evaluations', [AdminEvaluationController::class, 'index'])->name('evaluations.index');

    Route::resource('stock', AdminStockController::class)->except(['show']);
    Route::post('stock/{stock}/ajuster', [AdminStockController::class, 'ajuster'])->name('stock.ajuster');

    Route::get('rapport-mensuel', [AdminRapportController::class, 'index'])->name('rapport.mensuel');
    Route::get('rapport-mensuel/pdf', [AdminRapportController::class, 'pdf'])->name('rapport.mensuel.pdf');

    // Map — خريطة التقنيين
    Route::get('map', [MapController::class, 'index'])->name('map.index');
    Route::get('map/data', [MapController::class, 'data'])->name('map.data');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{n}/lu', [NotificationController::class, 'markLu'])->name('notifications.lu');
});

// ── TECHNICIEN ────────────────────────────────────────────────────
Route::prefix('technicien')->name('technicien.')->middleware(['auth','technicien'])->group(function () {

    Route::get('/dashboard', [TechnicienDashboardController::class, 'index'])->name('dashboard');

    // Missions assignées par l'admin (liste, accepter, démarrer, etc.)
    Route::get('missions', [MissionController::class, 'index'])->name('missions.index');

    // Accepter une mission
    Route::post('missions/{intervention}/accepter', [MissionController::class, 'accepter'])->name('missions.accepter');

    // Démarrer (ouvre la carte GPS)
    Route::post('missions/{intervention}/demarrer', [MissionController::class, 'demarrer'])->name('missions.demarrer');

    // Page carte GPS
    Route::get('missions/{intervention}/carte', [MissionController::class, 'carte'])->name('missions.carte');

    // Terminer → formulaire rapport
    Route::get('missions/{intervention}/rapport',  [RapportController::class, 'show'])->name('missions.rapport');
    Route::post('missions/{intervention}/rapport', [RapportController::class, 'store'])->name('missions.rapport.store');

    // Page signature
    Route::get('missions/{intervention}/signature',  [SignatureController::class, 'show'])->name('missions.signature');
    Route::post('missions/{intervention}/signature', [SignatureController::class, 'store'])->name('missions.signature.store');

    // Calendrier — جدول المهام
    Route::get('calendrier', [CalendrierController::class, 'index'])->name('calendrier.index');
    Route::get('calendrier/data', [CalendrierController::class, 'data'])->name('calendrier.data');

    // Location — تتبع الموقع
    Route::post('location/update', [LocationController::class, 'update'])->name('location.update');

    // Notifications
    Route::get('notifications', [TechnicienNotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/mark-read', [TechnicienNotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::post('notifications/mark-all-read', [TechnicienNotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::delete('notifications/{notification}', [TechnicienNotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('notifications/delete-all-read', [TechnicienNotificationController::class, 'destroyAllRead'])->name('notifications.destroyAllRead');
});

