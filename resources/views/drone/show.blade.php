@extends('layouts.admin')
@section('header_title', 'Drone Upload Analysis')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Back + Actions --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.drone.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-gray-800 text-sm font-medium transition">
            ← Back to Uploads
        </a>
        <form method="POST" action="{{ route('admin.drone.destroy', $drone->id) }}"
              onsubmit="return confirm('Delete this upload and all detections?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-sm bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-lg font-semibold transition">
                🗑️ Delete Upload
            </button>
        </form>
    </div>

    {{-- Main Info Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-6 text-white flex gap-6 items-start">
            <div class="text-5xl">{{ $drone->file_type === 'image' ? '🖼️' : '🎬' }}</div>
            <div class="flex-1">
                <h2 class="text-xl font-bold">{{ $drone->original_filename }}</h2>
                <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-300">
                    <span>{{ $drone->file_size_formatted }}</span>
                    <span>•</span>
                    <span>{{ ucfirst($drone->file_type) }}</span>
                    <span>•</span>
                    <span>{{ $drone->upload_date->format('d M Y, h:i A') }}</span>
                </div>
                @php
                    $sc = ['pending'=>'yellow','processing'=>'blue','analyzed'=>'green','failed'=>'red'];
                    $c = $sc[$drone->status] ?? 'gray';
                @endphp
                <span class="mt-2 inline-block bg-{{ $c }}-100 text-{{ $c }}-700 px-3 py-1 rounded-full text-xs font-bold">
                    {{ ucfirst($drone->status) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Farmer</p>
                <p class="font-semibold text-gray-800">{{ $drone->farmer->full_name ?? 'N/A' }}</p>
                <p class="text-xs text-gray-400">{{ $drone->farmer->unique_farmer_id ?? '' }}</p>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Land Parcel</p>
                <p class="font-semibold text-gray-800">{{ $drone->land->khasra_number ?? 'N/A' }}</p>
                <p class="text-xs text-gray-400">{{ $drone->land->area_in_acres ?? '' }} acres</p>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-400 uppercase font-bold mb-1">Objects Detected</p>
                <p class="font-semibold text-gray-800 text-2xl">{{ $drone->detectedObjects->count() }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Preview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📸 File Preview</h3>
            @if($drone->file_type === 'image')
                <img src="{{ asset('storage/' . $drone->file_path) }}"
                     alt="Drone Image" class="w-full rounded-xl max-h-80 object-contain bg-gray-50 border">
            @else
                <video controls class="w-full rounded-xl max-h-80 bg-black">
                    <source src="{{ asset('storage/' . $drone->file_path) }}">
                    Your browser does not support the video tag.
                </video>
            @endif
        </div>

        {{-- Detected Objects --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🔍 Detected Objects</h3>
            @if($drone->detectedObjects->isEmpty())
                <div class="text-center py-10 text-gray-400">
                    <p class="text-3xl mb-2">🤖</p>
                    <p>No objects detected yet.</p>
                </div>
            @else
                <div class="space-y-3 max-h-72 overflow-y-auto pr-2">
                    @foreach($drone->detectedObjects as $obj)
                    @php
                        $typeColors = [
                            'Crop Zone'        => 'bg-green-100 text-green-700',
                            'Pest Area'        => 'bg-red-100 text-red-700',
                            'Waterlogged Area' => 'bg-blue-100 text-blue-700',
                            'Dry Patch'        => 'bg-yellow-100 text-yellow-700',
                            'Tractor'          => 'bg-gray-100 text-gray-700',
                            'Animal'           => 'bg-orange-100 text-orange-700',
                            'Worker'           => 'bg-purple-100 text-purple-700',
                        ];
                    @endphp
                    <div class="flex items-center justify-between p-3 rounded-xl border border-gray-100 hover:bg-gray-50">
                        <div class="flex items-center gap-3">
                            <span class="px-2 py-1 rounded-lg text-xs font-bold {{ $typeColors[$obj->object_type] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $obj->object_type }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-800">{{ number_format($obj->confidence_score, 1) }}%</p>
                            <p class="text-xs text-gray-400">confidence</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Object type chart --}}
                @php
                    $typeCounts = $drone->detectedObjects->groupBy('object_type')->map->count();
                @endphp
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-2">Distribution</p>
                    @foreach($typeCounts as $type => $count)
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs text-gray-600 w-32 truncate">{{ $type }}</span>
                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500 rounded-full"
                                 style="width: {{ ($count / $drone->detectedObjects->count()) * 100 }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-gray-700">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Notes --}}
    @if($drone->notes)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-2">📝 Notes</h3>
        <p class="text-gray-600">{{ $drone->notes }}</p>
    </div>
    @endif

</div>
@endsection
