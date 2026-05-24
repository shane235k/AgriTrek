<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Farmer;
use App\Models\Land;
use App\Models\BeneficiaryScheme;
use App\Models\DroneUpload;
use App\Models\TrajectoryCluster;
use App\Exports\FarmersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

/**
 * ReportController
 * Syllabus: Controllers, Eloquent ORM, Query Builder,
 *           Responses (PDF download), JSON responses
 */
class ReportController extends Controller
{
    // ── FARMER REPORT ──────────────────────────────────────────────────────
    public function farmersIndex(Request $request)
    {
        $query = Farmer::with('lands', 'schemes');
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }
        $farmers   = $query->latest()->paginate(15);
        $districts = Farmer::distinct()->pluck('district')->filter();
        $totalFarmers = Farmer::count();
        $verifiedFarmers = Farmer::where('verification_status', 'verified')->count();

        return view('admin.reports.farmers', compact('farmers', 'districts', 'totalFarmers', 'verifiedFarmers'));
    }

    public function exportFarmersPdf(Request $request)
    {
        $query = Farmer::with('lands', 'schemes');
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }
        $farmers = $query->get();
        $pdf = Pdf::loadView('admin.reports.pdf.farmers', compact('farmers'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('farmers_report_' . date('Y-m-d') . '.pdf');
    }

    public function exportFarmersExcel(Request $request)
    {
        $district = $request->input('district');
        return Excel::download(new FarmersExport($district), 'farmers_report_' . date('Y-m-d') . '.xlsx');
    }

    // ── LAND REPORT ────────────────────────────────────────────────────────
    public function landsIndex(Request $request)
    {
        $lands = Land::with('farmer')
            ->when($request->land_type, fn($q) => $q->where('land_type', $request->land_type))
            ->latest()->paginate(15);

        $stats = [
            'total'      => Land::count(),
            'irrigated'  => Land::where('land_type', 'irrigated')->count(),
            'total_area' => round(Land::sum('area_in_acres'), 2),
        ];

        // Query Builder for soil type distribution
        $soilDist = DB::table('lands')
            ->select('soil_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('soil_type')
            ->groupBy('soil_type')
            ->get();

        return view('admin.reports.lands', compact('lands', 'stats', 'soilDist'));
    }

    // ── SCHEME REPORT ──────────────────────────────────────────────────────
    public function schemesIndex(Request $request)
    {
        $schemes = BeneficiaryScheme::withCount('farmers')->latest()->get();

        // Enrollment stats by status (Query Builder)
        $statusStats = DB::table('farmer_schemes')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.reports.schemes', compact('schemes', 'statusStats'));
    }

    // ── CLUSTER REPORT ─────────────────────────────────────────────────────
    public function clustersIndex(Request $request)
    {
        $clusters = TrajectoryCluster::latest()->paginate(20);

        $clusterStats = DB::table('trajectory_clusters')
            ->select('cluster_type', DB::raw('COUNT(*) as count'))
            ->groupBy('cluster_type')
            ->get();

        return view('admin.reports.clusters', compact('clusters', 'clusterStats'));
    }

    // ── DRONE REPORT ───────────────────────────────────────────────────────
    /**
     * Syllabus: Controllers, Eloquent ORM, Passing Data to Views
     */
    public function droneIndex(Request $request)
    {
        $uploads = DroneUpload::with(['farmer', 'land', 'detectedObjects'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total'    => DroneUpload::count(),
            'analyzed' => DroneUpload::where('status', 'analyzed')->count(),
            'images'   => DroneUpload::where('file_type', 'image')->count(),
            'videos'   => DroneUpload::where('file_type', 'video')->count(),
        ];

        // Objects by type (Query Builder)
        $objectStats = DB::table('detected_objects')
            ->select('object_type', DB::raw('COUNT(*) as count'), DB::raw('AVG(confidence_score) as avg_conf'))
            ->groupBy('object_type')
            ->orderByDesc('count')
            ->get();

        return view('admin.reports.drone', compact('uploads', 'stats', 'objectStats'));
    }
}

