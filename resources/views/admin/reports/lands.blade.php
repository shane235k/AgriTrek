@extends('layouts.admin')
@section('header_title', 'Reports — Lands')
@section('content')
<div class="space-y-6 max-w-7xl">
    @include('admin.reports._nav', ['active' => 'lands'])
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Total parcels</p>
            <p class="text-2xl font-bold text-agri-dark">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Irrigated</p>
            <p class="text-2xl font-bold text-agri-dark">{{ $stats['irrigated'] }}</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Total area (acres)</p>
            <p class="text-2xl font-bold text-agri-dark">{{ $stats['total_area'] }}</p>
        </div>
    </div>
    <div class="bg-white border border-agri-primary/10 rounded-2xl overflow-hidden">
        <table class="min-w-full text-sm divide-y divide-gray-100">
            <thead class="bg-agri-soft/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Khasra</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Farmer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Acres</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Soil</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Crop</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($lands as $land)
                <tr class="hover:bg-agri-soft/30">
                    <td class="px-4 py-3 font-medium">{{ $land->khasra_number }}</td>
                    <td class="px-4 py-3">{{ $land->farmer->full_name ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $land->area_in_acres }}</td>
                    <td class="px-4 py-3">{{ $land->soil_type ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $land->current_crop ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No land records.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $lands->links() }}</div>
    </div>
</div>
@endsection
