<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\BeneficiaryScheme;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

use App\Services\DashboardService;

class AdminController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function dashboard(Request $request)
    {
        $refresh = $request->has('refresh');
        $analytics = $this->dashboardService->getAnalytics($refresh);

        return view('admin.dashboard', compact('analytics'));
    }
}
