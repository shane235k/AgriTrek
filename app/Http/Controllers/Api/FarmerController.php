<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;

class FarmerController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $farmers = Farmer::paginate(15);
        return $this->success($farmers, 'Farmers retrieved successfully');
    }

    public function show($id)
    {
        $farmer = Farmer::with('lands')->find($id);
        
        if (!$farmer) {
            return $this->error('Farmer not found', [], 404);
        }

        return $this->success($farmer, 'Farmer retrieved successfully');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:farmers',
            'address' => 'required|string',
            'state' => 'required|string',
            'district' => 'required|string',
            'pincode' => 'required|string|max:10',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation Error', $validator->errors(), 422);
        }

        $farmer = Farmer::create($request->all());

        return $this->success($farmer, 'Farmer created successfully', 201);
    }

    public function update(Request $request, $id)
    {
        $farmer = Farmer::find($id);

        if (!$farmer) {
            return $this->error('Farmer not found', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'phone' => 'string|max:20|unique:farmers,phone,' . $farmer->id,
            'address' => 'string',
            'state' => 'string',
            'district' => 'string',
            'pincode' => 'string|max:10',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation Error', $validator->errors(), 422);
        }

        $farmer->update($request->all());

        return $this->success($farmer, 'Farmer updated successfully');
    }

    public function destroy($id)
    {
        $farmer = Farmer::find($id);

        if (!$farmer) {
            return $this->error('Farmer not found', [], 404);
        }

        $farmer->delete();

        return $this->success([], 'Farmer deleted successfully');
    }
}
