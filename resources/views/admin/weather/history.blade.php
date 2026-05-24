@extends('layouts.admin')
@section('header_title', 'Weather History')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    @include('admin.weather.partials.toast')
    @include('admin.weather.partials.nav')

    <form method="GET" class="bg-white rounded-2xl p-4 flex flex-wrap gap-4 items-end shadow-sm border">
        <div>
            <label class="text-xs font-bold text-gray-500 uppercase">District</label>
            <select name="district" class="block mt-1 rounded-xl border-gray-200 text-sm">
                <option value="">All Districts</option>
                @foreach($districts as $d)
                <option value="{{ $d }}" {{ $district === $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 uppercase">Days</label>
            <select name="days" class="block mt-1 rounded-xl border-gray-200 text-sm">
                @foreach([7, 14, 30] as $d)
                <option value="{{ $d }}" {{ request('days', 30) == $d ? 'selected' : '' }}>{{ $d }} days</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Recorded</th>
                    <th class="px-4 py-3">District</th>
                    <th class="px-4 py-3">Temp</th>
                    <th class="px-4 py-3">Humidity</th>
                    <th class="px-4 py-3">Rain</th>
                    <th class="px-4 py-3">UV</th>
                    <th class="px-4 py-3">Wind</th>
                    <th class="px-4 py-3">Risk</th>
                    <th class="px-4 py-3">Condition</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">{{ $log->recorded_at->format('M d, H:i') }}</td>
                    <td class="px-4 py-3 font-medium">{{ $log->district }}</td>
                    <td class="px-4 py-3">{{ round($log->temperature, 1) }}°C</td>
                    <td class="px-4 py-3">{{ round($log->humidity) }}%</td>
                    <td class="px-4 py-3">{{ round($log->rainfall, 1) }}mm</td>
                    <td class="px-4 py-3">{{ $log->uv_index }}</td>
                    <td class="px-4 py-3">{{ round($log->wind_speed) }} km/h</td>
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-bold {{ in_array($log->risk_level, ['high','critical']) ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">{{ ucfirst($log->risk_level) }}</span></td>
                    <td class="px-4 py-3 capitalize text-gray-600">{{ $log->weather_condition }}</td>
                </tr>
                @empty
                <tr><td colspan="9" class="px-4 py-12 text-center text-gray-500">No history records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
