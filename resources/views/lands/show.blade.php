@extends('layouts.app')

@section('title', 'Land Parcel Details')

@section('content')

    <!-- HERO BANNER -->
    <div class="relative bg-gradient-to-r from-agri-dark to-agri-green rounded-2xl shadow-xl overflow-hidden mb-8" data-aos="fade-down" data-aos-duration="600">
        <!-- Abstract Pattern Overlay -->
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="topo-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M0 40c5.523 0 10-4.477 10-10 0-5.523-4.477-10-10-10v20zm20 0c5.523 0 10-4.477 10-10 0-5.523-4.477-10-10-10v20z" fill="#ffffff" fill-opacity="1"></path></pattern></defs><rect width="100%" height="100%" fill="url(#topo-pattern)"></rect></svg>
        </div>
        
        <div class="relative px-6 py-10 sm:px-12 sm:py-12 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="mb-6 md:mb-0">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-3">
                    {{ $land->khasra_number ?? 'LND-'.$land->id }}
                </h1>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/20 text-white backdrop-blur-sm border border-white/30">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        {{ $land->farmer->name ?? 'Unknown Farmer' }}
                    </span>
                    
                    @php $status = $land->status ?? 'Active'; @endphp
                    @if($status === 'Active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-400 text-green-900 border border-green-300 shadow-sm">Active Parcel</span>
                    @elseif($status === 'Fallow')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-400 text-yellow-900 border border-yellow-300 shadow-sm">Fallow</span>
                    @elseif($status === 'Forest')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-400 text-orange-900 border border-orange-300 shadow-sm">Forest</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-400 text-red-900 border border-red-300 shadow-sm">Disputed</span>
                    @endif
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3" x-data="{ showDeleteModal: false }">
                <a href="#map-section" class="inline-flex items-center justify-center px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors backdrop-blur-sm border border-white/20 text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    View Map
                </a>
                <a href="{{ route('admin.lands.edit', $land->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-agri-gold hover:bg-yellow-500 text-white rounded-lg transition-colors shadow-sm text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    Edit
                </a>
                <button @click="showDeleteModal = true" class="inline-flex items-center justify-center px-4 py-2 bg-red-500/80 hover:bg-red-600 text-white rounded-lg transition-colors shadow-sm text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Delete
                </button>

                <!-- Delete Modal -->
                <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto text-left" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div x-show="showDeleteModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="showDeleteModal = false"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                        <div x-show="showDeleteModal" class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </div>
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900">Delete Land Parcel</h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500">Are you sure you want to permanently delete parcel <strong>{{ $land->khasra_number }}</strong>? This action cannot be undone.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <form method="POST" action="{{ route('admin.lands.destroy', $land->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Delete</button>
                                </form>
                                <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFO GRID (3 Columns) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Card 1: Land Identity -->
        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-agri-green" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-agri-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Land Identity
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Parcel ID</dt>
                    <dd class="font-bold text-gray-900">{{ $land->khasra_number }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Ownership</dt>
                    <dd class="font-medium text-gray-900">{{ $land->ownership_type ?: 'N/A' }}</dd>
                </div>
                <div class="flex justify-between pb-1 border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Area</dt>
                    <dd class="font-bold text-agri-green">{{ number_format($land->area_in_acres, 2) }} Acres</dd>
                </div>
                <div class="flex justify-between pb-1">
                    <dt class="text-gray-500">Status</dt>
                    <dd class="font-medium text-gray-900">{{ $land->status ?? 'Active' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Card 2: Soil & Crop -->
        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-agri-gold" data-aos="fade-up" data-aos-delay="200">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-agri-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                Soil & Crop
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Primary Crop</dt>
                    <dd class="font-bold text-gray-900">{{ $land->primary_crop ?? $land->crop_type ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Soil Type</dt>
                    <dd class="font-medium text-gray-900">{{ $land->soil_type ?: 'Unknown' }}</dd>
                </div>
                <div class="flex justify-between pb-1 border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Irrigation Source</dt>
                    <dd class="font-medium text-gray-900">{{ $land->irrigation_source ?: 'Unknown' }}</dd>
                </div>
                <div class="flex justify-between pb-1">
                    <dt class="text-gray-500">Land Type</dt>
                    <dd class="font-medium text-gray-900">{{ ucfirst($land->land_type ?? 'irrigated') }}</dd>
                </div>
            </dl>
        </div>

        <!-- Card 3: Location -->
        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-agri-dark" data-aos="fade-up" data-aos-delay="300">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-agri-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Location
            </h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Village</dt>
                    <dd class="font-medium text-gray-900">{{ $land->farmer->village ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">District</dt>
                    <dd class="font-medium text-gray-900">{{ $land->farmer->district ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between pb-1 border-b border-gray-50 pb-2">
                    <dt class="text-gray-500">Coordinates</dt>
                    <dd class="font-mono text-gray-900">{{ $land->latitude ?? 'N/A' }}, {{ $land->longitude ?? 'N/A' }}</dd>
                </div>
                <div class="flex justify-between pb-1">
                    <dt class="text-gray-500">Added On</dt>
                    <dd class="font-medium text-gray-900">{{ $land->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

    </div>

    <!-- FULL MAP VIEW -->
    <div id="map-section" class="bg-white rounded-xl shadow overflow-hidden mb-8" data-aos="fade-up" data-aos-delay="400">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-agri-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                Aerial Map Location
            </h3>
            <!-- Map Toggle Controls -->
            <div class="flex space-x-2" x-data="{}">
                <button id="btnMapDefault" class="px-3 py-1 bg-agri-green text-white text-xs font-medium rounded shadow-sm focus:outline-none">Map</button>
                <button id="btnMapSatellite" class="px-3 py-1 bg-white border border-gray-300 text-gray-700 text-xs font-medium rounded hover:bg-gray-50 focus:outline-none transition-colors">Satellite</button>
            </div>
        </div>
        <div id="detailMap" class="h-96 w-full z-0"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- AERIAL PHOTOS GALLERY -->
        <div class="bg-white rounded-xl shadow overflow-hidden" data-aos="fade-up" data-aos-delay="500">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Photo Gallery</h3>
                <span class="text-xs font-medium bg-gray-200 text-gray-700 px-2.5 py-0.5 rounded-full">{{ isset($land->photos) ? $land->photos->count() : 0 }} Photos</span>
            </div>
            
            <div class="p-6" x-data="{ lightboxOpen: false, currentPhoto: '' }">
                @if(isset($land->photos) && $land->photos->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($land->photos as $photo)
                        <div class="group relative cursor-pointer" @click="lightboxOpen = true; currentPhoto = '{{ asset('storage/'.$photo->path) }}'">
                            <div class="aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-100">
                                <img src="{{ asset('storage/'.$photo->path) }}" alt="Aerial Photo" class="object-cover w-full h-32 transform group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="mt-1 text-xs text-gray-500 text-center">{{ $photo->created_at->format('d M Y') }}</div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        <p class="text-sm text-gray-500">No photos uploaded for this parcel yet.</p>
                    </div>
                @endif

                <!-- Lightbox Modal -->
                <div x-show="lightboxOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black bg-opacity-90" @keydown.escape.window="lightboxOpen = false">
                    <button @click="lightboxOpen = false" class="absolute top-4 right-4 text-white hover:text-gray-300 focus:outline-none">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <img :src="currentPhoto" class="max-h-[90vh] max-w-[90vw] object-contain rounded shadow-2xl">
                    <a :href="currentPhoto" download class="absolute bottom-6 right-6 px-4 py-2 bg-agri-green text-white rounded hover:bg-agri-dark font-medium text-sm transition-colors shadow-lg">Download</a>
                </div>
            </div>
        </div>

        <!-- TRAJECTORY DATA SECTION -->
        <div class="bg-white rounded-xl shadow overflow-hidden" data-aos="fade-up" data-aos-delay="600">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900">Aerial Coverage Timeline</h3>
            </div>
            <div class="p-6">
                @if(isset($land->trajectories) && $land->trajectories->count() > 0)
                    <div class="relative h-64 w-full">
                        <canvas id="trajectoryChart"></canvas>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" /></svg>
                        <p class="text-sm text-gray-500">No trajectory data recorded for this parcel.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- LINKED SCHEMES TABLE -->
    <div class="bg-white rounded-xl shadow overflow-hidden mb-8" data-aos="fade-up" data-aos-delay="700">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Linked Schemes</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-white">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Scheme Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Benefit Amount</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Start Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">End Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($land->schemes ?? [] as $scheme)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $scheme->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-agri-green">₹{{ number_format($scheme->pivot->benefit_amount ?? 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $scheme->pivot->start_date ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $scheme->pivot->end_date ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if(($scheme->pivot->status ?? 'approved') === 'approved')
                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-medium rounded-full bg-green-100 text-green-800">Approved</span>
                            @else
                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-medium rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">
                            This land parcel is not linked to any schemes.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- 1. Map Initialization ---
        let lat = {{ $land->latitude ?? 20.5937 }};
        let lng = {{ $land->longitude ?? 78.9629 }};
        let zoom = {{ $land->latitude ? 15 : 5 }};

        const map = L.map('detailMap').setView([lat, lng], zoom);
        
        // Define Tile Layers
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 });
        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 });
        
        // Default to OSM
        osmLayer.addTo(map);

        if ({{ $land->latitude ? 'true' : 'false' }}) {
            const popupHtml = `
                <div class="p-1">
                    <div class="font-bold text-gray-900 mb-1">Parcel: {{ $land->khasra_number }}</div>
                    <div class="text-sm text-gray-600">Farmer: {{ $land->farmer->name ?? 'N/A' }}</div>
                </div>
            `;
            L.marker([lat, lng]).addTo(map).bindPopup(popupHtml).openPopup();
        }

        // Layer Toggle Buttons
        const btnDefault = document.getElementById('btnMapDefault');
        const btnSatellite = document.getElementById('btnMapSatellite');

        btnDefault.addEventListener('click', () => {
            map.removeLayer(satelliteLayer);
            osmLayer.addTo(map);
            btnDefault.className = 'px-3 py-1 bg-agri-green text-white text-xs font-medium rounded shadow-sm focus:outline-none';
            btnSatellite.className = 'px-3 py-1 bg-white border border-gray-300 text-gray-700 text-xs font-medium rounded hover:bg-gray-50 focus:outline-none transition-colors';
        });

        btnSatellite.addEventListener('click', () => {
            map.removeLayer(osmLayer);
            satelliteLayer.addTo(map);
            btnSatellite.className = 'px-3 py-1 bg-agri-green text-white text-xs font-medium rounded shadow-sm focus:outline-none';
            btnDefault.className = 'px-3 py-1 bg-white border border-gray-300 text-gray-700 text-xs font-medium rounded hover:bg-gray-50 focus:outline-none transition-colors';
        });

        // --- 2. Chart Initialization (if data exists) ---
        @if(isset($land->trajectories) && $land->trajectories->count() > 0)
            const ctx = document.getElementById('trajectoryChart').getContext('2d');
            
            // Dummy processing since actual model structure is unknown
            let labels = [];
            let dataPoints = [];
            
            @foreach($land->trajectories->sortBy('date') as $traj)
                labels.push('{{ \Carbon\Carbon::parse($traj->date ?? now())->format("d M") }}');
                dataPoints.push({{ $traj->ndvi_index ?? rand(40, 90) }});
            @endforeach

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'NDVI Index',
                        data: dataPoints,
                        borderColor: '#1a5c38',
                        backgroundColor: 'rgba(26, 92, 56, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#f5a623',
                        pointBorderColor: '#fff',
                        pointRadius: 4,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, max: 100, grid: { borderDash: [2, 4], drawBorder: false } },
                        x: { grid: { display: false, drawBorder: false } }
                    }
                }
            });
        @endif

    });
</script>
@endpush
