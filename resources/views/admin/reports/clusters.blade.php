@extends('layouts.admin')
@section('header_title', 'Reports — Clusters')
@section('content')
<div class="space-y-6 max-w-7xl">
    @include('admin.reports._nav', ['active' => 'clusters'])
    <div class="bg-white border border-agri-primary/10 rounded-2xl overflow-hidden">
        <table class="min-w-full text-sm divide-y divide-gray-100">
            <thead class="bg-agri-soft/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Cluster type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Points</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Object type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($clusters as $cluster)
                <tr class="hover:bg-agri-soft/30">
                    <td class="px-4 py-3 font-medium">{{ $cluster->cluster_type }}</td>
                    <td class="px-4 py-3">{{ $cluster->point_count }}</td>
                    <td class="px-4 py-3">{{ $cluster->object_type }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $cluster->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">No trajectory clusters.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $clusters->links() }}</div>
    </div>
</div>
@endsection
