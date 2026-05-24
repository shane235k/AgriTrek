@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #cluster-map {
        height: 500px;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="space-y-6" x-data="clusterAnalysis()">
    
    <!-- TOP BAR -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Precision Cluster Analysis</h1>
            <p class="text-sm text-gray-500">Identify zones of healthy crops, potential risks, and anomalies using AI-driven clustering.</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Report
            </button>
            <button class="inline-flex items-center gap-2 px-4 py-2 bg-[#f5a623] text-[#0d3320] rounded-lg shadow-sm hover:bg-yellow-500 transition-colors font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Run New Clustering
            </button>
        </div>
    </div>

    <!-- EXPLANATION BANNER -->
    <div x-data="{ showBanner: true }" x-show="showBanner" x-transition class="bg-gradient-to-r from-[#1a5c38] to-[#0d3320] rounded-xl shadow-lg p-5 relative text-white" data-aos="fade-up">
        <button @click="showBanner = false" class="absolute top-4 right-4 text-white/70 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <div class="flex items-start gap-4">
            <div class="p-3 bg-white/20 rounded-lg backdrop-blur-sm text-2xl">
                🛰️
            </div>
            <div>
                <h3 class="text-lg font-bold mb-1">What is Precision Clustering?</h3>
                <p class="text-white/80 text-sm max-w-3xl leading-relaxed">
                    AgriTrek groups aerial objects and land parcels by trajectory patterns and NDVI scores to automatically identify large contiguous land zones, crop health clusters, and localized anomaly regions. This saves hours of manual analysis.
                </p>
            </div>
        </div>
    </div>

    <!-- CLUSTER STATS GRID -->
    @php
        $stats = $clusterStats ?? ['total' => 12, 'healthy' => 7, 'risk' => 3, 'anomaly' => 2];
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 shadow-sm border-t-4 border-t-blue-500" data-aos="fade-up" data-aos-delay="0">
            <p class="text-sm text-gray-500 font-medium">Total Clusters</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border-t-4 border-t-green-500" data-aos="fade-up" data-aos-delay="50">
            <p class="text-sm text-gray-500 font-medium">Healthy Zones</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['healthy'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border-t-4 border-t-yellow-500" data-aos="fade-up" data-aos-delay="100">
            <p class="text-sm text-gray-500 font-medium">Moderate Risk</p>
            <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['risk'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border-t-4 border-t-red-500" data-aos="fade-up" data-aos-delay="150">
            <p class="text-sm text-gray-500 font-medium">Anomaly / High Risk</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['anomaly'] }}</p>
        </div>
    </div>

    <!-- CLUSTER MAP -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up">
        <div class="px-5 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Cluster Geographic Distribution</h2>
        </div>
        <div id="cluster-map" class="w-full"></div>
    </div>

    <!-- CHARTS & TABLE ROW -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Pie Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5" data-aos="fade-right">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Cluster Type Distribution</h3>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="clusterPieChart"></canvas>
            </div>
        </div>

        <!-- Line Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5" data-aos="fade-left">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">NDVI Trend (Last 6 Months)</h3>
            <div class="h-64 relative">
                <canvas id="ndviTrendChart"></canvas>
            </div>
        </div>

    </div>

    <!-- CLUSTER BREAKDOWN TABLE -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h2 class="text-lg font-bold text-[#1a5c38]">Cluster Breakdown</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cluster ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zone Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Land Parcels</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg NDVI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area (ha)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Analyzed</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <!-- Mock Data Since there's no DB data yet -->
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">CLU-901</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">Healthy</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">42 Parcels</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#1a5c38] font-bold">0.82</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">120.5</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 days ago</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="text-[#1a5c38] hover:text-[#0d3320] mx-1">👁️ View</button>
                            <button class="text-blue-600 hover:text-blue-900 mx-1">📊 Chart</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">CLU-902</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">Moderate Risk</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">15 Parcels</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600 font-bold">0.55</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">45.0</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1 day ago</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="text-[#1a5c38] hover:text-[#0d3320] mx-1">👁️ View</button>
                            <button class="text-blue-600 hover:text-blue-900 mx-1">📊 Chart</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">CLU-903</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">Anomaly</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">3 Parcels</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-bold">0.25</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">8.2</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Today</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="text-[#1a5c38] hover:text-[#0d3320] mx-1">👁️ View</button>
                            <button class="text-blue-600 hover:text-blue-900 mx-1">📊 Chart</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const mockClusters = [
        {
            id: 'CLU-901', type: 'healthy',
            bounds: [[20.5, 78.9], [20.6, 78.9], [20.6, 79.0], [20.5, 79.0]],
            stats: { parcels: 42, ndvi: 0.82 }
        },
        {
            id: 'CLU-902', type: 'risk',
            bounds: [[20.7, 79.1], [20.8, 79.1], [20.8, 79.2], [20.7, 79.2]],
            stats: { parcels: 15, ndvi: 0.55 }
        },
        {
            id: 'CLU-903', type: 'anomaly',
            bounds: [[20.3, 78.7], [20.4, 78.7], [20.4, 78.8], [20.3, 78.8]],
            stats: { parcels: 3, ndvi: 0.25 }
        }
    ];

    document.addEventListener('alpine:init', () => {
        Alpine.data('clusterAnalysis', () => ({
            map: null,
            clusters: mockClusters,

            init() {
                this.initMap();
                this.initCharts();
            },

            initMap() {
                this.map = L.map('cluster-map').setView([20.5937, 78.9629], 8);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(this.map);

                const typeColors = {
                    'healthy': '#22c55e', // green
                    'risk': '#eab308',    // yellow
                    'anomaly': '#ef4444', // red
                    'unanalyzed': '#3b82f6' // blue
                };

                const group = L.featureGroup().addTo(this.map);

                this.clusters.forEach(c => {
                    const color = typeColors[c.type];
                    const polygon = L.polygon(c.bounds, {
                        color: color,
                        fillColor: color,
                        fillOpacity: 0.3,
                        weight: 2
                    });
                    
                    const center = polygon.getBounds().getCenter();
                    
                    const popupContent = `
                        <div class="text-sm">
                            <strong class="block mb-1 text-gray-800">${c.id}</strong>
                            <span class="text-xs uppercase px-1.5 py-0.5 rounded bg-gray-100 mb-2 inline-block">${c.type}</span>
                            <div>Parcels: <strong>${c.stats.parcels}</strong></div>
                            <div>Avg NDVI: <strong>${c.stats.ndvi}</strong></div>
                        </div>
                    `;
                    
                    polygon.bindPopup(popupContent);
                    
                    // Add centroid marker
                    const icon = L.divIcon({
                        html: `<div style="background-color: ${color}; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 4px rgba(0,0,0,0.5);"></div>`,
                        className: '', iconSize: [12, 12]
                    });
                    L.marker(center, {icon: icon}).addTo(group).bindPopup(popupContent);
                    
                    polygon.addTo(group);
                });

                if (this.clusters.length > 0) {
                    this.map.fitBounds(group.getBounds(), { padding: [50, 50] });
                }
            },

            initCharts() {
                const pieCtx = document.getElementById('clusterPieChart');
                if (pieCtx) {
                    new Chart(pieCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Healthy', 'Moderate Risk', 'Anomaly', 'Unanalyzed'],
                            datasets: [{
                                data: [{{ $stats['healthy'] ?? 7 }}, {{ $stats['risk'] ?? 3 }}, {{ $stats['anomaly'] ?? 2 }}, 0],
                                backgroundColor: ['#22c55e', '#eab308', '#ef4444', '#3b82f6'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '70%',
                            plugins: {
                                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }
                            }
                        }
                    });
                }

                const lineCtx = document.getElementById('ndviTrendChart');
                if (lineCtx) {
                    new Chart(lineCtx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [
                                {
                                    label: 'Healthy Zones',
                                    data: [0.8, 0.81, 0.83, 0.85, 0.84, 0.86],
                                    borderColor: '#22c55e',
                                    tension: 0.4
                                },
                                {
                                    label: 'Risk Zones',
                                    data: [0.6, 0.58, 0.55, 0.5, 0.52, 0.5],
                                    borderColor: '#eab308',
                                    tension: 0.4
                                },
                                {
                                    label: 'Anomalies',
                                    data: [0.3, 0.28, 0.25, 0.2, 0.15, 0.1],
                                    borderColor: '#ef4444',
                                    tension: 0.4
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: { min: 0, max: 1 }
                            },
                            plugins: {
                                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }
                            }
                        }
                    });
                }
            }
        }));
    });
</script>
@endpush
@endsection
