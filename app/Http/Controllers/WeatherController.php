<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Repositories\WeatherRepository;
use App\Services\WeatherService;
use App\Jobs\SyncWeatherDataJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function __construct(
        protected WeatherService $weatherService,
        protected WeatherRepository $repository
    ) {}

    public function dashboard(Request $request)
    {
        $district = $request->get('district');
        $data = $this->weatherService->getDashboardData($district);

        if ($request->has('sync')) {
            SyncWeatherDataJob::dispatchSync(true);
            return redirect()->route('admin.weather.dashboard', ['district' => $district])
                ->with('success', 'Weather data synchronized successfully.');
        }

        return view('admin.weather.dashboard', [
            'data' => $data,
            'selectedDistrict' => $district ?? ($data['primary']?->district ?? config('weather.default_district')),
            'districts' => $data['tracked_districts'],
        ]);
    }

    public function districts()
    {
        $districts = $this->repository->getLatestPerDistrict(30);
        $farmerCounts = Farmer::selectRaw('district, COUNT(*) as total')
            ->groupBy('district')
            ->pluck('total', 'district');

        return view('admin.weather.districts', compact('districts', 'farmerCounts'));
    }

    public function analytics(Request $request)
    {
        $district = $request->get('district', config('weather.default_district'));
        $chart = $this->repository->getChartData($district, 14);
        $comparison = $this->repository->getDistrictComparison();
        $history = $this->repository->getHistory($district, 14);

        return view('admin.weather.analytics', compact('district', 'chart', 'comparison', 'history'));
    }

    public function alerts(Request $request)
    {
        $alerts = $this->repository->getActiveAlerts($request->get('district'), 50);
        $resolved = \App\Models\WeatherAlert::where('alert_status', 'resolved')
            ->latest('resolved_at')
            ->limit(20)
            ->get();

        return view('admin.weather.alerts', compact('alerts', 'resolved'));
    }

    public function history(Request $request)
    {
        $district = $request->get('district');
        $logs = $this->repository->getHistory($district, (int) $request->get('days', 30));
        $districts = $this->repository->getTrackedDistricts(30);

        return view('admin.weather.history', compact('logs', 'district', 'districts'));
    }

    public function map()
    {
        $districts = Farmer::whereNotNull('district')->distinct()->pluck('district');
        return view('admin.weather.map', compact('districts'));
    }

    public function resolveAlert(int $id)
    {
        $this->repository->resolveAlert($id);
        return back()->with('success', 'Alert marked as resolved.');
    }

    public function chartData(Request $request): JsonResponse
    {
        $district = $request->get('district');
        $days = (int) $request->get('days', 7);

        return response()->json([
            'chart' => $this->repository->getChartData($district, $days),
            'comparison' => $this->repository->getDistrictComparison(),
        ]);
    }

    public function mapOverlay(): JsonResponse
    {
        return response()->json($this->weatherService->getMapOverlayData());
    }

    public function widgetData(): JsonResponse
    {
        return response()->json($this->weatherService->getWidgetSummary());
    }
}
