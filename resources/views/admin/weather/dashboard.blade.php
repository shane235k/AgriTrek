@extends('layouts.admin')
@section('header_title', 'Weather Intelligence')

@php
    $primary = $data['primary'] ?? null;
    $forecast = $primary?->forecast_data ?? [];
    $insights = $data['ai_insights'] ?? ($primary?->ai_insights ?? []);
    $iconUrl = fn($icon) => $icon ? "https://openweathermap.org/img/wn/{$icon}@2x.png" : '';
@endphp

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<style>
    .weather-bg { background: transparent; }
    .glass { background: rgba(255,255,255,0.72); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.5); }
    .glass-dark { background: rgba(15,40,25,0.75); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.1); }
    .scan-line { animation: scan 3s ease-in-out infinite; }
    @keyframes scan { 0%,100%{ top:10%; opacity:0.3; } 50%{ top:85%; opacity:1; } }
    .float-card { animation: float 6s ease-in-out infinite; }
    @keyframes float { 0%,100%{ transform:translateY(0); } 50%{ transform:translateY(-6px); } }
</style>
@endpush

@section('content')
@include('admin.weather.partials.toast')

<div class="weather-bg min-h-screen -m-6 p-6 font-['Plus_Jakarta_Sans']">
    <div class="max-w-[1600px] mx-auto space-y-6">

        {{-- Header + actions --}}
        <div class="glass rounded-3xl p-6 flex flex-col lg:flex-row justify-between gap-4 items-start lg:items-center">
            <div>
                <div class="flex items-center gap-2 text-emerald-600 text-xs font-bold uppercase tracking-widest">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span> Live Weather Intelligence
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-1">AgriTrek Weather Command Center</h1>
                <p class="text-gray-500 text-sm mt-1">AI-powered agriculture weather monitoring • OpenWeather API</p>
            </div>
            <div class="flex flex-wrap gap-3 items-center">
                <form method="GET" class="flex gap-2">
                    <select name="district" onchange="this.form.submit()" class="rounded-xl border-gray-200 text-sm font-medium px-3 py-2 bg-white/90">
                        @foreach($districts as $d)
                        <option value="{{ $d }}" {{ $selectedDistrict === $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('admin.weather.dashboard', ['sync' => 1, 'district' => $selectedDistrict]) }}"
                   class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-lg transition">
                    🔄 Sync Now
                </a>
            </div>
        </div>

        @include('admin.weather.partials.nav')

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

            {{-- Current weather hero --}}
            <div class="xl:col-span-5 glass rounded-3xl p-6 shadow-xl overflow-hidden relative">
                <div class="absolute top-0 right-0 w-40 h-40 bg-emerald-400/20 rounded-full blur-3xl"></div>
                @if($primary)
                <div class="relative z-10">
                    <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">{{ $primary->district }} • {{ $primary->recorded_at?->diffForHumans() }}</p>
                    <div class="flex items-center gap-4 mt-4">
                        @if($primary->weather_icon)
                        <img src="{{ $iconUrl($primary->weather_icon) }}" alt="" class="w-24 h-24 drop-shadow-lg">
                        @else
                        <span class="text-6xl">🌤️</span>
                        @endif
                        <div>
                            <p class="text-6xl font-extrabold text-gray-900">{{ round($primary->temperature, 1) }}°<span class="text-3xl text-gray-400">C</span></p>
                            <p class="text-gray-600 font-medium capitalize">{{ $primary->weather_condition }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
                        <div class="bg-white/60 rounded-2xl p-3 text-center">
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Humidity</p>
                            <p class="text-lg font-bold text-blue-600">{{ round($primary->humidity) }}%</p>
                        </div>
                        <div class="bg-white/60 rounded-2xl p-3 text-center">
                            <p class="text-[10px] text-gray-500 uppercase font-bold">UV Index</p>
                            <p class="text-lg font-bold text-amber-600">{{ $primary->uv_index }}</p>
                        </div>
                        <div class="bg-white/60 rounded-2xl p-3 text-center">
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Wind</p>
                            <p class="text-lg font-bold text-gray-700">{{ round($primary->wind_speed) }} km/h</p>
                        </div>
                        <div class="bg-white/60 rounded-2xl p-3 text-center">
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Rain %</p>
                            <p class="text-lg font-bold text-sky-600">{{ round($primary->rain_probability) }}%</p>
                        </div>
                    </div>
                    <div class="flex justify-between mt-4 text-xs text-gray-500">
                        <span>🌅 {{ $primary->sunrise_at?->format('h:i A') ?? '--' }}</span>
                        <span>🌇 {{ $primary->sunset_at?->format('h:i A') ?? '--' }}</span>
                        <span>📊 Pressure {{ round($primary->pressure) }} hPa</span>
                    </div>
                </div>
                @else
                <p class="text-gray-500 py-12 text-center">No weather data yet. <a href="?sync=1" class="text-emerald-600 font-bold">Sync now</a></p>
                @endif
            </div>

            {{-- 7-day forecast --}}
            <div class="xl:col-span-7 glass rounded-3xl p-6 shadow-xl">
                <h3 class="font-bold text-gray-800 mb-4">7-Day Forecast</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
                    @forelse($forecast as $day)
                    <div class="bg-white/50 rounded-2xl p-3 text-center hover-lift float-card">
                        <p class="text-xs font-bold text-gray-500">{{ $day['label'] ?? '' }}</p>
                        @if(!empty($day['icon']))
                        <img src="{{ $iconUrl($day['icon']) }}" class="w-10 h-10 mx-auto my-1" alt="">
                        @endif
                        <p class="text-sm font-bold text-gray-800">{{ $day['temp_max'] ?? '-' }}°</p>
                        <p class="text-[10px] text-sky-600">{{ $day['rain_probability'] ?? 0 }}% rain</p>
                    </div>
                    @empty
                    <p class="col-span-7 text-gray-400 text-sm text-center py-8">Forecast will appear after sync</p>
                    @endforelse
                </div>
                <div id="rainfallChart" class="h-48 mt-4"></div>
            </div>

            {{-- Risk monitoring --}}
            <div class="xl:col-span-4 glass rounded-3xl p-6">
                <h3 class="font-bold text-gray-800 mb-4">⚠️ Risk Monitoring</h3>
                @php $risks = $data['risk_summary'] ?? []; @endphp
                <div class="space-y-3">
                    @foreach(['flood' => ['Flood Risk', $primary?->rainfall ?? 0, 'mm', 'sky'], 'drought' => ['Drought Risk', $primary?->temperature ?? 0, '°C', 'amber'], 'storm' => ['Storm Alert', $primary?->wind_speed ?? 0, 'km/h', 'purple'], 'heatwave' => ['Heatwave', $primary?->temperature ?? 0, '°C', 'rose']] as $key => $r)
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-white/50">
                        <span class="text-sm font-medium text-gray-700">{{ $r[0] }}</span>
                        <span class="text-sm font-bold text-{{ $r[3] }}-600">{{ $r[1] }}{{ $r[2] }}</span>
                    </div>
                    @endforeach
                    <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-green-500 text-white">
                        <p class="text-xs opacity-80">Crop Risk Score</p>
                        <p class="text-3xl font-extrabold">{{ round($primary?->crop_risk_score ?? 0) }}%</p>
                        <p class="text-xs mt-1 capitalize">Level: {{ $primary?->risk_level ?? 'low' }}</p>
                    </div>
                </div>
            </div>

            {{-- AI farming suggestions --}}
            <div class="xl:col-span-8 glass rounded-3xl p-6">
                <h3 class="font-bold text-gray-800 mb-4">🤖 AI Farming Intelligence</h3>
                <div class="grid md:grid-cols-2 gap-3">
                    @forelse($insights as $insight)
                    <div class="flex gap-3 p-4 rounded-2xl bg-white/60 border border-white/80 hover:shadow-md transition">
                        <span class="text-2xl">{{ $insight['icon'] ?? '🌿' }}</span>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">{{ $insight['title'] ?? 'Advisory' }}</p>
                            <p class="text-xs text-gray-600 mt-1">{{ $insight['message'] ?? '' }}</p>
                            <span class="inline-block mt-2 text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold uppercase">{{ $insight['priority'] ?? 'low' }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm col-span-2">AI insights generate after weather sync.</p>
                    @endforelse
                </div>
            </div>

            {{-- Active alerts --}}
            <div class="xl:col-span-12 glass rounded-3xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800">Live Weather Alerts</h3>
                    <a href="{{ route('admin.weather.alerts') }}" class="text-sm text-emerald-600 font-semibold">View all →</a>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @forelse($data['alerts'] ?? [] as $alert)
                    <div class="p-4 rounded-2xl border-l-4 {{ $alert->severity === 'critical' ? 'border-rose-500 bg-rose-50/80' : ($alert->severity === 'high' ? 'border-amber-500 bg-amber-50/80' : 'border-sky-500 bg-sky-50/80') }}">
                        <div class="flex justify-between">
                            <span class="text-xs font-bold uppercase text-gray-500">{{ str_replace('_', ' ', $alert->alert_type) }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-white font-bold capitalize">{{ $alert->severity }}</span>
                        </div>
                        <p class="text-sm text-gray-700 mt-2">{{ $alert->alert_message }}</p>
                        <p class="text-[10px] text-gray-400 mt-2">{{ $alert->district }} • {{ $alert->created_at->diffForHumans() }}</p>
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm col-span-3">No active alerts — conditions are stable.</p>
                    @endforelse
                </div>
            </div>

            {{-- District weather cards --}}
            <div class="xl:col-span-12">
                <h3 class="font-bold text-gray-800 mb-4">District Weather Tracking</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach($data['districts'] ?? [] as $d)
                    <a href="{{ route('admin.weather.dashboard', ['district' => $d->district]) }}"
                       class="glass rounded-2xl p-4 hover:shadow-lg transition text-center {{ $selectedDistrict === $d->district ? 'ring-2 ring-emerald-500' : '' }}">
                        <p class="text-xs font-bold text-gray-500 truncate">{{ $d->district }}</p>
                        <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ round($d->temperature) }}°</p>
                        <p class="text-[10px] text-gray-500 capitalize">{{ $d->weather_condition }}</p>
                        <span class="inline-block mt-2 text-[10px] px-2 py-0.5 rounded-full {{ $d->risk_level === 'high' || $d->risk_level === 'critical' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">{{ ucfirst($d->risk_level) }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Charts row --}}
            <div class="xl:col-span-6 glass rounded-3xl p-6">
                <h3 class="font-bold text-gray-800 mb-2">Temperature Trends</h3>
                <div id="tempChart" class="h-64"></div>
            </div>
            <div class="xl:col-span-6 glass rounded-3xl p-6">
                <h3 class="font-bold text-gray-800 mb-2">Humidity Analytics</h3>
                <div id="humidityChart" class="h-64"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chart = @json($data['chart'] ?? []);
    const forecast = @json($forecast);

    if (typeof ApexCharts !== 'undefined') {
        new ApexCharts(document.querySelector('#tempChart'), {
            chart: { type: 'area', height: 260, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans' },
            series: [{ name: 'Temperature °C', data: chart.temperature || [] }],
            xaxis: { categories: chart.labels || [] },
            colors: ['#059669'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1 } },
            stroke: { curve: 'smooth', width: 3 },
            dataLabels: { enabled: false }
        }).render();

        new ApexCharts(document.querySelector('#humidityChart'), {
            chart: { type: 'line', height: 260, toolbar: { show: false } },
            series: [{ name: 'Humidity %', data: chart.humidity || [] }],
            xaxis: { categories: chart.labels || [] },
            colors: ['#0ea5e9'],
            stroke: { curve: 'smooth', width: 3 }
        }).render();

        new ApexCharts(document.querySelector('#rainfallChart'), {
            chart: { type: 'bar', height: 180, toolbar: { show: false } },
            series: [
                { name: 'Rain %', data: forecast.map(d => d.rain_probability || 0) },
                { name: 'Rainfall mm', data: forecast.map(d => d.rainfall || 0) }
            ],
            xaxis: { categories: forecast.map(d => d.label || d.date) },
            colors: ['#38bdf8', '#059669'],
            plotOptions: { bar: { borderRadius: 6, columnWidth: '55%' } }
        }).render();
    }
});
</script>
@endpush
@endsection
