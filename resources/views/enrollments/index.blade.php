@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="enrollmentList()">
    
    <!-- TOP BAR -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Scheme Enrollments</h1>
            <p class="text-sm text-gray-500">Manage and track all farmer enrollments across various schemes.</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="inline-flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-lg shadow-sm hover:bg-green-100 border border-green-200 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export to Excel
            </button>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100" data-aos="fade-up" data-aos-delay="50">
        <form action="{{ route('enrollments.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 lg:grid-cols-6 gap-4 items-end">
            <div class="md:col-span-2 lg:col-span-1">
                <label for="scheme" class="block text-xs font-medium text-gray-700 mb-1">Scheme</label>
                <select name="scheme" id="scheme" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                    <option value="">All Schemes</option>
                    @foreach(\App\Models\Scheme::all() as $s)
                        <option value="{{ $s->id }}" {{ request('scheme') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="md:col-span-2 lg:col-span-1">
                <label for="farmer" class="block text-xs font-medium text-gray-700 mb-1">Farmer</label>
                <input type="text" name="farmer" id="farmer" value="{{ request('farmer') }}" placeholder="Name or Phone" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
            </div>

            <div class="md:col-span-1 lg:col-span-1">
                <label for="district" class="block text-xs font-medium text-gray-700 mb-1">District</label>
                <input type="text" name="district" id="district" value="{{ request('district') }}" placeholder="District name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
            </div>

            <div class="md:col-span-2 lg:col-span-1">
                <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Benefit Status</label>
                <select name="status" id="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                    <option value="">All Statuses</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Disbursed" {{ request('status') == 'Disbursed' ? 'selected' : '' }}>Disbursed</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="md:col-span-2 lg:col-span-1">
                <label for="date_range" class="block text-xs font-medium text-gray-700 mb-1">Date Range</label>
                <input type="text" name="date_range" id="date_range" value="{{ request('date_range') }}" placeholder="YYYY-MM-DD to YYYY-MM-DD" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm text-xs">
            </div>

            <div class="md:col-span-1 lg:col-span-1 flex gap-2">
                <button type="submit" class="w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition-colors font-medium border border-gray-200 text-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- MAIN CONTENT -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        
        <!-- BULK ACTIONS TOOLBAR -->
        <div class="bg-gray-50 p-4 border-b border-gray-100 flex flex-wrap justify-between items-center gap-4" x-show="selected.length > 0" style="display: none;" x-transition>
            <div class="flex items-center gap-2">
                <span class="bg-[#1a5c38] text-white text-xs font-bold px-2.5 py-1 rounded-full" x-text="selected.length"></span>
                <span class="text-sm font-medium text-gray-700">enrollments selected</span>
            </div>
            <form action="{{ route('enrollments.bulk-update') ?? '#' }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="hidden" name="selected_ids" :value="selected.join(',')">
                <select name="bulk_status" class="block rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] text-sm py-1.5" required>
                    <option value="">Change Status...</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Disbursed">Disbursed</option>
                    <option value="Rejected">Rejected</option>
                </select>
                <button type="submit" class="px-4 py-1.5 bg-[#f5a623] text-[#0d3320] rounded-md font-bold text-sm hover:bg-yellow-500 transition-colors shadow-sm">
                    Apply
                </button>
            </form>
        </div>

        <!-- ENROLLMENTS TABLE -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-white">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-10">
                            <input type="checkbox" @click="toggleAll" :checked="isAllSelected" class="rounded border-gray-300 text-[#1a5c38] focus:ring-[#1a5c38]">
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider"># ID</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Farmer</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Scheme</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Land Parcel</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Enrolled Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Benefit Amount</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($enrollments ?? [] as $enrollment)
                        <tr class="hover:bg-gray-50 transition-colors" :class="{ 'bg-green-50': selected.includes({{ $enrollment->id }}) }">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" value="{{ $enrollment->id }}" x-model="selected" class="rounded border-gray-300 text-[#1a5c38] focus:ring-[#1a5c38]">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                ENR-{{ str_pad($enrollment->id, 5, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-[#1a5c38]/10 flex items-center justify-center text-[#1a5c38] font-bold text-xs">
                                        {{ substr($enrollment->farmer->name ?? 'F', 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">{{ $enrollment->farmer->name ?? 'Unknown' }}</p>
                                        <p class="text-xs text-gray-500">{{ $enrollment->farmer->phone ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-[#1a5c38] line-clamp-1" title="{{ $enrollment->scheme->name ?? '' }}">{{ $enrollment->scheme->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $enrollment->scheme->code ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                @if($enrollment->land)
                                    {{ $enrollment->land->area }} acres
                                    <span class="block text-xs text-gray-400">ID: {{ $enrollment->land->id }}</span>
                                @else
                                    <span class="text-gray-400 italic">Not specified</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $enrollment->created_at->format('d M, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">
                                ₹{{ number_format($enrollment->scheme->benefit_amount ?? 0) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'Pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'Approved' => 'bg-green-100 text-green-800 border-green-200',
                                        'Disbursed' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'Rejected' => 'bg-red-100 text-red-800 border-red-200',
                                    ];
                                    $color = $statusColors[$enrollment->status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $color }}">
                                    {{ $enrollment->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button type="button" class="text-blue-600 hover:text-blue-900 mx-1" title="View Details">👁️</button>
                                <button type="button" class="text-gray-400 hover:text-gray-600 mx-1" title="Download Certificate">📄</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <h3 class="text-sm font-medium text-gray-900">No enrollments found</h3>
                                <p class="text-sm text-gray-500 mt-1">Try adjusting your filters or wait for new enrollments.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- PAGINATION -->
        @if(isset($enrollments) && $enrollments->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('enrollmentList', () => ({
            selected: [],
            allIds: @json($enrollments->pluck('id') ?? []),
            
            get isAllSelected() {
                return this.selected.length === this.allIds.length && this.allIds.length > 0;
            },
            
            toggleAll() {
                if (this.isAllSelected) {
                    this.selected = [];
                } else {
                    this.selected = [...this.allIds];
                }
            }
        }));
    });
</script>
@endpush
@endsection
