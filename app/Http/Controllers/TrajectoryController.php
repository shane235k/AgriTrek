<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Land;
use App\Models\Trajectory;

class TrajectoryController extends Controller
{
    public function index()
    {
        return view('admin.trajectory.index');
    }

    public function create()
    {
        $lands = Land::all();
        return view('trajectory.create', compact('lands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'land_id' => 'required|exists:lands,id',
            'drone_id' => 'required|string',
            'pilot_name' => 'nullable|string',
            'flight_date' => 'required|date',
            'duration' => 'nullable|integer',
            'altitude' => 'nullable|numeric',
            'speed' => 'nullable|numeric',
            'status' => 'nullable|string',
            'ndvi_score' => 'nullable|numeric',
            'coverage_area' => 'nullable|numeric',
            'weather' => 'nullable|string',
            'notes' => 'nullable|string',
            'trajectory_points' => 'nullable|json',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'path_file' => 'nullable|file'
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('trajectories/images', 'public');
                $imagePaths[] = $path;
            }
        }

        $pathFile = null;
        if ($request->hasFile('path_file')) {
            $pathFile = $request->file('path_file')->store('trajectories/paths', 'public');
        }

        $points = $request->trajectory_points ? json_decode($request->trajectory_points, true) : null;

        Trajectory::create([
            'land_id' => $validated['land_id'],
            'drone_id' => $validated['drone_id'],
            'pilot_name' => $validated['pilot_name'] ?? null,
            'flight_date' => $validated['flight_date'],
            'duration' => $validated['duration'] ?? null,
            'altitude' => $validated['altitude'] ?? null,
            'speed' => $validated['speed'] ?? null,
            'status' => $validated['status'] ?? 'Completed',
            'ndvi_score' => $validated['ndvi_score'] ?? null,
            'coverage_area' => $validated['coverage_area'] ?? null,
            'weather' => $validated['weather'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'images' => $imagePaths,
            'path_file' => $pathFile,
            'trajectory_points' => $points,
        ]);

        return redirect()->to('/map/trajectory')->with('success', 'Trajectory logged successfully.');
    }

    public function getClusterData()
    {
        $lands = Land::with('farmer')->whereNotNull('latitude')->whereNotNull('longitude')->get();
        
        // Return empty if not enough data to cluster
        if ($lands->count() < 1) {
            return response()->json(['clusters' => []]);
        }

        // Define K for K-Means (e.g., 4 clusters for demonstration, or dynamic based on count)
        $k = min(4, $lands->count());
        $clusters = $this->kMeansClustering($lands, $k);

        return response()->json(['clusters' => $clusters]);
    }

    private function kMeansClustering($lands, $k, $maxIterations = 100)
    {
        $points = [];
        foreach ($lands as $land) {
            $points[] = [
                'id' => $land->id,
                'lat' => (float)$land->latitude,
                'lng' => (float)$land->longitude,
                'land' => $land,
            ];
        }

        // 1. Initialize centroids randomly
        $centroids = [];
        $keys = array_rand($points, $k);
        if (!is_array($keys)) $keys = [$keys];
        foreach ($keys as $key) {
            $centroids[] = ['lat' => $points[$key]['lat'], 'lng' => $points[$key]['lng']];
        }

        $clusters = [];
        $hasChanged = true;
        $iterations = 0;

        // 2. Iterate until convergence or max iterations
        while ($hasChanged && $iterations < $maxIterations) {
            $clusters = array_fill(0, $k, []);
            $hasChanged = false;

            // Assign each point to the nearest centroid
            foreach ($points as $idx => $point) {
                $minDist = INF;
                $clusterIdx = 0;
                foreach ($centroids as $cIdx => $centroid) {
                    // Simple Euclidean distance for geographical proximity
                    $dist = pow($point['lat'] - $centroid['lat'], 2) + pow($point['lng'] - $centroid['lng'], 2);
                    if ($dist < $minDist) {
                        $minDist = $dist;
                        $clusterIdx = $cIdx;
                    }
                }
                
                if (!isset($points[$idx]['cluster']) || $points[$idx]['cluster'] !== $clusterIdx) {
                    $hasChanged = true;
                    $points[$idx]['cluster'] = $clusterIdx;
                }
                $clusters[$clusterIdx][] = $points[$idx];
            }

            // Recalculate centroids
            foreach ($clusters as $cIdx => $clusterPoints) {
                if (count($clusterPoints) > 0) {
                    $sumLat = 0;
                    $sumLng = 0;
                    foreach ($clusterPoints as $p) {
                        $sumLat += $p['lat'];
                        $sumLng += $p['lng'];
                    }
                    $centroids[$cIdx] = [
                        'lat' => $sumLat / count($clusterPoints),
                        'lng' => $sumLng / count($clusterPoints),
                    ];
                }
            }
            $iterations++;
        }

        // 3. Format output for the map frontend
        $result = [];
        $colors = ['#FF5733', '#33FF57', '#3357FF', '#F333FF', '#33FFF5']; // Cluster distinct colors
        
        foreach ($clusters as $cIdx => $clusterPoints) {
            if (count($clusterPoints) === 0) continue;

            $totalArea = 0;
            $villages = [];
            $farmers = [];
            $formattedPoints = [];

            foreach ($clusterPoints as $p) {
                $land = $p['land'];
                $totalArea += $land->area_in_acres;
                $villages[] = $land->farmer->village;
                $farmers[] = $land->farmer->id;

                $formattedPoints[] = [
                    'id' => $land->id,
                    'khasra_number' => $land->khasra_number,
                    'area' => $land->area_in_acres,
                    'land_type' => $land->land_type,
                    'lat' => $p['lat'],
                    'lng' => $p['lng'],
                    'farmer_name' => $land->farmer->name,
                    'village' => $land->farmer->village,
                    'district' => $land->farmer->district,
                ];
            }

            $result[] = [
                'id' => $cIdx + 1,
                'centroid' => $centroids[$cIdx],
                'color' => $colors[$cIdx % count($colors)],
                'points' => $formattedPoints,
                'summary' => [
                    'total_plots' => count($clusterPoints),
                    'total_area' => round($totalArea, 2),
                    'unique_villages' => count(array_unique($villages)),
                    'unique_farmers' => count(array_unique($farmers)),
                ]
            ];
        }

        return $result;
    }
}
