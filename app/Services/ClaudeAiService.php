<?php

namespace App\Services;

use Anthropic\Laravel\Facades\Anthropic;
use Illuminate\Support\Facades\Log;

class ClaudeAiService
{
    public function analyzeCropHealth(array $data): array
    {
        $prompt = $this->buildPrompt($data);

        try {
            $response = Anthropic::messages()->create([
                'model'      => config('services.anthropic.model'),
                'max_tokens' => (int) config('services.anthropic.max_tokens'),
                'messages'   => [
                    ['role' => 'user', 'content' => $prompt]
                ],
            ]);

            $rawText = $response->content[0]->text;
            return $this->parseResponse($rawText);

        } catch (\Exception $e) {
            Log::error('Claude API Error: ' . $e->getMessage());
            throw new \Exception('AI service unavailable. Please try again.');
        }
    }

    private function buildPrompt(array $data): string
    {
        $ndviLabel = $data['ndvi_score'] < 0.3 ? 'Poor'
            : ($data['ndvi_score'] < 0.6 ? 'Fair' : 'Healthy');

        return "You are AgriTrek AI, an expert agricultural advisor specializing in Indian farming conditions.

Farmer's Details:
- Crop Type: {$data['crop_type']}
- Soil Type: {$data['soil_type']}
- Current Season: {$data['season']}
- District: {$data['district']}
- NDVI Score: {$data['ndvi_score']} ({$ndviLabel} crop health)
- Problem Severity: {$data['severity']}
- Problem Description: {$data['problem_description']}

Provide a structured response with EXACTLY these 4 sections using these exact headers:

##DIAGNOSIS##
[2-3 sentences identifying the likely problem]

##IMMEDIATE_ACTION##
[3-4 specific actions the farmer should take this week]

##FERTILIZER_ADVICE##
[Specific fertilizer recommendations with quantities per acre]

##YIELD_IMPACT##
[Expected outcome if advice is followed, and risk if ignored]

Keep language simple and practical for Indian farmers. Give quantities in metric units. Mention local availability of products where possible.";
    }

    private function parseResponse(string $raw): array
    {
        $sections = [
            'diagnosis'        => '',
            'immediate_action' => '',
            'fertilizer_advice'=> '',
            'yield_impact'     => '',
            'full_response'    => $raw,
        ];

        $patterns = [
            'diagnosis'         => '/##DIAGNOSIS##(.*?)(?=##|$)/s',
            'immediate_action'  => '/##IMMEDIATE_ACTION##(.*?)(?=##|$)/s',
            'fertilizer_advice' => '/##FERTILIZER_ADVICE##(.*?)(?=##|$)/s',
            'yield_impact'      => '/##YIELD_IMPACT##(.*?)(?=##|$)/s',
        ];

        foreach ($patterns as $key => $pattern) {
            if (preg_match($pattern, $raw, $matches)) {
                $sections[$key] = trim($matches[1]);
            }
        }

        return $sections;
    }
}
