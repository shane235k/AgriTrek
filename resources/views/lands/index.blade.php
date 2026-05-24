@extends('layouts.app')

@section('title', 'Land Records')

@section('content')

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 bg-green-50 border-l-4 border-agri-green p-4 rounded-xl flex justify-between items-center shadow-sm">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-agri-green mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-green-600 hover:text-green-800 focus:outline-none"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
        </div>
    @endif

    <div x-data="{ view: 'table' }">
        
        <!-- TOP BAR -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 space-y-4 sm:space-y-0" data-aos="fade-down" data-aos-duration="500">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Land Records</h2>
            <div class="flex space-x-4">
                <!-- VIEW TOGGLE -->
                <div class="bg-gray-100 p-1 rounded-lg flex items-center shadow-inner">
                    <button @click="view = 'table'" :class="{'bg-white shadow-sm text-agri-green': view === 'table', 'text-gray-500 hover:text-gray-700': view !== 'table'}" class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors focus:outline-none flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        Table
                    </button>
                    <button @click="view = 'map'; setTimeout(() => window.dispatchEvent(new Event('resize')), 100);" :class="{'bg-white shadow-sm text-agri-green': view === 'map', 'text-gray-500 hover:text-gray-700': view !== 'map'}" class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors focus:outline-none flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        Map
                    </button>
                </div>
                
                <a href="{{ route('admin.lands.create') }}" class="inline-flex items-center px-4 py-2 bg-agri-green border border-transparent rounded-lg font-semibold text-white hover:bg-agri-dark transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-agri-green">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add Land Record
                </a>
            </div>
        </div>

        <!-- SEARCH & FILTER BAR -->
        <div class="bg-white rounded-xl shadow p-4 mb-6" data-aos="fade-up" data-aos-delay="100">
            <form method="GET" action="{{ route('admin.lands.index') }}" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full relative">
                    <label for="search" class="block text-xs font-medium text-gray-700 mb-1">Search</label>
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none pb-2 mt-5">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Location, farmer, parcel ID..." class="pl-10 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm transition-colors py-2.5">
                </div>
                
                <div class="w-full md:w-32">
                    <label for="crop_type" class="block text-xs font-medium text-gray-700 mb-1">Crop Type</label>
                    <select name="crop_type" id="crop_type" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                        <option value="">All</option>
                        <option value="Wheat" {{ request('crop_type') === 'Wheat' ? 'selected' : '' }}>Wheat</option>
                        <option value="Rice" {{ request('crop_type') === 'Rice' ? 'selected' : '' }}>Rice</option>
                        <option value="Cotton" {{ request('crop_type') === 'Cotton' ? 'selected' : '' }}>Cotton</option>
                    </select>
                </div>

                <div class="w-full md:w-32">
                    <label for="district" class="block text-xs font-medium text-gray-700 mb-1">District</label>
                    <select name="district" id="district" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                        <option value="">All</option>
                        <!-- Options would be dynamic -->
                        <option value="Nagpur" {{ request('district') === 'Nagpur' ? 'selected' : '' }}>Nagpur</option>
                        <option value="Pune" {{ request('district') === 'Pune' ? 'selected' : '' }}>Pune</option>
                    </select>
                </div>
                
                <div class="w-full md:w-32">
                    <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                        <option value="">All Status</option>
                        <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Fallow" {{ request('status') === 'Fallow' ? 'selected' : '' }}>Fallow</option>
                        <option value="Forest" {{ request('status') === 'Forest' ? 'selected' : '' }}>Forest</option>
                        <option value="Disputed" {{ request('status') === 'Disputed' ? 'selected' : '' }}>Disputed</option>
                    </select>
                </div>

                <div class="w-full md:w-48 flex space-x-2">
                    <div class="w-1/2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Min Ac.</label>
                        <input type="number" name="min_area" value="{{ request('min_area') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5">
                    </div>
                    <div class="w-1/2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Max Ac.</label>
                        <input type="number" name="max_area" value="{{ request('max_area') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5">
                    </div>
                </div>
                
                <div class="flex space-x-2 w-full md:w-auto">
                    <button type="submit" class="flex-1 md:flex-none px-4 py-2.5 bg-agri-gold text-white font-medium rounded-lg hover:bg-yellow-600 transition-colors shadow-sm focus:outline-none">
                        Filter
                    </button>
                    <a href="{{ route('admin.lands.index') }}" class="flex-1 md:flex-none px-4 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors shadow-sm text-center border border-gray-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- TABLE VIEW -->
        <div x-show="view === 'table'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white rounded-xl shadow overflow-hidden" x-data="{ selectedAll: false, selected: [] }">
                
                <div x-show="selected.length > 0" x-cloak class="bg-agri-light/10 px-6 py-3 border-b border-agri-light/20 flex justify-between items-center">
                    <span class="text-sm font-medium text-agri-dark"><span x-text="selected.length"></span> parcels selected</span>
                    <button @click="if(confirm('Delete selected lands?')) { /* Bulk delete */ }" class="text-sm text-red-600 hover:text-red-800 font-medium px-3 py-1 rounded bg-red-50 transition-colors">
                        Delete Selected
                    </button>
                </div>

                @if($lands->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-agri-dark text-white">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider w-12">
                                        <input type="checkbox" x-model="selectedAll" @change="selected = selectedAll ? {{ $lands->pluck('id') }} : []" class="rounded border-gray-300 text-agri-green focus:ring-agri-green bg-white/20">
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Parcel ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Farmer Name</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-right">Area (Acres)</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Crop Type</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($lands as $index => $land)
                                <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50' }} hover:bg-green-50/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" :value="{{ $land->id }}" x-model="selected" class="rounded border-gray-300 text-agri-green focus:ring-agri-green">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $lands->firstItem() + $index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $land->khasra_number ?? 'LND-'.$land->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 mr-3 overflow-hidden">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($land->farmer->name ?? 'F') }}&color=1a5c38&background=f0f7f2" alt="">
                                            </div>
                                            <div class="text-sm font-medium text-gray-900">{{ $land->farmer->name ?? 'Unknown' }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono text-right">
                                        {{ number_format($land->area_in_acres, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $land->primary_crop ?? $land->crop_type ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ $land->soil_type ?? 'Unknown Soil' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php $status = $land->status ?? 'Active'; @endphp
                                        @if($status === 'Active')
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        @elseif($status === 'Fallow')
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Fallow</span>
                                        @elseif($status === 'Forest')
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-900" style="background-color: #d7ccc8; color: #4e342e;">Forest</span>
                                        @else
                                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Disputed</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <a href="{{ route('admin.lands.show', $land->id) }}" class="text-gray-500 hover:text-agri-green" title="View">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                        <a href="{{ route('admin.lands.edit', $land->id) }}" class="text-gray-500 hover:text-agri-gold" title="Edit">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.lands.destroy', $land->id) }}" class="inline" onsubmit="return confirm('Delete this land record?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-gray-500 hover:text-red-600 focus:outline-none" title="Delete">
                                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                        {{ $lands->links() }}
                    </div>
                @else
                    <div class="py-16 px-6 text-center">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-agri-bg mb-6">
                            <svg class="w-12 h-12 text-agri-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No land records found.</h3>
                        <p class="text-gray-500 mb-6 max-w-sm mx-auto">Get started by adding land parcels and attaching them to farmers.</p>
                        <a href="{{ route('admin.lands.create') }}" class="inline-flex items-center px-4 py-2 bg-agri-green rounded-lg text-white font-medium hover:bg-agri-dark transition-colors">
                            Add First Land Record
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- MAP VIEW -->
        <div x-show="view === 'map'" x-cloak class="bg-white rounded-xl shadow overflow-hidden relative" style="height: 600px;">
            <div id="fullMap" class="w-full h-full z-0"></div>
            
            <!-- Map Overlay Legend -->
            <div class="absolute bottom-6 right-6 bg-white/90 backdrop-blur-sm p-4 rounded-lg shadow-lg border border-gray-100 z-10 pointer-events-none">
                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status Legend</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span> Active</div>
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-yellow-400 mr-2"></span> Fallow</div>
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-amber-800 mr-2"></span> Forest</div>
                    <div class="flex items-center"><span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span> Disputed</div>
                </div>
            </div>
        </div>

    </div>

@endsection

@push('styles')
<!-- Leaflet MarkerCluster CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<style>
    /* Custom Cluster Styles for AgriTrek */
    .marker-cluster-small { background-color: rgba(26, 92, 56, 0.6); }
    .marker-cluster-small div { background-color: rgba(26, 92, 56, 0.9); color: white; }
    .marker-cluster-medium { background-color: rgba(245, 166, 35, 0.6); }
    .marker-cluster-medium div { background-color: rgba(245, 166, 35, 0.9); color: white; }
    .marker-cluster-large { background-color: rgba(13, 51, 32, 0.6); }
    .marker-cluster-large div { background-color: rgba(13, 51, 32, 0.9); color: white; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('fullMap').setView([20.5937, 78.9629], 5); // Center India
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        const markers = L.markerClusterGroup();
        const landsData = @json($lands->items());

        landsData.forEach(land => {
            if (land.latitude && land.longitude) {
                
                // Color code based on status
                let color = '#22c55e'; // green (Active)
                let status = land.status || 'Active';
                if (status === 'Fallow') color = '#facc15';
                else if (status === 'Forest') color = '#92400e';
                else if (status === 'Disputed') color = '#ef4444';

                const customIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: `<div style="background-color:${color}; width: 16px; height: 16px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 4px rgba(0,0,0,0.4);"></div>`,
                    iconSize: [16, 16],
                    iconAnchor: [8, 8]
                });

                const popupHtml = `
                    <div class="p-2 min-w-[200px]">
                        <div class="text-xs font-bold text-gray-400 mb-1">PARCEL: ${land.khasra_number || land.id}</div>
                        <h4 class="font-bold text-gray-900 mb-1">${land.farmer ? land.farmer.name : 'Unknown'}</h4>
                        <div class="text-sm mb-2 text-gray-600">${parseFloat(land.area_in_acres).toFixed(2)} Acres • ${land.primary_crop || 'Mixed'}</div>
                        <a href="/admin/lands/${land.id}" class="block text-center w-full bg-agri-green text-white py-1 rounded text-sm hover:bg-agri-dark">View Details</a>
                    </div>
                `;

                const marker = L.marker([land.latitude, land.longitude], { icon: customIcon })
                                .bindPopup(popupHtml);
                markers.addLayer(marker);
            }
        });

        map.addLayer(markers);

        // Auto fit bounds if markers exist
        if(landsData.length > 0 && Object.keys(markers._featureGroup._layers).length > 0) {
            setTimeout(() => {
                map.fitBounds(markers.getBounds(), { padding: [50, 50], maxZoom: 14 });
            }, 500);
        }
        
        // Handle window resize for map when toggled
        window.addEventListener('resize', () => {
            if(document.getElementById('fullMap').offsetParent !== null) {
                map.invalidateSize();
            }
        });
    });
</script>
@endpush
