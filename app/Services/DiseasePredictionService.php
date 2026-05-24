<?php

namespace App\Services;

class DiseasePredictionService
{
    /**
     * Analyze environmental factors and crop health to predict outbreaks.
     */
    public function predict(array $data): array
    {
        $ndvi = (float) ($data['ndvi_score'] ?? 0.5);
        $humidity = (float) ($data['humidity'] ?? 60.0);
        $temp = (float) ($data['temperature'] ?? 25.0);
        $rainfall = (float) ($data['rainfall'] ?? 0.0);
        $crop = $data['crop_type'] ?? 'Wheat';
        
        // 1. Calculate Probability & Risk Level
        $prob = 0.0;
        
        // Fungal Risk: High humidity + Low NDVI
        if ($humidity > 80 && $ndvi < 0.4) {
            $prob += 40;
        } elseif ($humidity > 70) {
            $prob += 15;
        }

        // Root Disease: Excess rainfall
        if ($rainfall > 100) {
            $prob += 30;
        }

        // Pest Risk: Heat + Dryness
        $pestRisk = 'Low';
        if ($temp > 35 && $humidity < 40) {
            $pestRisk = 'High';
            $prob += 20;
        } elseif ($temp > 30) {
            $pestRisk = 'Medium';
            $prob += 10;
        }

        // Crop Specific Adjustments
        if ($crop === 'Rice' && $humidity > 85) {
            $prob += 10; // Blast disease risk
        }

        // Cap probability at 100
        $prob = min(100, $prob);

        // 2. Determine Severity Level
        $severity = 'Low';
        if ($prob > 80) $severity = 'Critical';
        elseif ($prob > 60) $severity = 'High';
        elseif ($prob > 30) $severity = 'Medium';

        // 3. Generate Disease Name & Recommendation
        $disease = $this->identifyPotentialDisease($crop, $humidity, $temp, $rainfall);
        $recommendation = $this->getAiRecommendation($disease, $severity, $pestRisk);
        $prevention = $this->getPreventionSteps($disease, $pestRisk);

        return [
            'predicted_disease' => $disease,
            'outbreak_probability' => $prob,
            'pest_risk_level' => $pestRisk,
            'severity_level' => $severity,
            'ai_recommendation' => $recommendation,
            'prevention_steps' => $prevention
        ];
    }

    private function identifyPotentialDisease($crop, $humidity, $temp, $rainfall): string
    {
        if ($humidity > 80 && $rainfall > 50) return 'Late Blight (Fungal)';
        if ($humidity > 70 && $temp > 25) return 'Powdery Mildew';
        if ($temp > 35 && $humidity < 30) return 'Stem Borer (Pest)';
        if ($rainfall > 150) return 'Root Rot';
        
        return 'Standard Crop Stress';
    }

    private function getAiRecommendation($disease, $severity, $pestRisk): string
    {
        if ($severity === 'Critical') {
            return "EMERGENCY: Immediate quarantine of affected zone required. Apply professional grade treatment within 12 hours.";
        }
        
        if ($pestRisk === 'High') {
            return "High pest activity detected. Deploy pheromone traps and consider biological control measures.";
        }

        return "Conditions are moderately favorable for $disease. Increase monitoring frequency to twice daily.";
    }

    private function getPreventionSteps($disease, $pestRisk): string
    {
        $steps = [
            "Maintain optimal soil drainage.",
            "Remove weeds which serve as secondary hosts.",
            "Avoid overhead irrigation during high humidity periods."
        ];

        if ($pestRisk === 'High') {
            $steps[] = "Introduce beneficial insects (e.g., ladybugs).";
        }

        return implode("\n", $steps);
    }
}
