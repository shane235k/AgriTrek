@extends('layouts.app')

@section('title', 'AI Advice History')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ expandedId: null }">
    <!-- TOP BAR -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4" data-aos="fade-down">
        <div>
            <h1 class="text-3xl font-bold text-[#0d3320] flex items-center gap-2">
                📋 AI Advice History
            </h1>
            <p class="text-gray-500 mt-1">Review all previous recommendations and analysis reports.</p>
        </div>
        <a href="{{ url('/ai/advisor') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#1a5c38] text-white font-bold rounded-lg shadow-lg hover:bg-[#0d3320] transition-all duration-300 transform hover:-translate-y-1">
            <span>🤖</span>
            Get New Advice
        </a>
    </div>

    <!-- FILTER BAR -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 grid grid-cols-2 md:grid-cols-4 gap-4" data-aos="fade-up">
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Filter by Crop</label>
            <select class="w-full rounded-lg border-gray-200 text-sm focus:ring-[#1a5c38] focus:border-[#1a5c38]">
                <option>All Crops</option>
                <option>Wheat</option>
                <option>Rice</option>
                <option>Cotton</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Severity</label>
            <select class="w-full rounded-lg border-gray-200 text-sm focus:ring-[#1a5c38] focus:border-[#1a5c38]">
                <option>All Severity</option>
                <option>Mild</option>
                <option>Moderate</option>
                <option>Severe</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Date Range</label>
            <input type="date" class="w-full rounded-lg border-gray-200 text-sm focus:ring-[#1a5c38] focus:border-[#1a5c38]">
        </div>
        <div class="flex items-end">
            <button class="w-full bg-gray-100 text-gray-700 py-2 rounded-lg font-bold hover:bg-gray-200 transition-all text-sm">Reset Filters</button>
        </div>
    </div>

    <!-- HISTORY GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-aos="fade-up" data-aos-delay="100">
        @forelse($history ?? [
            ['id' => 1, 'crop' => 'Wheat', 'date' => '2026-05-15', 'problem' => 'Yellowing leaves and slow growth in Rabi season.', 'severity' => 'Moderate', 'rating' => 4],
            ['id' => 2, 'crop' => 'Rice', 'date' => '2026-05-12', 'problem' => 'Possible pest infestation detected on lower stems.', 'severity' => 'Severe', 'rating' => 5],
            ['id' => 3, 'crop' => 'Cotton', 'date' => '2026-05-08', 'problem' => 'Nutrient deficiency suspected after heavy rain.', 'severity' => 'Mild', 'rating' => 3],
        ] as $item)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 bg-green-50 text-[#1a5c38] text-xs font-bold rounded-lg">{{ $item['crop'] }}</span>
                        <span class="text-xs text-gray-400 font-medium">{{ \Carbon\Carbon::parse($item['date'])->format('d M, Y') }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded {{ $item['severity'] == 'Severe' ? 'bg-red-100 text-red-700' : ($item['severity'] == 'Moderate' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                        {{ $item['severity'] }}
                    </span>
                </div>
                
                <h3 class="font-bold text-gray-900 mb-2">Problem Summary:</h3>
                <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $item['problem'] }}</p>
                
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
                    <div class="flex text-[#f5a623]">
                        @for($i=1; $i<=5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $item['rating'] ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        @endfor
                    </div>
                    <div class="flex gap-2">
                        <button @click="expandedId = (expandedId === {{ $item['id'] }} ? null : {{ $item['id'] }})" class="text-sm font-bold text-[#1a5c38] hover:underline">
                            <span x-text="expandedId === {{ $item['id'] }} ? 'Collapse' : 'View Advice'"></span>
                        </button>
                        <button class="text-sm font-bold text-red-500 hover:underline">Delete</button>
                    </div>
                </div>

                <!-- Expanded Advice Section -->
                <div x-show="expandedId === {{ $item['id'] }}" x-collapse x-cloak class="mt-4 pt-4 border-t border-gray-100">
                    <div class="bg-gray-50 p-4 rounded-xl space-y-3">
                        <div class="border-l-4 border-red-500 pl-3">
                            <h4 class="text-[10px] font-black text-red-700 uppercase">Diagnosis</h4>
                            <p class="text-xs text-gray-700">Detailed diagnosis information would appear here from the saved record.</p>
                        </div>
                        <div class="border-l-4 border-yellow-500 pl-3">
                            <h4 class="text-[10px] font-black text-yellow-700 uppercase">Action</h4>
                            <p class="text-xs text-gray-700">Immediate action steps recommended by Claude AI.</p>
                        </div>
                        <div class="text-center mt-2">
                            <button class="text-[10px] bg-white border border-gray-200 px-3 py-1 rounded-lg font-bold text-gray-500 hover:bg-gray-50">Download Report PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 bg-white rounded-2xl shadow-sm border-2 border-dashed border-gray-200 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">No advice history yet</h3>
            <p class="text-gray-500 max-w-xs mt-2">Go ask your first question and start building your farm intelligence database!</p>
            <a href="{{ url('/ai/advisor') }}" class="mt-6 px-6 py-2 bg-[#1a5c38] text-white font-bold rounded-lg hover:bg-[#0d3320] transition-all">Get AI Advice</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
