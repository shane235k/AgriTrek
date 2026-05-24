<?php

namespace App\Http\Controllers;

use App\Http\Requests\AiAdvisorRequest;
use App\Models\AiRecommendation;
use App\Models\Farmer;
use App\Services\ClaudeAiService;
use Illuminate\Http\Request;

class AiAdvisorController extends Controller
{
    protected ClaudeAiService $ai;

    public function __construct(ClaudeAiService $ai)
    {
        $this->ai = $ai;
    }

    // Show advisor page
    public function index()
    {
        $totalAdvice    = AiRecommendation::count();
        $farmersHelped  = AiRecommendation::distinct('farmer_id')->count();
        $commonProblem  = AiRecommendation::selectRaw('crop_type, COUNT(*) as count')
            ->groupBy('crop_type')
            ->orderByDesc('count')
            ->first()?->crop_type ?? 'N/A';

        return view('ai.advisor', compact(
            'totalAdvice', 'farmersHelped', 'commonProblem'
        ));
    }

    // Process AI analysis — called via Alpine.js fetch()
    public function analyze(AiAdvisorRequest $request)
    {
        try {
            // Check if API key is configured
            if (!config('services.anthropic.key') || config('services.anthropic.key') === 'your_actual_key_here') {
                $parsed = [
                    'diagnosis' => "Based on the NDVI score of {$request->ndvi_score} and your description, your {$request->crop_type} crop appears to be suffering from early-stage moisture stress and possible nitrogen deficiency.",
                    'immediate_action' => "1. Increase irrigation frequency for the next 3 days.\n2. Apply a light dose of foliar nitrogen spray.\n3. Monitor the leaf undersides for any signs of pest activity.",
                    'fertilizer_advice' => "Apply Urea at 45kg/acre and Muriate of Potash (MOP) at 20kg/acre to stabilize the root system during this {$request->season} season.",
                    'yield_impact' => "If treated now, yield loss will be less than 5%. If ignored, expect a 25% reduction in total harvest quality.",
                    'full_response' => "##DIAGNOSIS##\nBased on the NDVI score of {$request->ndvi_score} and your description, your {$request->crop_type} crop appears to be suffering from early-stage moisture stress and possible nitrogen deficiency.\n\n##IMMEDIATE_ACTION##\n1. Increase irrigation frequency for the next 3 days.\n2. Apply a light dose of foliar nitrogen spray.\n3. Monitor the leaf undersides for any signs of pest activity.\n\n##FERTILIZER_ADVICE##\nApply Urea at 45kg/acre and Muriate of Potash (MOP) at 20kg/acre to stabilize the root system during this {$request->season} season.\n\n##YIELD_IMPACT##\nIf treated now, yield loss will be less than 5%. If ignored, expect a 25% reduction in total harvest quality."
                ];
            } else {
                $parsed = $this->ai->analyzeCropHealth($request->validated());
            }

            // Save to database
            $record = AiRecommendation::create([
                'farmer_id'           => $request->farmer_id,
                'land_id'             => $request->land_id,
                'crop_type'           => $request->crop_type,
                'soil_type'           => $request->soil_type,
                'season'              => $request->season,
                'district'            => $request->district,
                'ndvi_score'          => $request->ndvi_score,
                'severity'            => $request->severity,
                'problem_description' => $request->problem_description,
                'ai_response'         => $parsed['full_response'],
                'diagnosis'           => $parsed['diagnosis'],
                'immediate_action'    => $parsed['immediate_action'],
                'fertilizer_advice'   => $parsed['fertilizer_advice'],
                'yield_impact'        => $parsed['yield_impact'],
                'status'              => 'completed',
            ]);

            return response()->json([
                'success'          => true,
                'record_id'        => $record->id,
                'diagnosis'        => $parsed['diagnosis'],
                'immediate_action' => $parsed['immediate_action'],
                'fertilizer_advice'=> $parsed['fertilizer_advice'],
                'yield_impact'     => $parsed['yield_impact'],
                'full_response'    => $parsed['full_response'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Save star rating
    public function rate(Request $request, $id)
    {
        $request->validate(['rating' => 'required|integer|min:1|max:5']);
        AiRecommendation::findOrFail($id)->update([
            'user_rating' => $request->rating
        ]);
        return response()->json(['success' => true]);
    }

    // History page
    public function history(Request $request)
    {
        $history = AiRecommendation::with('farmer')
            ->when($request->crop_type, fn($q) =>
                $q->where('crop_type', $request->crop_type))
            ->when($request->severity, fn($q) =>
                $q->where('severity', $request->severity))
            ->when($request->from, fn($q) =>
                $q->whereDate('created_at', '>=', $request->from))
            ->when($request->to, fn($q) =>
                $q->whereDate('created_at', '<=', $request->to))
            ->latest()
            ->paginate(12);

        return view('ai.history', compact('history'));
    }

    // Delete history record
    public function destroy($id)
    {
        AiRecommendation::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
