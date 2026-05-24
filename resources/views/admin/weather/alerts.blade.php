@extends('layouts.admin')
@section('header_title', 'Weather Alerts')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    @include('admin.weather.partials.toast')
    @include('admin.weather.partials.nav')

    <div class="bg-white rounded-3xl shadow-sm border p-6">
        <h2 class="text-xl font-extrabold text-gray-900">Active Weather Alerts</h2>
        <p class="text-sm text-gray-500">Auto-generated from OpenWeather intelligence engine</p>
    </div>

    <div class="space-y-3">
        @forelse($alerts as $alert)
        <div class="bg-white rounded-2xl border-l-4 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4
            {{ $alert->severity === 'critical' ? 'border-rose-500' : ($alert->severity === 'high' ? 'border-amber-500' : 'border-sky-500') }}">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase px-2 py-0.5 rounded-full bg-gray-100">{{ str_replace('_', ' ', $alert->alert_type) }}</span>
                    <span class="text-xs font-bold capitalize text-gray-500">{{ $alert->severity }}</span>
                    <span class="text-xs text-gray-400">• {{ $alert->district }}</span>
                </div>
                <p class="text-gray-800 mt-2 font-medium">{{ $alert->alert_message }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $alert->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <form method="POST" action="{{ route('admin.weather.alerts.resolve', $alert->id) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">Resolve</button>
            </form>
        </div>
        @empty
        <p class="text-center text-gray-500 py-12 bg-white rounded-2xl">No active alerts. All districts stable.</p>
        @endforelse
    </div>

    @if($resolved->isNotEmpty())
    <h3 class="font-bold text-gray-700 mt-8">Recently Resolved</h3>
    <div class="space-y-2 mt-3">
        @foreach($resolved as $r)
        <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-600 line-through opacity-70">
            {{ $r->alert_message }} — {{ $r->resolved_at?->diffForHumans() }}
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
