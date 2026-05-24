@extends('layouts.admin')

@section('header_title', 'Land records')

@section('content')
<div class="space-y-6 max-w-7xl">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-sm text-gray-600">Geocoded land parcels linked to farmers.</p>
        <a href="{{ route('admin.lands.create') }}" class="px-5 py-2.5 rounded-full bg-agri-primary text-white text-sm font-semibold hover:bg-agri-dark">Add land record</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Total parcels</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $lands->total() }}</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Geotagged</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $totalGeotagged ?? 0 }}</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Common soil</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ ucfirst($mostCommonSoil ?? 'N/A') }}</p>
        </div>
    </div>

    <div class="bg-white border border-agri-primary/10 rounded-2xl p-4 md:p-6">
        <form method="GET" action="{{ route('admin.lands.index') }}" class="flex gap-2 mb-4 max-w-xl">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search khasra or farmer..."
                class="flex-1 rounded-lg border-gray-200 text-sm focus:border-agri-primary">
            <button type="submit" class="px-4 py-2 rounded-lg bg-agri-primary text-white text-sm font-semibold">Search</button>
            @if(!empty($search))
            <a href="{{ route('admin.lands.index') }}" class="px-3 py-2 text-sm text-gray-500">Clear</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-agri-soft/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Khasra</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Farmer</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Acres</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Crops</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Image</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($lands as $land)
                    <tr class="hover:bg-agri-soft/30">
                        <td class="px-4 py-3 font-medium text-agri-dark">{{ $land->khasra_number }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.farmers.show', $land->farmer_id) }}" class="text-agri-primary hover:underline">
                                {{ optional($land->farmer)->full_name ?? 'Unknown' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $land->area_in_acres }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            @if($land->exact_crops)
                                <div class="text-sm font-medium">{{ $land->exact_crops }}</div>
                                <div class="text-xs text-gray-500">{{ $land->crop_types }} ({{ $land->crop_count }} types)</div>
                            @else
                                {{ $land->current_crop ?? $land->primary_crop ?? '—' }}
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($land->image_path)
                                <img src="{{ asset('serve-image/' . $land->image_path) }}" class="w-12 h-12 rounded object-cover border border-gray-200" alt="Land Plot">
                            @else
                                <div class="w-12 h-12 rounded bg-gray-100 flex items-center justify-center border border-gray-200">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.lands.show', $land) }}" class="text-agri-primary hover:underline">View</a>
                            <a href="{{ route('admin.lands.edit', $land) }}" class="text-gray-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.lands.destroy', $land) }}" method="POST" class="inline" onsubmit="return confirm('Delete this land record?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No land records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $lands->links() }}</div>
    </div>
</div>
@endsection
