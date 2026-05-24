<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Syllabus coverage:
|  - Basic routes (GET, POST)
|  - Route parameters
|  - Named routes
|  - Resource routes
|  - Route groups
|  - Route prefixes
|  - Middleware-protected routes
|  - URL Generation (via route() helper in views)
*/

// ── PUBLIC ROUTES ─────────────────────────────────────────────────────────
// Syllabus: Basic routes, Named routes
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/about', [\App\Http\Controllers\HomeController::class, 'about'])->name('about');
Route::get('/contact', [\App\Http\Controllers\HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\HomeController::class, 'sendContact'])->name('contact.send');

// Localization route (Syllabus: Localization, Route Parameters)
Route::get('/lang/{locale}', [\App\Http\Controllers\HomeController::class, 'setLanguage'])
    ->name('lang.switch')
    ->where('locale', 'en|hi');

// ── AUTHENTICATED ROUTES ───────────────────────────────────────────────────
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile (Syllabus: Route Groups)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── FARMER DASHBOARD OPERATIONS ──────────────────────────────────────────
    Route::post('/farmer/profile/store', [\App\Http\Controllers\DashboardController::class, 'storeProfile'])->name('farmer.profile.store');
    Route::post('/farmer/lands', [\App\Http\Controllers\DashboardController::class, 'storeLand'])->name('farmer.lands.store');
    Route::post('/farmer/telemetries', [\App\Http\Controllers\DashboardController::class, 'storeTelemetry'])->name('farmer.telemetries.store');
    Route::post('/farmer/harvests', [\App\Http\Controllers\DashboardController::class, 'storeHarvest'])->name('farmer.harvests.store');
    Route::post('/farmer/tasks', [\App\Http\Controllers\DashboardController::class, 'storeTask'])->name('farmer.tasks.store');
    Route::patch('/farmer/tasks/{task}/status', [\App\Http\Controllers\DashboardController::class, 'updateTaskStatus'])->name('farmer.tasks.update-status');
    Route::post('/farmer/schemes/{scheme}/claim', [\App\Http\Controllers\DashboardController::class, 'claimScheme'])->name('farmer.schemes.claim');

    // ── ADMIN ROUTES ───────────────────────────────────────────────────────
    // Syllabus: Route Groups, Route Prefixing, Middleware
    Route::middleware('role:admin')
         ->prefix('admin')
         ->name('admin.')
         ->group(function () {

        // Redirect /admin → admin.dashboard
        Route::get('/', fn() => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])
             ->name('dashboard');

        // ── Farmers (Resource Controller — Syllabus: Resource Controllers)
        Route::resource('farmers', \App\Http\Controllers\FarmerController::class);
        Route::get('farmers/{farmer}/identity-card', [\App\Http\Controllers\FarmerController::class, 'identityCard'])
             ->name('farmers.identity-card');

        // ── Lands (Resource Controller)
        Route::resource('lands', \App\Http\Controllers\LandController::class);

        // ── Schemes (Resource Controller + custom enrollment status)
        Route::resource('schemes', \App\Http\Controllers\BeneficiarySchemeController::class);
        Route::patch('schemes/{scheme}/farmers/{farmer}/status',
            [\App\Http\Controllers\BeneficiarySchemeController::class, 'updateEnrollmentStatus'])
            ->name('schemes.update_status');

        // ── Aerial Map Routes
        Route::get('/map',            [\App\Http\Controllers\MapController::class, 'index'])->name('map.index');
        Route::get('/api/map-data',   [\App\Http\Controllers\MapController::class, 'getMapData'])->name('api.map-data');

        // ── Trajectory Analysis & Clustering Routes
        Route::get('/trajectory',          [\App\Http\Controllers\TrajectoryController::class, 'index'])->name('trajectory.index');
        Route::get('/trajectory/create',   [\App\Http\Controllers\TrajectoryController::class, 'create'])->name('trajectory.create');
        Route::post('/trajectory',         [\App\Http\Controllers\TrajectoryController::class, 'store'])->name('trajectory.store');
        Route::get('/api/trajectory-data', [\App\Http\Controllers\TrajectoryController::class, 'getClusterData'])->name('api.trajectory-data');

        // ── Farmer Lands API helper
        Route::get('/api/farmers/{id}/lands', [\App\Http\Controllers\LandController::class, 'getLandsByFarmer'])
             ->name('api.farmers.lands');

        // ── Reports (Syllabus: Route Prefixing)
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/farmers',       [\App\Http\Controllers\ReportController::class, 'farmersIndex'])->name('farmers');
            Route::get('/farmers/pdf',   [\App\Http\Controllers\ReportController::class, 'exportFarmersPdf'])->name('farmers.pdf');
            Route::get('/farmers/excel', [\App\Http\Controllers\ReportController::class, 'exportFarmersExcel'])->name('farmers.excel');
            Route::get('/lands',         [\App\Http\Controllers\ReportController::class, 'landsIndex'])->name('lands');
            Route::get('/schemes',       [\App\Http\Controllers\ReportController::class, 'schemesIndex'])->name('schemes');
            Route::get('/clusters',      [\App\Http\Controllers\ReportController::class, 'clustersIndex'])->name('clusters');
        });

        // ── Activity Logs
        Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])
             ->name('activity-logs.index');

        // ── Notifications
        Route::get('/notifications',                    [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/latest',             [\App\Http\Controllers\NotificationController::class, 'latest'])->name('notifications.latest');
        Route::post('/notifications/mark-all-read',     [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
        Route::post('/notifications/{id}/read',         [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.markRead');
        Route::delete('/notifications/read',            [\App\Http\Controllers\NotificationController::class, 'deleteRead'])->name('notifications.deleteRead');
        Route::delete('/notifications/{id}',            [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::get('/notifications/preferences',        [\App\Http\Controllers\NotificationController::class, 'preferences'])->name('notifications.preferences');
        Route::post('/notifications/preferences',       [\App\Http\Controllers\NotificationController::class, 'savePreferences'])->name('notifications.savePreferences');

        // ── System Settings
        Route::get('/settings',  [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\SettingsController::class, 'store'])->name('settings.store');

        // ── User Management
        Route::get('/users',                             [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/disable-2fa',         [\App\Http\Controllers\Admin\UserController::class, 'disable2FA'])->name('users.disable-2fa');
        Route::post('/users/{user}/enable-2fa',          [\App\Http\Controllers\Admin\UserController::class, 'enable2FA'])->name('users.enable-2fa');

        // ── AI Advisor
        Route::get('/ai/advisor',          [\App\Http\Controllers\AiAdvisorController::class, 'index'])->name('ai.advisor');
        Route::post('/ai/analyze',         [\App\Http\Controllers\AiAdvisorController::class, 'analyze'])->name('ai.analyze');
        Route::post('/ai/rate/{id}',       [\App\Http\Controllers\AiAdvisorController::class, 'rate'])->name('ai.rate');
        Route::get('/ai/history',          [\App\Http\Controllers\AiAdvisorController::class, 'history'])->name('ai.history');
        Route::delete('/ai/history/{id}',  [\App\Http\Controllers\AiAdvisorController::class, 'destroy'])->name('ai.destroy');

        // ── AI Yield Predictor
        Route::get('/yield-predictor',             [\App\Http\Controllers\YieldPredictionController::class, 'index'])->name('yield-predictor.index');
        Route::post('/yield-predictor/predict',    [\App\Http\Controllers\YieldPredictionController::class, 'predict'])->name('yield-predictor.predict');
        Route::get('/yield-predictor/download/{id}', [\App\Http\Controllers\YieldPredictionController::class, 'downloadReport'])->name('yield-predictor.download');

        // ── AI Disease Intelligence
        Route::get('/disease-intelligence',        [\App\Http\Controllers\DiseaseIntelligenceController::class, 'index'])->name('disease-intelligence.index');
        Route::post('/disease-intelligence/predict', [\App\Http\Controllers\DiseaseIntelligenceController::class, 'predict'])->name('disease-intelligence.predict');
        Route::post('/ai/disease-intelligence/alerts/{id}/resolve', [\App\Http\Controllers\DiseaseIntelligenceController::class, 'resolveAlert'])->name('disease-intelligence.resolve');

        // ── Contact Messages (admin view)
        Route::get('/messages', function () {
            $messages = \Illuminate\Support\Facades\DB::table('contact_messages')->latest()->paginate(20);
            return view('admin.messages', compact('messages'));
        })->name('messages.index');
        Route::patch('/messages/{id}/read', function ($id) {
            \Illuminate\Support\Facades\DB::table('contact_messages')->where('id', $id)->update(['is_read' => true]);
            return back()->with('success', 'Marked as read.');
        })->name('messages.read');
    });

    // Weather Intel routes have been disabled as per requirements.

    // ── OPERATOR ROUTES ────────────────────────────────────────────────────
    Route::middleware('role:operator')
         ->prefix('operator')
         ->name('operator.')
         ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\OperatorController::class, 'dashboard'])->name('dashboard');
        Route::get('/farmers/create',              [\App\Http\Controllers\OperatorController::class, 'create'])->name('farmers.create');
        Route::post('/farmers',                    [\App\Http\Controllers\OperatorController::class, 'store'])->name('farmers.store');
        Route::get('/farmers/{farmer}/lands/create', [\App\Http\Controllers\OperatorController::class, 'createLand'])->name('lands.create');
        Route::post('/farmers/{farmer}/lands',     [\App\Http\Controllers\OperatorController::class, 'storeLand'])->name('lands.store');
        Route::get('/farmers/{farmer}/schemes/enroll', [\App\Http\Controllers\OperatorController::class, 'enrollScheme'])->name('schemes.enroll');
        Route::post('/farmers/{farmer}/schemes',   [\App\Http\Controllers\OperatorController::class, 'storeScheme'])->name('schemes.store');
    });

});

Route::get('/serve-image/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*');

require __DIR__.'/auth.php';
