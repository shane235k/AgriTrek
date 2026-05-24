@extends('layouts.app')

@section('title', 'AI Disease Intelligence')

@section('content')
<div class="container mx-auto pb-12" x-data="diseaseIntelligence()">
    <!-- Top Banner: Real-time Status -->
    <div class="mb-8 bg-gradient-to-r from-agri-dark to-black p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-agri-green/10 rounded-full blur-[100px] animate-pulse"></div>
        
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-agri-green opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-agri-green"></span>
                    </span>
                    <span class="text-[10px] font-bold text-agri-green uppercase tracking-[0.2em]">Live Monitoring Active</span>
                </div>
                <h1 class="text-4xl font-extrabold text-white tracking-tight">Predictive Outbreak Intelligence</h1>
                <p class="text-gray-400 text-sm max-w-xl">Advanced neural analysis of environmental and vegetation data to predict pest and disease threats before they strike.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-[10px] font-bold text-gray-500 uppercase">Crop Safety Score</p>
                    <p class="text-3xl font-black text-white" x-text="safetyScore + '%'">98%</p>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center">
                    <svg class="w-8 h-8 text-agri-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Alerts Bar -->
    <div x-show="alerts.length > 0" class="mb-8 space-y-3" x-transition>
        <template x-for="alert in alerts" :key="alert.id">
            <div :class="severityClass(alert.severity)" class="p-4 rounded-2xl border flex items-center justify-between animate-pulse-slow">
                <div class="flex items-center gap-4">
                    <div :class="severityIconBg(alert.severity)" class="p-2 rounded-lg text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider" x-text="alert.severity + ' Alert'"></p>
                        <p class="text-sm font-semibold" x-text="alert.alert_message"></p>
                    </div>
                </div>
                <button @click="resolveAlert(alert.id)" class="px-4 py-1.5 bg-black/10 hover:bg-black/20 rounded-lg text-xs font-bold transition-all uppercase">Resolve</button>
            </div>
        </template>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Dashboard Left: Stats & Charts -->
        <div class="lg:col-span-3 space-y-8">
            <!-- KPI Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Outbreak Probability -->
                <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100 flex flex-col items-center justify-center text-center group hover:scale-[1.02] transition-all">
                    <div class="relative w-20 h-20 mb-3 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="40" cy="40" r="36" stroke="currentColor" stroke-width="8" fill="transparent" class="text-gray-100" />
                            <circle cx="40" cy="40" r="36" stroke="currentColor" stroke-width="8" fill="transparent" :class="riskLevelColor(prob)" class="transition-all duration-1000" :stroke-dasharray="226" :stroke-dashoffset="226 - (226 * prob / 100)" />
                        </svg>
                        <span class="absolute text-lg font-black" x-text="prob + '%'">0%</span>
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Outbreak Probability</p>
                </div>

                <!-- Disease Severity -->
                <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100 flex flex-col items-center justify-center text-center group hover:scale-[1.02] transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-black text-gray-800" x-text="severity">None</h3>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Severity Level</p>
                </div>

                <!-- Pest Risk -->
                <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100 flex flex-col items-center justify-center text-center group hover:scale-[1.02] transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-yellow-50 text-yellow-600 flex items-center justify-center mb-3">
                        <span class="text-2xl">🐛</span>
                    </div>
                    <h3 class="text-xl font-black text-gray-800" x-text="pestRisk">Low</h3>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Pest Threat Level</p>
                </div>

                <!-- Humidity Index -->
                <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100 flex flex-col items-center justify-center text-center group hover:scale-[1.02] transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-black text-gray-800" x-text="form.humidity + '%'">60%</h3>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Ambient Humidity</p>
                </div>
            </div>

            <!-- Monitoring Center (Chart & AI Insights) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Trend Chart -->
                <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-black text-gray-800 uppercase tracking-widest text-xs">Outbreak Probability Trend</h3>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-agri-green"></span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase">Analysis Engine v2.0</span>
                        </div>
                    </div>
                    <canvas id="trendChart" height="200"></canvas>
                </div>

                <!-- AI Prevention Card -->
                <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-32 h-32 bg-agri-green/5 rounded-full blur-3xl"></div>
                    <h3 class="font-black text-gray-800 uppercase tracking-widest text-xs mb-6">AI Prevention Strategies</h3>
                    
                    <div class="space-y-6" x-show="recommendation" x-transition>
                        <div class="p-5 bg-agri-dark text-white rounded-2xl shadow-xl shadow-agri-dark/20">
                            <p class="text-xs font-bold text-agri-gold uppercase mb-2">Immediate Recommendation</p>
                            <p class="text-sm leading-relaxed" x-text="recommendation"></p>
                        </div>
                        
                        <div class="space-y-3">
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Prevention Checklist</p>
                            <template x-for="step in steps" :key="step">
                                <div class="flex items-start gap-3">
                                    <div class="w-4 h-4 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <p class="text-xs font-semibold text-gray-600" x-text="step"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div x-show="!recommendation" class="flex flex-col items-center justify-center h-full py-10 opacity-30">
                        <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <p class="text-xs font-bold uppercase tracking-widest">Waiting for simulation...</p>
                    </div>
                </div>
            </div>

            <!-- Land Map Visualization (Simplified for UI Demo) -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100">
                <h3 class="font-black text-gray-800 uppercase tracking-widest text-xs mb-6">Outbreak Heatmap Simulation</h3>
                <div class="grid grid-cols-4 md:grid-cols-10 gap-3">
                    <template x-for="i in 30">
                        <div :class="getHeatmapColor(i)" class="aspect-square rounded-xl transition-all hover:scale-110 cursor-help" :title="'Land Plot #' + i"></div>
                    </template>
                </div>
                <div class="mt-6 flex items-center gap-6 justify-center">
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-agri-green"></div><span class="text-[10px] font-bold text-gray-400">SAFE</span></div>
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-agri-gold"></div><span class="text-[10px] font-bold text-gray-400">MONITOR</span></div>
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-orange-500"></div><span class="text-[10px] font-bold text-gray-400">DANGER</span></div>
                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-red-600"></div><span class="text-[10px] font-bold text-gray-400">CRITICAL</span></div>
                </div>
            </div>
        </div>

        <!-- Dashboard Right: Control Panel & History -->
        <div class="lg:col-span-1 space-y-8">
            <!-- Manual Input Panel -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl border border-gray-100">
                <h3 class="font-black text-gray-800 uppercase tracking-widest text-xs mb-6">Simulation Controls</h3>
                
                <form @submit.prevent="runAnalysis" class="space-y-5">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Select Plot</label>
                        <select x-model="form.land_id" class="w-full bg-gray-50 border-none rounded-xl text-xs font-bold focus:ring-agri-green">
                            <option value="">Regional Baseline</option>
                            @foreach($lands as $land)
                                <option value="{{ $land->id }}">Plot #{{ $land->parcel_id ?? $land->id }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Humidity</label>
                            <span class="text-[10px] font-black text-agri-green" x-text="form.humidity + '%'"></span>
                        </div>
                        <input type="range" min="0" max="100" x-model="form.humidity" class="w-full h-1 bg-gray-100 rounded-lg appearance-none cursor-pointer accent-agri-green">
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Temperature</label>
                            <span class="text-[10px] font-black text-red-500" x-text="form.temperature + '°C'"></span>
                        </div>
                        <input type="range" min="0" max="50" x-model="form.temperature" class="w-full h-1 bg-gray-100 rounded-lg appearance-none cursor-pointer accent-red-500">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">NDVI Health</label>
                        <input type="number" step="0.01" x-model="form.ndvi_score" class="w-full bg-gray-50 border-none rounded-xl text-xs font-bold focus:ring-agri-green">
                    </div>

                    <button type="submit" :disabled="loading" class="w-full py-4 bg-agri-dark text-white font-black rounded-2xl shadow-xl hover:bg-black transition-all flex items-center justify-center gap-3 active:scale-95 disabled:opacity-50 text-[10px] uppercase tracking-widest">
                        <template x-if="loading">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="loading ? 'Processing Neural Model...' : 'Start Predictive Scan'"></span>
                    </button>
                </form>
            </div>

            <!-- Historical Scans -->
            <div class="bg-white/50 backdrop-blur-sm p-8 rounded-[2.5rem] border border-white">
                <h3 class="font-black text-gray-800 uppercase tracking-widest text-xs mb-6">Recent Intelligence</h3>
                <div class="space-y-4">
                    @foreach($predictions->take(5) as $pred)
                        <div class="p-4 bg-white rounded-2xl shadow-sm border border-gray-50 group hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-[10px] font-black uppercase" :class="riskLevelColor({{ $pred->outbreak_probability }})">{{ $pred->predicted_disease }}</span>
                                <span class="text-[8px] font-bold text-gray-400">{{ $pred->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-[10px] text-gray-500 line-clamp-1">{{ $pred->ai_recommendation }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function diseaseIntelligence() {
        return {
            loading: false,
            prob: 0,
            severity: 'Low',
            pestRisk: 'Low',
            recommendation: '',
            steps: [],
            safetyScore: 98,
            alerts: @json($activeAlerts),
            form: {
                land_id: '',
                crop_type: 'Wheat',
                ndvi_score: 0.65,
                humidity: 62,
                temperature: 28,
                rainfall: 5,
                soil_type: 'Loam'
            },

            async runAnalysis() {
                this.loading = true;
                
                try {
                    const response = await fetch('{{ route("disease-intelligence.predict") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.form)
                    });

                    const data = await response.json();
                    
                    if (data.success) {
                        setTimeout(() => {
                            this.prob = Math.round(data.prediction.outbreak_probability);
                            this.severity = data.prediction.severity_level;
                            this.pestRisk = data.prediction.pest_risk_level;
                            this.recommendation = data.prediction.ai_recommendation;
                            this.steps = data.prediction.prevention_steps.split("\n");
                            this.safetyScore = 100 - (this.prob / 2);
                            this.loading = false;
                            
                            // Check for high risk to update local alerts if necessary
                            if (['high', 'critical'].includes(this.severity.toLowerCase())) {
                                // Real-time notification logic handled by Reverb, 
                                // but we could manually push to alerts array here for immediate UI feedback
                            }
                        }, 1200);
                    }
                } catch (e) {
                    console.error(e);
                    this.loading = false;
                }
            },

            severityClass(sev) {
                const map = {
                    'low': 'bg-green-50 border-green-200 text-green-800',
                    'medium': 'bg-yellow-50 border-yellow-200 text-yellow-800',
                    'high': 'bg-orange-50 border-orange-200 text-orange-800',
                    'critical': 'bg-red-50 border-red-200 text-red-800'
                };
                return map[sev.toLowerCase()] || map.low;
            },

            severityIconBg(sev) {
                const map = {
                    'low': 'bg-green-500', 'medium': 'bg-yellow-500', 'high': 'bg-orange-500', 'critical': 'bg-red-600'
                };
                return map[sev.toLowerCase()] || map.low;
            },

            riskLevelColor(p) {
                if (p > 80) return 'text-red-600';
                if (p > 50) return 'text-orange-500';
                if (p > 20) return 'text-yellow-500';
                return 'text-agri-green';
            },

            getHeatmapColor(i) {
                // Pseudo-random distribution for demo
                const base = [
                    'bg-agri-green', 'bg-agri-green', 'bg-agri-green', 
                    'bg-agri-gold', 'bg-agri-green', 'bg-agri-green',
                    'bg-orange-500', 'bg-agri-green', 'bg-red-600'
                ];
                return base[i % base.length];
            },

            async resolveAlert(id) {
                try {
                    await fetch(`/ai/disease-intelligence/alerts/${id}/resolve`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                    });
                    this.alerts = this.alerts.filter(a => a.id !== id);
                } catch (e) { console.error(e); }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const data = @json($chartData);
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Outbreak Prob %',
                    data: data.probabilities,
                    borderColor: '#1a5c38',
                    borderWidth: 3,
                    pointBackgroundColor: '#f5a623',
                    backgroundColor: 'rgba(26, 92, 56, 0.05)',
                    fill: true,
                    tension: 0.5
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, max: 100, grid: { color: '#f9fafb' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush
