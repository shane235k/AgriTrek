<?php

namespace App\Http\Controllers;

use App\Events\OutbreakDetectedEvent;
use App\Models\Land;
use App\Models\DiseasePrediction;
use App\Models\OutbreakAlert;
use App\Services\DiseasePredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiseaseIntelligenceController extends Controller
{
    protected $predictionService;

    public function __construct(DiseasePredictionService $predictionService)
    {
        $this->predictionService = $predictionService;
    }

    public function index()
    {
        $user = Auth::user();
        $lands = Land::whereHas('farmer', function ($q) use ($user) {
            $q->where('email', $user->email)
                ->orWhere('phone', $user->phone ?? '');
        })->get();

        $predictions = DiseasePrediction::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        $activeAlerts = OutbreakAlert::where('user_id', Auth::id())
            ->where('status', 'active')
            ->latest()
            ->get();

        // Chart Data
        $chartData = [
            'labels' => $predictions->pluck('created_at')->map(fn($d) => $d->format('d M'))->reverse()->values(),
            'probabilities' => $predictions->pluck('outbreak_probability')->reverse()->values(),
        ];

        return view('ai.disease-intelligence', compact('lands', 'predictions', 'activeAlerts', 'chartData'));
    }

    public function predict(Request $request)
    {
        $validated = $request->validate([
            'land_id' => 'nullable|exists:lands,id',
            'crop_type' => 'required|string',
            'ndvi_score' => 'required|numeric|min:0|max:1',
            'humidity' => 'required|numeric|min:0|max:100',
            'temperature' => 'required|numeric',
            'rainfall' => 'required|numeric|min:0',
            'soil_type' => 'required|string',
        ]);

        $predictionResults = $this->predictionService->predict($validated);

        $prediction = DiseasePrediction::create(array_merge($validated, $predictionResults, [
            'user_id' => Auth::id()
        ]));

        // If risk is high or critical, create an outbreak alert
        if (in_array($prediction->severity_level, ['High', 'Critical'])) {
            $alert = OutbreakAlert::create([
                'user_id' => Auth::id(),
                'land_id' => $prediction->land_id,
                'alert_type' => 'disease',
                'alert_message' => "OUTBREAK RISK: Potential {$prediction->predicted_disease} detected with " . 
                                   round($prediction->outbreak_probability) . "% probability.",
                'severity' => strtolower($prediction->severity_level),
            ]);

            // Broadcast real-time alert
            broadcast(new OutbreakDetectedEvent($alert));
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'prediction' => $prediction
            ]);
        }

        return back()->with('status', 'Disease outbreak analysis complete!');
    }

    public function resolveAlert($id)
    {
        OutbreakAlert::where('user_id', Auth::id())->where('id', $id)->update(['status' => 'resolved']);
        return back()->with('status', 'Alert marked as resolved.');
    }
}
