@extends('layouts.admin')

@section('header_title', 'Farmer Profile')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.farmers.index') }}" class="text-gray-500 hover:text-gray-800 underline">&larr; Back to List</a>
        <a href="{{ route('admin.farmers.edit', $farmer->id) }}" class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-200">Edit Profile</a>
    </div>

    <!-- Personal Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-2xl font-bold text-gray-800 border-b pb-4 mb-4">Personal Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500 font-medium">Full Name</p>
                <p class="text-lg font-semibold text-gray-900">{{ $farmer->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Father's Name</p>
                <p class="text-lg font-semibold text-gray-900">{{ $farmer->father_name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Phone</p>
                <p class="text-lg font-semibold text-gray-900">{{ $farmer->phone }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Aadhar Number</p>
                <p class="text-lg font-semibold text-gray-900">{{ $farmer->aadhar_number }}</p>
            </div>
        </div>

        <h4 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4 mt-8">Address Details</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 font-medium">Full Address</p>
                <p class="text-lg text-gray-900">{{ $farmer->address }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Village</p>
                <p class="text-lg font-semibold text-gray-900">{{ $farmer->village }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">District & State</p>
                <p class="text-lg font-semibold text-gray-900">{{ $farmer->district }}, {{ $farmer->state }} - {{ $farmer->pincode }}</p>
            </div>
        </div>
    </div>

    <!-- Connected Lands & Schemes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Lands -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-xl font-bold text-gray-800 border-b pb-4 mb-4">Land Records</h3>
            @if($farmer->lands->isEmpty())
                <p class="text-gray-500">No lands registered for this farmer.</p>
            @else
                <ul class="space-y-4">
                    @foreach($farmer->lands as $land)
                    <li class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 mb-2 flex-wrap">
                                <span class="font-bold text-gray-800">Khasra: {{ $land->khasra_number }}</span>
                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-0.5 rounded">{{ ucfirst($land->land_type) }}</span>
                            </div>
                            <p class="text-sm text-gray-600">Area: <strong>{{ $land->area_in_acres }} Acres</strong></p>
                            @if($land->latitude && $land->longitude)
                                <p class="text-xs text-blue-500 mt-2">📍 Geo: {{ $land->latitude }}, {{ $land->longitude }}</p>
                            @endif
                        </div>
                        @if($land->image_path)
                            <img src="{{ asset('serve-image/' . $land->image_path) }}" class="w-16 h-16 rounded-xl object-cover border border-gray-200 shrink-0 shadow-sm" alt="Land Plot">
                        @else
                            <div class="w-16 h-16 rounded-xl bg-gray-200 flex items-center justify-center border border-gray-200 shrink-0 text-[10px] text-gray-400 font-bold">No Image</div>
                        @endif
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Schemes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-xl font-bold text-gray-800 border-b pb-4 mb-4">Enrolled Schemes</h3>
            @if($farmer->schemes->isEmpty())
                <p class="text-gray-500">Not enrolled in any schemes.</p>
            @else
                <ul class="space-y-4">
                    @foreach($farmer->schemes as $scheme)
                    <li class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-purple-700">{{ $scheme->scheme_name }}</span>
                            @if($scheme->pivot->status === 'approved')
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Approved</span>
                            @elseif($scheme->pivot->status === 'rejected')
                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded">Rejected</span>
                            @else
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Applied</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600">Applied on: {{ \Carbon\Carbon::parse($scheme->pivot->applied_date)->format('M d, Y') }}</p>
                        @if($scheme->pivot->approved_date)
                            <p class="text-sm text-gray-600">Approved on: {{ \Carbon\Carbon::parse($scheme->pivot->approved_date)->format('M d, Y') }}</p>
                        @endif
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </div>
</div>
@endsection
