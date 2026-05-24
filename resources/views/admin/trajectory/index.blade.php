@extends('layouts.admin')

@section('header_title', 'Trajectory Clusters')

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

<style>
    #map { 
        height: 580px; 
        width: 100%; 
        border-radius: 1.5rem; 
        z-index: 1; 
    }
    .glass-panel {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    .trajectory-card {
        border-radius: 2rem;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
    }
    /* Centroid marker custom styling */
    .cluster-centroid {
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        font-size: 16px;
        text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        animation: pulse-centroid 2s infinite ease-in-out;
    }
    @keyframes pulse-centroid {
        0%, 100% { transform: scale(1); box-shadow: 0 4px 15px rgba(0,0,0,0.35); }
        50% { transform: scale(1.1); box-shadow: 0 6px 20px rgba(0,0,0,0.5); }
    }
    .custom-table th {
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6 font-['Plus_Jakarta_Sans']">

    <!-- Top Analysis Panel -->
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-emerald-950 via-agrigreen to-green-900 text-white p-8 md:p-10 shadow-xl">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        <div class="absolute -right-16 -top-16 w-72 h-72 bg-emerald-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-yellow-500/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-agrigold text-xs font-bold uppercase tracking-wider mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    AI Precision Clustering Engine
                </div>
                <h1 class="text-3xl md:text-4xl font-heading font-extrabold tracking-tight">K-Means Trajectory Clusters</h1>
                <p class="text-green-100/80 text-sm mt-2 leading-relaxed">
                    Our AI models group contiguous agricultural plots into operational clusters. Centroids (<span class="text-agrigold">★</span>) identify localized geometric hubs, serving as optimized base locations for automated drone dispatch.
                </p>
            </div>
            
            <div class="flex items-center gap-3 shrink-0">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10 text-center min-w-[120px]">
                    <p class="text-xs text-green-300 font-bold uppercase tracking-wider">Engine Status</p>
                    <p class="text-lg font-black text-white mt-1">Calibrated ✓</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Map & Summary Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        
        <!-- GIS Map Area -->
        <div class="lg:col-span-3">
            <div class="glass-panel trajectory-card p-2 bg-white relative">
                <!-- Layer Switching Floating Control -->
                <div class="absolute top-4 right-4 z-[999] bg-white/90 backdrop-blur-md rounded-2xl p-2 shadow-lg border border-gray-100 flex gap-1">
                    <button id="btnStandardMap" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-agrigreen text-white transition-all shadow-sm">Standard</button>
                    <button id="btnSatelliteMap" class="px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all">Satellite Hybrid</button>
                </div>
                <div id="map"></div>
            </div>
        </div>

        <!-- Dynamic Statistics Widget -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="glass-panel trajectory-card p-6 flex flex-col justify-between h-full bg-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-full blur-3xl -z-10"></div>
                
                <div>
                    <h3 class="font-extrabold text-gray-900 border-b border-gray-50 pb-3 mb-4 flex items-center gap-2">
                        <span>🎯</span> Hub Telemetry
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-6">
                        Hover over centroids (stars) to view telemetry projections. Clicking circles reveals specific plot ownership details.
                    </p>

                    <!-- Realtime Dynamic Stats -->
                    <div class="space-y-4">
                        <div class="bg-gray-50/70 border border-gray-100/50 rounded-2xl p-4">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Calculated Launch Centroids</p>
                            <p class="text-2xl font-black text-agrigreen mt-1" id="centroidCount">Calculating...</p>
                        </div>
                        <div class="bg-gray-50/70 border border-gray-100/50 rounded-2xl p-4">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Monitored Acres</p>
                            <p class="text-2xl font-black text-gray-800 mt-1" id="totalAcreage">Calculating...</p>
                        </div>
                        <div class="bg-gray-50/70 border border-gray-100/50 rounded-2xl p-4">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Geographical Coverage</p>
                            <p class="text-2xl font-black text-gray-800 mt-1" id="villageCoverage">Calculating...</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex items-center gap-3 p-3 rounded-2xl bg-amber-50/50 border border-amber-100/50">
                    <span class="text-2xl">💡</span>
                    <p class="text-[10px] text-amber-800 leading-relaxed font-medium">
                        Drone dispatch runs automatically based on cluster centroids. Maintain active plot records for precision accuracy.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Cluster Detailed Table View -->
    <div class="glass-panel trajectory-card p-6 md:p-8 bg-white">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h3 class="text-xl font-heading font-extrabold text-gray-900">Cluster Diagnostic Summary</h3>
                <p class="text-xs text-gray-500 mt-1">Algorithmic metrics detailing K-Means cluster properties and member densities</p>
            </div>
            
            <span class="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-100 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> K-Means Calibrated
            </span>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-gray-100">
            <table class="min-w-full divide-y divide-gray-100 custom-table">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Cluster Identifier</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Visual Signature</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Total Farm Plots</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Aggregate Area (Acres)</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Villages Spanned</th>
                        <th class="px-6 py-4 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Active Farmers</th>
                    </tr>
                </thead>
                <tbody id="clusterTableBody" class="bg-white divide-y divide-gray-50 text-sm">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // Define tile layers
        var standardLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            maxZoom: 20,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        });

        var satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri &mdash; Sources: Esri, USDA, USGS'
        });

        // Initialize Map
        var map = L.map('map', {
            center: [20.5937, 78.9629],
            zoom: 5,
            layers: [standardLayer]
        });

        // Tile layer toggle handles
        document.getElementById('btnStandardMap').addEventListener('click', function() {
            if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
            standardLayer.addTo(map);
            this.className = 'px-3 py-1.5 rounded-xl text-xs font-bold bg-agrigreen text-white transition-all shadow-sm';
            document.getElementById('btnSatelliteMap').className = 'px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all';
        });

        document.getElementById('btnSatelliteMap').addEventListener('click', function() {
            if (map.hasLayer(standardLayer)) map.removeLayer(standardLayer);
            satelliteLayer.addTo(map);
            this.className = 'px-3 py-1.5 rounded-xl text-xs font-bold bg-agrigreen text-white transition-all shadow-sm';
            document.getElementById('btnStandardMap').className = 'px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all';
        });

        // Fetch Cluster Data from API
        fetch(`{{ route('admin.api.trajectory-data') }}`)
            .then(response => response.json())
            .then(data => {
                var latLngs = [];
                var tableBody = document.getElementById('clusterTableBody');
                
                if (data.clusters.length === 0) {
                    tableBody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-gray-400 font-medium">⚠️ Algorithmic constraints: Add more land coordinates with geocodes to build precision clusters.</td></tr>`;
                    document.getElementById('centroidCount').innerText = '0';
                    document.getElementById('totalAcreage').innerText = '0 Acres';
                    document.getElementById('villageCoverage').innerText = '0 Villages';
                    return;
                }

                var totalCentroids = data.clusters.length;
                var cumulativeArea = 0;
                var totalVillages = new Set();

                document.getElementById('centroidCount').innerText = totalCentroids;

                data.clusters.forEach(function(cluster) {
                    cumulativeArea += parseFloat(cluster.summary.total_area || 0);
                    
                    // 1. Draw Centroid Hub Marker (pulsing Star)
                    var centroidIcon = L.divIcon({
                        className: 'cluster-centroid',
                        html: '★',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16],
                        popupAnchor: [0, -16]
                    });

                    var centroidMarker = L.marker([cluster.centroid.lat, cluster.centroid.lng], { icon: centroidIcon });
                    
                    // Apply dynamic background colors matching the cluster model
                    centroidMarker.on('add', function() {
                        var el = centroidMarker.getElement();
                        if (el) {
                            el.style.backgroundColor = cluster.color;
                        }
                    });
                    
                    centroidMarker.bindPopup(`
                        <div class="p-3 text-xs w-48 text-gray-700">
                            <h4 class="font-bold text-gray-900 border-b border-gray-100 pb-1.5 mb-1.5 flex items-center gap-1.5">
                                <span style="color: ${cluster.color}">★</span> Cluster ${cluster.id} Hub
                            </h4>
                            <p class="font-medium"><strong>Target Centroid:</strong> ${cluster.centroid.lat.toFixed(4)}, ${cluster.centroid.lng.toFixed(4)}</p>
                            <p class="mt-1 font-semibold text-emerald-700">Optimal Drone Launch Point</p>
                        </div>
                    `);
                    centroidMarker.addTo(map);

                    // 2. Plot Circle Markers representing actual farm plots
                    cluster.points.forEach(function(point) {
                        totalVillages.add(point.village);

                        var popupHtml = `
                            <div class="p-3 text-xs w-56 text-gray-700">
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold text-white uppercase tracking-wider" style="background-color: ${cluster.color};">
                                    Cluster ${cluster.id} Member
                                </span>
                                <h4 class="font-bold text-gray-900 mt-2">${point.farmer_name}</h4>
                                <p class="text-gray-500 mt-1"><strong>Khasra:</strong> ${point.khasra_number}</p>
                                <p class="text-gray-500"><strong>Area:</strong> ${point.area} Acres</p>
                                <p class="text-gray-500"><strong>Village:</strong> ${point.village}</p>
                            </div>
                        `;

                        var plotMarker = L.circleMarker([point.lat, point.lng], {
                            radius: 8,
                            fillColor: cluster.color,
                            color: '#ffffff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.85
                        });

                        plotMarker.bindPopup(popupHtml);
                        plotMarker.addTo(map);
                        
                        latLngs.push([point.lat, point.lng]);
                    });

                    // 3. Populate Summary Table with custom premium elements
                    var tr = document.createElement('tr');
                    tr.className = 'hover:bg-gray-50/50 transition-colors';
                    tr.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap font-extrabold text-gray-900">Cluster ${cluster.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex w-7 h-7 rounded-full border-2 border-white shadow-md" style="background-color: ${cluster.color}"></span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 font-bold">${cluster.summary.total_plots} plots</td>
                        <td class="px-6 py-4 whitespace-nowrap font-extrabold text-green-700">${cluster.summary.total_area} Acres</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-semibold">${cluster.summary.unique_villages} villages</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-semibold">${cluster.summary.unique_farmers} farmers</td>
                    `;
                    tableBody.appendChild(tr);
                });

                // Update diagnostic telemetry counters
                document.getElementById('totalAcreage').innerText = cumulativeArea.toFixed(1) + ' Acres';
                document.getElementById('villageCoverage').innerText = totalVillages.size + ' Villages';

                // Automatically align view bounds
                if (latLngs.length > 0) {
                    map.fitBounds(L.latLngBounds(latLngs), { padding: [50, 50] });
                }
            })
            .catch(error => console.error('Error loading trajectory data:', error));
    });
</script>
@endsection
