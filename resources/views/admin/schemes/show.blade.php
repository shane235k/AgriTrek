@extends('layouts.admin')

@section('header_title', 'Scheme Details')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('admin.schemes.index') }}" class="text-gray-500 hover:text-gray-800 underline">&larr; Back to List</a>
        <a href="{{ route('admin.schemes.edit', $scheme->id) }}" class="bg-purple-100 text-purple-700 px-4 py-2 rounded-lg font-semibold hover:bg-purple-200">Edit Scheme Details</a>
    </div>

    <!-- Scheme Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <div class="flex justify-between items-start mb-4 border-b pb-4">
            <div>
                <h3 class="text-3xl font-bold text-purple-700">{{ $scheme->scheme_name }}</h3>
                <p class="text-xl font-semibold text-gray-900 mt-2">Grant Amount: ₹{{ number_format($scheme->amount, 2) }}</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
            <div>
                <h4 class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-2">Description</h4>
                <p class="text-gray-800 leading-relaxed">{{ $scheme->description }}</p>
            </div>
            <div>
                <h4 class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-2">Eligibility Criteria</h4>
                <p class="text-gray-800 leading-relaxed bg-gray-50 p-4 rounded-lg border">{{ $scheme->eligibility_criteria }}</p>
            </div>
        </div>
    </div>

    <!-- Enrolled Farmers List & Approval -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-xl font-bold text-gray-800 border-b pb-4 mb-6">Enrolled Farmers ({{ $scheme->farmers->count() }})</h3>
        
        @if($scheme->farmers->isEmpty())
            <p class="text-gray-500 text-center py-4">No farmers have applied for this scheme yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Farmer Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applied Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Approved Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Current Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Admin Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($scheme->farmers as $farmer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.farmers.show', $farmer->id) }}" class="font-medium text-indigo-600 hover:underline">{{ $farmer->name }}</a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($farmer->pivot->applied_date)->format('d M, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $farmer->pivot->approved_date ? \Carbon\Carbon::parse($farmer->pivot->approved_date)->format('d M, Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($farmer->pivot->status === 'approved')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-bold">Approved</span>
                                @elseif($farmer->pivot->status === 'rejected')
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-bold">Rejected</span>
                                @else
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-bold">Applied/Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <!-- Status Update Form -->
                                <form action="{{ route('admin.schemes.update_status', [$scheme->id, $farmer->id]) }}" method="POST" class="flex items-center justify-end space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="text-sm rounded border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200" onchange="this.form.submit()">
                                        <option value="applied" {{ $farmer->pivot->status === 'applied' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $farmer->pivot->status === 'approved' ? 'selected' : '' }}>Approve</option>
                                        <option value="rejected" {{ $farmer->pivot->status === 'rejected' ? 'selected' : '' }}>Reject</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
