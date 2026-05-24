<?php

namespace App\Services;

use App\Models\WeatherLog;
use App\Repositories\WeatherRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    public function __construct(
        protected WeatherRepository $repository
    ) {}

    public function syncAllDistricts(bool $force = false): int
    {
        $districts = $this->repository->getTrackedDistricts(
            config('weather.sync_district_limit', 15)
        );

        $synced = 0;
        foreach ($districts as $district) {
            try {
                $this->syncDistrict($district, $force);
                $synced++;
            } catch (\Throwable $e) {
                Log::error("Weather sync failed for {$district}", ['error' => $e->getMessage()]);
            }
        }

        Cache::forget('weather_dashboard_summary');
        Cache::forget('admin_dashboard_premium_analytics');

        return $synced;
    }

    /**
     * Fetch and store weather for exact coordinates (farmer farm location).
     */
    public function syncCoordinates(float $lat, float $lon, string $label, bool $force = false): WeatherLog
    {
        $cacheKey = 'weather_coords_' . round($lat, 4) . '_' . round($lon, 4);

        if (!$force && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $url = "https://api.open-meteo.com/v1/forecast";
            $response = Http::timeout(10)->retry(2, 500)->get($url, [
                'latitude' => $lat,
                'longitude' => $lon,
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m,pressure_msl,cloud_cover',
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,sunrise,sunset,uv_index_max,rain_sum,precipitation_probability_max',
                'timezone' => 'auto',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current'] ?? [];
                $daily = $data['daily'] ?? [];

                $temp = $current['temperature_2m'] ?? 28;
                $humidity = $current['relative_humidity_2m'] ?? 65;
                $windSpeed = $current['wind_speed_10m'] ?? 10;
                $pressure = $current['pressure_msl'] ?? 1013;
                $cloudCover = $current['cloud_cover'] ?? 20;
                $wmoCode = $current['weather_code'] ?? 0;

                $rainProb = $daily['precipitation_probability_max'][0] ?? 0;
                $rainfall = $daily['rain_sum'][0] ?? 0;
                $uvIndex = $daily['uv_index_max'][0] ?? 5;

                $condition = $this->wmoCodeToCondition($wmoCode);
                $icon = $this->wmoCodeToEmoji($wmoCode);

                $sunriseStr = $daily['sunrise'][0] ?? null;
                $sunsetStr = $daily['sunset'][0] ?? null;

                $sunrise = $sunriseStr ? \Carbon\Carbon::parse($sunriseStr) : now()->setTime(6, 15);
                $sunset = $sunsetStr ? \Carbon\Carbon::parse($sunsetStr) : now()->setTime(18, 45);

                $forecastDaily = [];
                for ($i = 0; $i < min(7, count($daily['time'] ?? [])); $i++) {
                    $dayWmo = $daily['weather_code'][$i] ?? 0;
                    $forecastDaily[] = [
                        'date' => $daily['time'][$i],
                        'label' => date('D', strtotime($daily['time'][$i])),
                        'temp_min' => round($daily['temperature_2m_min'][$i] ?? 20, 1),
                        'temp_max' => round($daily['temperature_2m_max'][$i] ?? 30, 1),
                        'temp_avg' => round((($daily['temperature_2m_min'][$i] ?? 20) + ($daily['temperature_2m_max'][$i] ?? 30)) / 2, 1),
                        'humidity' => $humidity,
                        'rainfall' => round($daily['rain_sum'][$i] ?? 0, 1),
                        'rain_probability' => round($daily['precipitation_probability_max'][$i] ?? 0, 0),
                        'icon' => $this->wmoCodeToEmoji($dayWmo),
                    ];
                }

                $processed = [
                    'district' => $label,
                    'lat' => $lat,
                    'lon' => $lon,
                    'temperature' => $temp,
                    'humidity' => $humidity,
                    'rainfall' => $rainfall,
                    'rain_probability' => $rainProb,
                    'uv_index' => $uvIndex,
                    'wind_speed' => $windSpeed,
                    'pressure' => $pressure,
                    'cloud_coverage' => $cloudCover,
                    'condition' => $condition,
                    'icon' => $icon,
                    'sunrise' => $sunrise,
                    'sunset' => $sunset,
                    'forecast_daily' => $forecastDaily,
                ];

                $riskLevel = $this->calculateRiskLevel($processed);
                $cropRisk = $this->calculateCropRiskScore($processed);

                $log = $this->repository->storeLog([
                    'district' => $label,
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'temperature' => $temp,
                    'humidity' => $humidity,
                    'rainfall' => $rainfall,
                    'rain_probability' => $rainProb,
                    'uv_index' => $uvIndex,
                    'wind_speed' => $windSpeed,
                    'pressure' => $pressure,
                    'cloud_coverage' => $cloudCover,
                    'weather_condition' => $condition,
                    'weather_icon' => $icon,
                    'sunrise_at' => $sunrise,
                    'sunset_at' => $sunset,
                    'risk_level' => $riskLevel,
                    'crop_risk_score' => $cropRisk,
                    'forecast_data' => $forecastDaily,
                    'ai_insights' => $this->generateAiInsights($processed),
                    'recorded_at' => now(),
                ]);

                $this->generateAlerts($log, $processed);
                Cache::put($cacheKey, $log, config('weather.cache_ttl', 3600));

                return $log;
            }
        } catch (\Throwable $e) {
            Log::error("Open-Meteo sync failed: " . $e->getMessage());
        }

        return $this->syncCoordinatesFallback($lat, $lon, $label);
    }

    public function syncDistrict(string $district, bool $force = false): WeatherLog
    {
        $cacheKey = "weather_district_{$district}";

        if (!$force && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $coords = $this->resolveCoordinates($district);
        $log = $this->syncCoordinates($coords['lat'], $coords['lon'], $district, $force);

        Cache::put($cacheKey, $log, config('weather.cache_ttl', 3600));

        return $log;
    }

    protected function wmoCodeToCondition(int $code): string
    {
        return match ($code) {
            0 => 'Clear sky',
            1, 2, 3 => 'Partly cloudy',
            45, 48 => 'Foggy',
            51, 53, 55 => 'Drizzle',
            61, 63, 65 => 'Rainy',
            71, 73, 75 => 'Snowy',
            80, 81, 82 => 'Rain showers',
            95 => 'Thunderstorm',
            96, 99 => 'Severe Thunderstorm',
            default => 'Clear',
        };
    }

    protected function wmoCodeToEmoji(int $code): string
    {
        return match ($code) {
            0 => '☀️',
            1, 2, 3 => '🌤️',
            45, 48 => '🌫️',
            51, 53, 55 => '🌧️',
            61, 63, 65 => '🌧️',
            71, 73, 75 => '❄️',
            80, 81, 82 => '🌧️',
            95, 96, 99 => '⛈️',
            default => '🌤️',
        };
    }

    protected function syncCoordinatesFallback(float $lat, float $lon, string $label): WeatherLog
    {
        $coords = ['lat' => $lat, 'lon' => $lon];
        $current = $this->mockCurrentWeather($lat, $lon);
        $forecast = $this->mockForecast();
        $processed = $this->processWeatherData($label, $coords, $current, $forecast);
        $riskLevel = $this->calculateRiskLevel($processed);
        $cropRisk = $this->calculateCropRiskScore($processed);

        return $this->repository->storeLog([
            'district' => $label,
            'latitude' => $lat,
            'longitude' => $lon,
            'temperature' => $processed['temperature'],
            'humidity' => $processed['humidity'],
            'rainfall' => $processed['rainfall'],
            'rain_probability' => $processed['rain_probability'],
            'uv_index' => $processed['uv_index'],
            'wind_speed' => $processed['wind_speed'],
            'pressure' => $processed['pressure'],
            'cloud_coverage' => $processed['cloud_coverage'],
            'weather_condition' => $processed['condition'],
            'weather_icon' => $this->iconToEmoji($processed['icon']),
            'sunrise_at' => $processed['sunrise'],
            'sunset_at' => $processed['sunset'],
            'risk_level' => $riskLevel,
            'crop_risk_score' => $cropRisk,
            'forecast_data' => $processed['forecast_daily'],
            'ai_insights' => $this->generateAiInsights($processed),
            'recorded_at' => now(),
        ]);
    }

    public function getDashboardData(?string $district = null): array
    {
        return Cache::remember('weather_dashboard_summary', 300, function () use ($district) {
            $selected = $district ?? config('weather.default_district');
            $primary = $this->repository->getLatestByDistrict($selected)
                ?? $this->repository->getLatestByDistrict();

            if (!$primary) {
                $primary = $this->syncDistrict($selected, true);
            }

            return [
                'primary' => $primary,
                'districts' => $this->repository->getLatestPerDistrict(12),
                'alerts' => $this->repository->getActiveAlerts(null, 8),
                'risk_summary' => $this->repository->getRiskSummary(),
                'chart' => $this->repository->getChartData($primary?->district ?? $selected, 7),
                'comparison' => $this->repository->getDistrictComparison(),
                'ai_insights' => $primary?->ai_insights ?? [],
                'tracked_districts' => $this->repository->getTrackedDistricts(),
            ];
        });
    }

    public function getMapOverlayData(): array
    {
        return $this->repository->getLatestPerDistrict(30)->map(function (WeatherLog $log) {
            return [
                'district' => $log->district,
                'lat' => (float) $log->latitude,
                'lng' => (float) $log->longitude,
                'temperature' => (float) $log->temperature,
                'humidity' => (float) $log->humidity,
                'rainfall' => (float) $log->rainfall,
                'risk_level' => $log->risk_level,
                'condition' => $log->weather_condition,
                'icon' => $log->weather_icon,
                'crop_risk' => (float) $log->crop_risk_score,
            ];
        })->values()->toArray();
    }

    public function getWidgetSummary(): array
    {
        $latest = $this->repository->getLatestByDistrict()
            ?? $this->repository->getLatestPerDistrict(1)->first();

        if (!$latest) {
            return $this->emptyWidgetSummary();
        }

        $forecast = $latest->forecast_data ?? [];
        $todayRain = collect($forecast)->first()['rain_probability'] ?? $latest->rain_probability ?? 0;

        return [
            'district' => $latest->district,
            'temperature' => round($latest->temperature, 1),
            'humidity' => round($latest->humidity, 0),
            'uv_index' => round($latest->uv_index, 1),
            'condition' => $latest->weather_condition,
            'icon' => $latest->weather_icon,
            'rain_probability' => round($todayRain, 0),
            'risk_level' => ucfirst($latest->risk_level ?? 'low'),
            'crop_risk_score' => round($latest->crop_risk_score ?? 0, 0),
            'active_alerts' => $this->repository->getActiveAlerts()->count(),
            'advisories' => array_slice($latest->ai_insights ?? [], 0, 3),
            'sunrise' => $latest->sunrise_at?->format('h:i A'),
            'sunset' => $latest->sunset_at?->format('h:i A'),
        ];
    }

    protected function fetchCurrentWeather(float $lat, float $lon): array
    {
        $key = config('weather.api_key');
        if (!$key) {
            return $this->mockCurrentWeather($lat, $lon);
        }

        $response = $this->apiRequest('/data/2.5/weather', [
            'lat' => $lat,
            'lon' => $lon,
            'units' => config('weather.units', 'metric'),
            'appid' => $key,
        ]);

        return $response ?? $this->mockCurrentWeather($lat, $lon);
    }

    protected function fetchForecast(float $lat, float $lon): array
    {
        $key = config('weather.api_key');
        if (!$key) {
            return $this->mockForecast();
        }

        $response = $this->apiRequest('/data/2.5/forecast', [
            'lat' => $lat,
            'lon' => $lon,
            'units' => config('weather.units', 'metric'),
            'appid' => $key,
        ]);

        return $response ?? $this->mockForecast();
    }

    protected function apiRequest(string $endpoint, array $params, int $retries = 3): ?array
    {
        $url = rtrim(config('weather.base_url'), '/') . $endpoint;

        for ($attempt = 1; $attempt <= $retries; $attempt++) {
            try {
                $response = Http::timeout(15)->retry(2, 500)->get($url, $params);

                if ($response->successful()) {
                    return $response->json();
                }

                Log::warning('OpenWeather API error', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } catch (\Throwable $e) {
                Log::warning("OpenWeather attempt {$attempt} failed", ['error' => $e->getMessage()]);
            }

            usleep(300000 * $attempt);
        }

        return null;
    }

    protected function processWeatherData(string $district, array $coords, array $current, array $forecast): array
    {
        $main = $current['main'] ?? [];
        $wind = $current['wind'] ?? [];
        $clouds = $current['clouds']['all'] ?? 0;
        $condition = $current['weather'][0]['description'] ?? 'Clear';
        $icon = $current['weather'][0]['icon'] ?? '01d';

        $rain1h = $current['rain']['1h'] ?? $current['rain']['3h'] ?? 0;
        $dailyForecast = $this->aggregateForecast($forecast);

        $avgPop = collect($dailyForecast)->avg('rain_probability') ?? 0;

        return [
            'district' => $district,
            'lat' => $coords['lat'],
            'lon' => $coords['lon'],
            'temperature' => $main['temp'] ?? 28,
            'humidity' => $main['humidity'] ?? 65,
            'rainfall' => $rain1h,
            'rain_probability' => round(min(100, max(0, $avgPop)), 1),
            'uv_index' => $this->estimateUvIndex($clouds, $main['temp'] ?? 28),
            'wind_speed' => ($wind['speed'] ?? 3) * 3.6,
            'pressure' => $main['pressure'] ?? 1013,
            'cloud_coverage' => $clouds,
            'condition' => ucfirst($condition),
            'icon' => $icon,
            'sunrise' => isset($current['sys']['sunrise'])
                ? now()->setTimestamp($current['sys']['sunrise'])
                : now()->setTime(6, 15),
            'sunset' => isset($current['sys']['sunset'])
                ? now()->setTimestamp($current['sys']['sunset'])
                : now()->setTime(18, 45),
            'forecast_daily' => $dailyForecast,
        ];
    }

    protected function aggregateForecast(array $forecast): array
    {
        $list = $forecast['list'] ?? [];
        $grouped = [];

        foreach ($list as $item) {
            $date = date('Y-m-d', $item['dt']);
            if (!isset($grouped[$date])) {
                $grouped[$date] = [
                    'date' => $date,
                    'label' => date('D', $item['dt']),
                    'temps' => [],
                    'humidity' => [],
                    'rain' => [],
                    'pop' => [],
                    'icons' => [],
                ];
            }
            $grouped[$date]['temps'][] = $item['main']['temp'];
            $grouped[$date]['humidity'][] = $item['main']['humidity'];
            $grouped[$date]['rain'][] = $item['rain']['3h'] ?? 0;
            $grouped[$date]['pop'][] = $item['pop'] ?? 0;
            $grouped[$date]['icons'][] = $item['weather'][0]['icon'] ?? '01d';
        }

        $daily = [];
        foreach (array_slice($grouped, 0, 7, true) as $day) {
            $daily[] = [
                'date' => $day['date'],
                'label' => $day['label'],
                'temp_min' => round(min($day['temps']), 1),
                'temp_max' => round(max($day['temps']), 1),
                'temp_avg' => round(array_sum($day['temps']) / count($day['temps']), 1),
                'humidity' => round(array_sum($day['humidity']) / count($day['humidity']), 0),
                'rainfall' => round(array_sum($day['rain']), 1),
                'rain_probability' => round((max($day['pop'])) * 100, 0),
                'icon' => $day['icons'][count($day['icons']) - 1],
            ];
        }

        return $daily;
    }

    protected function estimateUvIndex(int $clouds, float $temp): float
    {
        $base = max(1, min(11, ($temp - 10) / 3));
        $cloudFactor = 1 - ($clouds / 120);
        return round(max(1, min(11, $base * $cloudFactor)), 1);
    }

    protected function generateAlerts(WeatherLog $log, array $data): void
    {
        $t = config('weather.thresholds');
        $checks = [
            ['type' => 'heavy_rain', 'severity' => 'high', 'condition' => $data['rainfall'] >= $t['heavy_rain_mm'], 'message' => "Heavy rainfall ({$data['rainfall']}mm) detected in {$log->district}. Delay field operations."],
            ['type' => 'flood', 'severity' => 'critical', 'condition' => $data['rainfall'] >= $t['flood_rain_mm'] || $data['rain_probability'] >= 85, 'message' => "Flood risk elevated in {$log->district}. Secure drainage channels and move equipment."],
            ['type' => 'drought', 'severity' => 'high', 'condition' => $data['temperature'] >= $t['drought_temp_c'] && $data['humidity'] <= $t['drought_humidity'], 'message' => "Drought conditions forming in {$log->district}. Increase irrigation scheduling."],
            ['type' => 'heatwave', 'severity' => 'high', 'condition' => $data['temperature'] >= $t['heatwave_temp_c'], 'message' => "Heatwave alert for {$log->district}. Protect livestock and schedule irrigation at dawn."],
            ['type' => 'high_uv', 'severity' => 'medium', 'condition' => $data['uv_index'] >= $t['high_uv'], 'message' => "High UV index ({$data['uv_index']}) in {$log->district}. Limit midday field exposure."],
            ['type' => 'strong_wind', 'severity' => 'medium', 'condition' => $data['wind_speed'] >= $t['strong_wind_kmh'], 'message' => "Strong winds ({$data['wind_speed']} km/h) in {$log->district}. Secure greenhouse structures."],
            ['type' => 'storm', 'severity' => 'critical', 'condition' => $data['wind_speed'] >= $t['storm_wind_kmh'] || str_contains(strtolower($data['condition']), 'thunder'), 'message' => "Storm warning for {$log->district}. Suspend aerial drone operations immediately."],
            ['type' => 'crop_risk', 'severity' => 'medium', 'condition' => ($log->crop_risk_score ?? 0) >= 65, 'message' => "Elevated crop stress risk in {$log->district}. Review pest and disease protocols."],
        ];

        foreach ($checks as $check) {
            if ($check['condition'] && !$this->repository->alertExistsRecently($log->district, $check['type'])) {
                $this->repository->createAlert([
                    'alert_type' => $check['type'],
                    'severity' => $check['severity'],
                    'district' => $log->district,
                    'alert_message' => $check['message'],
                    'alert_status' => 'active',
                    'metadata' => ['temperature' => $data['temperature'], 'rainfall' => $data['rainfall']],
                ]);
            }
        }
    }

    public function generateAiInsights(array $data): array
    {
        $insights = [];
        $temp = $data['temperature'];
        $humidity = $data['humidity'];
        $rainProb = $data['rain_probability'];

        if ($rainProb >= 70) {
            $insights[] = [
                'type' => 'irrigation',
                'icon' => '💧',
                'title' => 'Reduce Irrigation',
                'message' => "Rain probability is {$rainProb}%. Skip supplemental irrigation for 24–48 hours to prevent waterlogging.",
                'priority' => 'high',
            ];
        } elseif ($rainProb < 20 && $temp > 32) {
            $insights[] = [
                'type' => 'irrigation',
                'icon' => '💧',
                'title' => 'Increase Irrigation',
                'message' => 'Low rainfall expected with high temperature. Schedule early-morning drip irrigation.',
                'priority' => 'high',
            ];
        }

        if ($humidity > 80 && $temp >= 22 && $temp <= 32) {
            $insights[] = [
                'type' => 'disease',
                'icon' => '🦠',
                'title' => 'Fungal Disease Risk',
                'message' => 'High humidity favors fungal pathogens. Apply preventive fungicide on susceptible crops.',
                'priority' => 'medium',
            ];
        }

        if ($data['uv_index'] >= 7) {
            $insights[] = [
                'type' => 'protection',
                'icon' => '🌿',
                'title' => 'Crop Sun Protection',
                'message' => 'High UV levels may stress young seedlings. Use shade nets during peak hours (11 AM–3 PM).',
                'priority' => 'medium',
            ];
        }

        if ($data['wind_speed'] >= 40) {
            $insights[] = [
                'type' => 'harvest',
                'icon' => '🌾',
                'title' => 'Harvest Advisory',
                'message' => 'Strong winds may damage mature standing crops. Complete harvest where moisture levels permit.',
                'priority' => 'high',
            ];
        }

        $insights[] = [
            'type' => 'advisory',
            'icon' => '🤖',
            'title' => 'AI Farming Recommendation',
            'message' => $this->buildCropRecommendation($data),
            'priority' => 'low',
        ];

        return $insights;
    }

    protected function buildCropRecommendation(array $data): string
    {
        if ($data['temperature'] < 15) {
            return 'Cool conditions favor wheat and mustard. Delay warm-season sowing until soil temperature rises.';
        }
        if ($data['temperature'] > 35) {
            return 'Heat stress period — prioritize mulching, micro-irrigation, and heat-tolerant varieties for standing crops.';
        }
        if ($data['rain_probability'] > 60) {
            return 'Pre-monsoon window: ideal for rice nursery preparation and organic manure application before rains.';
        }
        return 'Stable weather window detected. Optimal for fertilizer top-dressing and integrated pest management scouting.';
    }

    protected function calculateRiskLevel(array $data): string
    {
        $score = $this->calculateCropRiskScore($data);
        if ($score >= 75) return 'critical';
        if ($score >= 55) return 'high';
        if ($score >= 35) return 'medium';
        return 'low';
    }

    protected function calculateCropRiskScore(array $data): float
    {
        $t = config('weather.thresholds');
        $score = 0;

        if ($data['temperature'] >= $t['heatwave_temp_c']) $score += 25;
        elseif ($data['temperature'] >= $t['drought_temp_c']) $score += 15;

        if ($data['humidity'] <= $t['drought_humidity']) $score += 15;
        if ($data['humidity'] > 85) $score += 10;

        if ($data['rainfall'] >= $t['flood_rain_mm']) $score += 25;
        elseif ($data['rainfall'] >= $t['heavy_rain_mm']) $score += 15;

        if ($data['wind_speed'] >= $t['storm_wind_kmh']) $score += 20;
        elseif ($data['wind_speed'] >= $t['strong_wind_kmh']) $score += 10;

        if ($data['uv_index'] >= $t['high_uv']) $score += 10;
        if ($data['rain_probability'] >= 85) $score += 10;

        return min(100, round($score, 1));
    }

    protected function resolveCoordinates(string $district): array
    {
        $coords = config("weather.district_coordinates.{$district}");
        if ($coords) {
            return $coords;
        }

        $key = config('weather.api_key');
        if ($key) {
            $geo = $this->apiRequest('/geo/1.0/direct', [
                'q' => "{$district},IN",
                'limit' => 1,
                'appid' => $key,
            ]);
            if (!empty($geo[0])) {
                return ['lat' => $geo[0]['lat'], 'lon' => $geo[0]['lon']];
            }
        }

        return config('weather.district_coordinates.Pune', ['lat' => 18.5204, 'lon' => 73.8567]);
    }

    protected function mockCurrentWeather(float $lat, float $lon): array
    {
        $seed = crc32("{$lat},{$lon}") % 100;
        $temp = 22 + ($seed % 15);
        $humidity = 45 + ($seed % 40);

        return [
            'main' => ['temp' => $temp, 'humidity' => $humidity, 'pressure' => 1010 + ($seed % 10)],
            'wind' => ['speed' => 2 + ($seed % 8)],
            'clouds' => ['all' => $seed % 90],
            'weather' => [['description' => ['Sunny', 'Cloudy', 'Light rain'][$seed % 3], 'icon' => '02d']],
            'sys' => ['sunrise' => now()->setTime(6, 10)->timestamp, 'sunset' => now()->setTime(18, 40)->timestamp],
            'rain' => ['1h' => $seed > 70 ? rand(2, 15) : 0],
        ];
    }

    protected function mockForecast(): array
    {
        $list = [];
        for ($i = 0; $i < 40; $i++) {
            $list[] = [
                'dt' => now()->addHours($i * 3)->timestamp,
                'main' => ['temp' => 24 + rand(0, 12), 'humidity' => 50 + rand(0, 35)],
                'pop' => rand(0, 100) / 100,
                'rain' => ['3h' => rand(0, 5)],
                'weather' => [['icon' => '02d']],
            ];
        }
        return ['list' => $list];
    }

    protected function iconToEmoji(?string $icon): string
    {
        $code = substr((string) $icon, 0, 2);
        return match ($code) {
            '01' => '☀️',
            '02' => '🌤️',
            '03', '04' => '☁️',
            '09', '10' => '🌧️',
            '11' => '⛈️',
            '13' => '❄️',
            '50' => '🌫️',
            default => '🌤️',
        };
    }

    protected function emptyWidgetSummary(): array
    {
        return [
            'district' => config('weather.default_district'),
            'temperature' => 0,
            'humidity' => 0,
            'uv_index' => 0,
            'condition' => 'No data',
            'icon' => '01d',
            'rain_probability' => 0,
            'risk_level' => 'Low',
            'crop_risk_score' => 0,
            'active_alerts' => 0,
            'advisories' => [],
            'sunrise' => '--',
            'sunset' => '--',
        ];
    }
}
