@extends('layouts.admin')

@section('header_title', 'Beneficiary Schemes')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    .scheme-card {
        border-radius: 2rem;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6 font-['Plus_Jakarta_Sans']">

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Top Hero Header Panel -->
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-emerald-950 via-agrigreen to-green-900 text-white p-8 md:p-10 shadow-xl">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-green-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-yellow-500/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-agrigold text-xs font-bold uppercase tracking-wider mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-agrigold animate-pulse"></span>
                    Direct Benefit Transfer
                </div>
                <h1 class="text-3xl md:text-4xl font-heading font-extrabold tracking-tight">Government Beneficiary Schemes</h1>
                <p class="text-green-100/80 text-sm mt-2 leading-relaxed">
                    Administer direct benefit grants, check eligibility requirements, and process farmer subsidy allocations for crop yields and precision equipment.
                </p>
            </div>
            
            <a href="{{ route('admin.schemes.create') }}" class="shrink-0 bg-white hover:bg-green-50 text-agrigreen font-extrabold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2 active:scale-95 text-sm">
                <svg class="w-4 h-4 text-agrigreen" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg> Add Scheme Record
            </a>
        </div>
    </div>

    <!-- Quick Telemetry Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-panel scheme-card p-6 flex items-center gap-4 bg-white">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 flex items-center justify-center text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Cataloged Schemes</p>
                <p class="text-2xl font-black text-gray-900 mt-0.5">{{ $schemes->total() }}</p>
            </div>
        </div>
        <div class="glass-panel scheme-card p-6 flex items-center gap-4 bg-white">
            <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-agrigreen">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Beneficiary Feeds</p>
                <p class="text-2xl font-black text-gray-900 mt-0.5">Active</p>
            </div>
        </div>
        <div class="glass-panel scheme-card p-6 flex items-center gap-4 bg-white">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Allocation Status</p>
                <p class="text-2xl font-black text-gray-900 mt-0.5">Direct Disbursals</p>
            </div>
        </div>
    </div>

    <!-- Actions & Filter Panel -->
    <div class="glass-panel scheme-card p-6 md:p-8 bg-white">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="w-full md:w-1/2">
                <!-- Search Bar -->
                <form method="GET" action="{{ route('admin.schemes.index') }}" class="flex w-full">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search schemes by name..." class="w-full rounded-l-2xl border-gray-200 focus:border-agrigreen focus:ring focus:ring-green-150 text-sm py-3.5 px-4 bg-white/70 font-semibold text-gray-800 outline-none">
                    <button type="submit" class="bg-agrigreen hover:bg-green-800 text-white font-bold px-6 rounded-r-2xl shadow-md transition-all active:scale-95 flex items-center justify-center">
                        Search
                    </button>
                </form>
            </div>

            @if($search)
                <a href="{{ route('admin.schemes.index') }}" class="text-sm font-bold text-gray-400 hover:text-agrigreen transition-all flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Clear Active Search
                </a>
            @endif
        </div>
    </div>

    <!-- Data Table View -->
    <div class="glass-panel scheme-card p-6 md:p-8 bg-white">
        <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Scheme Name</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Benefit Amount (₹)</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Eligibility Criteria</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Enrollment Status</th>
                        <th class="px-6 py-4 text-right text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Administrative Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($schemes as $scheme)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap font-black text-agrigreen">{{ $scheme->scheme_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 font-extrabold">₹{{ number_format($scheme->amount, 2) }}</td>
                        <td class="px-6 py-4 text-gray-550 font-medium truncate max-w-xs" title="{{ $scheme->eligibility_criteria }}">
                            {{ Str::limit($scheme->eligibility_criteria, 45) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-3 py-1 rounded-full text-xs font-black">
                                {{ $scheme->farmers_count }} Farmers
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-bold space-x-3">
                            <a href="{{ route('admin.schemes.show', $scheme->id) }}" class="text-blue-600 hover:underline">Manage</a>
                            <a href="{{ route('admin.schemes.edit', $scheme->id) }}" class="text-agrigreen hover:underline">Edit</a>
                            
                            <form action="{{ route('admin.schemes.destroy', $scheme->id) }}" method="POST" class="inline-block" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete this government beneficiary scheme?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400 font-medium">No government beneficiary schemes match the query.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $schemes->links() }}
        </div>
    </div>

</div>
@endsection
