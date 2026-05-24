<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Land;
use App\Models\Farmer;

class MapController extends Controller
{
    public function index()
    {
        // Fetch distinct districts from farmers for the map filter
        $districts = Farmer::whereNotNull('district')->distinct()->pluck('district');
        return view('admin.map.index', compact('districts'));
    }

    public function getMapData(Request $request)
    {
        // Only get lands that have coordinates
        $query = Land::with('farmer')->whereNotNull('latitude')->whereNotNull('longitude');

        // Apply Land Type filter
        if ($request->filled('land_type')) {
            $query->where('land_type', $request->land_type);
        }

        // Apply District filter via the farmer relationship
        if ($request->filled('district')) {
            $query->whereHas('farmer', function ($q) use ($request) {
                $q->where('district', $request->district);
            });
        }

        return response()->json($query->get());
    }
}
