<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Land;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;

class LandController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $lands = Land::with('farmer')->paginate(15);
        return $this->success($lands, 'Lands retrieved successfully');
    }

    public function show($id)
    {
        $land = Land::with('farmer')->find($id);
        
        if (!$land) {
            return $this->error('Land not found', [], 404);
        }

        return $this->success($land, 'Land retrieved successfully');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'farmer_id' => 'required|exists:farmers,id',
            'survey_number' => 'required|string|unique:lands',
            'area' => 'required|numeric',
            'land_type' => 'required|string',
            'soil_type' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation Error', $validator->errors(), 422);
        }

        $land = Land::create($request->all());

        return $this->success($land, 'Land created successfully', 201);
    }

    public function update(Request $request, $id)
    {
        $land = Land::find($id);

        if (!$land) {
            return $this->error('Land not found', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'farmer_id' => 'exists:farmers,id',
            'survey_number' => 'string|unique:lands,survey_number,' . $land->id,
            'area' => 'numeric',
            'land_type' => 'string',
            'soil_type' => 'string',
            'latitude' => 'numeric',
            'longitude' => 'numeric',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation Error', $validator->errors(), 422);
        }

        $land->update($request->all());

        return $this->success($land, 'Land updated successfully');
    }

    public function destroy($id)
    {
        $land = Land::find($id);

        if (!$land) {
            return $this->error('Land not found', [], 404);
        }

        $land->delete();

        return $this->success([], 'Land deleted successfully');
    }
}
