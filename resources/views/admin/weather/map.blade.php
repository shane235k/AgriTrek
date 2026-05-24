@extends('layouts.admin')
@section('header_title', 'Weather Map')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>#weatherMap{height:650px;border-radius:1rem;z-index:1}</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    @include('admin.weather.partials.nav')

    <div class="bg-white rounded-3xl p-4 shadow-sm border">
        <div class="flex flex-wrap gap-4 items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-extrabold">Weather Map Overlays</h2>
                <p class="text-sm text-gray-500">Rainfall zones, temperature markers & storm risk districts</p>
            </div>
            <div class="flex gap-2 text-xs">
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">● Low Risk</span>
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-bold">● Medium</span>
                <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-bold">● High/Critical</span>
            </div>
        </div>
        <div id="weatherMap"></div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('weatherMap').setView([20.5937, 78.9629], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);

    const riskColor = { low: '#059669', medium: '#f59e0b', high: '#ef4444', critical: '#7f1d1d' };

    fetch('{{ route('admin.weather.api.map-overlay') }}')
        .then(r => r.json())
        .then(points => {
            points.forEach(p => {
                const color = riskColor[p.risk_level] || riskColor.low;
                const circle = L.circle([p.lat, p.lng], {
                    color: color, fillColor: color, fillOpacity: 0.35,
                    radius: 25000 + (p.rainfall * 500)
                }).addTo(map);
                circle.bindPopup(`
                    <strong>${p.district}</strong><br>
                    ${p.temperature}°C • ${p.humidity}% humidity<br>
                    Rain: ${p.rainfall}mm • Risk: ${p.risk_level}<br>
                    <em>${p.condition}</em>
                `);
                L.marker([p.lat, p.lng]).addTo(map)
                    .bindPopup(`<b>${p.district}</b><br>${p.temperature}°C`);
            });
        });
});
</script>
@endpush
@endsection
