@extends('layouts.admin')

@section('header_title', 'Farmers')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-sm text-gray-600">Manage registered farmers and verification status.</p>
        <a href="{{ route('admin.farmers.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-agri-primary hover:bg-agri-dark text-white text-sm font-semibold transition">
            Add farmer
        </a>
    </div>

    <div class="bg-white border border-agri-primary/10 rounded-2xl p-4 md:p-6">
        <form method="GET" action="{{ route('admin.farmers.index') }}" class="flex flex-col sm:flex-row gap-2 mb-6">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name, phone, village, ID..."
                class="flex-1 rounded-xl border-gray-200 text-sm focus:border-agri-primary focus:ring-agri-primary/20">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-agri-primary text-white text-sm font-semibold hover:bg-agri-dark">Search</button>
            @if(!empty($search))
            <a href="{{ route('admin.farmers.index') }}" class="px-4 py-2.5 text-sm text-gray-500 hover:text-agri-primary">Clear</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-agri-soft/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aadhaar</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Village</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 bg-white">
                    @forelse($farmers as $farmer)
                    <tr class="hover:bg-agri-soft/30">
                        <td class="px-4 py-3 text-gray-500">{{ $farmer->id }}</td>
                        <td class="px-4 py-3 font-medium text-agri-dark">{{ $farmer->full_name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $farmer->phone }}</td>
                        <td class="px-4 py-3 text-gray-600 font-mono text-xs">{{ $farmer->aadhaar_number }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $farmer->village }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.farmers.show', $farmer) }}" class="text-agri-primary hover:underline">View</a>
                            <a href="{{ route('admin.farmers.edit', $farmer) }}" class="text-gray-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.farmers.destroy', $farmer) }}" method="POST" class="inline" onsubmit="return confirm('Delete this farmer?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No farmers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $farmers->links() }}</div>
    </div>
</div>
@endsection
