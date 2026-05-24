<?php

namespace App\Http\Controllers;

use App\Models\Land;
use App\Models\YieldPrediction;
use App\Services\YieldPredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class YieldPredictionController extends Controller
{
    protected $predictionService;

    public function __construct(YieldPredictionService $predictionService)
    {
        $this->predictionService = $predictionService;
    }

    public function index(Request $request)
    {
        $lands = Land::whereHas('farmer', function($q) {
            $q->where('user_id', Auth::id());
        })->get();

        $historyQuery = YieldPrediction::where('user_id', Auth::id())->latest();

        if ($request->crop) {
            $historyQuery->where('crop_type', $request->crop);
        }

        $history = $historyQuery->paginate(10);

        // Stats for charts
        $stats = [
            'labels' => $history->pluck('created_at')->map(fn($d) => $d->format('d M'))->reverse()->values(),
            'yields' => $history->pluck('expected_yield')->reverse()->values(),
            'profits' => $history->pluck('estimated_profit')->reverse()->values(),
        ];

        return view('ai.yield-predictor', compact('lands', 'history', 'stats'));
    }

    public function predict(Request $request)
    {
        $validated = $request->validate([
            'land_id' => 'nullable|exists:lands,id',
            'crop_type' => 'required|string',
            'soil_type' => 'required|string',
            'ndvi_score' => 'required|numeric|min:0|max:1',
            'weather_condition' => 'required|string',
            'irrigation_type' => 'required|string',
            'land_area' => 'required|numeric|min:0.1',
        ]);

        $predictionData = $this->predictionService->predict($validated);

        $prediction = YieldPrediction::create(array_merge($validated, $predictionData, [
            'user_id' => Auth::id()
        ]));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'prediction' => $prediction,
                'formatted_profit' => '₹' . number_format($prediction->estimated_profit, 2)
            ]);
        }

        return back()->with('status', 'Yield prediction generated successfully!');
    }

    public function downloadReport($id)
    {
        $prediction = YieldPrediction::where('user_id', Auth::id())->findOrFail($id);
        
        // Simple text-based "report" for now as PDF engine might not be configured
        $content = "AGRITREK AI YIELD PREDICTION REPORT\n";
        $content .= "------------------------------------\n";
        $content .= "Date: " . $prediction->created_at->format('Y-m-d H:i') . "\n";
        $content .= "Crop: " . $prediction->crop_type . "\n";
        $content .= "Area: " . $prediction->land_area . " Acres\n";
        $content .= "NDVI Score: " . $prediction->ndvi_score . "\n\n";
        $content .= "RESULTS:\n";
        $content .= "Expected Yield: " . $prediction->expected_yield . " Quintals\n";
        $content .= "Estimated Profit: ₹" . number_format($prediction->estimated_profit, 2) . "\n";
        $content .= "Risk Level: " . $prediction->risk_level . "\n\n";
        $content .= "AI SUMMARY:\n" . $prediction->ai_summary . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="AgriTrek_Yield_Report_'.$id.'.txt"');
    }
}
