@extends('layouts.admin')
@section('header_title', __('app.drone_uploads'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        @foreach([
            ['label' => 'Total Uploads', 'value' => $stats['total'], 'icon' => '🚁', 'color' => 'from-green-500 to-green-600'],
            ['label' => 'Images',        'value' => $stats['images'], 'icon' => '🖼️', 'color' => 'from-blue-500 to-blue-600'],
            ['label' => 'Videos',        'value' => $stats['videos'], 'icon' => '🎬', 'color' => 'from-purple-500 to-purple-600'],
            ['label' => 'Analyzed',      'value' => $stats['analyzed'], 'icon' => '✅', 'color' => 'from-emerald-500 to-emerald-600'],
            ['label' => 'Objects Found', 'value' => $stats['objects'], 'icon' => '🔍', 'color' => 'from-orange-500 to-orange-600'],
        ] as $stat)
        <div class="bg-gradient-to-br {{ $stat['color'] }} rounded-2xl p-5 text-white shadow-md">
            <div class="text-2xl mb-1">{{ $stat['icon'] }}</div>
            <div class="text-3xl font-extrabold">{{ number_format($stat['value']) }}</div>
            <div class="text-sm opacity-80 mt-1">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Header + Filters --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Drone Upload Registry</h2>
                <p class="text-sm text-gray-500 mt-1">Manage aerial image and video uploads for analysis</p>
            </div>
            <a href="{{ route('admin.drone.create') }}"
               class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow transition">
                <span>+</span> Upload New File
            </a>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.drone.index') }}" class="flex flex-wrap gap-3">
            <select name="farmer_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm">
                <option value="">All Farmers</option>
                @foreach($farmers as $farmer)
                    <option value="{{ $farmer->id }}" {{ request('farmer_id') == $farmer->id ? 'selected' : '' }}>
                        {{ $farmer->full_name }} ({{ $farmer->unique_farmer_id }})
                    </option>
                @endforeach
            </select>
            <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach(['pending','processing','analyzed','failed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="file_type" class="border border-gray-200 rounded-lg px-3 py-2 text-sm">
                <option value="">All Types</option>
                <option value="image" {{ request('file_type') === 'image' ? 'selected' : '' }}>Images</option>
                <option value="video" {{ request('file_type') === 'video' ? 'selected' : '' }}>Videos</option>
            </select>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">Filter</button>
            <a href="{{ route('admin.drone.index') }}" class="text-gray-500 px-4 py-2 rounded-lg text-sm border border-gray-200 hover:bg-gray-50">Clear</a>
        </form>
    </div>

    {{-- Upload Grid --}}
    @if($uploads->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
        <div class="text-6xl mb-4">🚁</div>
        <h3 class="text-xl font-bold text-gray-700 mb-2">No Drone Uploads Yet</h3>
        <p class="text-gray-500 mb-6">Upload the first drone image or video to start AI analysis.</p>
        <a href="{{ route('admin.drone.create') }}" class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-xl font-semibold">
            Upload First File
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($uploads as $upload)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
            {{-- Preview --}}
            <div class="relative h-44 bg-gray-100 overflow-hidden">
                @if($upload->file_type === 'image')
                    <img src="{{ asset('storage/' . $upload->file_path) }}"
                         alt="Drone Image"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                    <video class="w-full h-full object-cover" muted>
                        <source src="{{ asset('storage/' . $upload->file_path) }}">
                    </video>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-14 h-14 rounded-full bg-black/50 flex items-center justify-center text-white text-2xl">▶</div>
                    </div>
                @endif

                {{-- Status badge --}}
                <div class="absolute top-3 right-3">
                    @php
                        $statusClasses = [
                            'pending'    => 'bg-yellow-100 text-yellow-700',
                            'processing' => 'bg-blue-100 text-blue-700',
                            'analyzed'   => 'bg-green-100 text-green-700',
                            'failed'     => 'bg-red-100 text-red-700',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $statusClasses[$upload->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($upload->status) }}
                    </span>
                </div>

                {{-- Type badge --}}
                <div class="absolute top-3 left-3">
                    <span class="bg-black/50 text-white text-xs px-2 py-1 rounded-full">
                        {{ $upload->file_type === 'image' ? '🖼️ Image' : '🎬 Video' }}
                    </span>
                </div>
            </div>

            {{-- Info --}}
            <div class="p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-800 text-sm truncate max-w-[180px]">{{ $upload->original_filename }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $upload->file_size_formatted }}</p>
                    </div>
                    <span class="text-xs text-gray-400">{{ $upload->upload_date->diffForHumans() }}</span>
                </div>

                <div class="text-xs text-gray-600 space-y-1 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="text-green-600">👨‍🌾</span>
                        <span>{{ $upload->farmer->full_name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600">🗺️</span>
                        <span>{{ $upload->land->khasra_number ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-orange-600">🔍</span>
                        <span>{{ $upload->detected_objects_count ?? $upload->detectedObjects->count() }} objects detected</span>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('admin.drone.show', $upload->id) }}"
                       class="flex-1 text-center bg-green-50 hover:bg-green-100 text-green-700 py-2 rounded-lg text-xs font-semibold transition">
                        View Analysis
                    </a>
                    <form method="POST" action="{{ route('admin.drone.destroy', $upload->id) }}"
                          onsubmit="return confirm('Delete this upload?')" class="flex-shrink-0">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-2 rounded-lg text-xs font-semibold">
                            🗑️
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4">{{ $uploads->links() }}</div>
    @endif

</div>
@endsection
