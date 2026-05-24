<?php

namespace App\Services;

class YieldPredictionService
{
    /**
     * Predict yield, profit, and risk based on farming inputs.
     */
    public function predict(array $data): array
    {
        $ndvi = (float) ($data['ndvi_score'] ?? 0.5);
        $area = (float) ($data['land_area'] ?? 1.0);
        $crop = $data['crop_type'] ?? 'Wheat';
        $soil = $data['soil_type'] ?? 'Loam';
        $irrigation = $data['irrigation_type'] ?? 'Rainfed';
        $weather = $data['weather_condition'] ?? 'Sunny';

        // 1. Base Yield Calculation (Quintals per Acre)
        // Values vary by crop type
        $baseYields = [
            'Wheat' => 20,
            'Rice' => 25,
            'Maize' => 30,
            'Sugarcane' => 350,
            'Cotton' => 10,
            'Vegetables' => 80
        ];
        $baseYield = $baseYields[$crop] ?? 15;

        // 2. Modifiers
        $modifiers = 1.0;
        
        // NDVI Modifier (Strongly correlated)
        // 0.8+ is excellent, 0.3 is poor
        $modifiers *= ($ndvi * 1.5);

        // Irrigation Modifier
        if ($irrigation === 'Borewell' || $irrigation === 'Canal') {
            $modifiers *= 1.2;
        }

        // Soil Modifier
        $soilModifiers = ['Loam' => 1.2, 'Black Cotton' => 1.1, 'Clay' => 0.9, 'Sandy' => 0.7];
        $modifiers *= ($soilModifiers[$soil] ?? 1.0);

        // Weather Modifier
        $weatherModifiers = ['Sunny' => 1.1, 'Partly Cloudy' => 1.0, 'Cloudy' => 0.9, 'Rainy' => 0.8, 'Stormy' => 0.5];
        $modifiers *= ($weatherModifiers[$weather] ?? 1.0);

        // Final Yield
        $expectedYield = round($baseYield * $modifiers * $area, 2);

        // 3. Profit Calculation (Estimated market price per quintal in INR)
        $prices = [
            'Wheat' => 2200,
            'Rice' => 2500,
            'Maize' => 1900,
            'Sugarcane' => 350,
            'Cotton' => 6500,
            'Vegetables' => 1500
        ];
        $pricePerUnit = $prices[$crop] ?? 2000;
        
        // Base cost per acre
        $costPerAcre = 15000;
        $totalCost = $costPerAcre * $area;
        $estimatedProfit = round(($expectedYield * $pricePerUnit) - $totalCost, 2);

        // 4. Risk Level
        $riskScore = 0;
        if ($ndvi < 0.4) $riskScore += 40;
        if ($weather === 'Stormy') $riskScore += 50;
        if ($irrigation === 'Rainfed') $riskScore += 20;
        if ($soil === 'Sandy') $riskScore += 10;

        $riskLevel = 'Low';
        if ($riskScore > 60) $riskLevel = 'High';
        elseif ($riskScore > 30) $riskLevel = 'Medium';

        // 5. AI Summary
        $summary = $this->generateSummary($ndvi, $expectedYield, $riskLevel, $weather, $irrigation);

        return [
            'expected_yield' => $expectedYield,
            'estimated_profit' => $estimatedProfit,
            'risk_level' => $riskLevel,
            'ai_summary' => $summary
        ];
    }

    private function generateSummary($ndvi, $yield, $risk, $weather, $irrigation): string
    {
        $parts = [];
        
        if ($ndvi > 0.7) {
            $parts[] = "Crop health is exceptionally high with an NDVI of $ndvi.";
        } elseif ($ndvi < 0.4) {
            $parts[] = "Warning: Low NDVI score ($ndvi) indicates potential stress or disease.";
        } else {
            $parts[] = "Vegetation health is stable.";
        }

        if ($risk === 'High') {
            $parts[] = "Risk level is CRITICAL due to adverse $weather conditions.";
        } elseif ($risk === 'Medium') {
            $parts[] = "Moderate risk detected; monitoring is advised.";
        } else {
            $parts[] = "Production conditions look favorable.";
        }

        if ($irrigation === 'Rainfed' && $weather === 'Sunny') {
            $parts[] = "Ensure moisture levels are maintained as no irrigation is active.";
        }

        $parts[] = "Projected yield of $yield quintals is realistic for current parameters.";

        return implode(' ', $parts);
    }
}
