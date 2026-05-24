<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetectedObject;
use App\Models\TrajectoryCluster;

/**
 * DetectedObjectController
 * Syllabus: Controllers, Eloquent ORM, REST APIs, JSON responses
 */
class DetectedObjectController extends Controller
{
    /**
     * List all detected objects with filtering.
     * Syllabus: Eloquent ORM, Passing Data to Views
     */
    public function index(Request $request)
    {
        $objects = DetectedObject::with(['droneUpload.farmer', 'droneUpload.land'])
            ->when($request->type, fn($q) => $q->where('object_type', $request->type))
            ->when($request->min_confidence, fn($q) => $q->where('confidence_score', '>=', $request->min_confidence))
            ->latest()
            ->paginate(20);

        // Stats breakdown by type (Query Builder)
        $typeStats = DetectedObject::selectRaw('object_type, COUNT(*) as count, AVG(confidence_score) as avg_confidence')
            ->groupBy('object_type')
            ->get();

        $objectTypes = [
            'Crop Zone', 'Pest Area', 'Waterlogged Area',
            'Dry Patch', 'Tractor', 'Animal', 'Worker'
        ];

        return view('drone.objects', compact('objects', 'typeStats', 'objectTypes'));
    }

    /**
     * Show a single detected object with its trajectory clusters.
     */
    public function show(DetectedObject $detectedObject)
    {
        $detectedObject->load(['droneUpload.farmer', 'droneUpload.land', 'trajectoryClusters']);
        return view('drone.object-detail', compact('detectedObject'));
    }

    /**
     * JSON API: Return detected objects for a drone upload.
     * Syllabus: REST APIs, JSON responses, Custom Headers
     */
    public function apiByUpload(int $droneUploadId)
    {
        $objects = DetectedObject::where('drone_upload_id', $droneUploadId)
            ->orderByDesc('confidence_score')
            ->get();

        return response()->json([
            'status'       => 'success',
            'drone_upload' => $droneUploadId,
            'count'        => $objects->count(),
            'data'         => $objects,
        ], 200, [
            'X-AgriTrek-Version' => '2.0',
        ]);
    }
}
