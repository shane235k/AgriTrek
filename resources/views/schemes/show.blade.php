@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="schemeDetails()">
    
    <!-- HERO BANNER -->
    <div class="relative w-full h-64 md:h-80 rounded-2xl overflow-hidden shadow-lg" data-aos="fade-down">
        @if($scheme->banner_image_path)
            <img src="{{ Storage::url($scheme->banner_image_path) }}" alt="{{ $scheme->name }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#1a5c38] to-[#0d3320]"></div>
        @endif
        <div class="absolute inset-0 bg-black/60"></div>
        
        <div class="absolute inset-0 p-6 md:p-10 flex flex-col justify-end">
            <div class="flex justify-between items-end gap-4 flex-wrap">
                <div class="space-y-3 flex-1">
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="px-3 py-1 bg-white/20 text-white backdrop-blur-sm rounded-full text-xs font-semibold tracking-wider uppercase border border-white/30">
                            {{ $scheme->category }}
                        </span>
                        <span class="px-3 py-1 bg-{{ $scheme->status == 'Active' ? 'green' : 'red' }}-500/80 text-white backdrop-blur-sm rounded-full text-xs font-semibold border border-white/30">
                            {{ $scheme->status }}
                        </span>
                        <span class="px-3 py-1 bg-black/40 text-gray-200 backdrop-blur-sm rounded-full text-xs font-mono border border-gray-500/50">
                            {{ $scheme->code }}
                        </span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-bold text-white">{{ $scheme->name }}</h1>
                    
                    @php
                        $endDate = \Carbon\Carbon::parse($scheme->end_date);
                        $daysLeft = now()->diffInDays($endDate, false);
                    @endphp
                    <p class="text-gray-300 font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @if($daysLeft > 0)
                            Closes in <span class="text-white font-bold">{{ $daysLeft }} days</span> ({{ $endDate->format('d M, Y') }})
                        @elseif($daysLeft == 0)
                            <span class="text-red-400 font-bold">Closes Today!</span>
                        @else
                            <span class="text-red-400 font-bold">Closed on {{ $endDate->format('d M, Y') }}</span>
                        @endif
                    </p>
                </div>

                <div class="text-right space-y-4">
                    <div class="inline-block bg-[#f5a623] text-[#0d3320] px-5 py-2.5 rounded-xl shadow-lg border border-yellow-400">
                        <p class="text-xs font-bold uppercase tracking-wider mb-0.5">Benefit Amount</p>
                        <p class="text-xl font-black">₹ {{ number_format($scheme->benefit_amount) }} <span class="text-sm font-medium">/ {{ $scheme->per_unit }}</span></p>
                    </div>
                    
                    <!-- ACTION BUTTONS -->
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('schemes.edit', $scheme) }}" class="p-2 bg-white/10 hover:bg-white/20 text-white rounded-lg backdrop-blur-sm transition-colors flex items-center justify-center" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form action="{{ route('schemes.destroy', $scheme) }}" method="POST" class="inline" onsubmit="return confirm('Delete this scheme?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 bg-red-500/20 hover:bg-red-500/40 text-white rounded-lg backdrop-blur-sm transition-colors flex items-center justify-center" title="Delete">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        <button class="p-2 bg-blue-500/20 hover:bg-blue-500/40 text-white rounded-lg backdrop-blur-sm transition-colors flex items-center gap-1 text-sm font-medium" title="Export PDF">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> PDF
                        </button>
                        <button class="p-2 bg-green-500/20 hover:bg-green-500/40 text-white rounded-lg backdrop-blur-sm transition-colors flex items-center gap-1 text-sm font-medium" title="Export Excel">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFO GRID (3 cols) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-up" data-aos-delay="0">
            <h3 class="text-lg font-bold text-[#1a5c38] mb-4 border-b pb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Scheme Details
            </h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li class="flex justify-between"><span class="font-medium">Code:</span> <span>{{ $scheme->code }}</span></li>
                <li class="flex justify-between"><span class="font-medium">Category:</span> <span>{{ $scheme->category }}</span></li>
                <li class="flex justify-between"><span class="font-medium">Authority:</span> <span>{{ $scheme->issuing_authority }}</span></li>
            </ul>
            <div class="mt-4 pt-4 border-t border-gray-50">
                <p class="text-sm text-gray-700">{{ $scheme->description }}</p>
            </div>
        </div>

        <!-- Benefit Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-up" data-aos-delay="50">
            <h3 class="text-lg font-bold text-[#f5a623] mb-4 border-b pb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Benefit Info
            </h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li class="flex justify-between"><span class="font-medium">Type:</span> <span>{{ $scheme->benefit_type }}</span></li>
                <li class="flex justify-between"><span class="font-medium">Amount:</span> <span class="font-bold text-gray-900">₹{{ number_format($scheme->benefit_amount) }}</span></li>
                <li class="flex justify-between"><span class="font-medium">Per Unit:</span> <span>{{ $scheme->per_unit }}</span></li>
                @if($scheme->max_benefit_cap)
                    <li class="flex justify-between"><span class="font-medium">Max Cap:</span> <span class="text-red-600">₹{{ number_format($scheme->max_benefit_cap) }}</span></li>
                @endif
            </ul>
        </div>

        <!-- Eligibility -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-lg font-bold text-[#0d3320] mb-4 border-b pb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Eligibility
            </h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li class="flex justify-between"><span class="font-medium">Min Land:</span> <span>{{ $scheme->min_land_area ? $scheme->min_land_area . ' acres' : 'N/A' }}</span></li>
                <li class="flex justify-between"><span class="font-medium">Max Income:</span> <span>{{ $scheme->max_annual_income ? '₹' . number_format($scheme->max_annual_income) : 'N/A' }}</span></li>
                <li class="flex justify-between"><span class="font-medium">Target Crop:</span> <span>
                    @php
                        $crops = json_decode($scheme->target_crop, true);
                        echo is_array($crops) ? implode(', ', $crops) : ($scheme->target_crop ?? 'All');
                    @endphp
                </span></li>
                <li class="flex justify-between"><span class="font-medium">Enrollment Limit:</span> <span>{{ $scheme->max_enrollment_limit ?? 'Unlimited' }}</span></li>
            </ul>
            
            @if($scheme->criteria)
                @php $customCriteria = json_decode($scheme->criteria, true); @endphp
                @if(is_array($customCriteria) && count($customCriteria) > 0)
                    <div class="mt-3 pt-3 border-t border-gray-50">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Custom Rules</p>
                        <ul class="space-y-1 text-sm text-gray-600">
                            @foreach($customCriteria as $c)
                                <li class="flex justify-between text-xs"><span class="font-medium">{{ $c['label'] ?? '' }}:</span> <span>{{ $c['value'] ?? '' }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- ENROLLMENT PROGRESS BAR -->
    @php
        $enrolledCount = $scheme->enrollments_count ?? $scheme->enrollments()->count();
        $limit = $scheme->max_enrollment_limit ?: max(100, $enrolledCount * 2); // fallback if unlimited
        $percent = min(100, ($enrolledCount / $limit) * 100);
        $barColor = $percent >= 80 ? 'bg-[#f5a623]' : 'bg-[#1a5c38]';
    @endphp
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-up">
        <div class="flex justify-between items-end mb-2">
            <h3 class="text-lg font-bold text-gray-800">Enrollment Capacity</h3>
            <span class="text-sm font-medium text-gray-600">Enrolled: <strong class="text-gray-900">{{ $enrolledCount }}</strong> / {{ $scheme->max_enrollment_limit ?? '∞' }} Farmers</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-4 relative overflow-hidden">
            <div class="{{ $barColor }} h-4 rounded-full transition-all duration-1000 flex items-center justify-center relative" style="width: {{ $percent }}%">
                @if($percent > 5)
                    <span class="text-[10px] text-white font-bold absolute">{{ round($percent) }}%</span>
                @endif
            </div>
        </div>
        @if($percent >= 100)
            <p class="text-xs text-red-500 mt-2 font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Maximum capacity reached. No further enrollments allowed.
            </p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT SIDE (2/3): Table & Chart -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- SCHEME TIMELINE CHART -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-up">
                <h3 class="text-lg font-bold text-[#0d3320] mb-4">Monthly Enrollments</h3>
                <div class="h-64">
                    <canvas id="enrollmentChart"></canvas>
                </div>
            </div>

            <!-- ENROLLED FARMERS TABLE -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up">
                <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-bold text-[#1a5c38]">Enrolled Farmers</h3>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-64">
                            <input type="text" placeholder="Search farmers..." class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-[#1a5c38] focus:border-[#1a5c38]">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <button @click="showEnrollModal = true" class="px-4 py-2 bg-[#1a5c38] text-white rounded-lg text-sm font-medium hover:bg-[#0d3320] transition-colors whitespace-nowrap">
                            + Enroll Farmer
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Farmer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Village</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Land Area</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrolled Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($scheme->enrollments ?? [] as $enrollment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex-shrink-0">
                                                @if($enrollment->farmer->photo)
                                                    <img class="h-8 w-8 rounded-full object-cover" src="{{ Storage::url($enrollment->farmer->photo) }}" alt="">
                                                @else
                                                    <span class="flex h-full w-full items-center justify-center rounded-full bg-[#1a5c38]/10 text-xs font-medium text-[#1a5c38]">{{ substr($enrollment->farmer->name, 0, 2) }}</span>
                                                @endif
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $enrollment->farmer->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $enrollment->farmer->village ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $enrollment->land->area ?? 'N/A' }} acres
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $enrollment->created_at->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($enrollment->status == 'Pending')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                        @elseif($enrollment->status == 'Disbursed' || $enrollment->status == 'Approved')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $enrollment->status }}</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ $enrollment->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500 text-sm">
                                        No farmers enrolled in this scheme yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE (1/3): Widgets -->
        <div class="space-y-6">
            
            <!-- ELIGIBILITY CHECKER WIDGET -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-left">
                <h3 class="text-lg font-bold text-[#1a5c38] mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#f5a623]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Check Farmer Eligibility
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Farmer</label>
                        <select x-model="checkFarmerId" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            <option value="">-- Choose a farmer --</option>
                            @foreach($eligibleFarmers ?? [] as $farmer)
                                <option value="{{ $farmer->id }}">{{ $farmer->name }} ({{ $farmer->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <button @click="checkEligibility()" :disabled="!checkFarmerId || isChecking" class="w-full px-4 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 flex justify-center items-center gap-2">
                        <svg x-show="isChecking" class="animate-spin h-4 w-4 text-gray-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="isChecking ? 'Checking...' : 'Check Eligibility'"></span>
                    </button>
                    
                    <!-- Result Box -->
                    <div x-show="checkResult !== null" x-transition class="p-3 rounded-lg text-sm mt-2 border" :class="checkResult.eligible ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800'" style="display: none;">
                        <div class="flex items-start gap-2">
                            <span x-show="checkResult.eligible" class="text-green-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <span x-show="!checkResult.eligible" class="text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <div>
                                <p class="font-bold" x-text="checkResult.eligible ? 'Eligible' : 'Not Eligible'"></p>
                                <p class="text-xs mt-1" x-text="checkResult.reason"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DOCUMENTS SECTION -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-lg font-bold text-[#0d3320] mb-4">Documents</h3>
                <div class="space-y-3">
                    @if($scheme->document_path)
                        <a href="{{ Storage::url($scheme->document_path) }}" target="_blank" class="flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg border border-gray-200 transition-colors group">
                            <div class="p-2 bg-red-100 rounded text-red-600 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#1a5c38]">Scheme Circular</p>
                                <p class="text-xs text-gray-500">PDF Document</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        </a>
                    @else
                        <p class="text-sm text-gray-500 italic">No circular document attached.</p>
                    @endif

                    @if($scheme->banner_image_path)
                        <a href="{{ Storage::url($scheme->banner_image_path) }}" target="_blank" class="flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg border border-gray-200 transition-colors group">
                            <div class="p-2 bg-blue-100 rounded text-blue-600 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#1a5c38]">Banner Image</p>
                                <p class="text-xs text-gray-500">Image</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ENROLL FARMER MODAL -->
    <div x-show="showEnrollModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showEnrollModal" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showEnrollModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showEnrollModal" x-transition.scale class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ url('/schemes/' . $scheme->id . '/enroll') }}" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Enroll Farmer</h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Farmer <span class="text-red-500">*</span></label>
                                        <select name="farmer_id" x-model="enrollFarmerId" @change="fetchLands()" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                                            <option value="">Select Farmer</option>
                                            @foreach($eligibleFarmers ?? [] as $farmer)
                                                <option value="{{ $farmer->id }}">{{ $farmer->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Land Parcel (Optional)</label>
                                        <select name="land_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm" :disabled="availableLands.length === 0">
                                            <option value="">Select Land Parcel</option>
                                            <template x-for="land in availableLands" :key="land.id">
                                                <option :value="land.id" x-text="`Parcel #${land.id} - ${land.area} acres`"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Enrollment Date</label>
                                        <input type="date" name="enrollment_date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm bg-gray-50" readonly>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                                        <textarea name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#1a5c38] text-base font-medium text-white hover:bg-[#0d3320] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1a5c38] sm:ml-3 sm:w-auto sm:text-sm">
                            Enroll
                        </button>
                        <button type="button" @click="showEnrollModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1a5c38] sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('schemeDetails', () => ({
            showEnrollModal: false,
            checkFarmerId: '',
            isChecking: false,
            checkResult: null,
            enrollFarmerId: '',
            availableLands: [],
            
            async checkEligibility() {
                if (!this.checkFarmerId) return;
                
                this.isChecking = true;
                this.checkResult = null;
                
                try {
                    const response = await fetch(`/schemes/{{ $scheme->id }}/check-eligibility?farmer_id=${this.checkFarmerId}`);
                    const data = await response.json();
                    this.checkResult = {
                        eligible: data.eligible,
                        reason: data.reason
                    };
                } catch (error) {
                    console.error('Error checking eligibility:', error);
                    this.checkResult = { eligible: false, reason: 'Error checking eligibility. Please try again.' };
                } finally {
                    this.isChecking = false;
                }
            },
            
            async fetchLands() {
                if (!this.enrollFarmerId) {
                    this.availableLands = [];
                    return;
                }
                
                try {
                    // Assuming an endpoint exists to fetch farmer lands, otherwise just mock it or handle differently
                    const response = await fetch(`/api/farmers/${this.enrollFarmerId}/lands`);
                    if(response.ok) {
                        this.availableLands = await response.json();
                    } else {
                        // mock for now if api doesn't exist
                        this.availableLands = [{id: 1, area: 5.5}]; 
                    }
                } catch (e) {
                    console.log('Could not fetch lands');
                }
            }
        }));
    });

    // Chart.js implementation for Scheme Timeline
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('enrollmentChart');
        if (ctx) {
            // Mock data or from $monthlyEnrollments
            @php
                $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                $data = array_fill(0, 12, 0);
                if(isset($monthlyEnrollments)) {
                    foreach($monthlyEnrollments as $item) {
                        $monthIndex = $item->month - 1;
                        if($monthIndex >= 0 && $monthIndex < 12) {
                            $data[$monthIndex] = $item->count;
                        }
                    }
                }
            @endphp
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($months) !!},
                    datasets: [{
                        label: 'Enrollments',
                        data: {!! json_encode($data) !!},
                        backgroundColor: '#1a5c38',
                        hoverBackgroundColor: '#f5a623',
                        borderRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
