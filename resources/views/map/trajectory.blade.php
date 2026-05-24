@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #trajectory-map {
        height: 500px;
        z-index: 10;
    }
    .moving-marker {
        background-color: #f5a623;
        border: 2px solid white;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(245, 166, 35, 0.8);
        transition: transform 0.2s linear;
    }
</style>
@endpush

@section('content')
<div class="space-y-6" x-data="trajectoryAnalysis()">
    
    <!-- TOP BAR -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Trajectory Analysis</h1>
            <p class="text-sm text-gray-500">Analyze drone flight paths, coverage area, and health metrics.</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50 transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export
            </button>
            <a href="{{ url('/trajectory/create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#1a5c38] text-white rounded-lg shadow-sm hover:bg-[#0d3320] transition-colors font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Log New Trajectory
            </a>
        </div>
    </div>

    <!-- STATS ROW -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Total Trajectories -->
        <div class="bg-white rounded-full px-6 py-4 shadow-sm border border-gray-100 flex items-center gap-4 border-l-4 border-l-[#1a5c38]" data-aos="fade-up" data-aos-delay="0">
            <div class="p-3 bg-[#1a5c38]/10 text-[#1a5c38] rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Trajectories</p>
                <p class="text-xl font-bold text-[#0d3320]">{{ \App\Models\Trajectory::count() ?? 120 }}</p>
            </div>
        </div>
        <!-- Active Drones -->
        <div class="bg-white rounded-full px-6 py-4 shadow-sm border border-gray-100 flex items-center gap-4 border-l-4 border-l-[#1a5c38]" data-aos="fade-up" data-aos-delay="50">
            <div class="p-3 bg-[#1a5c38]/10 text-[#1a5c38] rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Active Drones</p>
                <p class="text-xl font-bold text-[#0d3320]">{{ \App\Models\Trajectory::distinct('drone_id')->count('drone_id') ?? 15 }}</p>
            </div>
        </div>
        <!-- Total Coverage -->
        <div class="bg-white rounded-full px-6 py-4 shadow-sm border border-gray-100 flex items-center gap-4 border-l-4 border-l-[#1a5c38]" data-aos="fade-up" data-aos-delay="100">
            <div class="p-3 bg-[#1a5c38]/10 text-[#1a5c38] rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Coverage</p>
                <p class="text-xl font-bold text-[#0d3320]">{{ \App\Models\Trajectory::sum('coverage_area') ?? 450 }} <span class="text-xs text-gray-400">ha</span></p>
            </div>
        </div>
        <!-- Avg Coverage -->
        <div class="bg-white rounded-full px-6 py-4 shadow-sm border border-gray-100 flex items-center gap-4 border-l-4 border-l-[#1a5c38]" data-aos="fade-up" data-aos-delay="150">
            <div class="p-3 bg-[#1a5c38]/10 text-[#1a5c38] rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Avg Flight Cov.</p>
                <p class="text-xl font-bold text-[#0d3320]">{{ round(\App\Models\Trajectory::avg('coverage_area') ?? 3.75, 2) }} <span class="text-xs text-gray-400">ha</span></p>
            </div>
        </div>
    </div>

    <!-- TWO COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        
        <!-- LEFT (60%) — Trajectory Map -->
        <div class="lg:col-span-3 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col" data-aos="fade-up">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h2 class="text-lg font-bold text-[#0d3320] flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#1a5c38]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    Flight Paths
                </h2>
                <div class="flex gap-2">
                    <button @click="playTrajectory()" :disabled="!selectedTraj || isPlaying" class="px-3 py-1.5 bg-[#f5a623] text-white rounded text-sm font-medium hover:bg-yellow-600 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
                        Playback
                    </button>
                    <button @click="stopPlayback()" x-show="isPlaying" class="px-3 py-1.5 bg-red-500 text-white rounded text-sm font-medium hover:bg-red-600 flex items-center gap-1 transition-colors" style="display: none;">
                        Stop
                    </button>
                </div>
            </div>
            <div id="trajectory-map" class="w-full"></div>
        </div>

        <!-- RIGHT (40%) — Trajectory Details Panel -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col" data-aos="fade-left">
            <div class="px-5 py-4 border-b border-gray-100 bg-[#1a5c38] text-white rounded-t-xl">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#f5a623]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Flight Details
                </h2>
            </div>
            
            <div class="p-6 flex-1 flex flex-col">
                <!-- Default State -->
                <div x-show="!selectedTraj" class="flex-1 flex flex-col items-center justify-center text-center text-gray-500 space-y-4 py-10">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center border border-gray-100">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                    </div>
                    <p>Select a trajectory path on the map to view detailed flight metrics and NDVI analysis.</p>
                </div>

                <!-- Selected State -->
                <div x-show="selectedTraj" style="display: none;" class="space-y-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wider font-bold mb-1">Drone ID</p>
                            <h3 class="text-2xl font-black text-[#0d3320]" x-text="selectedTraj?.drone_id"></h3>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full uppercase" x-text="selectedTraj?.status"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-y border-gray-100 py-4">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Flight Date</p>
                            <p class="font-medium text-gray-800" x-text="selectedTraj?.flight_date"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Duration</p>
                            <p class="font-medium text-gray-800" x-text="selectedTraj?.duration + ' mins'"></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-xs text-gray-500 mb-1">Coverage Area</p>
                            <p class="font-medium text-[#1a5c38] text-lg" x-text="selectedTraj?.coverage_area + ' hectares'"></p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Average Speed:</span>
                            <span class="font-medium" x-text="selectedTraj?.speed + ' km/h'"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Flight Altitude:</span>
                            <span class="font-medium" x-text="selectedTraj?.altitude + ' m'"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Coordinates:</span>
                            <span class="font-mono text-xs text-gray-500" x-text="formatCoords(selectedTraj?.start_point) + ' → ' + formatCoords(selectedTraj?.end_point)"></span>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-gray-700">Overall NDVI Score</span>
                            <span class="text-lg font-black" :class="getNdviColor(selectedTraj?.ndvi_score)" x-text="selectedTraj?.ndvi_score"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full" :class="getNdviBg(selectedTraj?.ndvi_score)" :style="`width: ${(selectedTraj?.ndvi_score || 0) * 100}%`"></div>
                        </div>
                    </div>

                    <button class="w-full mt-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-[#1a5c38] rounded-lg font-medium transition-colors border border-gray-200">
                        View Full Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TRAJECTORY LIST TABLE -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-lg font-bold text-[#1a5c38]">Recent Flights</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"># ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Drone ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Land Parcel</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Coverage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NDVI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($trajectories ?? [] as $traj)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">TRJ-{{ str_pad($traj->id ?? 1, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $traj->drone_id ?? 'DRN-001' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#1a5c38] font-medium">{{ $traj->land->parcel_id ?? 'P-101' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $traj->flight_date ?? '2026-05-15' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $traj->coverage_area ?? 10 }} ha</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-green-50 text-green-700 border border-green-200">{{ $traj->ndvi_score ?? 0.85 }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mx-1" title="View">👁️</button>
                                <button class="text-[#1a5c38] hover:text-[#0d3320] mx-1" title="Export KML">📄</button>
                                <button class="text-red-600 hover:text-red-900 mx-1" title="Delete">🗑️</button>
                            </td>
                        </tr>
                    @empty
                        <!-- Mock row since no DB yet -->
                        <tr class="hover:bg-gray-50 transition-colors cursor-pointer" @click="selectMockRow()">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">TRJ-0012</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">DR-X900</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#1a5c38] font-medium">LND-8842</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2026-05-15</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">14.5 ha</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-green-50 text-green-700 border border-green-200">0.88</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button class="text-blue-600 hover:text-blue-900 mx-1" title="View">👁️</button>
                                <button class="text-[#1a5c38] hover:text-[#0d3320] mx-1" title="Export KML">📄</button>
                                <button class="text-red-600 hover:text-red-900 mx-1" title="Delete">🗑️</button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($trajectories) && method_exists($trajectories, 'links'))
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $trajectories->links() }}
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const mockTrajs = [
        {
            id: 1, drone_id: 'DR-X900', flight_date: '2026-05-15', duration: 45, coverage_area: 14.5,
            speed: 35, altitude: 120, ndvi_score: 0.88, status: 'Completed',
            points: [[20.59, 78.96], [20.60, 78.98], [20.62, 78.95], [20.61, 78.93], [20.59, 78.96]]
        },
        {
            id: 2, drone_id: 'DR-A120', flight_date: '2026-05-14', duration: 30, coverage_area: 8.2,
            speed: 25, altitude: 80, ndvi_score: 0.45, status: 'Completed',
            points: [[21.0, 79.0], [21.01, 79.02], [21.03, 79.01]]
        }
    ];

    document.addEventListener('alpine:init', () => {
        Alpine.data('trajectoryAnalysis', () => ({
            map: null,
            trajectories: mockTrajs, // replace with @json($trajectories) later
            polylines: {},
            selectedTraj: null,
            isPlaying: false,
            playbackMarker: null,
            playbackInterval: null,

            init() {
                this.map = L.map('trajectory-map').setView([20.8, 78.98], 10);
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Tiles &copy; Esri'
                }).addTo(this.map);

                this.renderTrajectories();
            },

            renderTrajectories() {
                this.trajectories.forEach(traj => {
                    const color = this.getNdviLineColor(traj.ndvi_score);
                    const polyline = L.polyline(traj.points, { color: color, weight: 4, opacity: 0.7 }).addTo(this.map);
                    
                    this.polylines[traj.id] = polyline;

                    polyline.on('click', () => {
                        this.selectTrajectory(traj);
                    });
                });
                
                // Fit bounds to all paths
                if(this.trajectories.length > 0) {
                    const group = L.featureGroup(Object.values(this.polylines));
                    this.map.fitBounds(group.getBounds(), { padding: [50, 50] });
                }
            },

            selectTrajectory(traj) {
                // Reset styles
                Object.values(this.polylines).forEach(p => p.setStyle({ weight: 4, opacity: 0.7 }));
                
                // Highlight selected
                const selectedLine = this.polylines[traj.id];
                if(selectedLine) {
                    selectedLine.setStyle({ weight: 8, opacity: 1 });
                    this.map.fitBounds(selectedLine.getBounds(), { padding: [20, 20] });
                }
                
                // Compute start/end for display
                traj.start_point = traj.points[0];
                traj.end_point = traj.points[traj.points.length - 1];
                
                this.selectedTraj = traj;
                this.stopPlayback();
            },
            
            selectMockRow() {
                this.selectTrajectory(this.trajectories[0]);
            },

            playTrajectory() {
                if(!this.selectedTraj) return;
                this.stopPlayback();
                this.isPlaying = true;

                const points = this.selectedTraj.points;
                let i = 0;

                const icon = L.divIcon({
                    html: '',
                    className: 'moving-marker',
                    iconSize: [12, 12],
                    iconAnchor: [6, 6]
                });

                this.playbackMarker = L.marker(points[0], {icon: icon}).addTo(this.map);

                this.playbackInterval = setInterval(() => {
                    i++;
                    if(i >= points.length) {
                        this.stopPlayback();
                        return;
                    }
                    this.playbackMarker.setLatLng(points[i]);
                }, 400); // 400ms delay as animated playback
            },

            stopPlayback() {
                this.isPlaying = false;
                if(this.playbackInterval) clearInterval(this.playbackInterval);
                if(this.playbackMarker) {
                    this.map.removeLayer(this.playbackMarker);
                    this.playbackMarker = null;
                }
            },

            formatCoords(point) {
                if(!point) return '';
                return `${point[0].toFixed(4)}, ${point[1].toFixed(4)}`;
            },

            getNdviLineColor(score) {
                if(score > 0.6) return '#1a5c38';
                if(score > 0.3) return '#facc15';
                return '#ef4444';
            },

            getNdviColor(score) {
                if(score > 0.6) return 'text-green-600';
                if(score > 0.3) return 'text-yellow-600';
                return 'text-red-600';
            },

            getNdviBg(score) {
                if(score > 0.6) return 'bg-green-500';
                if(score > 0.3) return 'bg-yellow-400';
                return 'bg-red-500';
            }
        }));
    });
</script>
@endpush
@endsection
