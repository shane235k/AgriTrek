@extends('layouts.admin')

@section('header_title', 'Reports — Farmers')

@section('content')
<div class="space-y-6 max-w-7xl">
    <p class="text-sm text-gray-600">Export and preview farmer registry data from the database.</p>

    @include('admin.reports._nav', ['active' => 'farmers'])

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Total farmers</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $totalFarmers }}</p>
        </div>
        <div class="bg-white border border-agri-primary/10 rounded-2xl p-4">
            <p class="text-xs font-semibold uppercase text-gray-500">Verified</p>
            <p class="text-2xl font-bold text-agri-dark mt-1">{{ $verifiedFarmers }}</p>
        </div>
        <div class="flex items-end gap-2 flex-wrap">
            <a href="{{ route('admin.reports.farmers.pdf', request()->query()) }}" class="px-4 py-2 rounded-full bg-agri-primary text-white text-sm font-semibold">PDF</a>
            <a href="{{ route('admin.reports.farmers.excel', request()->query()) }}" class="px-4 py-2 rounded-full border border-agri-primary/30 text-agri-primary text-sm font-semibold">Excel</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-2 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">District</label>
            <select name="district" class="rounded-lg border-gray-200 text-sm">
                <option value="">All districts</option>
                @foreach($districts as $d)
                <option value="{{ $d }}" @selected(request('district') === $d)>{{ $d }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-agri-primary text-white text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white border border-agri-primary/10 rounded-2xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-agri-soft/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aadhaar</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Phone</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Location</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Area (acres)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($farmers as $farmer)
                <tr class="hover:bg-agri-soft/30">
                    <td class="px-4 py-3 text-gray-500">#{{ $farmer->id }}</td>
                    <td class="px-4 py-3 font-medium text-agri-dark">{{ $farmer->full_name }}</td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $farmer->aadhaar_number }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $farmer->phone }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $farmer->village }}, {{ $farmer->district }}</td>
                    <td class="px-4 py-3 text-agri-primary font-semibold">{{ $farmer->lands->sum('area_in_acres') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No records for this filter.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $farmers->appends(request()->query())->links() }}</div>
    </div>
</div>
@endsection
