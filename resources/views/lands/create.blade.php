@extends('layouts.app')

@section('title', 'Add Land Record')

@section('content')

    <!-- TOP BAR -->
    <div class="flex items-center mb-6" data-aos="fade-down" data-aos-duration="500">
        <a href="{{ route('admin.lands.index') }}" class="text-gray-500 hover:text-agri-green mr-4 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Add New Land Parcel</h2>
    </div>

    <!-- ERROR ALERT -->
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border-l-4 border-red-500" data-aos="fade-in">
            <div class="flex items-center mb-2">
                <svg class="h-5 w-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
            </div>
            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.lands.store') }}" enctype="multipart/form-data" id="landForm">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <!-- LEFT COLUMN — Land Identity -->
            <div class="bg-white rounded-xl shadow p-6" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b pb-2">Land Identity</h3>
                
                <div class="space-y-5">
                    <!-- Farmer -->
                    <div>
                        <label for="farmer_id" class="block text-sm font-medium text-gray-700 mb-1">Farmer <span class="text-red-500">*</span></label>
                        <select name="farmer_id" id="farmer_id" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                            <option value="">Select Farmer</option>
                            @foreach($farmers as $farmer)
                                <option value="{{ $farmer->id }}" {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>{{ $farmer->name }} (ID: {{ $farmer->id }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Parcel ID / Khasra Number -->
                    <div>
                        <label for="khasra_number" class="block text-sm font-medium text-gray-700 mb-1">Parcel ID / Khasra Number <span class="text-red-500">*</span></label>
                        <input type="text" name="khasra_number" id="khasra_number" value="{{ old('khasra_number', 'LND-'.rand(10000,99999)) }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 font-mono">
                    </div>

                    <!-- Ownership Type -->
                    <div>
                        <label for="ownership_type" class="block text-sm font-medium text-gray-700 mb-1">Ownership Type</label>
                        <select name="ownership_type" id="ownership_type" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                            <option value="">Select Type</option>
                            <option value="Owned" {{ old('ownership_type') == 'Owned' ? 'selected' : '' }}>Owned</option>
                            <option value="Leased" {{ old('ownership_type') == 'Leased' ? 'selected' : '' }}>Leased</option>
                            <option value="Shared" {{ old('ownership_type') == 'Shared' ? 'selected' : '' }}>Shared</option>
                        </select>
                    </div>

                    <!-- Land Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Land Status</label>
                        <select name="status" id="status" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                            <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Fallow" {{ old('status') == 'Fallow' ? 'selected' : '' }}>Fallow</option>
                            <option value="Forest" {{ old('status') == 'Forest' ? 'selected' : '' }}>Forest</option>
                            <option value="Disputed" {{ old('status') == 'Disputed' ? 'selected' : '' }}>Disputed</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- RIGHT COLUMN — Land Details -->
            <div class="bg-white rounded-xl shadow p-6" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b pb-2">Land Details</h3>
                
                <div class="space-y-5">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Area -->
                        <div>
                            <label for="area_in_acres" class="block text-sm font-medium text-gray-700 mb-1">Area (Acres) <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" name="area_in_acres" id="area_in_acres" value="{{ old('area_in_acres') }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5">
                        </div>
                        <!-- Soil Type -->
                        <div>
                            <label for="soil_type" class="block text-sm font-medium text-gray-700 mb-1">Soil Type</label>
                            <select name="soil_type" id="soil_type" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                                <option value="">Select Soil</option>
                                <option value="Clay" {{ old('soil_type') == 'Clay' ? 'selected' : '' }}>Clay</option>
                                <option value="Loam" {{ old('soil_type') == 'Loam' ? 'selected' : '' }}>Loam</option>
                                <option value="Sandy" {{ old('soil_type') == 'Sandy' ? 'selected' : '' }}>Sandy</option>
                                <option value="Silt" {{ old('soil_type') == 'Silt' ? 'selected' : '' }}>Silt</option>
                                <option value="Black Cotton" {{ old('soil_type') == 'Black Cotton' ? 'selected' : '' }}>Black Cotton</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Primary Crop -->
                        <div>
                            <label for="primary_crop" class="block text-sm font-medium text-gray-700 mb-1">Primary Crop <span class="text-red-500">*</span></label>
                            <select name="primary_crop" id="primary_crop" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                                <option value="">Select Crop</option>
                                @foreach(['Wheat', 'Rice', 'Cotton', 'Sugarcane', 'Vegetables', 'Other'] as $crop)
                                    <option value="{{ $crop }}" {{ old('primary_crop') == $crop ? 'selected' : '' }}>{{ $crop }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Irrigation Source -->
                        <div>
                            <label for="irrigation_source" class="block text-sm font-medium text-gray-700 mb-1">Irrigation</label>
                            <select name="irrigation_source" id="irrigation_source" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white">
                                <option value="">Select Source</option>
                                <option value="Rainfall" {{ old('irrigation_source') == 'Rainfall' ? 'selected' : '' }}>Rainfall</option>
                                <option value="Canal" {{ old('irrigation_source') == 'Canal' ? 'selected' : '' }}>Canal</option>
                                <option value="Borewell" {{ old('irrigation_source') == 'Borewell' ? 'selected' : '' }}>Borewell</option>
                                <option value="Drip" {{ old('irrigation_source') == 'Drip' ? 'selected' : '' }}>Drip</option>
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes / Description</label>
                        <textarea name="notes" id="notes" rows="2" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <!-- MAP PIN PICKER -->
        <div class="bg-white rounded-xl shadow p-6 mb-8" data-aos="fade-up" data-aos-delay="300">
            <h3 class="text-lg font-bold text-gray-900 mb-2 border-b pb-2 flex items-center">
                <svg class="w-5 h-5 mr-2 text-agri-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Location & Coordinates
            </h3>
            <p class="text-sm text-gray-500 mb-4">Click anywhere on the map to drop a pin. We'll automatically find the coordinates.</p>
            
            <div id="pickerMap" class="h-72 w-full rounded-lg border border-gray-300 z-0 mb-4"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase">Latitude</label>
                    <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md sm:text-sm font-mono text-gray-600 focus:ring-0">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase">Longitude</label>
                    <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}" readonly class="mt-1 block w-full border-gray-200 bg-gray-50 rounded-md sm:text-sm font-mono text-gray-600 focus:ring-0">
                </div>
            </div>
            
            <div id="geocodedAddress" class="mt-3 text-sm text-agri-green font-medium flex items-start">
                <!-- Populated via JS Nominatim API -->
            </div>
        </div>

        <!-- AERIAL PHOTO UPLOAD -->
        <div class="bg-white rounded-xl shadow p-6 mb-8" data-aos="fade-up" data-aos-delay="400" x-data="photoUploader()">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2 flex items-center">
                <svg class="w-5 h-5 mr-2 text-agri-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Upload Aerial / Field Photos
            </h3>
            
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg" :class="{'bg-green-50 border-agri-green': dragover}" @dragover.prevent="dragover = true" @dragleave.prevent="dragover = false" @drop.prevent="dropHandler">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <label for="photos" class="relative cursor-pointer bg-white rounded-md font-medium text-agri-green hover:text-agri-dark focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-agri-green">
                            <span>Upload files</span>
                            <input id="photos" name="photos[]" type="file" multiple class="sr-only" accept=".jpg,.jpeg,.png,.webp" @change="fileChosen">
                        </label>
                        <p class="pl-1">or drag and drop</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, WebP up to 2MB (Max 5 photos)</p>
                </div>
            </div>

            <!-- Preview Grid -->
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4" x-show="previewUrls.length > 0" x-cloak>
                <template x-for="(url, index) in previewUrls" :key="index">
                    <div class="relative group aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shadow-sm">
                        <img :src="url" class="object-cover w-full h-24">
                        <button type="button" @click="removePhoto(index)" class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity focus:outline-none">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- BOTTOM BUTTONS -->
        <div class="flex justify-end space-x-4 bg-white p-6 rounded-xl shadow" data-aos="fade-up" data-aos-delay="500">
            <a href="{{ route('admin.lands.index') }}" class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-agri-green border border-transparent rounded-lg text-sm font-medium text-white hover:bg-agri-dark shadow-sm transition-colors">
                Save Land Record
            </button>
        </div>

    </form>

@endsection

@push('scripts')
<script>
    // Map Logic
    document.addEventListener('DOMContentLoaded', function() {
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const addressDiv = document.getElementById('geocodedAddress');
        
        let initialLat = latInput.value ? parseFloat(latInput.value) : 20.5937;
        let initialLng = lngInput.value ? parseFloat(lngInput.value) : 78.9629;
        let zoom = latInput.value ? 14 : 4;

        const map = L.map('pickerMap').setView([initialLat, initialLng], zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

        let marker;
        if(latInput.value && lngInput.value) {
            marker = L.marker([initialLat, initialLng]).addTo(map);
        }

        map.on('click', function(e) {
            let lat = e.latlng.lat;
            let lng = e.latlng.lng;

            if(marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
            
            latInput.value = lat.toFixed(6);
            lngInput.value = lng.toFixed(6);

            // Reverse Geocode
            addressDiv.innerHTML = '<span class="text-gray-400">Fetching location...</span>';
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                .then(response => response.json())
                .then(data => {
                    if(data && data.display_name) {
                        addressDiv.innerHTML = `<svg class="w-4 h-4 mr-1 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg> ${data.display_name}`;
                    } else {
                        addressDiv.innerHTML = '';
                    }
                })
                .catch(err => { addressDiv.innerHTML = ''; });
        });
    });

    // Photo Uploader Logic via Alpine
    function photoUploader() {
        return {
            dragover: false,
            files: [],
            previewUrls: [],
            
            fileChosen(event) {
                this.processFiles(event.target.files);
            },
            dropHandler(event) {
                this.dragover = false;
                this.processFiles(event.dataTransfer.files);
            },
            processFiles(newFiles) {
                if(!newFiles) return;
                
                // Convert FileList to Array and limit to 5
                let filesArray = Array.from(newFiles);
                let availableSlots = 5 - this.files.length;
                let filesToAdd = filesArray.slice(0, availableSlots);
                
                filesToAdd.forEach(file => {
                    if (file.type.match('image.*')) {
                        this.files.push(file);
                        this.previewUrls.push(URL.createObjectURL(file));
                    }
                });
            },
            removePhoto(index) {
                this.files.splice(index, 1);
                this.previewUrls.splice(index, 1);
            }
        }
    }
</script>
@endpush
