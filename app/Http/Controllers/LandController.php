<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Land;
use App\Models\Farmer;

class LandController extends Controller
{
    public function index(Request $request)
    {
        // Handling both 'parcel_id' and 'khasra_number' gracefully just in case
        $lands = Land::with('farmer')
            ->when($request->search, function ($q) use ($request) {
                $q->where(function($query) use ($request) {
                    $query->where('khasra_number', 'like', "%{$request->search}%")
                          ->orWhere('id', 'like', "%{$request->search}%");
                })->orWhereHas('farmer', function ($q) use ($request) {
                    $q->where('full_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->crop_type, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('primary_crop', $request->crop_type)
                        ->orWhere('current_crop', $request->crop_type);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalGeotagged = Land::whereNotNull('latitude')->whereNotNull('longitude')->count();
        $mostCommonSoil = Land::select('soil_type', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
                            ->groupBy('soil_type')
                            ->orderByDesc('total')
                            ->value('soil_type') ?: 'Unknown';

        $search = $request->search;

        return view('admin.lands.index', compact('lands', 'totalGeotagged', 'mostCommonSoil', 'search'));
    }

    public function create()
    {
        $farmers = Farmer::select('id', 'full_name')->orderBy('full_name')->get();

        return view('admin.lands.create', compact('farmers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'khasra_number' => 'required|string|max:255',
            'area_in_acres' => 'required|numeric|min:0.01',
            'land_type' => 'required|in:irrigated,non-irrigated',
            'soil_type' => 'required|string|max:255',
            'irrigation_type' => 'required|in:Canal,Borewell,Drip,Sprinkler,Rainfed',
            'current_crop' => 'required|string|max:255',
            'status' => 'nullable|string|in:active,fallow,disputed',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $validated['status'] = $validated['status'] ?? 'active';
        $validated['primary_crop'] = $validated['current_crop'];

        $land = Land::create($validated);

        return redirect()->route('admin.lands.index')->with('success', 'Land record added successfully!');
    }

    public function show($id)
    {
        $land = Land::with(['farmer'])->findOrFail($id);
        
        // Eager load optional relationships safely
        try { $land->load('schemes'); } catch (\Throwable $e) {}
        try { $land->load('trajectories'); } catch (\Throwable $e) {}
        try { $land->load('photos'); } catch (\Throwable $e) {}

        return view('admin.lands.show', compact('land'));
    }

    public function edit($id)
    {
        $land = Land::findOrFail($id);
        $farmers = Farmer::select('id', 'full_name')->orderBy('full_name')->get();

        return view('admin.lands.edit', compact('land', 'farmers'));
    }

    public function update(Request $request, $id)
    {
        $land = Land::findOrFail($id);
        
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'khasra_number' => 'required|string|max:255',
            'area_in_acres' => 'required|numeric|min:0.01',
            'land_type' => 'required|in:irrigated,non-irrigated',
            'soil_type' => 'required|string|max:255',
            'irrigation_type' => 'required|in:Canal,Borewell,Drip,Sprinkler,Rainfed',
            'current_crop' => 'required|string|max:255',
            'status' => 'nullable|string|in:active,fallow,disputed',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $validated['primary_crop'] = $validated['current_crop'];
        $land->update($validated);

        return redirect()->route('admin.lands.index')->with('success', 'Land record updated successfully!');
    }

    public function destroy($id)
    {
        $land = Land::findOrFail($id);
        $land->delete();
        return redirect()->route('admin.lands.index')->with('success', 'Land record deleted successfully!');
    }

    public function getLandsByFarmer($id)
    {
        $lands = Land::where('farmer_id', $id)->get();
        return response()->json(['lands' => $lands]);
    }
}
