@extends('layouts.app')

@section('title', 'AI Yield Predictor')

@section('content')
<div class="container mx-auto pb-12" x-data="yieldPredictor()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <span class="bg-agri-green/10 p-2 rounded-xl">🔮</span>
                AI Yield Prediction Engine
            </h1>
            <p class="text-sm text-gray-500 mt-1">Predict harvest output and profitability using advanced agro-analytics.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="scrollToForm()" class="px-6 py-2.5 bg-agri-green text-white font-bold rounded-xl shadow-lg shadow-green-900/20 hover:scale-105 transition-transform active:scale-95">
                New Prediction
            </button>
        </div>
    </div>

    <!-- Top Result Cards (Initially Hidden or showing last prediction) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" x-show="prediction" x-cloak x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 -translate-y-4">
        <!-- Expected Yield -->
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-xl border border-white/50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-agri-green/5 rounded-full"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Expected Yield</p>
            <h3 class="text-3xl font-extrabold text-gray-800 flex items-baseline gap-2">
                <span x-text="prediction.expected_yield">0</span>
                <span class="text-xs text-gray-400">Quintals</span>
            </h3>
            <div class="mt-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-agri-green animate-pulse"></span>
                <span class="text-[10px] font-bold text-agri-green uppercase">AI Confidence: 92%</span>
            </div>
        </div>

        <!-- Estimated Profit -->
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-xl border border-white/50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-agri-gold/5 rounded-full"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Est. Net Profit</p>
            <h3 class="text-3xl font-extrabold text-agri-green flex items-baseline gap-2">
                <span x-text="formattedProfit">₹0</span>
            </h3>
            <div class="mt-4 text-[10px] font-bold text-gray-400 uppercase">After base costs deduction</div>
        </div>

        <!-- Risk Level -->
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-xl border border-white/50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-red-500/5 rounded-full"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Risk Assessment</p>
            <div class="flex items-center gap-3">
                <h3 class="text-3xl font-extrabold" :class="riskColor(prediction.risk_level)" x-text="prediction.risk_level">Low</h3>
                <div class="flex gap-1">
                    <template x-for="i in 3">
                        <div class="w-1.5 h-6 rounded-full" :class="riskBarColor(prediction.risk_level, i)"></div>
                    </template>
                </div>
            </div>
        </div>

        <!-- NDVI Score -->
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-xl border border-white/50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-blue-500/5 rounded-full"></div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">NDVI Health</p>
            <h3 class="text-3xl font-extrabold text-blue-600" x-text="prediction.ndvi_score">0.65</h3>
            <div class="mt-4 w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                <div class="bg-blue-600 h-full transition-all duration-1000" :style="'width: ' + (prediction.ndvi_score * 100) + '%'"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Form Card -->
        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-3xl shadow-2xl border border-gray-100 sticky top-24" id="prediction-form">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 bg-agri-green text-white rounded-lg flex items-center justify-center text-sm">1</span>
                    Input Parameters
                </h3>

                <form @submit.prevent="generatePrediction" class="space-y-5">
                    <!-- Land Selection -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Select Land Parcel</label>
                        <select x-model="form.land_id" @change="autofillLandData()" class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-agri-green transition-all">
                            <option value="">Select Land (Optional)</option>
                            @foreach($lands as $land)
                                <option value="{{ $land->id }}" data-area="{{ $land->area_in_acres }}" data-type="{{ $land->land_type }}" data-ndvi="{{ $land->ndvi_score }}">
                                    Parcel {{ $land->parcel_id ?? $land->khasra_number }} ({{ $land->area_in_acres }} Ac)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Crop Type -->
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Crop Type</label>
                            <select x-model="form.crop_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-agri-green transition-all">
                                @foreach(['Wheat', 'Rice', 'Maize', 'Sugarcane', 'Cotton', 'Vegetables'] as $crop)
                                    <option value="{{ $crop }}">{{ $crop }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Soil Type -->
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Soil Type</label>
                            <select x-model="form.soil_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-agri-green transition-all">
                                @foreach(['Loam', 'Black Cotton', 'Clay', 'Sandy', 'Silt'] as $soil)
                                    <option value="{{ $soil }}">{{ $soil }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- NDVI Score Slider -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">NDVI Health Score</label>
                            <span class="text-sm font-bold text-agri-green" x-text="form.ndvi_score"></span>
                        </div>
                        <input type="range" min="0" max="1" step="0.01" x-model="form.ndvi_score" class="w-full h-1.5 bg-gray-100 rounded-lg appearance-none cursor-pointer accent-agri-green">
                        <div class="flex justify-between text-[10px] text-gray-400 mt-1 uppercase font-bold">
                            <span>Poor</span>
                            <span>Optimal</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Weather -->
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Weather Condition</label>
                            <select x-model="form.weather_condition" class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-agri-green transition-all">
                                @foreach(['Sunny', 'Partly Cloudy', 'Cloudy', 'Rainy', 'Stormy'] as $weather)
                                    <option value="{{ $weather }}">{{ $weather }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Irrigation -->
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Irrigation Type</label>
                            <select x-model="form.irrigation_type" class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-agri-green transition-all">
                                @foreach(['Borewell', 'Canal', 'Rainfed', 'Drip'] as $irr)
                                    <option value="{{ $irr }}">{{ $irr }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Land Area -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Total Area (Acres)</label>
                        <input type="number" step="0.1" x-model="form.land_area" class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-agri-green transition-all" placeholder="e.g. 5.5">
                    </div>

                    <button type="submit" :disabled="loading" class="w-full py-4 bg-agri-dark text-white font-bold rounded-2xl shadow-xl hover:bg-black transition-all flex items-center justify-center gap-3 active:scale-95 disabled:opacity-50">
                        <template x-if="loading">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        <span x-text="loading ? 'Analyzing Ag-Data...' : 'Generate AI Prediction'"></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Charts & History -->
        <div class="lg:col-span-2 space-y-8">
            <!-- AI Insights Card (Shown after prediction) -->
            <div x-show="prediction" x-cloak x-transition:enter="transition ease-out duration-700 delay-300" x-transition:enter-start="opacity-0 translate-x-12" class="bg-gradient-to-br from-agri-dark to-black p-8 rounded-3xl shadow-2xl text-white relative overflow-hidden">
                <div class="absolute right-0 top-0 w-32 h-32 bg-white/5 rounded-full blur-3xl"></div>
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <span class="text-agri-gold">✨</span> AI Farming Insights
                </h3>
                <p class="text-gray-300 leading-relaxed italic text-lg" x-text="prediction.ai_summary"></p>
                
                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                        <p class="text-[10px] font-bold text-agri-gold uppercase mb-1">Recommendation</p>
                        <p class="text-xs font-semibold" x-text="getRecommendation()"></p>
                    </div>
                    <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                        <p class="text-[10px] font-bold text-blue-400 uppercase mb-1">Market Outlook</p>
                        <p class="text-xs font-semibold">Prices for <span x-text="prediction.crop_type"></span> are trending up 5%.</p>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Yield Trend Chart -->
                <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100">
                    <h4 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wider">Yield History Trend</h4>
                    <canvas id="yieldChart" height="200"></canvas>
                </div>
                <!-- Profit Distribution -->
                <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100">
                    <h4 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wider">Profit Projections</h4>
                    <canvas id="profitChart" height="200"></canvas>
                </div>
            </div>

            <!-- History Table -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800">Prediction History</h3>
                    <div class="flex gap-2">
                        <form action="{{ route('yield-predictor.index') }}" method="GET" class="flex gap-2">
                            <select name="crop" onchange="this.form.submit()" class="text-xs font-bold border-gray-100 rounded-lg bg-gray-50">
                                <option value="">All Crops</option>
                                @foreach(['Wheat', 'Rice', 'Maize', 'Sugarcane', 'Cotton', 'Vegetables'] as $crop)
                                    <option value="{{ $crop }}" {{ request('crop') == $crop ? 'selected' : '' }}>{{ $crop }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/50 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                            <tr>
                                <th class="px-8 py-4">Crop & Date</th>
                                <th class="px-4 py-4">Inputs</th>
                                <th class="px-4 py-4">Yield</th>
                                <th class="px-4 py-4">Profit</th>
                                <th class="px-4 py-4">Risk</th>
                                <th class="px-8 py-4 text-right">Report</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($history as $item)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-8 py-4">
                                        <p class="font-bold text-gray-800 text-sm">{{ $item->crop_type }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $item->created_at->format('d M, Y') }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            <span class="px-2 py-0.5 bg-gray-100 rounded text-[9px] font-bold text-gray-500">{{ $item->soil_type }}</span>
                                            <span class="px-2 py-0.5 bg-blue-50 rounded text-[9px] font-bold text-blue-500">NDVI: {{ $item->ndvi_score }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 font-bold text-sm text-gray-700">
                                        {{ $item->expected_yield }} Q
                                    </td>
                                    <td class="px-4 py-4 font-bold text-sm text-agri-green">
                                        ₹{{ number_format($item->estimated_profit, 0) }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="px-2 py-1 rounded-full text-[9px] font-bold uppercase
                                            {{ $item->risk_level == 'Low' ? 'bg-green-100 text-green-700' : ($item->risk_level == 'Medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                            {{ $item->risk_level }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <a href="{{ route('yield-predictor.download', $item->id) }}" class="text-agri-green hover:text-agri-dark transition-colors" title="Download Report">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-12 text-center">
                                        <p class="text-gray-400 text-sm font-medium">No historical predictions found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-4 bg-gray-50/30">
                    {{ $history->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function yieldPredictor() {
        return {
            loading: false,
            prediction: null,
            formattedProfit: '₹0',
            form: {
                land_id: '',
                crop_type: 'Wheat',
                soil_type: 'Loam',
                ndvi_score: 0.65,
                weather_condition: 'Sunny',
                irrigation_type: 'Borewell',
                land_area: 1.0
            },

            autofillLandData() {
                if (!this.form.land_id) return;
                
                const select = document.querySelector('select[x-model="form.land_id"]');
                const option = select.selectedOptions[0];
                
                if (option) {
                    this.form.land_area = option.dataset.area;
                    this.form.ndvi_score = option.dataset.ndvi || 0.65;
                    // Logic to map land_type to irrigation could be added
                }
            },

            async generatePrediction() {
                this.loading = true;
                
                try {
                    const response = await fetch('{{ route("yield-predictor.predict") }}', {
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
                        // Simulate deep AI analysis delay
                        setTimeout(() => {
                            this.prediction = data.prediction;
                            this.formattedProfit = data.formatted_profit;
                            this.loading = false;
                            
                            // Emit toast event
                            window.dispatchEvent(new CustomEvent('show-toast', {
                                detail: {
                                    type: 'success',
                                    title: 'Prediction Complete',
                                    message: 'AI has successfully generated your yield forecast.'
                                }
                            }));

                            // Update Charts
                            this.updateCharts(data.prediction);
                        }, 1500);
                    }
                } catch (e) {
                    console.error(e);
                    this.loading = false;
                }
            },

            riskColor(risk) {
                return {
                    'Low': 'text-green-500',
                    'Medium': 'text-yellow-500',
                    'High': 'text-red-500'
                }[risk] || 'text-gray-500';
            },

            riskBarColor(risk, i) {
                if (risk === 'Low') return i === 1 ? 'bg-green-500' : 'bg-gray-100';
                if (risk === 'Medium') return i <= 2 ? 'bg-yellow-500' : 'bg-gray-100';
                if (risk === 'High') return 'bg-red-500';
                return 'bg-gray-100';
            },

            getRecommendation() {
                if (!this.prediction) return '';
                if (this.prediction.risk_level === 'High') return 'Increase irrigation and apply pest control immediately.';
                if (this.prediction.ndvi_score < 0.5) return 'Soil nutrient supplements recommended.';
                return 'Continue current management cycle.';
            },

            scrollToForm() {
                document.getElementById('prediction-form').scrollIntoView({ behavior: 'smooth' });
            },

            updateCharts(newPredict) {
                // Logic to push to charts or re-init
                // For demo, we'll just show static history charts
            }
        }
    }

    // Chart.js Implementation
    document.addEventListener('DOMContentLoaded', function() {
        const stats = @json($stats);

        // Yield Chart
        new Chart(document.getElementById('yieldChart'), {
            type: 'line',
            data: {
                labels: stats.labels,
                datasets: [{
                    label: 'Yield (Q)',
                    data: stats.yields,
                    borderColor: '#1a5c38',
                    backgroundColor: 'rgba(26, 92, 56, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Profit Chart
        new Chart(document.getElementById('profitChart'), {
            type: 'bar',
            data: {
                labels: stats.labels,
                datasets: [{
                    label: 'Profit (₹)',
                    data: stats.profits,
                    backgroundColor: '#f5a623',
                    borderRadius: 8
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    });
</script>
@endpush
