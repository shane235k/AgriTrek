@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="schemeList()">
    <!-- Top Bar -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Beneficiary Schemes</h1>
            <p class="text-sm text-gray-500">Manage government and local schemes for farmers.</p>
        </div>
        <a href="{{ route('schemes.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#1a5c38] text-white rounded-lg shadow hover:bg-[#0d3320] transition-colors focus:ring-2 focus:ring-[#f5a623] focus:outline-none font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Scheme
        </a>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Total Schemes -->
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-gray-400" data-aos="fade-up" data-aos-delay="0">
            <p class="text-sm text-gray-500 font-medium">Total Schemes</p>
            <p class="text-2xl font-bold text-[#0d3320] mt-1">{{ \App\Models\Scheme::count() ?? 0 }}</p>
        </div>
        <!-- Active Schemes -->
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-[#1a5c38]" data-aos="fade-up" data-aos-delay="50">
            <p class="text-sm text-gray-500 font-medium">Active Schemes</p>
            <p class="text-2xl font-bold text-[#1a5c38] mt-1">{{ \App\Models\Scheme::where('status', 'Active')->count() ?? 0 }}</p>
        </div>
        <!-- Expired Schemes -->
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500" data-aos="fade-up" data-aos-delay="100">
            <p class="text-sm text-gray-500 font-medium">Expired Schemes</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ \App\Models\Scheme::where('status', 'Expired')->count() ?? 0 }}</p>
        </div>
        <!-- Total Beneficiaries -->
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-[#f5a623]" data-aos="fade-up" data-aos-delay="150">
            <p class="text-sm text-gray-500 font-medium">Total Beneficiaries</p>
            <p class="text-2xl font-bold text-[#f5a623] mt-1">{{ \App\Models\Enrollment::count() ?? 0 }}</p>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
        <form action="{{ route('schemes.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1 w-full">
                <label for="search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-[#1a5c38] focus:border-[#1a5c38] sm:text-sm" placeholder="Search by scheme name, category...">
                </div>
            </div>
            <div class="w-full md:w-48">
                <label for="status" class="sr-only">Status</label>
                <select name="status" id="status" class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:ring-[#1a5c38] focus:border-[#1a5c38] sm:text-sm text-gray-700">
                    <option value="">All Statuses</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Expired" {{ request('status') == 'Expired' ? 'selected' : '' }}>Expired</option>
                    <option value="Upcoming" {{ request('status') == 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                </select>
            </div>
            <div class="w-full md:w-48">
                <label for="category" class="sr-only">Category</label>
                <select name="category" id="category" class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg focus:ring-[#1a5c38] focus:border-[#1a5c38] sm:text-sm text-gray-700">
                    <option value="">All Categories</option>
                    <option value="Central Government" {{ request('category') == 'Central Government' ? 'selected' : '' }}>Central</option>
                    <option value="State Government" {{ request('category') == 'State Government' ? 'selected' : '' }}>State</option>
                    <option value="Local Body" {{ request('category') == 'Local Body' ? 'selected' : '' }}>Local</option>
                    <option value="NGO" {{ request('category') == 'NGO' ? 'selected' : '' }}>NGO</option>
                </select>
            </div>
            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium border border-gray-200">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'category']))
                    <a href="{{ route('schemes.index') }}" class="w-full md:w-auto px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors font-medium border border-red-100 text-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Scheme Cards Grid -->
    @if(isset($schemes) && $schemes->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($schemes as $index => $scheme)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col relative group" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    
                    <!-- Banner Strip -->
                    @php
                        $statusColors = [
                            'Active' => 'bg-gradient-to-r from-[#1a5c38] to-green-500',
                            'Expired' => 'bg-gradient-to-r from-red-600 to-red-400',
                            'Upcoming' => 'bg-gradient-to-r from-[#f5a623] to-yellow-400'
                        ];
                        $statusBg = $statusColors[$scheme->status] ?? 'bg-gradient-to-r from-gray-500 to-gray-400';
                    @endphp
                    <div class="h-2 w-full {{ $statusBg }}"></div>

                    <!-- Card Header -->
                    <div class="p-5 flex-1 flex flex-col relative">
                        <div class="flex justify-between items-start mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#1a5c38]/10 text-[#1a5c38]">
                                {{ $scheme->category }}
                            </span>
                            @if($scheme->status == 'Active')
                                <span class="flex h-3 w-3 relative">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                </span>
                            @endif
                        </div>
                        
                        <h3 class="text-xl font-bold text-[#0d3320] mb-2 line-clamp-1" title="{{ $scheme->name }}">{{ $scheme->name }}</h3>
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $scheme->description }}</p>

                        <div class="mt-auto space-y-3">
                            <div class="flex items-center gap-2">
                                <div class="bg-[#f5a623]/20 p-1.5 rounded-md text-[#f5a623]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <span class="font-semibold text-gray-800">₹ {{ number_format($scheme->benefit_amount) }} / {{ $scheme->per_unit ?? 'unit' }}</span>
                            </div>

                            @php
                                $endDate = \Carbon\Carbon::parse($scheme->end_date);
                                $daysLeft = now()->diffInDays($endDate, false);
                                $isExpiringSoon = $daysLeft > 0 && $daysLeft <= 7;
                            @endphp
                            <div class="flex items-center gap-2 text-sm {{ $isExpiringSoon ? 'text-red-600 font-medium' : 'text-gray-500' }}">
                                <span>Deadline: {{ $endDate->format('M d, Y') }}</span>
                                @if($isExpiringSoon)
                                    <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full ml-auto">Expires in {{ $daysLeft }} days</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 text-sm text-gray-500 border-t pt-3 mt-3">
                                <svg class="w-4 h-4 text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span><strong class="text-gray-700">{{ $scheme->enrollments_count ?? 0 }}</strong> Enrolled Farmers</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Actions -->
                    <div class="bg-gray-50 px-5 py-3 border-t border-gray-100 flex justify-between items-center opacity-90 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('schemes.show', $scheme) }}" class="text-sm font-medium text-[#1a5c38] hover:text-[#0d3320] flex items-center gap-1">
                            View
                        </a>
                        <a href="{{ route('schemes.edit', $scheme) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1">
                            Edit
                        </a>
                        <form action="{{ route('schemes.destroy', $scheme) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this scheme?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 flex items-center gap-1">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $schemes->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm p-12 text-center border border-dashed border-gray-300" data-aos="fade-in">
            <div class="w-20 h-20 bg-[#1a5c38]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No schemes found</h3>
            <p class="text-gray-500 mb-6">Create your first beneficiary scheme to get started.</p>
            <a href="{{ route('schemes.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1a5c38] text-white rounded-lg shadow hover:bg-[#0d3320] transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create New Scheme
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('schemeList', () => ({
            // any alpine logic needed
        }))
    });
</script>
@endpush
@endsection
