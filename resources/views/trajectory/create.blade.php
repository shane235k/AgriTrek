@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #draw-map {
        height: 320px;
        z-index: 10;
        cursor: crosshair;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="trajectoryForm()">
    <div class="flex justify-between items-center" data-aos="fade-down">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Log New Trajectory</h1>
            <p class="text-sm text-gray-500">Record a new drone flight path and health analysis data.</p>
        </div>
        <a href="{{ url('/map/trajectory') }}" class="text-gray-500 hover:text-gray-700 font-medium flex items-center gap-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Analysis
        </a>
    </div>

    <form action="{{ route('trajectory.store') ?? '#' }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- LEFT COLUMN -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="50">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-[#1a5c38] flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Flight Details
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Drone ID <span class="text-red-500">*</span></label>
                            <input type="text" name="drone_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm" placeholder="e.g. DR-X900">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pilot Name</label>
                            <input type="text" name="pilot_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm" placeholder="Pilot Name">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Land Parcel <span class="text-red-500">*</span></label>
                        <select name="land_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            <option value="">Select a land parcel</option>
                            @foreach($lands ?? [['id'=>1,'parcel_id'=>'P-101'],['id'=>2,'parcel_id'=>'P-102']] as $land)
                                <option value="{{ $land['id'] ?? $land->id }}">{{ $land['parcel_id'] ?? $land->parcel_id }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Flight Date <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="flight_date" required value="{{ date('Y-m-d\TH:i') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Duration (mins)</label>
                            <input type="number" name="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm" placeholder="e.g. 45">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Altitude (m)</label>
                            <input type="number" name="altitude" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm" placeholder="e.g. 120">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Avg Speed (km/h)</label>
                            <input type="number" name="speed" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm" placeholder="e.g. 35">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            <option value="Completed">Completed</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Failed">Failed</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-[#f5a623] flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Analysis & Media
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">NDVI Score (0-1)</label>
                            <input type="number" name="ndvi_score" step="0.01" min="0" max="1" x-model.number="ndviScore" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            
                            <!-- Reactive Visual Indicator -->
                            <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full transition-all" :class="getNdviBg(ndviScore)" :style="`width: ${(ndviScore || 0) * 100}%`"></div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Coverage Area (ha)</label>
                            <input type="number" step="0.1" name="coverage_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Weather Condition</label>
                        <select name="weather" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            <option value="Clear">Clear</option>
                            <option value="Cloudy">Cloudy</option>
                            <option value="Windy">Windy</option>
                            <option value="Rainy">Rainy</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Notes / Observations</label>
                        <textarea name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm"></textarea>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4 grid grid-cols-2 gap-4">
                        <!-- Multi-Upload Images -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Flight Images</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-6 h-6 text-gray-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <p class="text-xs text-gray-500">PNG, JPG</p>
                                    </div>
                                    <input type="file" name="images[]" multiple class="hidden" @change="handleImages" />
                                </label>
                            </div>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <template x-for="(img, idx) in imagePreviews" :key="idx">
                                    <img :src="img" class="h-10 w-10 object-cover rounded shadow-sm border border-gray-200">
                                </template>
                            </div>
                        </div>

                        <!-- KML/GPX Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload KML/GPX</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-6 h-6 text-gray-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p class="text-xs text-gray-500">Path File</p>
                                    </div>
                                    <input type="file" name="path_file" accept=".kml,.gpx" class="hidden" />
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRAJECTORY PATH DRAWER -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="150">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-bold text-[#0d3320] flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    Draw Trajectory Path
                </h2>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-600">Total Distance: <strong class="text-[#1a5c38]" x-text="totalDistance.toFixed(2) + ' km'"></strong></span>
                    <button type="button" @click="undoPoint()" :disabled="points.length === 0" class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50">Undo Last</button>
                    <button type="button" @click="clearPath()" :disabled="points.length === 0" class="px-3 py-1 bg-red-50 text-red-600 border border-red-200 rounded text-sm hover:bg-red-100 disabled:opacity-50">Clear All</button>
                </div>
            </div>
            
            <div class="p-2 bg-yellow-50 text-yellow-800 text-xs text-center border-b border-yellow-100">
                Click on the map to add points to the flight trajectory. A line will automatically connect them.
            </div>
            <div id="draw-map"></div>
            
            <!-- Hidden input to store JSON points -->
            <input type="hidden" name="trajectory_points" :value="JSON.stringify(points)">
        </div>

        <!-- FORM ACTIONS -->
        <div class="flex justify-end gap-4" data-aos="fade-up" data-aos-delay="200">
            <a href="{{ url('/map/trajectory') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#1a5c38] text-white rounded-lg shadow hover:bg-[#0d3320] transition-colors font-medium">
                Save Trajectory
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('trajectoryForm', () => ({
            ndviScore: 0.8,
            imagePreviews: [],
            
            map: null,
            points: [],
            polylineLayer: null,
            markersLayer: null,
            totalDistance: 0,

            init() {
                this.initMap();
            },

            initMap() {
                this.map = L.map('draw-map').setView([20.5937, 78.9629], 5);
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles &copy; Esri'
                }).addTo(this.map);

                this.polylineLayer = L.polyline([], { color: '#f5a623', weight: 4 }).addTo(this.map);
                this.markersLayer = L.featureGroup().addTo(this.map);

                this.map.on('click', (e) => {
                    this.addPoint(e.latlng);
                });
            },

            addPoint(latlng) {
                this.points.push([latlng.lat, latlng.lng]);
                this.updateMap();
            },

            undoPoint() {
                this.points.pop();
                this.updateMap();
            },

            clearPath() {
                this.points = [];
                this.updateMap();
            },

            updateMap() {
                this.polylineLayer.setLatLngs(this.points);
                this.markersLayer.clearLayers();
                
                this.points.forEach((p, idx) => {
                    const isStart = idx === 0;
                    const isEnd = idx === this.points.length - 1 && this.points.length > 1;
                    
                    let color = '#3b82f6'; // default blue dot
                    if(isStart) color = '#22c55e'; // green start
                    if(isEnd) color = '#ef4444'; // red end
                    
                    const icon = L.divIcon({
                        html: `<div style="background-color: ${color}; width: 10px; height: 10px; border-radius: 50%; border: 2px solid white;"></div>`,
                        className: '', iconSize: [10, 10]
                    });
                    
                    L.marker(p, { icon: icon, interactive: false }).addTo(this.markersLayer);
                });

                this.calculateDistance();
            },

            calculateDistance() {
                let dist = 0;
                if(this.points.length > 1) {
                    for(let i=0; i < this.points.length - 1; i++) {
                        dist += this.map.distance(this.points[i], this.points[i+1]);
                    }
                }
                this.totalDistance = dist / 1000; // to km
            },

            getNdviBg(score) {
                if(score > 0.6) return 'bg-green-500';
                if(score > 0.3) return 'bg-yellow-400';
                return 'bg-red-500';
            },

            handleImages(event) {
                const files = Array.from(event.target.files);
                this.imagePreviews = [];
                files.forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = (e) => this.imagePreviews.push(e.target.result);
                        reader.readAsDataURL(file);
                    }
                });
            }
        }));
    });
</script>
@endpush
@endsection
