@extends('layouts.admin')

@section('header_title', 'Land Details')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.lands.index') }}" class="text-gray-500 hover:text-gray-800 underline">&larr; Back to List</a>
        <a href="{{ route('admin.lands.edit', $land->id) }}" class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-200">Edit Land Record</a>
    </div>

    <!-- Land Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-2xl font-bold text-gray-800 border-b pb-4 mb-4">Land Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-500 font-medium">Khasra Number</p>
                <p class="text-lg font-semibold text-gray-900">{{ $land->khasra_number }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Area (in Acres)</p>
                <p class="text-lg font-semibold text-gray-900">{{ $land->area_in_acres }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Land Type</p>
                <p class="text-lg font-semibold text-gray-900">
                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">{{ ucfirst($land->land_type) }}</span>
                </p>
            </div>
        </div>

        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 mt-8">Crop Information</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-500 font-medium">Crop Category</p>
                <p class="text-lg font-semibold text-gray-900">{{ $land->crop_types ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Number of Crops</p>
                <p class="text-lg font-semibold text-gray-900">{{ $land->crop_count ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Exact Crops</p>
                <p class="text-lg font-semibold text-gray-900">{{ $land->exact_crops ?? $land->current_crop ?? $land->primary_crop ?? '—' }}</p>
            </div>
        </div>

        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 mt-8">Land Image</h4>
        <div class="mb-4">
            @if($land->image_path)
                <img src="{{ asset('serve-image/' . $land->image_path) }}" alt="Land Plot Image" class="w-full max-w-2xl h-64 object-cover rounded-xl border border-gray-200">
            @else
                <div class="w-full max-w-2xl h-64 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400">
                    <svg class="w-12 h-12 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>No image uploaded for this land plot</span>
                </div>
            @endif
        </div>

        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 mt-8">Geo-Spatial Data</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500 font-medium">Latitude</p>
                <p class="text-lg font-semibold text-indigo-600">{{ $land->latitude ?? 'Not provided' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Longitude</p>
                <p class="text-lg font-semibold text-indigo-600">{{ $land->longitude ?? 'Not provided' }}</p>
            </div>
        </div>
    </div>

    <!-- Connected Farmer -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-xl font-bold text-gray-800 border-b pb-4 mb-4">Owner (Farmer) Details</h3>
        
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xl font-bold text-gray-900">{{ $land->farmer->full_name }}</p>
                <p class="text-gray-500">Aadhaar: {{ $land->farmer->aadhaar_number }} | Phone: {{ $land->farmer->phone }}</p>
                <p class="text-sm text-gray-400 mt-1">{{ $land->farmer->village }}, {{ $land->farmer->district }}</p>
            </div>
            <a href="{{ route('admin.farmers.show', $land->farmer->id) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-semibold hover:bg-gray-200">
                View Full Profile
            </a>
        </div>
    </div>

</div>
@endsection
