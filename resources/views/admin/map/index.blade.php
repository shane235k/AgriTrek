@extends('layouts.admin')

@section('header_title', 'Aerial Precision Map')

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<!-- Leaflet MarkerCluster CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

<style>
    #map { 
        height: 620px; 
        width: 100%; 
        border-radius: 1.5rem; 
        z-index: 1; 
    }
    .glass-panel {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.5);
    }
    .map-card {
        border-radius: 2rem;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
    }
    /* Custom style for Leaflet Popups */
    .leaflet-popup-content-wrapper {
        border-radius: 1.25rem;
        padding: 0;
        overflow: hidden;
        border: 1px solid rgba(26, 92, 56, 0.15);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
    }
    .leaflet-popup-content {
        margin: 0 !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6 font-['Plus_Jakarta_Sans']">

    <!-- Top Hero Header Panel -->
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-green-900 via-agrigreen to-green-950 text-white p-8 md:p-10 shadow-xl">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-green-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-yellow-500/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-agrigold text-xs font-bold uppercase tracking-wider mb-3">
                    <span class="w-2 h-2 rounded-full bg-agrigold animate-pulse"></span>
                    GIS Mapping Engine
                </div>
                <h1 class="text-3xl md:text-4xl font-heading font-extrabold tracking-tight">Precision Satellite & Aerial Telemetry</h1>
                <p class="text-green-100/80 text-sm mt-2 leading-relaxed">
                    Interactive geo-spatial command center mapping registered farm coordinates, current soil status, and irrigation boundaries via active drone and orbital feeds.
                </p>
            </div>
            
            <div class="flex flex-wrap gap-4 shrink-0">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10 text-center min-w-[100px]">
                    <p class="text-xs text-green-300 font-bold uppercase tracking-wider">Total Plots</p>
                    <p class="text-2xl font-black text-white mt-1">{{ count($districts) > 0 ? 'Active' : 'Offline' }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10 text-center min-w-[100px]">
                    <p class="text-xs text-green-300 font-bold uppercase tracking-wider">Feeds</p>
                    <p class="text-2xl font-black text-agrigold mt-1">Live 🟢</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Panel -->
    <div class="glass-panel map-card p-6 md:p-8">
        <h3 class="text-lg font-extrabold text-gray-900 mb-4 flex items-center gap-2">
            <span>🔍</span> Filter Telemetry Layers
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Agricultural District</label>
                <div class="relative">
                    <select id="districtFilter" class="w-full rounded-2xl border-gray-200 focus:border-agrigreen focus:ring focus:ring-green-100 text-sm py-3 px-4 bg-white/70 appearance-none font-medium text-gray-800">
                        <option value="">All Districts</option>
                        @foreach($districts as $district)
                            <option value="{{ $district }}">{{ $district }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="md:col-span-5">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cultivation Land Type</label>
                <select id="landTypeFilter" class="w-full rounded-2xl border-gray-200 focus:border-agrigreen focus:ring focus:ring-green-100 text-sm py-3 px-4 bg-white/70 font-medium text-gray-800">
                    <option value="">All Cultivation Types</option>
                    <option value="irrigated">💧 Irrigated Plots</option>
                    <option value="non-irrigated">🌾 Rainfed / Non-Irrigated</option>
                    <option value="barren">🪵 Barren / Fallow</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <button id="applyFiltersBtn" class="w-full bg-agrigreen hover:bg-green-800 text-white font-bold py-3.5 px-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2 active:scale-95">
                    <span>Filter</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Map & Side Details Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        
        <!-- Live Details Sidebar -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            <!-- Instructions and Legend -->
            <div class="glass-panel map-card p-6 flex flex-col justify-between flex-grow">
                <div>
                    <h4 class="font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <span class="text-agrigreen">📡</span> Legend & Layers
                    </h4>
                    <p class="text-xs text-gray-500 leading-relaxed mb-6">
                        Map markers indicate registered geo-tagged plots. Click on any cluster to split, or click individual plots to view metadata details.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-green-50/50 border border-green-100/50">
                            <span class="w-4 h-4 rounded-full bg-emerald-500 flex-shrink-0 border-2 border-white shadow-md"></span>
                            <div>
                                <h5 class="text-xs font-bold text-gray-700">Irrigated Plots</h5>
                                <p class="text-[10px] text-gray-400">Regular water supply</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-yellow-50/50 border border-yellow-100/50">
                            <span class="w-4 h-4 rounded-full bg-amber-500 flex-shrink-0 border-2 border-white shadow-md"></span>
                            <div>
                                <h5 class="text-xs font-bold text-gray-700">Non-Irrigated</h5>
                                <p class="text-[10px] text-gray-400">Dependent on rainfall</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50/50 border border-gray-100/50">
                            <span class="w-4 h-4 rounded-full bg-gray-500 flex-shrink-0 border-2 border-white shadow-md"></span>
                            <div>
                                <h5 class="text-xs font-bold text-gray-700">Barren / Fallow</h5>
                                <p class="text-[10px] text-gray-400">Uncultivated zones</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Premium Decorative Image -->
                <div class="mt-8 relative rounded-2xl overflow-hidden shadow-md group h-40">
                    <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Field">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 right-3 text-white">
                        <p class="text-[10px] font-bold text-green-300 uppercase tracking-widest">Spectral View</p>
                        <p class="text-xs font-extrabold mt-0.5">High-Resolution Mapping</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- GIS Map Container -->
        <div class="lg:col-span-3">
            <div class="glass-panel map-card p-2 bg-white relative">
                <!-- Layer Switching Floating Control -->
                <div class="absolute top-4 right-4 z-[999] bg-white/90 backdrop-blur-md rounded-2xl p-2 shadow-lg border border-gray-100 flex gap-1">
                    <button id="btnStandardMap" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-agrigreen text-white transition-all shadow-sm">Standard</button>
                    <button id="btnSatelliteMap" class="px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all">Satellite Hybrid</button>
                </div>
                <div id="map"></div>
            </div>
        </div>

    </div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<!-- Leaflet MarkerCluster JS -->
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // Define map tile layers
        var standardLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            maxZoom: 20,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>'
        });

        var satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
        });

        // Initialize Map centered over India
        var map = L.map('map', {
            center: [20.5937, 78.9629],
            zoom: 5,
            layers: [standardLayer] // Default layer
        });

        // Toggle Tile Layers
        document.getElementById('btnStandardMap').addEventListener('click', function() {
            if (map.hasLayer(satelliteLayer)) {
                map.removeLayer(satelliteLayer);
            }
            standardLayer.addTo(map);
            this.className = 'px-3 py-1.5 rounded-xl text-xs font-bold bg-agrigreen text-white transition-all shadow-sm';
            document.getElementById('btnSatelliteMap').className = 'px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all';
        });

        document.getElementById('btnSatelliteMap').addEventListener('click', function() {
            if (map.hasLayer(standardLayer)) {
                map.removeLayer(standardLayer);
            }
            satelliteLayer.addTo(map);
            this.className = 'px-3 py-1.5 rounded-xl text-xs font-bold bg-agrigreen text-white transition-all shadow-sm';
            document.getElementById('btnStandardMap').className = 'px-3 py-1.5 rounded-xl text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all';
        });

        // Custom Green Pin Marker
        function getCustomIcon(landType) {
            var color = '#10b981'; // Green
            if (landType === 'non-irrigated') color = '#f59e0b'; // Orange
            if (landType === 'barren') color = '#6b7280'; // Gray

            var svgHtml = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="${color}" class="w-8 h-8 filter drop-shadow-md">
                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
            </svg>`;

            return L.divIcon({
                html: svgHtml,
                className: 'custom-leaflet-marker',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });
        }

        // Initialize Marker Cluster Group
        var markers = L.markerClusterGroup({
            chunkedLoading: true,
            maxClusterRadius: 40
        });

        // Function to fetch and render data
        function loadMapData() {
            var district = document.getElementById('districtFilter').value;
            var landType = document.getElementById('landTypeFilter').value;

            // Build query string
            var url = `{{ route('admin.api.map-data') }}?district=${encodeURIComponent(district)}&land_type=${encodeURIComponent(landType)}`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Clear existing markers
                    markers.clearLayers();

                    var latLngs = [];

                    // Loop through land records and plot markers
                    data.forEach(function(land) {
                        if (land.latitude && land.longitude) {
                            var farmer = land.farmer;
                            
                            // Create Popup Content with premium style matching welcome page
                            var popupContent = `
                                <div class="w-64">
                                    <div class="bg-gradient-to-r from-green-800 to-green-950 text-white px-4 py-3 border-b border-green-700">
                                        <h4 class="font-heading font-extrabold text-sm tracking-tight">${farmer.full_name || 'Unknown Farmer'}</h4>
                                        <p class="text-[10px] text-green-300 font-bold uppercase mt-0.5 tracking-wider">🌾 Digital Farmer Profile</p>
                                    </div>
                                    <div class="p-4 space-y-2 bg-white text-xs text-gray-700">
                                        <div class="flex justify-between border-b border-gray-50 pb-1.5"><span class="font-bold text-gray-400">Khasra Number:</span><span class="font-semibold text-gray-900">${land.khasra_number || 'N/A'}</span></div>
                                        <div class="flex justify-between border-b border-gray-50 pb-1.5"><span class="font-bold text-gray-400">Area Mapped:</span><span class="font-bold text-green-700">${land.area_in_acres || 'N/A'} Acres</span></div>
                                        <div class="flex justify-between border-b border-gray-50 pb-1.5"><span class="font-bold text-gray-400">Land Type:</span><span class="capitalize font-semibold text-gray-900">${land.land_type || 'N/A'}</span></div>
                                        <div class="flex justify-between pb-1"><span class="font-bold text-gray-400">Location:</span><span class="font-semibold text-gray-900 truncate max-w-[120px]">${farmer.village || ''}, ${farmer.district || ''}</span></div>
                                        
                                        <a href="/admin/farmers/${farmer.id}" class="mt-4 block w-full text-center bg-agrigreen hover:bg-green-850 text-white font-bold py-2 rounded-xl transition-all tracking-wide">
                                            View Full Registry
                                        </a>
                                    </div>
                                </div>
                            `;

                            // Create Marker using custom SVGs
                            var marker = L.marker([land.latitude, land.longitude], { icon: getCustomIcon(land.land_type) });
                            marker.bindPopup(popupContent);
                            
                            // Add to cluster
                            markers.addLayer(marker);
                            latLngs.push([land.latitude, land.longitude]);
                        }
                    });

                    // Add cluster group to map
                    map.addLayer(markers);

                    // Fit map bounds to show all markers if any exist
                    if (latLngs.length > 0) {
                        var bounds = L.latLngBounds(latLngs);
                        map.fitBounds(bounds, { padding: [50, 50] });
                    }
                })
                .catch(error => console.error('Error loading map data:', error));
        }

        // Load data on initial page load
        loadMapData();

        // Reload data when filters are applied
        document.getElementById('applyFiltersBtn').addEventListener('click', loadMapData);
    });
</script>
@endsection
