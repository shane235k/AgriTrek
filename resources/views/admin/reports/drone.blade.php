@extends('layouts.admin')

@section('header_title', 'Reports Engine - Drone Analytics')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    .report-card {
        border-radius: 2rem;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6 font-['Plus_Jakarta_Sans']">

    <!-- Top Hero Header Panel -->
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-green-950 via-agrigreen to-emerald-900 text-white p-8 md:p-10 shadow-xl">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        <div class="absolute -right-16 -top-16 w-72 h-72 bg-green-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-yellow-500/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-agrigold text-xs font-bold uppercase tracking-wider mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-agrigold animate-pulse"></span>
                    AgriTrek Intelligence
                </div>
                <h1 class="text-3xl md:text-4xl font-heading font-extrabold tracking-tight">Reports & Analytics Engine</h1>
                <p class="text-green-100/80 text-sm mt-2 leading-relaxed">
                    Access and export precise administrative datasets, telemetry profiles, government beneficiary enrollments, and drone vision summaries.
                </p>
            </div>
        </div>
    </div>

    <!-- Glassmorphic Tab Navigation -->
    <div class="glass-panel rounded-2xl p-2 shadow-sm flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.farmers') }}" class="px-5 py-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 text-gray-600 hover:bg-gray-100">
            <span>👨‍🌾</span> Farmers Report
        </a>
        <a href="{{ route('admin.reports.lands') }}" class="px-5 py-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 text-gray-600 hover:bg-gray-100">
            <span>🗺️</span> Land Records Report
        </a>
        <a href="{{ route('admin.reports.schemes') }}" class="px-5 py-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 text-gray-600 hover:bg-gray-100">
            <span>📜</span> Govt Schemes Report
        </a>
        <a href="{{ route('admin.reports.drone') }}" class="px-5 py-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 bg-agrigreen text-white shadow-md">
            <span>🚁</span> Drone Analytics Report
        </a>
        <a href="{{ route('admin.reports.clusters') }}" class="px-5 py-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 text-gray-600 hover:bg-gray-100">
            <span>📡</span> Trajectory Clusters Report
        </a>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach([
            ['label'=>'Total Drone Feeds', 'value'=>$stats['total'],    'icon'=>'🚁', 'bg'=>'bg-emerald-50', 'border'=>'border-emerald-100', 'color'=>'text-emerald-700'],
            ['label'=>'Analyzed Captures',  'value'=>$stats['analyzed'], 'icon'=>'✅', 'bg'=>'bg-blue-50',    'border'=>'border-blue-100',    'color'=>'text-blue-700'],
            ['label'=>'Spectral Images',    'value'=>$stats['images'],   'icon'=>'🖼️', 'bg'=>'bg-purple-50',  'border'=>'border-purple-100',  'color'=>'text-purple-700'],
            ['label'=>'HD Video Tracks',    'value'=>$stats['videos'],   'icon'=>'🎬', 'bg'=>'bg-amber-50',   'border'=>'border-amber-100',   'color'=>'text-amber-700'],
        ] as $s)
        <div class="glass-panel report-card p-6 flex items-center gap-4 {{ $s['bg'] }} {{ $s['border'] }}">
            <div class="text-3xl shrink-0">{{ $s['icon'] }}</div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $s['label'] }}</p>
                <p class="text-2xl font-black mt-0.5" style="color: rgb(31 41 55);">{{ $s['value'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Object Detection Analytics breakdown -->
    @if(isset($objectStats) && $objectStats->isNotEmpty())
    <div class="glass-panel report-card p-6 md:p-8 bg-white">
        <h3 class="text-sm font-heading font-extrabold text-gray-400 uppercase tracking-wider mb-4">🔍 Computer Vision Detections</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($objectStats as $obj)
            <div class="bg-gray-50/50 border border-gray-100 rounded-2xl p-4 text-center hover:shadow-sm transition-all duration-200">
                <div class="text-2xl font-black text-gray-800">{{ $obj->count }}</div>
                <div class="text-xs font-bold text-gray-600 mt-1 capitalize">{{ $obj->object_type }}</div>
                <div class="text-[10px] font-bold text-emerald-600 mt-0.5 bg-emerald-50 px-2 py-0.5 rounded-full inline-block">
                    {{ number_format($obj->avg_conf, 1) }}% Confidence
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Data Preview Table Grid -->
    <div class="glass-panel report-card p-6 md:p-8 bg-white">
        <h3 class="text-lg font-heading font-extrabold text-gray-900 mb-6">Aerial Imagery Flight Logs</h3>

        <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Flight File</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Farmer Owner</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Land Khasra</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Format</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Objects Detected</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Analysis Status</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Flight Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($uploads as $u)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-800 text-xs max-w-xs truncate" title="{{ $u->original_filename }}">{{ $u->original_filename }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-semibold">{{ $u->farmer->full_name ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-700">{{ $u->land->khasra_number ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider {{ $u->file_type === 'image' ? 'bg-blue-50 text-blue-700 border border-blue-150' : 'bg-purple-50 text-purple-700 border border-purple-150' }}">
                                {{ $u->file_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 font-black">{{ $u->detectedObjects->count() }} objects</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php 
                            $sc = [
                                'pending' => 'bg-amber-50 text-amber-700 border border-amber-100',
                                'analyzed' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                'failed' => 'bg-rose-50 text-rose-700 border border-rose-100',
                                'processing' => 'bg-blue-50 text-blue-700 border border-blue-100'
                            ]; 
                            @endphp
                            <span class="text-xs px-2.5 py-1 rounded-full font-bold {{ $sc[$u->status] ?? 'bg-gray-50 text-gray-600 border border-gray-150' }}">
                                {{ ucfirst($u->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-400 font-semibold text-xs">{{ $u->upload_date->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-400 font-medium">No aerial captures uploaded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $uploads->links() }}
        </div>
    </div>

</div>
@endsection
