@extends('layouts.admin')

@section('header_title', 'Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush

@section('content')
<div class="space-y-6" x-data="{ openInsights: false }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-600">Overview from your database records only.</p>
        <a href="?refresh=1" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-agri-primary/20 bg-white text-sm font-semibold text-agri-primary hover:bg-agri-soft">
            <x-nav-icon name="refresh" class="w-4 h-4" />
            Refresh data
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Farmers</p>
            <p class="text-3xl font-heading font-bold text-agri-dark mt-1">{{ number_format($analytics['farmers']['total']) }}</p>
            <p class="text-xs text-gray-500 mt-1">MoM {{ $analytics['farmers']['growth'] >= 0 ? '+' : '' }}{{ $analytics['farmers']['growth'] }}%</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Land parcels</p>
            <p class="text-3xl font-heading font-bold text-agri-dark mt-1">{{ number_format($analytics['lands']['total']) }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ number_format($analytics['lands']['area'], 1) }} acres total</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Active schemes</p>
            <p class="text-3xl font-heading font-bold text-agri-dark mt-1">{{ number_format($analytics['schemes']['active']) }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ number_format($analytics['schemes']['enrollments']) }} enrollments</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Weather alerts</p>
            <p class="text-3xl font-heading font-bold text-agri-dark mt-1">{{ $analytics['weather']['active_alerts'] }}</p>
            <p class="text-xs text-gray-500 mt-1">
                @if($analytics['weather']['district'])
                    Latest: {{ $analytics['weather']['district'] }} ({{ $analytics['weather']['risk_level'] }} risk)
                @else
                    Sync weather from Weather Intel
                @endif
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <h3 class="text-sm font-semibold text-agri-dark mb-4">Farmer registrations (6 months)</h3>
            <div id="chart-registrations" class="h-64"></div>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <h3 class="text-sm font-semibold text-agri-dark mb-4">Top districts</h3>
            @if($analytics['top_districts']->isEmpty())
                <p class="text-sm text-gray-400 py-8 text-center">No farmer district data yet.</p>
            @else
                <ul class="space-y-2">
                    @foreach($analytics['top_districts'] as $row)
                    <li class="flex justify-between text-sm border-b border-gray-50 pb-2">
                        <span class="text-gray-700">{{ $row->district }}</span>
                        <span class="font-semibold text-agri-primary">{{ $row->total_farmers }}</span>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @if(count($analytics['charts']['crop_names']) > 0)
    <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
        <h3 class="text-sm font-semibold text-agri-dark mb-4">Expected yield by crop (from predictions)</h3>
        <div id="chart-crops" class="h-64"></div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase text-gray-500">Disease predictions</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $analytics['disease']['total'] }}</p>
            <p class="text-xs text-gray-500">{{ $analytics['disease']['critical'] }} high/critical</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase text-gray-500">Yield predictions</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ number_format($analytics['yield']['production'], 1) }} t</p>
            @if($analytics['yield']['confidence'])
            <p class="text-xs text-gray-500">Avg NDVI confidence {{ $analytics['yield']['confidence'] }}%</p>
            @endif
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase text-gray-500">Irrigation coverage</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $analytics['irrigation']['activity'] }}%</p>
            <p class="text-xs text-gray-500">{{ $analytics['irrigation']['insight'] }}</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase text-gray-500">Crop Diversity</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $analytics['crop_stats']['avg_crops_per_land'] }} avg/land</p>
            <p class="text-xs text-gray-500">{{ $analytics['crop_stats']['total_land_with_multiple_crops'] }} plots with multiple crops</p>
        </div>
    </div>

    @if(count($analytics['ai_insights']) > 0)
    <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
        <h3 class="text-sm font-semibold text-agri-dark mb-4">AI recommendations (database)</h3>
        <div class="space-y-3">
            @foreach($analytics['ai_insights'] as $insight)
            <div class="border border-gray-100 rounded-xl p-4">
                <p class="font-semibold text-agri-dark text-sm">{{ $insight['title'] }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ $insight['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Agricultural Weather Intelligence Network (AWIN) -->
    <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-semibold text-agri-dark">Agricultural Weather Intelligence Network (AWIN)</h3>
                <p class="text-[10px] text-gray-500 mt-0.5">Real-time coordinate weather tracking across all farmer land plots powered by Open-Meteo.</p>
            </div>
            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-2.5 py-0.5 rounded-full text-[9px] font-bold self-start sm:self-center">
                Live GPS Sync Active
            </span>
        </div>

        @if(empty($analytics['lands_weather']))
            <p class="text-xs text-gray-400 py-6 text-center">No farmer land plots registered with coordinates yet.</p>
        @else
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="min-w-full divide-y divide-gray-100 bg-white">
                    <thead class="bg-gray-50/80 text-[9px] font-extrabold text-gray-400 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Farmer / Plot Info</th>
                            <th class="px-4 py-3 text-left">GPS Coordinates</th>
                            <th class="px-4 py-3 text-center">Live Temp</th>
                            <th class="px-4 py-3 text-center">Relative Humidity</th>
                            <th class="px-4 py-3 text-center">Wind Speed</th>
                            <th class="px-4 py-3 text-center">Crop Risk Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs font-semibold text-gray-700">
                        @foreach($analytics['lands_weather'] as $entry)
                            <tr class="hover:bg-gray-50/30 transition-colors">
                                <td class="px-4 py-3.5">
                                    <p class="text-gray-900 font-bold">{{ $entry['farmer_name'] }}</p>
                                    <p class="text-[9px] text-gray-500 font-medium">Khasra #{{ $entry['khasra'] }} ({{ $entry['area'] }} Acres)</p>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-[10px] text-gray-600">
                                    {{ round($entry['latitude'], 5) }}° N, {{ round($entry['longitude'], 5) }}° E
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex items-center gap-1.5 justify-center">
                                        <span class="text-lg">{{ $entry['icon'] }}</span>
                                        <strong class="text-gray-900 font-extrabold">{{ round($entry['temp'], 1) }}°C</strong>
                                        <span class="text-[9px] text-gray-400 font-medium font-sans">({{ $entry['condition'] }})</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center text-gray-800">
                                    {{ $entry['humidity'] }}%
                                </td>
                                <td class="px-4 py-3.5 text-center text-gray-800">
                                    {{ round($entry['wind'], 1) }} km/h
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @php
                                        $score = $entry['risk_score'];
                                        $badgeBg = $score >= 75 ? 'bg-red-50 text-red-700 border-red-100' : ($score >= 35 ? 'bg-amber-50 text-amber-700 border-amber-100' : 'bg-emerald-50 text-emerald-700 border-emerald-100');
                                    @endphp
                                    <span class="px-2.5 py-0.5 border rounded-full text-[9px] font-extrabold {{ $badgeBg }}">
                                        {{ $score }}% Risk
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="bg-white border border-agri-primary/10 rounded-2xl p-5">
        <h3 class="text-sm font-semibold text-agri-dark mb-4">Recent activity</h3>
        @if($analytics['activities']->isEmpty())
            <p class="text-sm text-gray-400">No activity logged yet.</p>
        @else
            <ul class="divide-y divide-gray-50 text-sm">
                @foreach($analytics['activities'] as $activity)
                <li class="py-2 flex justify-between gap-4">
                    @php
                        $subjectType = $activity->subject_type;
                        $event = strtolower($activity->event ?? $activity->description);
                        $subject = $activity->subject;
                        $subjectName = $subjectType ? class_basename($subjectType) : 'Record';
                        $causer = $activity->causer ? ($activity->causer->name ?? $activity->causer->full_name ?? 'System') : 'System';
                        $actionText = "";

                        switch ($subjectType) {
                            case 'App\Models\Farmer':
                                $nameStr = $subject ? "({$subject->full_name})" : "";
                                if ($event === 'created') $actionText = "Registered new farmer profile {$nameStr}";
                                elseif ($event === 'updated') $actionText = "Updated farmer profile details {$nameStr}";
                                elseif ($event === 'deleted') $actionText = "Removed farmer profile {$nameStr}";
                                break;
                            case 'App\Models\Land':
                                $khasraStr = $subject ? "Khasra #{$subject->khasra_number}" : "";
                                if ($event === 'created') $actionText = "Registered new land parcel {$khasraStr}";
                                elseif ($event === 'updated') $actionText = "Updated land parcel details {$khasraStr}";
                                elseif ($event === 'deleted') $actionText = "Removed land parcel {$khasraStr}";
                                break;
                            case 'App\Models\BeneficiaryScheme':
                                $schemeStr = $subject ? "({$subject->scheme_name})" : "";
                                if ($event === 'created') $actionText = "Launched new government scheme {$schemeStr}";
                                elseif ($event === 'updated') $actionText = "Modified government scheme {$schemeStr}";
                                elseif ($event === 'deleted') $actionText = "Deactivated government scheme {$schemeStr}";
                                break;
                            case 'App\Models\FarmTask':
                                $taskStr = $subject ? "({$subject->title})" : "";
                                if ($event === 'created') $actionText = "Assigned agricultural task {$taskStr}";
                                elseif ($event === 'updated') $actionText = "Updated agricultural task status {$taskStr}";
                                elseif ($event === 'deleted') $actionText = "Cancelled agricultural task {$taskStr}";
                                break;
                            case 'App\Models\HarvestLog':
                                $cropStr = $subject ? "for {$subject->crop_name}" : "";
                                if ($event === 'created') $actionText = "Logged crop harvest production entry {$cropStr}";
                                elseif ($event === 'updated') $actionText = "Updated harvest production entry {$cropStr}";
                                elseif ($event === 'deleted') $actionText = "Deleted harvest log {$cropStr}";
                                break;
                            case 'App\Models\DroneUpload':
                                if ($event === 'created') $actionText = "Uploaded drone aerial crop imagery";
                                elseif ($event === 'updated') $actionText = "Updated drone aerial analysis";
                                elseif ($event === 'deleted') $actionText = "Removed drone imagery log";
                                break;
                            default:
                                $actionText = ucfirst($event);
                                if ($actionText === 'Created' || $actionText === 'Updated' || $actionText === 'Deleted') {
                                    $actionText = "{$actionText} {$subjectName}";
                                }
                                break;
                        }

                        if (empty($actionText)) {
                            $actionText = ucfirst($event) . " " . $subjectName;
                        }
                    @endphp
                    <span class="text-gray-700">{{ $actionText }} <span class="text-xs text-gray-500">by {{ $causer }}</span></span>
                    <span class="text-gray-400 shrink-0">{{ $activity->created_at->diffForHumans() }}</span>
                </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const regEl = document.querySelector('#chart-registrations');
    if (regEl) {
        new ApexCharts(regEl, {
            chart: { type: 'area', height: 260, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
            series: [{ name: 'Registrations', data: @json($analytics['charts']['registrations']) }],
            xaxis: { categories: @json($analytics['charts']['labels']) },
            colors: ['#1a5c38'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
        }).render();
    }

    const cropEl = document.querySelector('#chart-crops');
    if (cropEl) {
        new ApexCharts(cropEl, {
            chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
            series: [{ name: 'Expected yield', data: @json($analytics['charts']['crop_yields']) }],
            xaxis: { categories: @json($analytics['charts']['crop_names']) },
            colors: ['#84cc16'],
            plotOptions: { bar: { borderRadius: 6 } },
            dataLabels: { enabled: false },
        }).render();
    }
});
</script>
@endpush
