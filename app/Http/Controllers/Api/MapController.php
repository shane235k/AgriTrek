<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Farmer;
use App\Traits\ApiResponse;

class MapController extends Controller
{
    use ApiResponse;

    public function lands()
    {
        $lands = Land::with('farmer:id,name,phone')
            ->select('id', 'farmer_id', 'survey_number', 'area', 'land_type', 'latitude', 'longitude')
            ->get();

        return $this->success($lands, 'Map lands retrieved successfully');
    }

    public function clusters()
    {
        // Simple mock of clusters or return real clusters
        // For now returning the same as trajectory controller logic
        
        $lands = Land::all(['id', 'latitude', 'longitude', 'land_type']);
        
        // Example mock structure for clusters
        $clusters = [
            [
                'id' => 1,
                'center' => ['lat' => 12.34, 'lng' => 67.89],
                'count' => 5,
                'points' => $lands->take(5)
            ]
        ];

        return $this->success($clusters, 'Cluster data retrieved successfully');
    }
}
