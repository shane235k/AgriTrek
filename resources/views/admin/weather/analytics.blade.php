@extends('layouts.admin')
@section('header_title', 'Weather Analytics')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<style>.glass{background:rgba(255,255,255,0.75);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.5)}</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    @include('admin.weather.partials.toast')
    @include('admin.weather.partials.nav')

    <form method="GET" class="glass rounded-2xl p-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="text-xs font-bold text-gray-500 uppercase">District</label>
            <select name="district" class="block mt-1 rounded-xl border-gray-200 text-sm" onchange="this.form.submit()">
                @foreach(app(\App\Repositories\WeatherRepository::class)->getTrackedDistricts(30) as $d)
                <option value="{{ $d }}" {{ $district === $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="glass rounded-3xl p-6">
            <h3 class="font-bold text-gray-800 mb-2">Rainfall Trends (14 days)</h3>
            <div id="rainChart" class="h-72"></div>
        </div>
        <div class="glass rounded-3xl p-6">
            <h3 class="font-bold text-gray-800 mb-2">Temperature Weekly Trends</h3>
            <div id="tempTrendChart" class="h-72"></div>
        </div>
        <div class="glass rounded-3xl p-6">
            <h3 class="font-bold text-gray-800 mb-2">Humidity Analytics</h3>
            <div id="humidChart" class="h-72"></div>
        </div>
        <div class="glass rounded-3xl p-6">
            <h3 class="font-bold text-gray-800 mb-2">District Comparison</h3>
            <div id="districtCompareChart" class="h-72"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chart = @json($chart);
    const comparison = @json($comparison);

    new ApexCharts(document.querySelector('#rainChart'), {
        chart: { type: 'area', height: 280, toolbar: { show: false } },
        series: [{ name: 'Rainfall mm', data: chart.rainfall || [] }],
        xaxis: { categories: chart.labels || [] },
        colors: ['#0ea5e9'], stroke: { curve: 'smooth' }, fill: { type: 'gradient' }
    }).render();

    new ApexCharts(document.querySelector('#tempTrendChart'), {
        chart: { type: 'line', height: 280, toolbar: { show: false } },
        series: [{ name: '°C', data: chart.temperature || [] }],
        xaxis: { categories: chart.labels || [] },
        colors: ['#059669'], stroke: { width: 3, curve: 'smooth' }
    }).render();

    new ApexCharts(document.querySelector('#humidChart'), {
        chart: { type: 'bar', height: 280, toolbar: { show: false } },
        series: [{ name: 'Humidity %', data: chart.humidity || [] }],
        xaxis: { categories: chart.labels || [] },
        colors: ['#8b5cf6'], plotOptions: { bar: { borderRadius: 4 } }
    }).render();

    new ApexCharts(document.querySelector('#districtCompareChart'), {
        chart: { type: 'bar', height: 280, toolbar: { show: false } },
        series: [
            { name: 'Temp °C', data: comparison.map(c => parseFloat(c.temperature)) },
            { name: 'Humidity %', data: comparison.map(c => parseFloat(c.humidity)) }
        ],
        xaxis: { categories: comparison.map(c => c.district) },
        colors: ['#059669', '#0ea5e9'], plotOptions: { bar: { horizontal: true, borderRadius: 4 } }
    }).render();
});
</script>
@endpush
@endsection
