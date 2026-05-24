<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\BeneficiaryScheme;
use Illuminate\Support\Facades\DB;
use App\Traits\ApiResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function stats()
    {
        $stats = [
            'totalFarmers' => Farmer::count(),
            'totalLandArea' => Land::sum('area'),
            'totalSchemes' => BeneficiaryScheme::count(),
            'activeBeneficiaries' => DB::table('farmer_scheme')->where('status', 'Approved')->count()
        ];

        return $this->success($stats, 'Dashboard stats retrieved successfully');
    }
}
