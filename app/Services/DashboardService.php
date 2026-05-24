<?php

namespace App\Services;

use App\Models\Farmer;
use App\Models\Land;
use App\Models\BeneficiaryScheme;
use App\Models\YieldPrediction;
use App\Models\DiseasePrediction;
use App\Models\AiRecommendation;
use App\Models\WeatherLog;
use App\Models\WeatherAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\Models\Activity;

class DashboardService
{
    public function getAnalytics(bool $refresh = false): array
    {
        if ($refresh) {
            Cache::forget('admin_dashboard_premium_analytics');
        }

        return Cache::remember('admin_dashboard_premium_analytics', 300, function () {
            $ndviAvg = YieldPrediction::avg('ndvi_score');

            $allCrops = Land::whereNotNull('exact_crops')->pluck('exact_crops');
            $uniqueCrops = $allCrops->flatMap(fn ($str) => array_map('trim', explode(',', $str)))
                ->filter()
                ->unique();
            $totalCategories = $uniqueCrops->count();

            $lands = Land::whereNotNull('latitude')->whereNotNull('longitude')->with('farmer')->get();
            $landsWeather = [];
            $weatherService = app(\App\Services\WeatherService::class);

            foreach ($lands as $land) {
                try {
                    $weatherLog = $weatherService->syncCoordinates(
                        (float) $land->latitude,
                        (float) $land->longitude,
                        "Khasra {$land->khasra_number}",
                        false
                    );
                    $landsWeather[] = [
                        'land_id' => $land->id,
                        'khasra' => $land->khasra_number,
                        'area' => $land->area_in_acres,
                        'farmer_name' => $land->farmer->full_name ?? 'System',
                        'latitude' => $land->latitude,
                        'longitude' => $land->longitude,
                        'temp' => $weatherLog->temperature,
                        'humidity' => $weatherLog->humidity,
                        'condition' => $weatherLog->weather_condition,
                        'icon' => $weatherLog->weather_icon,
                        'wind' => $weatherLog->wind_speed,
                        'risk_score' => $weatherLog->crop_risk_score,
                    ];
                } catch (\Throwable $e) {
                    // Skip coordinate sync fails
                }
            }

            return [
                'farmers' => [
                    'total' => Farmer::count(),
                    'growth' => $this->calculateGrowth(Farmer::class),
                    'trend' => $this->getMonthlyTrend(Farmer::class),
                ],
                'lands' => [
                    'total' => Land::count(),
                    'area' => round((float) Land::sum('area_in_acres'), 2),
                    'zones' => Land::where('status', 'active')
                        ->whereNotNull('current_crop')
                        ->distinct()
                        ->count('current_crop'),
                    'growth' => $this->calculateGrowth(Land::class),
                ],
                'crop_stats' => [
                    'total_categories' => $totalCategories ?: 1,
                    'avg_crops_per_land' => round((float) Land::avg('crop_count'), 1) ?: 1,
                    'total_land_with_multiple_crops' => Land::where('crop_count', '>', 1)->count(),
                ],
                'disease' => [
                    'total' => DiseasePrediction::count(),
                    'critical' => DiseasePrediction::whereIn('severity_level', ['High', 'Critical'])->count(),
                    'risk_score' => round((float) (DiseasePrediction::avg('outbreak_probability') ?? 0), 1),
                ],
                'yield' => [
                    'production' => round((float) (YieldPrediction::sum('expected_yield') ?? 0), 1),
                    'confidence' => $ndviAvg ? round($ndviAvg * 100, 1) : null,
                    'seasonal' => YieldPrediction::select('crop_type', DB::raw('AVG(expected_yield) as avg_yield'))
                        ->groupBy('crop_type')
                        ->pluck('avg_yield', 'crop_type')
                        ->map(fn ($v) => round((float) $v, 1))
                        ->toArray(),
                ],
                'schemes' => [
                    'total' => BeneficiaryScheme::count(),
                    'active' => BeneficiaryScheme::where('is_active', true)->count(),
                    'enrollments' => DB::table('farmer_schemes')->count(),
                ],
                'irrigation' => $this->getIrrigationEfficiencyStats(),
                'weather' => $this->getWeatherRiskScore(),
                'charts' => $this->getChartsData(),
                'activities' => Activity::with('causer')->latest()->limit(8)->get(),
                'ai_insights' => $this->getAiInsights(),
                'lands_weather' => $landsWeather,
                'top_districts' => Farmer::selectRaw('district, COUNT(*) as total_farmers')
                    ->whereNotNull('district')
                    ->groupBy('district')
                    ->orderByDesc('total_farmers')
                    ->limit(5)
                    ->get(),
            ];
        });
    }

    private function calculateGrowth(string $modelClass): float
    {
        $currentMonthCount = $modelClass::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $previousMonthCount = $modelClass::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        if ($previousMonthCount === 0) {
            return $currentMonthCount > 0 ? 100.0 : 0.0;
        }

        return round((($currentMonthCount - $previousMonthCount) / $previousMonthCount) * 100, 1);
    }

    private function getMonthlyTrend(string $modelClass): array
    {
        $trend = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $trend[] = $modelClass::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }
        return $trend;
    }

    private function getIrrigationEfficiencyStats(): array
    {
        $lands = Land::all();
        $totalAcreage = $lands->sum('area_in_acres') ?: 1;

        $dripAcreage = $lands->where('irrigation_type', 'Drip')->sum('area_in_acres');
        $sprinklerAcreage = $lands->where('irrigation_type', 'Sprinkler')->sum('area_in_acres');
        $borewellAcreage = $lands->where('irrigation_type', 'Borewell')->sum('area_in_acres');
        $canalAcreage = $lands->where('irrigation_type', 'Canal')->sum('area_in_acres');

        $irrigatedAcreage = $dripAcreage + $sprinklerAcreage + $borewellAcreage + $canalAcreage;
        $irrigationActivityPercent = round(($irrigatedAcreage / $totalAcreage) * 100, 1);
        $efficiencyScore = round(
            ($dripAcreage * 95 + $sprinklerAcreage * 75 + $canalAcreage * 50 + $borewellAcreage * 45) / $totalAcreage,
            1
        );

        return [
            'water_usage' => null,
            'activity' => $irrigationActivityPercent,
            'efficiency' => $efficiencyScore,
            'insight' => $lands->isEmpty()
                ? 'No land records yet.'
                : "Irrigated area covers {$irrigationActivityPercent}% of registered acreage.",
        ];
    }

    private function getWeatherRiskScore(): array
    {
        $latest = WeatherLog::latest('recorded_at')->first();

        if ($latest) {
            return [
                'drought_probability' => max(0, min(100, round(
                    (($latest->temperature ?? 28) - 32) * 4 + (100 - ($latest->humidity ?? 60)) * 0.3
                ))),
                'flood_warning' => max(0, min(100, round(
                    ($latest->rainfall ?? 0) * 1.2 + ($latest->rain_probability ?? 0) * 0.5
                ))),
                'risk_level' => ucfirst($latest->risk_level ?? 'low'),
                'rainfall' => (float) ($latest->rainfall ?? 0),
                'temperature' => (float) ($latest->temperature ?? 0),
                'crop_risk_score' => (float) ($latest->crop_risk_score ?? 0),
                'active_alerts' => WeatherAlert::active()->count(),
                'district' => $latest->district,
            ];
        }

        return [
            'drought_probability' => 0,
            'flood_warning' => 0,
            'risk_level' => 'Low',
            'rainfall' => 0,
            'temperature' => 0,
            'crop_risk_score' => 0,
            'active_alerts' => 0,
            'district' => null,
        ];
    }

    private function getChartsData(): array
    {
        $months = [];
        $farmerRegistrations = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            $farmerRegistrations[] = Farmer::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        $cropStats = YieldPrediction::select('crop_type', DB::raw('SUM(expected_yield) as total_yield'))
            ->groupBy('crop_type')
            ->orderByDesc('total_yield')
            ->limit(6)
            ->get();

        $diseases = DiseasePrediction::select('predicted_disease', DB::raw('COUNT(*) as total'))
            ->whereNotNull('predicted_disease')
            ->groupBy('predicted_disease')
            ->orderByDesc('total')
            ->pluck('total', 'predicted_disease')
            ->toArray();

        $profitByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $profitByMonth[] = round((float) YieldPrediction::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('estimated_profit'), 2);
        }

        return [
            'labels' => $months,
            'registrations' => $farmerRegistrations,
            'crop_names' => $cropStats->pluck('crop_type')->toArray(),
            'crop_yields' => $cropStats->pluck('total_yield')->map(fn ($v) => round((float) $v, 1))->toArray(),
            'diseases' => [
                'labels' => array_keys($diseases),
                'values' => array_values($diseases),
            ],
            'profit_by_month' => $profitByMonth,
        ];
    }

    private function getAiInsights(): array
    {
        return AiRecommendation::latest()
            ->limit(5)
            ->get()
            ->map(fn ($rec) => [
                'title' => 'Recommendation for ' . $rec->crop_type . ($rec->district ? ' in ' . $rec->district : ''),
                'category' => $rec->severity . ' alert',
                'description' => $rec->problem_description,
                'solution' => $rec->ai_response,
                'impact' => $rec->yield_impact,
                'diagnosis' => $rec->diagnosis,
                'fertilizer' => $rec->fertilizer_advice,
            ])
            ->toArray();
    }
}
