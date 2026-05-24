<?php

namespace App\Repositories;

use App\Models\Farmer;
use App\Models\WeatherAlert;
use App\Models\WeatherLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class WeatherRepository
{
    public function getTrackedDistricts(int $limit = 15): array
    {
        $fromFarmers = Farmer::whereNotNull('district')
            ->where('district', '!=', '')
            ->selectRaw('district, COUNT(*) as farmer_count')
            ->groupBy('district')
            ->orderByDesc('farmer_count')
            ->limit($limit)
            ->pluck('district')
            ->toArray();

        if (!empty($fromFarmers)) {
            return $fromFarmers;
        }

        return array_slice(array_keys(config('weather.district_coordinates', [])), 0, $limit);
    }

    public function storeLog(array $data): WeatherLog
    {
        return WeatherLog::create($data);
    }

    public function getLatestByDistrict(?string $district = null): ?WeatherLog
    {
        $query = WeatherLog::query()->latest('recorded_at');

        if ($district) {
            $query->where('district', $district);
        }

        return $query->first();
    }

    public function getLatestPerDistrict(int $limit = 12): Collection
    {
        $ids = WeatherLog::select(DB::raw('MAX(id) as id'))
            ->groupBy('district')
            ->pluck('id');

        return WeatherLog::whereIn('id', $ids)
            ->orderByDesc('recorded_at')
            ->limit($limit)
            ->get();
    }

    public function getHistory(?string $district = null, int $days = 7): Collection
    {
        $query = WeatherLog::where('recorded_at', '>=', now()->subDays($days))
            ->orderBy('recorded_at');

        if ($district) {
            $query->where('district', $district);
        }

        return $query->get();
    }

    public function getActiveAlerts(?string $district = null, int $limit = 20): Collection
    {
        $query = WeatherAlert::active()->latest();

        if ($district) {
            $query->where('district', $district);
        }

        return $query->limit($limit)->get();
    }

    public function createAlert(array $data): WeatherAlert
    {
        return WeatherAlert::create($data);
    }

    public function alertExistsRecently(string $district, string $type, int $hours = 6): bool
    {
        return WeatherAlert::where('district', $district)
            ->where('alert_type', $type)
            ->where('alert_status', 'active')
            ->where('created_at', '>=', now()->subHours($hours))
            ->exists();
    }

    public function resolveAlert(int $id): bool
    {
        $alert = WeatherAlert::find($id);
        if (!$alert) {
            return false;
        }
        $alert->resolve();
        return true;
    }

    public function getChartData(?string $district = null, int $days = 7): array
    {
        $history = $this->getHistory($district, $days);

        return [
            'labels' => $history->map(fn ($l) => $l->recorded_at->format('M d H:i'))->values()->toArray(),
            'temperature' => $history->pluck('temperature')->map(fn ($v) => (float) $v)->values()->toArray(),
            'humidity' => $history->pluck('humidity')->map(fn ($v) => (float) $v)->values()->toArray(),
            'rainfall' => $history->pluck('rainfall')->map(fn ($v) => (float) $v)->values()->toArray(),
            'uv_index' => $history->pluck('uv_index')->map(fn ($v) => (float) $v)->values()->toArray(),
            'wind_speed' => $history->pluck('wind_speed')->map(fn ($v) => (float) $v)->values()->toArray(),
        ];
    }

    public function getDistrictComparison(): Collection
    {
        $ids = WeatherLog::select(DB::raw('MAX(id) as id'))
            ->where('recorded_at', '>=', now()->subHours(3))
            ->groupBy('district')
            ->pluck('id');

        return WeatherLog::whereIn('id', $ids)->orderBy('district')->get();
    }

    public function getRiskSummary(): array
    {
        $latest = $this->getLatestPerDistrict(50);

        $counts = ['low' => 0, 'medium' => 0, 'high' => 0, 'critical' => 0];
        foreach ($latest as $log) {
            $level = strtolower($log->risk_level ?? 'low');
            if (isset($counts[$level])) {
                $counts[$level]++;
            }
        }

        return $counts;
    }
}
