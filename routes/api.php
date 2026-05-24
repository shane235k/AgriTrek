<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FarmerController;
use App\Http\Controllers\Api\LandController;
use App\Http\Controllers\Api\SchemeController;
use App\Http\Controllers\Api\MapController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Syllabus: REST APIs, JSON responses, Custom Headers
| All endpoints return JSON. Auth via Laravel Sanctum.
*/

// ── PUBLIC ─────────────────────────────────────────────────────────────────
// Auth Routes (Public)
Route::post('/login', [AuthController::class, 'login']);

// ── PROTECTED ──────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // ── Farmers (Syllabus: REST API, Eloquent ORM)
    Route::apiResource('farmers', FarmerController::class);

    // ── Lands
    Route::apiResource('lands', LandController::class);

    // ── Schemes
    Route::get('/schemes',               [SchemeController::class, 'index']);
    Route::get('/schemes/{id}',          [SchemeController::class, 'show']);
    Route::post('/schemes/{id}/enroll',  [SchemeController::class, 'enroll']);
    Route::put('/schemes/{id}/status',   [SchemeController::class, 'updateStatus']);

    // ── Drone Uploads (Syllabus: REST API, Uploaded Files, JSON responses)
    Route::get('/drone-uploads',         [\App\Http\Controllers\DroneUploadController::class, 'apiIndex']);
    Route::get('/drone-uploads/{id}/objects',
        [\App\Http\Controllers\DetectedObjectController::class, 'apiByUpload']);

    // ── Detected Objects (Syllabus: REST API)
    Route::get('/detected-objects', function () {
        $objects = \App\Models\DetectedObject::with('droneUpload:id,farmer_id,land_id')
            ->latest()
            ->paginate(20);
        return response()->json([
            'status' => 'success',
            'data'   => $objects,
        ], 200, ['X-AgriTrek-Version' => '2.0']);
    });

    // ── Trajectory Clusters (Syllabus: REST API)
    Route::get('/trajectory-clusters', function () {
        $clusters = \App\Models\TrajectoryCluster::latest()->paginate(20);
        return response()->json([
            'status' => 'success',
            'data'   => $clusters,
        ], 200, ['X-AgriTrek-Version' => '2.0']);
    });

    // ── Applications / Enrollments (Syllabus: REST API, Query Builder)
    Route::get('/applications', function () {
        $apps = \Illuminate\Support\Facades\DB::table('farmer_schemes')
            ->join('farmers', 'farmers.id', '=', 'farmer_schemes.farmer_id')
            ->join('beneficiary_schemes', 'beneficiary_schemes.id', '=', 'farmer_schemes.scheme_id')
            ->select([
                'farmer_schemes.*',
                'farmers.full_name as farmer_name',
                'farmers.unique_farmer_id',
                'beneficiary_schemes.scheme_name',
            ])
            ->orderByDesc('farmer_schemes.created_at')
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'data'   => $apps,
        ], 200, [
            'X-AgriTrek-Version' => '2.0',    // Custom header (Syllabus: Responses/Headers)
            'X-Resource-Type'    => 'applications',
        ]);
    });

    // ── Map & Clusters
    Route::get('/map/lands',    [MapController::class, 'lands']);
    Route::get('/map/clusters', [MapController::class, 'clusters']);

    // ── Dashboard Stats (Syllabus: JSON responses)
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // ── Authenticated user info
    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'data'   => $request->user(),
        ]);
    });
});
