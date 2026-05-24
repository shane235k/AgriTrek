@extends('layouts.app')

@section('title', 'AI Crop Advisor')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    .typewriter-cursor::after {
        content: '|';
        animation: blink 1s step-end infinite;
    }
    @keyframes blink {
        from, to { color: transparent }
        50% { color: #1a5c38 }
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="advisorApp()">
    <!-- TOP BAR -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4" data-aos="fade-down">
        <div>
            <h1 class="text-3xl font-bold text-[#0d3320] flex items-center gap-2">
                🤖 AI Crop Health Advisor
            </h1>
            <p class="text-gray-500 mt-1">Powered by Claude AI — Get instant crop advice in seconds</p>
        </div>
        <a href="{{ url('/ai/history') }}" class="inline-flex items-center gap-2 px-4 py-2 border-2 border-[#1a5c38] text-[#1a5c38] font-bold rounded-lg hover:bg-[#1a5c38] hover:text-white transition-all duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            View History
        </a>
    </div>

    <!-- MAIN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- LEFT CARD — Input Form -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden" data-aos="fade-right">
            <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                <h2 class="text-xl font-bold text-[#1a5c38] flex items-center gap-2">
                    🌱 Describe Your Farm Situation
                </h2>
            </div>
            <form id="advisorForm" @submit.prevent="getAdvice" class="p-6 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Crop Type</label>
                        <select name="crop_type" class="w-full rounded-lg border-gray-300 focus:ring-[#1a5c38] focus:border-[#1a5c38] transition-all">
                            <option value="Wheat">Wheat</option>
                            <option value="Rice">Rice</option>
                            <option value="Cotton">Cotton</option>
                            <option value="Sugarcane">Sugarcane</option>
                            <option value="Vegetables">Vegetables</option>
                            <option value="Maize">Maize</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Soil Type</label>
                        <select name="soil_type" class="w-full rounded-lg border-gray-300 focus:ring-[#1a5c38] focus:border-[#1a5c38] transition-all">
                            <option value="Clay">Clay</option>
                            <option value="Loam">Loam</option>
                            <option value="Sandy">Sandy</option>
                            <option value="Silt">Silt</option>
                            <option value="Black Cotton">Black Cotton</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Current Season</label>
                        <select name="season" class="w-full rounded-lg border-gray-300 focus:ring-[#1a5c38] focus:border-[#1a5c38] transition-all">
                            <option value="Kharif">Kharif</option>
                            <option value="Rabi">Rabi</option>
                            <option value="Zaid">Zaid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">District</label>
                        <input type="text" name="district" placeholder="e.g. Ludhiana" class="w-full rounded-lg border-gray-300 focus:ring-[#1a5c38] focus:border-[#1a5c38] transition-all">
                    </div>
                </div>

                <!-- NDVI Slider -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <label class="text-sm font-bold text-gray-700">NDVI Score (Health Index)</label>
                        <span class="text-lg font-mono font-bold text-[#1a5c38]" x-text="ndvi.toFixed(2)"></span>
                    </div>
                    <input type="range" name="ndvi" min="0" max="1" step="0.01" x-model="ndvi" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-[#1a5c38]">
                    <div class="flex justify-between">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium transition-colors" :class="ndviColor().bg + ' ' + ndviColor().text" x-text="ndviColor().label"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Problem Description</label>
                    <textarea name="description" rows="4" placeholder="Describe what you're seeing — yellowing leaves, pest damage, poor growth..." class="w-full rounded-lg border-gray-300 focus:ring-[#1a5c38] focus:border-[#1a5c38] transition-all"></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700">Severity Level</label>
                    <div class="flex flex-wrap gap-4">
                        <label class="relative flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="severity" value="Mild" checked class="hidden peer">
                            <div class="px-4 py-2 rounded-lg border-2 border-gray-100 peer-checked:border-green-500 peer-checked:bg-green-50 transition-all flex items-center gap-2">
                                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                                <span class="font-bold text-gray-600 peer-checked:text-green-700">Mild</span>
                            </div>
                        </label>
                        <label class="relative flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="severity" value="Moderate" class="hidden peer">
                            <div class="px-4 py-2 rounded-lg border-2 border-gray-100 peer-checked:border-yellow-500 peer-checked:bg-yellow-50 transition-all flex items-center gap-2">
                                <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                                <span class="font-bold text-gray-600 peer-checked:text-yellow-700">Moderate</span>
                            </div>
                        </label>
                        <label class="relative flex items-center gap-2 cursor-pointer group">
                            <input type="radio" name="severity" value="Severe" class="hidden peer">
                            <div class="px-4 py-2 rounded-lg border-2 border-gray-100 peer-checked:border-red-500 peer-checked:bg-red-50 transition-all flex items-center gap-2">
                                <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                                <span class="font-bold text-gray-600 peer-checked:text-red-700">Severe</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" 
                    :disabled="loading"
                    class="w-full py-4 bg-[#1a5c38] text-white font-bold rounded-xl shadow-lg hover:bg-[#0d3320] transform hover:-translate-y-1 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <template x-if="!loading">
                        <div class="flex items-center gap-2">
                            <span>🤖</span>
                            <span>Get AI Advice</span>
                        </div>
                    </template>
                    <template x-if="loading">
                        <div class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Analyzing your farm data...</span>
                        </div>
                    </template>
                </button>
            </form>
        </div>

        <!-- RIGHT CARD — AI Response Panel -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden flex flex-col" data-aos="fade-left">
            <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                <h2 class="text-xl font-bold text-[#1a5c38] flex items-center gap-2">
                    🤖 AI Recommendation
                </h2>
            </div>
            
            <div class="p-6 flex-1 flex flex-col">
                <!-- DEFAULT STATE -->
                <div x-show="!loading && !response" class="flex-1 flex flex-col items-center justify-center text-center space-y-6">
                    <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center animate-bounce">
                        <svg class="w-12 h-12 text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                        </svg>
                    </div>
                    <p class="text-lg text-gray-600 max-w-sm">Fill in your farm details and click Get AI Advice to receive personalized crop recommendations.</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <span class="px-3 py-1 bg-green-50 text-[#1a5c38] text-sm font-bold rounded-full border border-green-100">✅ Instant Analysis</span>
                        <span class="px-3 py-1 bg-green-50 text-[#1a5c38] text-sm font-bold rounded-full border border-green-100">✅ Expert Advice</span>
                        <span class="px-3 py-1 bg-green-50 text-[#1a5c38] text-sm font-bold rounded-full border border-green-100">✅ Free to Use</span>
                    </div>
                </div>

                <!-- LOADING STATE -->
                <div x-show="loading" x-cloak class="flex-1 space-y-6 animate-pulse p-4">
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-gray-200 rounded-full"></div>
                        <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                    </div>
                    <div class="space-y-3">
                        <div class="h-4 bg-gray-200 rounded w-full"></div>
                        <div class="h-4 bg-gray-200 rounded w-full"></div>
                        <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                    </div>
                    <div class="flex justify-center pt-8">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="animate-spin h-8 w-8 text-[#1a5c38]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span class="text-[#1a5c38] font-bold">🌿 Claude AI is analyzing your farm data...</span>
                        </div>
                    </div>
                </div>

                <!-- RESPONSE STATE -->
                <div x-show="response" x-cloak class="flex-1 space-y-4">
                    <div class="prose prose-green max-w-none">
                        <div class="space-y-4 font-medium text-gray-800 leading-relaxed">
                            <template x-for="(section, index) in parseResponse(displayedText)" :key="index">
                                <div class="p-4 rounded-xl border-l-4 transition-all hover:shadow-md" :class="section.class">
                                    <h4 class="font-bold uppercase text-xs mb-2 tracking-wider" :class="section.titleClass" x-text="section.title"></h4>
                                    <p class="text-sm md:text-base whitespace-pre-line" x-text="section.content"></p>
                                </div>
                            </template>
                            <span x-show="displayedText.length < (response?.length || 0)" class="typewriter-cursor"></span>
                        </div>
                    </div>

                    <!-- Actions Bar -->
                    <div x-show="displayedText.length >= (response?.length || 0)" x-transition class="pt-6 mt-6 border-t border-gray-100 space-y-6">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-gray-600">Rate this advice:</span>
                                <div class="flex gap-1">
                                    <template x-for="i in 5">
                                        <button @click="setRating(i)" class="text-2xl transition-transform hover:scale-110" :class="i <= stars ? 'text-[#f5a623]' : 'text-gray-300'">
                                            <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <div class="flex flex-wrap justify-center gap-2">
                                <button class="px-4 py-2 border-2 border-[#1a5c38] text-[#1a5c38] font-bold rounded-lg hover:bg-green-50 transition-all text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                    Save
                                </button>
                                <button onclick="window.print()" class="px-4 py-2 border-2 border-gray-300 text-gray-600 font-bold rounded-lg hover:bg-gray-50 transition-all text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                    Print
                                </button>
                                <button @click="resetForm()" class="px-4 py-2 bg-[#1a5c38] text-white font-bold rounded-lg hover:bg-[#0d3320] transition-all text-sm">
                                    Ask Again
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM SECTION — Quick Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up">
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-8 border-[#1a5c38] flex items-center gap-4">
            <div class="p-3 bg-green-50 rounded-xl">
                <svg class="w-8 h-8 text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-500 uppercase">Total Advice Given</p>
                <p class="text-2xl font-black text-gray-900">{{ number_format($totalAdvice ?? 1250) }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-8 border-[#f5a623] flex items-center gap-4">
            <div class="p-3 bg-yellow-50 rounded-xl">
                <svg class="w-8 h-8 text-[#f5a623]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-500 uppercase">Most Common Problem</p>
                <p class="text-2xl font-black text-gray-900">{{ $commonProblem ?? 'Yellow Leaves' }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border-l-8 border-[#4caf50] flex items-center gap-4">
            <div class="p-3 bg-green-50 rounded-xl">
                <svg class="w-8 h-8 text-[#4caf50]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-500 uppercase">Farmers Helped</p>
                <p class="text-2xl font-black text-gray-900">{{ number_format($farmersHelped ?? 842) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function advisorApp() {
    return {
        loading: false,
        response: null,
        displayedText: '',
        ndvi: 0.50,
        stars: 0,
        recordId: null,
        diagnosis: '',
        immediateAction: '',
        fertilizerAdvice: '',
        yieldImpact: '',
        ratingSaved: false,
        errorMsg: '',

        ndviColor() {
            if (this.ndvi < 0.3) return { bg: 'bg-red-100', text: 'text-red-600', label: '🔴 Poor Health' };
            if (this.ndvi < 0.6) return { bg: 'bg-yellow-100', text: 'text-yellow-600', label: '🟡 Fair Health' };
            return { bg: 'bg-green-100', text: 'text-green-600', label: '🟢 Healthy' };
        },

        async getAdvice() {
            this.loading = true;
            this.response = null;
            this.displayedText = '';
            this.recordId = null;
            this.ratingSaved = false;
            this.errorMsg = '';

            try {
                const formData = new FormData(document.getElementById('advisorForm'));
                const res = await fetch('{{ url("/ai/analyze") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: formData
                });
                
                const data = await res.json();
                if (!data.success) throw new Error(data.message);

                this.recordId = data.record_id;
                this.diagnosis = data.diagnosis;
                this.immediateAction = data.immediate_action;
                this.fertilizerAdvice = data.fertilizer_advice;
                this.yieldImpact = data.yield_impact;
                
                // Construct text for typewriter effect
                const fullText = `DIAGNOSIS: ${data.diagnosis}\n\nIMMEDIATE ACTION: ${data.immediate_action}\n\nFERTILIZER ADVICE: ${data.fertilizer_advice}\n\nEXPECTED YIELD IMPACT: ${data.yield_impact}`;
                this.response = true;
                this.typewriterEffect(fullText);
            } catch(e) {
                console.error(e);
                this.errorMsg = e.message || 'Something went wrong.';
                this.response = null;
            } finally {
                this.loading = false;
            }
        },

        async saveRating() {
            if (!this.recordId || !this.stars) return;
            try {
                await fetch(`{{ url("/ai/rate") }}/${this.recordId}`, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    },
                    body: JSON.stringify({ rating: this.stars })
                });
                this.ratingSaved = true;
            } catch (e) {
                console.error('Rating error:', e);
            }
        },

        typewriterEffect(text) {
            let i = 0;
            this.displayedText = '';
            const interval = setInterval(() => {
                if (i < text.length) {
                    this.displayedText += text[i];
                    i++;
                } else {
                    clearInterval(interval);
                }
            }, 15);
        },

        setRating(star) { 
            this.stars = star; 
            this.saveRating();
        },

        resetForm() {
            this.response = null;
            this.displayedText = '';
            this.stars = 0;
            document.getElementById('advisorForm').reset();
            this.ndvi = 0.50;
        },

        parseResponse(fullText) {
            if (!fullText) return [];
            
            const sections = [];
            const parts = fullText.split('\n\n');
            
            parts.forEach(part => {
                const trimmed = part.trim();
                if (!trimmed) return;

                if (trimmed.startsWith('DIAGNOSIS:')) {
                    sections.push({
                        title: '🔬 Diagnosis',
                        content: trimmed.replace('DIAGNOSIS:', '').trim(),
                        class: 'bg-red-50 border-red-500',
                        titleClass: 'text-red-700'
                    });
                } else if (trimmed.startsWith('IMMEDIATE ACTION:')) {
                    sections.push({
                        title: '💊 Immediate Action',
                        content: trimmed.replace('IMMEDIATE ACTION:', '').trim(),
                        class: 'bg-yellow-50 border-yellow-500',
                        titleClass: 'text-yellow-700'
                    });
                } else if (trimmed.startsWith('FERTILIZER ADVICE:')) {
                    sections.push({
                        title: '🌱 Fertilizer Advice',
                        content: trimmed.replace('FERTILIZER ADVICE:', '').trim(),
                        class: 'bg-green-50 border-green-500',
                        titleClass: 'text-green-700'
                    });
                } else if (trimmed.startsWith('EXPECTED YIELD IMPACT:')) {
                    sections.push({
                        title: '📈 Expected Yield Impact',
                        content: trimmed.replace('EXPECTED YIELD IMPACT:', '').trim(),
                        class: 'bg-blue-50 border-blue-500',
                        titleClass: 'text-blue-700'
                    });
                } else {
                    sections.push({
                        title: '💡 General Advice',
                        content: trimmed,
                        class: 'bg-gray-50 border-gray-500',
                        titleClass: 'text-gray-700'
                    });
                }
            });
            
            return sections;
        }
    }
}
</script>
@endpush
