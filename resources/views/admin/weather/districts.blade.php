@extends('layouts.admin')
@section('header_title', 'District Weather Tracking')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>.glass{background:rgba(255,255,255,0.75);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.5)}</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6 font-['Plus_Jakarta_Sans']">
    @include('admin.weather.partials.toast')
    @include('admin.weather.partials.nav')

    <div class="glass rounded-3xl p-6">
        <h2 class="text-xl font-extrabold text-gray-900">District Weather Overview</h2>
        <p class="text-sm text-gray-500 mt-1">Live conditions across all tracked agricultural districts</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($districts as $log)
        <div class="glass rounded-2xl p-5 hover:shadow-lg transition">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-bold text-gray-900">{{ $log->district }}</h3>
                    <p class="text-xs text-gray-500">{{ $farmerCounts[$log->district] ?? 0 }} registered farmers</p>
                </div>
                <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ in_array($log->risk_level, ['high','critical']) ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ ucfirst($log->risk_level) }}
                </span>
            </div>
            <p class="text-4xl font-extrabold text-gray-900 mt-3">{{ round($log->temperature, 1) }}°C</p>
            <p class="text-sm text-gray-600 capitalize">{{ $log->weather_condition }}</p>
            <div class="grid grid-cols-3 gap-2 mt-4 text-center text-xs">
                <div class="bg-white/60 rounded-xl p-2"><p class="text-gray-400">Humidity</p><p class="font-bold">{{ round($log->humidity) }}%</p></div>
                <div class="bg-white/60 rounded-xl p-2"><p class="text-gray-400">Rain</p><p class="font-bold">{{ round($log->rain_probability) }}%</p></div>
                <div class="bg-white/60 rounded-xl p-2"><p class="text-gray-400">UV</p><p class="font-bold">{{ $log->uv_index }}</p></div>
            </div>
            <a href="{{ route('admin.weather.dashboard', ['district' => $log->district]) }}" class="block mt-4 text-center text-sm font-semibold text-emerald-600 hover:text-emerald-800">View details →</a>
        </div>
        @empty
        <p class="col-span-3 text-gray-500 text-center py-12">No district data. <a href="{{ route('admin.weather.dashboard', ['sync' => 1]) }}" class="text-emerald-600 font-bold">Sync weather</a></p>
        @endforelse
    </div>
</div>
@endsection
