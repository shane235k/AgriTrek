@extends('layouts.admin')
@section('header_title', 'Detected Object Detail')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.objects.index') }}" class="text-gray-500 hover:text-gray-800 text-sm font-medium flex items-center gap-2 transition">
            ← Back to Objects
        </a>
    </div>

    @php
        $typeColors = [
            'Crop Zone' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => '🌾'],
            'Pest Area' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => '🐛'],
            'Waterlogged Area' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'icon' => '💧'],
            'Dry Patch' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'icon' => '☀️'],
            'Tractor' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => '🚜'],
            'Animal' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-700', 'icon' => '🐄'],
            'Worker' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'icon' => '👷'],
        ];
        $tc = $typeColors[$detectedObject->object_type] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => '❓'];
    @endphp

    {{-- Main Info --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl {{ $tc['bg'] }} flex items-center justify-center text-3xl">
                {{ $tc['icon'] }}
            </div>
            <div>
                <span class="px-3 py-1 rounded-full text-sm font-bold {{ $tc['bg'] }} {{ $tc['text'] }}">
                    {{ $detectedObject->object_type }}
                </span>
                <p class="text-gray-500 text-sm mt-1">Object #{{ $detectedObject->id }}</p>
            </div>
            <div class="ml-auto text-right">
                <p class="text-3xl font-extrabold text-gray-800">{{ number_format($detectedObject->confidence_score, 1) }}%</p>
                <p class="text-xs text-gray-400">Confidence Score</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-gray-100 text-center">
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Drone Upload</p>
                <p class="font-semibold text-gray-700 text-sm truncate">{{ $detectedObject->droneUpload->original_filename ?? 'N/A' }}</p>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Farmer</p>
                <p class="font-semibold text-gray-700 text-sm">{{ $detectedObject->droneUpload->farmer->full_name ?? 'N/A' }}</p>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Land Parcel</p>
                <p class="font-semibold text-gray-700 text-sm">{{ $detectedObject->droneUpload->land->khasra_number ?? 'N/A' }}</p>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Detected</p>
                <p class="font-semibold text-gray-700 text-sm">{{ $detectedObject->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Bounding Box --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">📐 Bounding Box Coordinates</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach(['X' => $detectedObject->coord_x, 'Y' => $detectedObject->coord_y, 'Width' => $detectedObject->width, 'Height' => $detectedObject->height] as $label => $val)
            <div class="bg-gray-50 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-400 font-bold uppercase mb-1">{{ $label }}</p>
                <p class="text-2xl font-extrabold text-gray-700">{{ $val ?? '—' }}</p>
                <p class="text-xs text-gray-400">pixels</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Trajectory Clusters --}}
    @if($detectedObject->trajectoryClusters->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">📡 Trajectory Clusters</h3>
        <div class="space-y-3">
            @foreach($detectedObject->trajectoryClusters as $cluster)
            @php
                $clusterColors = [
                    'Pest Hotspot'           => 'bg-red-100 text-red-700',
                    'Irrigation Hotspot'     => 'bg-blue-100 text-blue-700',
                    'Repeated Tractor Route' => 'bg-yellow-100 text-yellow-700',
                    'Animal Intrusion Zone'  => 'bg-purple-100 text-purple-700',
                    'Unknown'                => 'bg-gray-100 text-gray-700',
                ];
            @endphp
            <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 bg-gray-50">
                <div>
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $clusterColors[$cluster->cluster_type] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $cluster->cluster_type }}
                    </span>
                    <p class="text-xs text-gray-500 mt-1">
                        Cluster #{{ $cluster->cluster_id }} •
                        {{ $cluster->point_count }} points •
                        {{ $cluster->direction ?? '—' }} direction •
                        {{ $cluster->speed ?? '—' }} km/h
                    </p>
                </div>
                <div class="text-right text-xs text-gray-400">
                    <p>Lat: {{ $cluster->center_lat }}</p>
                    <p>Lng: {{ $cluster->center_lng }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Metadata --}}
    @if($detectedObject->metadata)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-3">🔧 Metadata</h3>
        <pre class="bg-gray-50 rounded-xl p-4 text-xs text-gray-600 overflow-x-auto">{{ json_encode($detectedObject->metadata, JSON_PRETTY_PRINT) }}</pre>
    </div>
    @endif

</div>
@endsection
