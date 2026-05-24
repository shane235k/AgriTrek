<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DroneUpload;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\DetectedObject;
use Illuminate\Support\Facades\Storage;

/**
 * DroneUploadController
 * Syllabus: Resource Controllers, Eloquent ORM CRUD,
 *           Uploaded Files, Form Validation, Redirections,
 *           Request Data Retrieval
 */
class DroneUploadController extends Controller
{
    /**
     * List all drone uploads.
     * Syllabus: Eloquent ORM (index), Passing Data to Views
     */
    public function index(Request $request)
    {
        $uploads = DroneUpload::with(['farmer', 'land', 'detectedObjects'])
            ->when($request->farmer_id, fn($q) => $q->where('farmer_id', $request->farmer_id))
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->when($request->file_type, fn($q) => $q->where('file_type', $request->file_type))
            ->latest()
            ->paginate(12);

        $farmers = Farmer::orderBy('full_name')->get(['id', 'full_name', 'unique_farmer_id']);

        $stats = [
            'total'      => DroneUpload::count(),
            'images'     => DroneUpload::where('file_type', 'image')->count(),
            'videos'     => DroneUpload::where('file_type', 'video')->count(),
            'analyzed'   => DroneUpload::where('status', 'analyzed')->count(),
            'objects'    => DetectedObject::count(),
        ];

        return view('drone.index', compact('uploads', 'farmers', 'stats'));
    }

    /**
     * Show upload form.
     * Syllabus: Views, Blade Templates
     */
    public function create()
    {
        $farmers = Farmer::orderBy('full_name')->get(['id', 'full_name', 'unique_farmer_id']);
        $lands   = Land::with('farmer')->orderBy('id')->get();
        return view('drone.create', compact('farmers', 'lands'));
    }

    /**
     * Store a new drone upload.
     * Syllabus: Uploaded Files, Form Validation, Eloquent ORM (create),
     *           Redirections with flash
     */
    public function store(Request $request)
    {
        // Form Validation (Syllabus: Form Validation, Validation Rules)
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'land_id'   => 'required|exists:lands,id',
            'file'      => 'required|file|mimes:jpg,jpeg,png,mp4,avi,mov|max:102400',
            'notes'     => 'nullable|string|max:1000',
        ]);

        // File Upload (Syllabus: Uploaded Files)
        $file = $request->file('file');
        $path = $file->store('drone-uploads', 'public');

        // Determine file type
        $mimeType = $file->getMimeType();
        $fileType = str_starts_with($mimeType, 'video') ? 'video' : 'image';

        // Eloquent ORM Create
        $upload = DroneUpload::create([
            'farmer_id'         => $validated['farmer_id'],
            'land_id'           => $validated['land_id'],
            'file_path'         => $path,
            'file_type'         => $fileType,
            'original_filename' => $file->getClientOriginalName(),
            'file_size'         => $file->getSize(),
            'notes'             => $validated['notes'] ?? null,
            'status'            => 'pending',
        ]);

        // Simulate AI object detection (populate detected_objects)
        $this->simulateDetection($upload);

        return redirect()->route('admin.drone.show', $upload->id)
            ->with('success', 'Drone file uploaded successfully! AI analysis initiated.');
    }

    /**
     * Show a single drone upload with detected objects.
     * Syllabus: Eloquent ORM (show), Passing Data to Views
     */
    public function show(DroneUpload $drone)
    {
        $drone->load(['farmer', 'land', 'detectedObjects']);
        return view('drone.show', compact('drone'));
    }

    /**
     * Delete a drone upload.
     * Syllabus: Eloquent ORM (delete), Redirections
     */
    public function destroy(DroneUpload $drone)
    {
        // Delete file from storage
        Storage::disk('public')->delete($drone->file_path);
        $drone->delete();

        return redirect()->route('admin.drone.index')
            ->with('success', 'Drone upload deleted successfully.');
    }

    /**
     * Simulate AI object detection for a drone upload.
     * Creates sample DetectedObject records.
     */
    private function simulateDetection(DroneUpload $upload): void
    {
        $objectTypes = ['Crop Zone', 'Pest Area', 'Waterlogged Area', 'Dry Patch', 'Tractor', 'Animal', 'Worker'];
        $count = rand(2, 6);

        for ($i = 0; $i < $count; $i++) {
            DetectedObject::create([
                'drone_upload_id' => $upload->id,
                'object_type'     => $objectTypes[array_rand($objectTypes)],
                'confidence_score'=> round(rand(60, 99) + rand(0, 99) / 100, 2),
                'coord_x'         => round(rand(0, 800), 2),
                'coord_y'         => round(rand(0, 600), 2),
                'width'           => round(rand(20, 200), 2),
                'height'          => round(rand(20, 200), 2),
                'metadata'        => ['simulated' => true, 'model_version' => 'v2.1'],
            ]);
        }

        $upload->update(['status' => 'analyzed']);
    }

    /**
     * JSON API response for drone uploads.
     * Syllabus: REST APIs, JSON responses
     */
    public function apiIndex()
    {
        $uploads = DroneUpload::with(['farmer:id,full_name', 'land:id,khasra_number'])
            ->latest()
            ->paginate(20);

        return response()->json([
            'status'  => 'success',
            'data'    => $uploads,
            'message' => 'Drone uploads retrieved successfully',
        ], 200, [
            'X-AgriTrek-Version' => '2.0',         // Custom Header (Syllabus: Responses/Headers)
            'X-Resource-Type'    => 'drone-uploads',
        ]);
    }
}
