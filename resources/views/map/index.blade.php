@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/2.4.0/Control.FullScreen.min.css" rel="stylesheet" />
<style>
    .leaflet-container {
        font-family: inherit;
    }
    .trajectory-path-active {
        stroke-dasharray: 10, 10;
        animation: dash 20s linear infinite;
    }
    @keyframes dash {
        to {
            stroke-dashoffset: -1000;
        }
    }
    #map {
        height: calc(100vh - 120px);
        min-height: 500px;
        z-index: 10;
    }
    .map-wrapper {
        position: relative;
    }
    /* Floating Panel Scrollbar */
    .floating-panel-scroll::-webkit-scrollbar {
        width: 4px;
    }
    .floating-panel-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="h-full flex flex-col" x-data="mapController()">
    
    <!-- TOP BAR -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4" data-aos="fade-down">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Aerial Field Map</h1>
            <p class="text-sm text-gray-500">Interactive geographic visualization of land parcels and drone trajectories.</p>
        </div>
        <div class="flex items-center gap-3 relative">
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" @click.away="open = false" class="px-4 py-2 bg-white text-gray-700 rounded-lg shadow-sm border border-gray-200 hover:bg-gray-50 flex items-center gap-2 font-medium transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    Layer Controls
                </button>
                <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 z-50 p-2">
                    <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                        <input type="checkbox" x-model="layers.lands" @change="updateLayers()" class="rounded text-[#1a5c38] focus:ring-[#1a5c38]">
                        <span class="ml-2 text-sm text-gray-700">Land Parcels</span>
                    </label>
                    <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                        <input type="checkbox" x-model="layers.trajectories" @change="updateLayers()" class="rounded text-[#1a5c38] focus:ring-[#1a5c38]">
                        <span class="ml-2 text-sm text-gray-700">Trajectories</span>
                    </label>
                    <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                        <input type="checkbox" x-model="layers.ndvi" @change="updateLayers()" class="rounded text-[#1a5c38] focus:ring-[#1a5c38]">
                        <span class="ml-2 text-sm text-gray-700">NDVI Heatmap</span>
                    </label>
                    <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                        <input type="checkbox" x-model="layers.clusters" @change="updateLayers()" class="rounded text-[#1a5c38] focus:ring-[#1a5c38]">
                        <span class="ml-2 text-sm text-gray-700">Cluster Zones</span>
                    </label>
                </div>
            </div>
            
            <a href="{{ url('/trajectory/create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#1a5c38] text-white rounded-lg shadow-sm hover:bg-[#0d3320] transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Trajectory
            </a>
        </div>
    </div>

    <div class="map-wrapper flex-1 relative rounded-xl shadow-lg border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="50">
        
        <!-- MAP CONTROLS PANEL (Left) -->
        <div class="absolute top-4 left-4 z-[400] flex gap-2">
            <!-- Toggle Button (Mobile & Desktop) -->
            <button @click="panelOpen = !panelOpen" class="w-10 h-10 bg-white rounded-lg shadow-md border border-gray-100 flex items-center justify-center text-gray-700 hover:text-[#1a5c38] hover:bg-gray-50 transition-colors">
                <svg x-show="!panelOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <svg x-show="panelOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>

            <!-- Panel Content -->
            <div x-show="panelOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="-translate-x-full opacity-0"
                 x-transition:enter-end="translate-x-0 opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-x-0 opacity-100"
                 x-transition:leave-end="-translate-x-full opacity-0"
                 class="w-72 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden flex flex-col"
                 style="max-height: calc(100vh - 160px);">
                
                <div class="bg-[#1a5c38] px-4 py-3 text-white flex justify-between items-center">
                    <h2 class="font-bold">Map Controls</h2>
                    <button @click="panelOpen = false" class="text-white/80 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-4 overflow-y-auto floating-panel-scroll space-y-5">
                    <!-- Search Location -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Search Location</label>
                        <div class="flex gap-2">
                            <input type="text" x-model="searchQuery" @keydown.enter="searchLocation" placeholder="Enter place..." class="w-full text-sm rounded-md border-gray-300 focus:border-[#1a5c38] focus:ring-[#1a5c38]">
                            <button @click="searchLocation" class="px-3 bg-gray-100 text-gray-600 rounded-md hover:bg-gray-200" :disabled="isSearching">
                                <svg x-show="!isSearching" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <svg x-show="isSearching" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Filter Parcels -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Filter Parcels</label>
                        <div class="space-y-2">
                            <select x-model="filters.crop" @change="applyFilters" class="block w-full text-sm rounded-md border-gray-300 focus:border-[#1a5c38] focus:ring-[#1a5c38]">
                                <option value="">All Crop Types</option>
                                <option value="Wheat">Wheat</option>
                                <option value="Rice">Rice</option>
                                <option value="Cotton">Cotton</option>
                            </select>
                            <select x-model="filters.status" @change="applyFilters" class="block w-full text-sm rounded-md border-gray-300 focus:border-[#1a5c38] focus:ring-[#1a5c38]">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="fallow">Fallow</option>
                                <option value="disputed">Disputed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Basemap Selector -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Basemap</label>
                        <div class="space-y-2 text-sm text-gray-700">
                            <label class="flex items-center cursor-pointer p-1.5 hover:bg-gray-50 rounded">
                                <input type="radio" x-model="basemap" value="osm" @change="changeBasemap" class="text-[#1a5c38] focus:ring-[#1a5c38]">
                                <span class="ml-2 flex items-center gap-2">🗺️ OpenStreetMap</span>
                            </label>
                            <label class="flex items-center cursor-pointer p-1.5 hover:bg-gray-50 rounded">
                                <input type="radio" x-model="basemap" value="satellite" @change="changeBasemap" class="text-[#1a5c38] focus:ring-[#1a5c38]">
                                <span class="ml-2 flex items-center gap-2">🛰️ Satellite (ESRI)</span>
                            </label>
                            <label class="flex items-center cursor-pointer p-1.5 hover:bg-gray-50 rounded">
                                <input type="radio" x-model="basemap" value="terrain" @change="changeBasemap" class="text-[#1a5c38] focus:ring-[#1a5c38]">
                                <span class="ml-2 flex items-center gap-2">🌄 Terrain (ESRI)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 border-t pt-4">Legend</label>
                        <div class="space-y-1.5 text-xs text-gray-600">
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500"></span> Active Land</div>
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-yellow-400"></span> Fallow</div>
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-700"></span> Forest</div>
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Disputed</div>
                            <div class="flex items-center gap-2"><span class="w-4 h-1 bg-[#1a5c38] border-b border-dashed border-white"></span> Trajectory Path</div>
                            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-orange-400 opacity-50 border border-orange-500"></span> Cluster Zone</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- THE MAP -->
        <div id="map" class="w-full"></div>

        <!-- MINI INFO PANEL (Bottom Right) -->
        <div x-show="selectedItem" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-y-full opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-full opacity-0"
             class="absolute bottom-6 right-6 z-[400] w-72 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden" style="display: none;">
            
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-sm flex items-center gap-1">
                    <span x-text="selectedItem?.type === 'land' ? '📍 Land Parcel' : '🚁 Trajectory'"></span>
                </h3>
                <button @click="selectedItem = null" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-4 text-sm space-y-2">
                <template x-if="selectedItem?.type === 'land'">
                    <div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">ID:</span> <span class="font-medium" x-text="selectedItem?.data.parcel_id || 'N/A'"></span></div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">Farmer:</span> <span class="font-medium" x-text="selectedItem?.data.farmer?.name || 'Unknown'"></span></div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">Area:</span> <span class="font-medium" x-text="selectedItem?.data.area + ' acres'"></span></div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">Crop:</span> <span class="font-medium" x-text="selectedItem?.data.primary_crop || 'N/A'"></span></div>
                        <div class="flex justify-between mb-3"><span class="text-gray-500">Status:</span> 
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" 
                                  :class="getStatusColor(selectedItem?.data.status)"
                                  x-text="selectedItem?.data.status"></span>
                        </div>
                        <a :href="`/lands/${selectedItem?.data.id}`" class="block w-full text-center py-1.5 bg-[#1a5c38]/10 text-[#1a5c38] hover:bg-[#1a5c38]/20 rounded-md font-medium transition-colors">
                            View Details
                        </a>
                    </div>
                </template>
                
                <template x-if="selectedItem?.type === 'trajectory'">
                    <div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">Drone ID:</span> <span class="font-medium" x-text="selectedItem?.data.drone_id"></span></div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">Date:</span> <span class="font-medium" x-text="selectedItem?.data.flight_date"></span></div>
                        <div class="flex justify-between mb-1"><span class="text-gray-500">Coverage:</span> <span class="font-medium" x-text="selectedItem?.data.coverage_area + ' ha'"></span></div>
                        <div class="flex justify-between mb-3"><span class="text-gray-500">NDVI Score:</span> 
                            <span class="font-bold" :class="getNdviColor(selectedItem?.data.ndvi_score)" x-text="selectedItem?.data.ndvi_score"></span>
                        </div>
                        <a :href="`/map/trajectory`" class="block w-full text-center py-1.5 bg-[#f5a623]/20 text-[#b37400] hover:bg-[#f5a623]/30 rounded-md font-medium transition-colors">
                            Trajectory Analysis
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script src="https://leaflet.github.io/Leaflet.heat/dist/leaflet-heat.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/2.4.0/Control.FullScreen.min.js"></script>

<script>
    // Mocking Data for Demonstration if not passed by controller
    const defaultLands = [
        { id: 1, parcel_id: 'P-101', latitude: 20.5937, longitude: 78.9629, status: 'active', primary_crop: 'Wheat', area: 5, farmer: { name: 'Rahul Kumar' } },
        { id: 2, parcel_id: 'P-102', latitude: 21.0, longitude: 79.0, status: 'fallow', primary_crop: 'None', area: 2.5, farmer: { name: 'Amit Singh' } }
    ];
    
    const defaultTrajectories = [
        { id: 1, drone_id: 'DR-A1', flight_date: '2026-05-15', coverage_area: 12, ndvi_score: 0.85, 
          trajectory_points: '[[20.5937, 78.9629], [20.60, 78.97], [20.61, 78.96]]', status: 'completed' }
    ];

    const lands = @json($lands ?? []) || defaultLands;
    const trajectories = @json($trajectories ?? []) || defaultTrajectories;
    const ndviData = @json($ndviData ?? []) || [ {latitude: 20.5937, longitude: 78.9629, ndvi_score: 0.8} ];
    
    document.addEventListener('alpine:init', () => {
        Alpine.data('mapController', () => ({
            map: null,
            panelOpen: true,
            searchQuery: '',
            isSearching: false,
            selectedItem: null,
            basemap: 'osm',
            
            filters: {
                crop: '',
                status: ''
            },
            
            layers: {
                lands: true,
                trajectories: true,
                ndvi: false,
                clusters: false
            },
            
            // Leaflet Layer Groups
            layerGroups: {
                lands: null,
                trajectories: null,
                ndvi: null,
                clusters: null,
                basemaps: {}
            },

            init() {
                this.initMap();
                
                // Watch window resize for mobile panel auto-collapse
                if(window.innerWidth < 768) {
                    this.panelOpen = false;
                }
            },

            initMap() {
                // Initialize map
                this.map = L.map('map', {
                    center: [20.5937, 78.9629], // Center India
                    zoom: 5,
                    fullscreenControl: true
                });

                // Setup Basemaps
                this.layerGroups.basemaps = {
                    osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }),
                    satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        attribution: 'Tiles &copy; Esri'
                    }),
                    terrain: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
                        attribution: 'Tiles &copy; Esri'
                    })
                };

                // Add default basemap
                this.layerGroups.basemaps[this.basemap].addTo(this.map);

                // Initialize Layer Groups
                this.layerGroups.lands = L.markerClusterGroup({
                    chunkedLoading: true,
                    spiderfyOnMaxZoom: true
                });
                this.layerGroups.trajectories = L.layerGroup();
                
                // Render data
                this.renderLands(lands);
                this.renderTrajectories(trajectories);
                this.renderNdvi(ndviData);
                
                // Add default layers
                this.updateLayers();
            },

            changeBasemap() {
                // Remove all basemaps
                Object.values(this.layerGroups.basemaps).forEach(layer => {
                    if (this.map.hasLayer(layer)) {
                        this.map.removeLayer(layer);
                    }
                });
                // Add selected
                if(this.layerGroups.basemaps[this.basemap]) {
                    this.layerGroups.basemaps[this.basemap].addTo(this.map);
                }
            },

            updateLayers() {
                // Land Parcels
                if (this.layers.lands) {
                    this.map.addLayer(this.layerGroups.lands);
                } else {
                    this.map.removeLayer(this.layerGroups.lands);
                }

                // Trajectories
                if (this.layers.trajectories) {
                    this.map.addLayer(this.layerGroups.trajectories);
                } else {
                    this.map.removeLayer(this.layerGroups.trajectories);
                }

                // NDVI Heatmap
                if (this.layerGroups.ndvi) {
                    if (this.layers.ndvi) {
                        this.map.addLayer(this.layerGroups.ndvi);
                    } else {
                        this.map.removeLayer(this.layerGroups.ndvi);
                    }
                }
            },

            applyFilters() {
                let filtered = lands;
                if (this.filters.crop) {
                    filtered = filtered.filter(l => l.primary_crop === this.filters.crop);
                }
                if (this.filters.status) {
                    filtered = filtered.filter(l => (l.status || '').toLowerCase() === this.filters.status.toLowerCase());
                }
                this.renderLands(filtered);
            },

            renderLands(landData) {
                this.layerGroups.lands.clearLayers();
                
                landData.forEach(land => {
                    if (land.latitude && land.longitude) {
                        // Determine marker color
                        let color = '#22c55e'; // active - green
                        if (land.status === 'fallow') color = '#facc15'; // yellow
                        else if (land.status === 'disputed') color = '#ef4444'; // red
                        else if (land.status === 'forest') color = '#b45309'; // amber
                        
                        const markerHtml = `<div style="background-color: ${color}; width: 14px; height: 14px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 4px rgba(0,0,0,0.4);"></div>`;
                        const icon = L.divIcon({ html: markerHtml, className: 'custom-div-icon', iconSize: [14, 14], iconAnchor: [7, 7] });
                        
                        const marker = L.marker([land.latitude, land.longitude], { icon: icon });
                        
                        marker.on('click', () => {
                            this.selectedItem = { type: 'land', data: land };
                        });
                        
                        this.layerGroups.lands.addLayer(marker);
                    }
                });
            },

            renderTrajectories(trajData) {
                this.layerGroups.trajectories.clearLayers();
                
                trajData.forEach(traj => {
                    if (traj.trajectory_points) {
                        try {
                            const points = typeof traj.trajectory_points === 'string' ? JSON.parse(traj.trajectory_points) : traj.trajectory_points;
                            if (points && points.length > 0) {
                                const color = traj.status === 'completed' ? '#f5a623' : '#1a5c38';
                                const polyline = L.polyline(points, { 
                                    color: color, 
                                    weight: 4,
                                    className: traj.status === 'active' ? 'trajectory-path-active' : ''
                                });
                                
                                polyline.on('click', (e) => {
                                    L.DomEvent.stopPropagation(e);
                                    this.selectedItem = { type: 'trajectory', data: traj };
                                });
                                
                                this.layerGroups.trajectories.addLayer(polyline);
                            }
                        } catch (e) {
                            console.error('Invalid trajectory points', e);
                        }
                    }
                });
            },

            renderNdvi(data) {
                if(typeof L.heatLayer !== 'undefined' && data.length > 0) {
                    const heatPoints = data.map(d => [d.latitude, d.longitude, d.ndvi_score || 0.5]);
                    this.layerGroups.ndvi = L.heatLayer(heatPoints, {
                        radius: 25,
                        blur: 15,
                        maxZoom: 10,
                        gradient: {0.2: 'red', 0.5: 'yellow', 0.8: 'green'}
                    });
                }
            },

            async searchLocation() {
                if(!this.searchQuery) return;
                this.isSearching = true;
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(this.searchQuery)}`);
                    const data = await res.json();
                    if(data && data.length > 0) {
                        this.map.flyTo([data[0].lat, data[0].lon], 12, { duration: 1.5 });
                        if(window.innerWidth < 768) this.panelOpen = false;
                    } else {
                        alert('Location not found');
                    }
                } catch (e) {
                    console.error('Search error', e);
                } finally {
                    this.isSearching = false;
                }
            },

            getStatusColor(status) {
                const s = (status || '').toLowerCase();
                if(s === 'active') return 'bg-green-100 text-green-800';
                if(s === 'fallow') return 'bg-yellow-100 text-yellow-800';
                if(s === 'disputed') return 'bg-red-100 text-red-800';
                return 'bg-gray-100 text-gray-800';
            },

            getNdviColor(score) {
                if(!score) return 'text-gray-500';
                if(score > 0.6) return 'text-green-600';
                if(score > 0.3) return 'text-yellow-600';
                return 'text-red-600';
            }
        }));
    });
</script>
@endpush
@endsection
