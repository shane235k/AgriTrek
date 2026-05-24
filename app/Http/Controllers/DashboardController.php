<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\BeneficiaryScheme;
use App\Models\DroneUpload;
use Illuminate\Support\Facades\Auth;
use App\Services\FarmerMetricsService;
use App\Services\WeatherService;

/**
 * DashboardController (enhanced)
 * Syllabus: Controllers, Blade Templates, Passing Data to Views,
 *           Shared View Data, Sessions
 *
 * Serves both Admin and Farmer dashboards based on role.
 */
class DashboardController extends Controller
{
    public function __construct(
        protected FarmerMetricsService $metricsService,
        protected WeatherService $weatherService,
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();

        // Role-based dashboard routing
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // ── FARMER DASHBOARD ──────────────────────────────────
        // Syllabus: Eloquent ORM, Passing Data to Views
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->with(['lands.telemetries', 'lands.harvestLogs', 'lands.alerts', 'schemes', 'documents', 'tasks'])
            ->first();

        if (!$farmer) {
            // Farmer account exists but no farmer record yet
            return view('dashboard.farmer-no-profile', compact('user'));
        }

        $farmTasks = $farmer->tasks()->orderBy('due_date', 'asc')->get();

        // Applications (from pivot table)
        $applications = $farmer->schemes()
            ->withPivot('status', 'applied_date', 'approved_date')
            ->latest('farmer_schemes.created_at')
            ->get();

        // Drone uploads for farmer's lands
        $landIds = $farmer->lands->pluck('id');
        $droneUploads = DroneUpload::whereIn('land_id', $landIds)
            ->with('detectedObjects')
            ->latest()
            ->take(5)
            ->get();

        // Recent notifications
        $notifications = \App\Models\Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Store last visit in session (Syllabus: Sessions)
        $request->session()->put('farmer_last_dashboard_visit', now()->toDateTimeString());

        $stats = [
            'lands'         => $farmer->lands->count(),
            'schemes'       => $farmer->schemes->count(),
            'approved'      => $farmer->schemes()->wherePivot('status', 'approved')->count(),
            'pending'       => $farmer->schemes()->wherePivot('status', 'applied')->count(),
            'drone_uploads' => DroneUpload::whereIn('land_id', $landIds)->count(),
        ];

        $fieldsData = [];
        foreach ($farmer->lands as $land) {
            $telemetry = $land->telemetries->last();
            $harvestLogs = $land->harvestLogs()->orderBy('harvest_date', 'asc')->get();
            
            // Calculate dynamic yield curves (12 months: Jan to Dec)
            $cropYieldCurves = [];
            $allCropsCurve = array_fill(0, 12, 0);
            
            $recordedCrops = $harvestLogs->pluck('crop_name')->unique()->filter()->values()->all();
            foreach ($recordedCrops as $crop) {
                $cropYieldCurves[$crop] = array_fill(0, 12, 0);
            }
            
            foreach ($harvestLogs as $log) {
                if ($log->harvest_date) {
                    $month = \Carbon\Carbon::parse($log->harvest_date)->month;
                    $crop = $log->crop_name;
                    $tons = (float) $log->tons_harvested;
                    
                    if (isset($cropYieldCurves[$crop])) {
                        $cropYieldCurves[$crop][$month - 1] += $tons;
                    }
                    $allCropsCurve[$month - 1] += $tons;
                }
            }
            
            $cropHarvests = [];
            foreach ($harvestLogs->groupBy('crop_name') as $crop => $logs) {
                $cropHarvests[$crop] = $logs->sum('tons_harvested');
            }
            
            $totalRevenue = $harvestLogs->sum('revenue');
            
            // Dynamic estimated plant count: area * 1,500 plants/acre
            $estimatedPlants = number_format($land->area_in_acres * 1500);
            
            // Nutrient percentage distribution dynamically derived from actual telemetry values
            $nVal = $telemetry->nitrogen_level ?? 40;
            $pVal = $telemetry->phosphorus_level ?? 30;
            $kVal = $telemetry->potassium_level ?? 30;
            $totalNutrients = max(1, $nVal + $pVal + $kVal);
            $nPercent = round(($nVal / $totalNutrients) * 100);
            $pPercent = round(($pVal / $totalNutrients) * 100);
            $kPercent = 100 - ($nPercent + $pPercent);

            $fieldsData["Land {$land->khasra_number}"] = [
                'plots' => 1,
                'crops' => count($cropHarvests) ?: 1,
                'area' => $land->area_in_acres,
                'plants' => $estimatedPlants,
                'nVal' => $telemetry->nitrogen_level ?? 0,
                'nText' => ($telemetry->nitrogen_level ?? 0) . ' ppm',
                'pVal' => $telemetry->phosphorus_level ?? 0,
                'pText' => ($telemetry->phosphorus_level ?? 0) . ' ppm',
                'kVal' => $telemetry->potassium_level ?? 0,
                'kText' => ($telemetry->potassium_level ?? 0) . ' ppm',
                'performance' => $telemetry->performance_score ?? 0,
                'perfHealth' => $telemetry->health_score ?? 0,
                'seriesData' => [$nPercent, $pPercent, $kPercent],
                'totalTons' => array_sum($allCropsCurve) . ' Tons',
                'yieldCurve' => $allCropsCurve,
                'yieldCurves' => $cropYieldCurves,
                'cropHarvests' => $cropHarvests,
                'totalRevenue' => number_format($totalRevenue),
                'alerts' => $land->alerts()->where('is_resolved', false)->get()->map(fn ($a) => [
                    'type' => $a->type,
                    'severity' => $a->severity,
                    'message' => $a->message,
                ])->values()->all(),
                'ndvi_score' => (float) ($land->ndvi_score ?? 0),
                'land_id' => $land->id,
                'current_crop' => $land->exact_crops ?? $land->current_crop,
                'exact_crops' => $land->exact_crops ?? $land->current_crop,
                'crop_count' => $land->crop_count ?? 1,
                'image_path' => $land->image_path,
                'latitude' => $land->latitude,
                'longitude' => $land->longitude,
                'plantingDate' => $telemetry->planting_date ? \Carbon\Carbon::parse($telemetry->planting_date)->format('d M') : 'N/A',
                'pesticideUse' => $telemetry->pesticide_use ?? 'Unknown',
                'cropHealthText' => ($telemetry->health_score ?? 0) > 75 ? '🟢 Optimal' : (($telemetry->health_score ?? 0) > 50 ? '🟢 Good' : '🟡 Moderate')
            ];
        }

        if (empty($fieldsData)) {
            $fieldsData['No Registered Lands'] = [
                'plots' => 0,
                'crops' => 0,
                'area' => 0,
                'plants' => '0',
                'nVal' => 0,
                'nText' => '0 ppm',
                'pVal' => 0,
                'pText' => '0 ppm',
                'kVal' => 0,
                'kText' => '0 ppm',
                'performance' => 0,
                'perfHealth' => 0,
                'seriesData' => [33, 33, 34],
                'totalTons' => '0 Tons',
                'yieldCurve' => [0,0,0,0,0,0,0,0,0,0,0,0],
                'yieldCurves' => [],
                'cropHarvests' => [],
                'totalRevenue' => '0',
                'alerts' => [],
                'image_path' => null,
                'exact_crops' => 'N/A',
                'crop_count' => 0,
                'latitude' => null,
                'longitude' => null,
                'plantingDate' => 'N/A',
                'pesticideUse' => 'N/A',
                'cropHealthText' => 'N/A'
            ];
        }

        $weatherLabel = trim("{$farmer->village}, {$farmer->district}");
        $weatherSource = 'district';

        try {
            if ($farmer->latitude && $farmer->longitude) {
                $weather = $this->weatherService->syncCoordinates(
                    (float) $farmer->latitude,
                    (float) $farmer->longitude,
                    $weatherLabel,
                    false
                );
                $weatherSource = 'gps';
            } else {
                $weather = \App\Models\WeatherLog::where('district', $farmer->district)->latest('recorded_at')->first();
                if (!$weather) {
                    $weather = $this->weatherService->syncDistrict($farmer->district, false);
                }
                $weatherSource = 'district';
            }
        } catch (\Throwable $e) {
            $weather = \App\Models\WeatherLog::where('district', $farmer->district)->latest('recorded_at')->first();
        }

        if (!$weather) {
            $weather = (object) [
                'temperature' => null,
                'condition' => 'Set your farm location for live weather',
                'weather_icon' => '📍',
                'humidity' => null,
                'wind_speed' => null,
                'rain_probability' => null,
            ];
            $weatherSource = 'none';
        }

        $initialField = array_key_first($fieldsData) ?: 'No Registered Lands';

        $alpineConfig = [
            'initialField' => $initialField,
            'fieldsData' => $fieldsData,
            'tasks' => $farmTasks->map(fn ($task) => [
                'id' => $task->id,
                'name' => $task->title,
                'assignee' => $task->assigned_to ?? $farmer->full_name,
                'date' => $task->due_date?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'status' => $task->status,
                'description' => $task->description ?? '',
            ])->values()->all(),
        ];

        $enrolledSchemeIds = $applications->pluck('id');
        $availableSchemes = \App\Models\BeneficiaryScheme::where('is_active', true)
            ->whereNotIn('id', $enrolledSchemeIds)
            ->get();

        $diseaseSuggestions = $farmer->lands->isNotEmpty()
            ? $this->metricsService->diseaseInputSuggestions($farmer->lands->first())
            : null;

        $farmerCrops = [];
        if ($farmer) {
            $allCropsStr = $farmer->lands->pluck('exact_crops')->filter()->implode(', ');
            if ($allCropsStr) {
                $farmerCrops = array_unique(array_filter(array_map('trim', explode(',', $allCropsStr))));
            }
        }
        if (empty($farmerCrops)) {
            $farmerCrops = ['Wheat', 'Rice', 'Corn']; // safe defaults
        }

        return view('dashboard.farmer', compact(
            'user', 'farmer', 'applications', 'availableSchemes', 'droneUploads',
            'notifications', 'stats', 'farmTasks', 'fieldsData', 'weather', 'weatherSource',
            'alpineConfig', 'diseaseSuggestions', 'farmerCrops'
        ));
    }

    public function storeProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'full_name'          => 'required|string|max:255',
            'father_name'        => 'required|string|max:255',
            'phone'              => 'required|string|size:10|unique:farmers',
            'gender'             => 'required|in:Male,Female,Other',
            'date_of_birth'      => 'required|date',
            'aadhaar_number'     => 'required|string|size:12|unique:farmers',
            'address'            => 'required|string|max:255',
            'village'            => 'required|string|max:255',
            'district'           => 'required|string|max:255',
            'state'              => 'required|string|max:255',
            'pincode'            => 'required|string|size:6',
            'latitude'           => 'required|numeric|between:-90,90',
            'longitude'          => 'required|numeric|between:-180,180',
            'farming_experience' => 'required|integer|min:0',
            'primary_crop'       => 'required|string|max:255',
            'farming_type'       => 'required|in:Organic,Conventional,Conservation',
            'annual_income'      => 'required|numeric|min:0',
        ]);

        $validated['email'] = $user->email;
        $validated['unique_farmer_id'] = 'AGT-2024-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $validated['registration_status'] = 'completed';
        $validated['verification_status'] = 'verified';
        $validated['sustainability_score'] = rand(65, 95);

        $farmer = Farmer::create($validated);

        $user->update(['phone' => $farmer->phone]);

        try {
            $this->weatherService->syncCoordinates(
                (float) $farmer->latitude,
                (float) $farmer->longitude,
                "{$farmer->village}, {$farmer->district}",
                true
            );
        } catch (\Throwable $e) {
            // Profile still saves if weather API unavailable
        }

        return redirect()->route('dashboard')->with('success', 'Your farmer profile has been set up successfully!');
    }

    public function storeLand(Request $request)
    {
        $user = Auth::user();
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->firstOrFail();

        $validated = $request->validate([
            'khasra_number'     => 'required|string|max:255',
            'area_in_acres'     => 'required|numeric|min:0.1',
            'land_type'         => 'required|in:irrigated,non-irrigated',
            'soil_type'         => 'required|string|max:255',
            'irrigation_type'   => 'required|in:Canal,Borewell,Drip,Sprinkler,Rainfed',
            'survey_number'     => 'nullable|string|max:255',
            'latitude'          => 'required|numeric|between:-90,90',
            'longitude'         => 'required|numeric|between:-180,180',
            'moisture_level'    => 'nullable|integer|min:0|max:100',
            'nitrogen_level'    => 'nullable|integer|min:0|max:200',
            'phosphorus_level'  => 'nullable|integer|min:0|max:200',
            'potassium_level'   => 'nullable|integer|min:0|max:200',
            'crop_count'        => 'required|integer|min:1',
            'exact_crops'       => 'required|string|max:255',
            'image'             => 'nullable|image|max:4096',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('lands', 'public');
        }

        $moisture = $validated['moisture_level'] ?? 55;
        $n = $validated['nitrogen_level'] ?? 45;
        $p = $validated['phosphorus_level'] ?? 40;
        $k = $validated['potassium_level'] ?? 38;
        unset($validated['moisture_level'], $validated['nitrogen_level'], $validated['phosphorus_level'], $validated['potassium_level'], $validated['image']);

        $health = min(100, max(20, (int) round(($n + $p + $k) / 3)));
        $ndvi = round(max(0.15, min(0.95, ($health * 0.6 + $moisture * 0.4) / 100)), 2);
        
        $primaryCrop = explode(',', $validated['exact_crops'])[0] ?? 'Mixed';

        $land = $farmer->lands()->create(array_merge($validated, [
            'status' => 'active',
            'current_crop' => $primaryCrop,
            'primary_crop' => $primaryCrop,
            'crop_types' => 'Mixed Farming Crops',
            'ndvi_score' => $ndvi,
            'image_path' => $imagePath,
        ]));

        \App\Models\LandTelemetry::create([
            'land_id' => $land->id,
            'nitrogen_level' => $n,
            'phosphorus_level' => $p,
            'potassium_level' => $k,
            'moisture_level' => $moisture,
            'pesticide_use' => 'None',
            'planting_date' => now()->subMonths(2)->toDateString(),
            'health_score' => $health,
            'performance_score' => min(100, (int) round(($health + $moisture) / 2)),
        ]);

        $this->metricsService->refreshFarmerSustainabilityScore($farmer);

        return redirect()->route('dashboard')->with('success', 'New field plot registered successfully!');
    }

    public function storeTelemetry(Request $request)
    {
        $user = Auth::user();
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->firstOrFail();

        $validated = $request->validate([
            'land_id'           => 'required|exists:lands,id',
            'nitrogen_level'    => 'required|integer|min:0|max:200',
            'phosphorus_level'  => 'required|integer|min:0|max:200',
            'potassium_level'   => 'required|integer|min:0|max:200',
            'moisture_level'    => 'required|integer|min:0|max:100',
            'pesticide_use'     => 'required|in:Low,None,High',
            'planting_date'     => 'required|date',
        ]);

        $land = $farmer->lands()->where('id', $validated['land_id'])->firstOrFail();

        $validated['health_score'] = min(100, max(20, round(($validated['nitrogen_level'] + $validated['phosphorus_level'] + $validated['potassium_level']) / 3)));
        $validated['performance_score'] = min(100, max(25, round(($validated['health_score'] + $validated['moisture_level']) / 2)));

        $telemetry = \App\Models\LandTelemetry::create($validated);

        $land->update([
            'ndvi_score' => $this->metricsService->ndviFromTelemetry($telemetry),
            'ndvi_alerted' => ($telemetry->health_score ?? 0) < 50,
        ]);

        if ($farmer = $land->farmer) {
            $this->metricsService->refreshFarmerSustainabilityScore($farmer);
        }

        return redirect()->route('dashboard')->with('success', 'Soil telemetry logged successfully!');
    }

    public function storeHarvest(Request $request)
    {
        $user = Auth::user();
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->firstOrFail();

        $validated = $request->validate([
            'land_id'        => 'required|exists:lands,id',
            'crop_name'      => 'required|string|max:255',
            'tons_harvested' => 'required|integer|min:0',
            'revenue'        => 'required|numeric|min:0',
            'harvest_date'   => 'required|date',
        ]);

        $farmer->lands()->where('id', $validated['land_id'])->firstOrFail();

        \App\Models\HarvestLog::create($validated);

        return redirect()->route('dashboard')->with('success', 'Harvest log recorded successfully!');
    }

    public function storeTask(Request $request)
    {
        $user = Auth::user();
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->firstOrFail();

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'assigned_to' => 'nullable|string|max:255',
            'due_date'    => 'required|date',
            'status'      => 'required|in:pending,approved,cancelled',
            'description' => 'nullable|string',
        ]);

        $farmer->tasks()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Task added successfully!');
    }

    public function updateTaskStatus(Request $request, \App\Models\FarmTask $task)
    {
        $user = Auth::user();
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->firstOrFail();

        if ($task->farmer_id !== $farmer->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,cancelled',
        ]);

        $task->update(['status' => $validated['status']]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'task' => [
                    'id' => $task->id,
                    'title' => $task->title,
                    'assigned_to' => $task->assigned_to,
                    'due_date' => $task->due_date?->format('Y-m-d'),
                    'status' => $task->status,
                    'description' => $task->description,
                ],
            ]);
        }

        return redirect()->back()->with('success', 'Task status updated successfully!');
    }

    public function claimScheme(Request $request, \App\Models\BeneficiaryScheme $scheme)
    {
        $user = Auth::user();
        $farmer = Farmer::where('phone', $user->phone ?? '')
            ->orWhere('email', $user->email)
            ->firstOrFail();

        $exists = $farmer->schemes()->where('scheme_id', $scheme->id)->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'You have already applied/claimed this scheme.');
        }

        $farmer->schemes()->attach($scheme->id, [
            'status' => 'applied',
            'applied_date' => now(),
        ]);

        activity()
            ->performedOn($scheme)
            ->causedBy($user)
            ->event('created')
            ->log("Farmer applied for government scheme '{$scheme->scheme_name}'");

        return redirect()->back()->with('success', "Successfully claimed scheme '{$scheme->scheme_name}'! Your application is now under review.");
    }
}
