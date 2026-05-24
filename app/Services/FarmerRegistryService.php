<?php

namespace App\Services;

use App\Models\Farmer;
use Illuminate\Support\Str;

class FarmerRegistryService
{
    /**
     * Generate a unique digital farmer ID.
     * Format: AGR-{YEAR}-{RANDOM_6_DIGITS}
     */
    public function generateFarmerId(): string
    {
        do {
            $id = 'AGR-' . date('Y') . '-' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (Farmer::where('unique_farmer_id', $id)->exists());

        return $id;
    }

    /**
     * Generate AI-based farmer profile insights.
     */
    public function generateAiInsights(Farmer $farmer): array
    {
        $insights = [];
        
        // Logic based on experience and crops
        if ($farmer->farming_experience > 10) {
            $insights[] = "Master Farmer status: High potential for mentoring in " . ($farmer->primary_crop ?? 'regional crops');
        }

        if ($farmer->annual_income < 200000) {
            $insights[] = "Priority eligible for Low-Income Assistance Program (LIAP).";
        }

        if (Str::contains(strtolower($farmer->farming_type), 'organic')) {
            $insights[] = "Sustainable farming profile: Eligible for Green Carbon Credits.";
        } else {
            $insights[] = "Suggestion: Transition to advanced irrigation to boost " . ($farmer->primary_crop ?? 'yield') . " by 15%.";
        }

        return $insights;
    }

    /**
     * Auto-detect scheme eligibility.
     */
    public function detectEligibility(Farmer $farmer): array
    {
        $eligibleSchemes = [];
        
        if ($farmer->annual_income < 500000) {
            $eligibleSchemes[] = "PM-KISAN Nidhi";
        }

        if ($farmer->farming_experience < 2) {
            $eligibleSchemes[] = "New Farmer Onboarding Subsidy";
        }

        if ($farmer->state === 'Punjab' || $farmer->state === 'Haryana') {
            $eligibleSchemes[] = "Stubble Management Incentive";
        }

        return $eligibleSchemes;
    }

    /**
     * Simulated OCR extraction from document.
     */
    public function performOcr(string $documentPath): array
    {
        // In a real scenario, integrate with AWS Textract, Google Vision API, or Tesseract
        return [
            'extracted_name' => 'Auto-Extracted Name',
            'extracted_id' => 'XXXX-XXXX-XXXX',
            'confidence_score' => 98.4
        ];
    }

    /**
     * Duplicate detection based on Aadhaar or Mobile.
     */
    public function detectDuplicates(string $aadhaar, string $mobile): bool
    {
        return Farmer::where('aadhaar_number', $aadhaar)
            ->orWhere('phone', $mobile)
            ->exists();
    }
}
