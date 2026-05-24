@extends('layouts.admin')
@section('header_title', 'Detected Objects Registry')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Type Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
        @php
            $typeIcons = [
                'Crop Zone'=>'🌾','Pest Area'=>'🐛','Waterlogged Area'=>'💧',
                'Dry Patch'=>'☀️','Tractor'=>'🚜','Animal'=>'🐄','Worker'=>'👷'
            ];
            $typeColors = [
                'Crop Zone'=>'green','Pest Area'=>'red','Waterlogged Area'=>'blue',
                'Dry Patch'=>'yellow','Tractor'=>'gray','Animal'=>'orange','Worker'=>'purple'
            ];
        @endphp
        @foreach($typeStats as $stat)
        @php $col = $typeColors[$stat->object_type] ?? 'gray'; @endphp
        <div class="bg-{{ $col }}-50 border border-{{ $col }}-100 rounded-xl p-3 text-center">
            <div class="text-2xl">{{ $typeIcons[$stat->object_type] ?? '❓' }}</div>
            <div class="text-lg font-extrabold text-{{ $col }}-700 mt-1">{{ $stat->count }}</div>
            <div class="text-xs text-{{ $col }}-500 leading-tight mt-0.5">{{ $stat->object_type }}</div>
            <div class="text-xs text-gray-400 mt-1">{{ number_format($stat->avg_confidence, 1) }}% avg</div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('admin.objects.index') }}" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Object Type</label>
                <select name="type" class="border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    <option value="">All Types</option>
                    @foreach($objectTypes as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Min Confidence</label>
                <input type="number" name="min_confidence" value="{{ request('min_confidence') }}"
                       min="0" max="100" placeholder="e.g. 70"
                       class="border border-gray-200 rounded-lg px-3 py-2 text-sm w-28">
            </div>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">Filter</button>
            <a href="{{ route('admin.objects.index') }}" class="border border-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Object Type</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Confidence</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Drone Upload</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Farmer</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Land</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Detected</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($objects as $obj)
                @php $col = $typeColors[$obj->object_type] ?? 'gray'; @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-{{ $col }}-100 text-{{ $col }}-700">
                            {{ $typeIcons[$obj->object_type] ?? '❓' }} {{ $obj->object_type }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-16 h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $obj->confidence_score >= 80 ? 'bg-green-500' : ($obj->confidence_score >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}"
                                     style="width: {{ $obj->confidence_score }}%"></div>
                            </div>
                            <span class="font-bold text-gray-700">{{ number_format($obj->confidence_score, 1) }}%</span>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-gray-600">{{ $obj->droneUpload->original_filename ?? 'N/A' }}</td>
                    <td class="px-5 py-4 text-gray-600">{{ $obj->droneUpload->farmer->full_name ?? 'N/A' }}</td>
                    <td class="px-5 py-4 text-gray-600">{{ $obj->droneUpload->land->khasra_number ?? 'N/A' }}</td>
                    <td class="px-5 py-4 text-gray-400 text-xs">{{ $obj->created_at->diffForHumans() }}</td>
                    <td class="px-5 py-4">
                        <a href="{{ route('admin.objects.show', $obj->id) }}"
                           class="text-green-600 hover:underline text-xs font-semibold">Details →</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-10 text-gray-400">No detected objects found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $objects->links() }}</div>
    </div>

</div>
@endsection
