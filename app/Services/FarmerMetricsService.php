<?php

namespace App\Services;

use App\Models\Land;
use App\Models\LandTelemetry;

/**
 * Derives land health / NDVI-style metrics from farmer telemetry for dashboards and disease AI.
 */
class FarmerMetricsService
{
    /**
     * NDVI-style score (0.00–1.00) from NPK + moisture telemetry.
     */
    public function ndviFromTelemetry(LandTelemetry $telemetry): float
    {
        $npkAvg = ($telemetry->nitrogen_level + $telemetry->phosphorus_level + $telemetry->potassium_level) / 3;
        $health = $telemetry->health_score ?? min(100, max(20, (int) round($npkAvg)));
        $moisture = $telemetry->moisture_level ?? 50;

        $score = ($health * 0.6 + $moisture * 0.4) / 100;

        return round(max(0.15, min(0.95, $score)), 2);
    }

    /**
     * Suggested disease-prediction inputs from land + latest telemetry + district weather.
     */
    public function diseaseInputSuggestions(Land $land): array
    {
        $telemetry = $land->telemetries()->latest()->first();
        $farmer = $land->farmer;

        $ndvi = (float) ($land->ndvi_score > 0 ? $land->ndvi_score : 0.55);
        if ($telemetry) {
            $ndvi = $this->ndviFromTelemetry($telemetry);
        }

        $humidity = 62;
        $temperature = 28;
        $rainfall = 80;

        if ($farmer && $farmer->district) {
            $weather = \App\Models\WeatherLog::where('district', $farmer->district)->latest('recorded_at')->first();
            if ($weather) {
                $humidity = (float) ($weather->humidity ?? $humidity);
                $temperature = (float) ($weather->temperature ?? $temperature);
                $rainfall = (float) ($weather->rainfall ?? $rainfall);
            }
        } elseif ($telemetry) {
            $humidity = min(95, max(35, (int) $telemetry->moisture_level + 15));
            $temperature = 24 + (int) round((100 - $telemetry->moisture_level) / 10);
        }

        return [
            'crop_type' => $land->current_crop ?? $land->primary_crop ?? $farmer?->primary_crop ?? 'Wheat',
            'ndvi_score' => $ndvi,
            'humidity' => $humidity,
            'temperature' => $temperature,
            'rainfall' => $rainfall,
            'soil_type' => $land->soil_type ?? 'Loamy',
        ];
    }

    /**
     * Recalculate farmer sustainability score from lands + telemetry.
     */
    public function refreshFarmerSustainabilityScore(\App\Models\Farmer $farmer): void
    {
        $lands = $farmer->lands()->with('telemetries')->get();
        if ($lands->isEmpty()) {
            return;
        }

        $scores = [];
        foreach ($lands as $land) {
            $telemetry = $land->telemetries->last();
            if ($telemetry) {
                $scores[] = (int) (($telemetry->health_score ?? 50) + ($telemetry->moisture_level ?? 50)) / 2;
            } elseif ($land->ndvi_score > 0) {
                $scores[] = (int) round($land->ndvi_score * 100);
            }
        }

        if (!empty($scores)) {
            $farmer->update(['sustainability_score' => (int) round(array_sum($scores) / count($scores))]);
        }
    }
}
