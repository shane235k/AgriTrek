<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BeneficiaryScheme;
use App\Models\Farmer;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;

class SchemeController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $schemes = BeneficiaryScheme::paginate(15);
        return $this->success($schemes, 'Schemes retrieved successfully');
    }

    public function show($id)
    {
        $scheme = BeneficiaryScheme::with('farmers')->find($id);
        
        if (!$scheme) {
            return $this->error('Scheme not found', [], 404);
        }

        return $this->success($scheme, 'Scheme retrieved successfully');
    }

    public function enroll(Request $request, $id)
    {
        $scheme = BeneficiaryScheme::find($id);

        if (!$scheme) {
            return $this->error('Scheme not found', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'farmer_id' => 'required|exists:farmers,id'
        ]);

        if ($validator->fails()) {
            return $this->error('Validation Error', $validator->errors(), 422);
        }

        if ($scheme->farmers()->where('farmer_id', $request->farmer_id)->exists()) {
            return $this->error('Farmer is already enrolled in this scheme', [], 400);
        }

        $scheme->farmers()->attach($request->farmer_id, ['status' => 'Pending']);

        return $this->success([], 'Farmer enrolled successfully', 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $scheme = BeneficiaryScheme::find($id);

        if (!$scheme) {
            return $this->error('Scheme not found', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'farmer_id' => 'required|exists:farmers,id',
            'status' => 'required|string|in:Pending,Approved,Rejected'
        ]);

        if ($validator->fails()) {
            return $this->error('Validation Error', $validator->errors(), 422);
        }

        if (!$scheme->farmers()->where('farmer_id', $request->farmer_id)->exists()) {
            return $this->error('Farmer is not enrolled in this scheme', [], 400);
        }

        $scheme->farmers()->updateExistingPivot($request->farmer_id, ['status' => $request->status]);

        return $this->success([], 'Enrollment status updated successfully');
    }
}
