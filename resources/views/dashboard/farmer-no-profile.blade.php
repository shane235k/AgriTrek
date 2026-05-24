@extends('layouts.admin')
@section('header_title', 'Digital identity setup')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>#farm-location-map { height: 240px; border-radius: 0.75rem; border: 1px solid rgba(26,92,56,0.15); }</style>
@endpush

@section('content')
<form action="{{ route('farmer.profile.store') }}" method="POST" class="space-y-8 max-w-4xl">
    @csrf

    @if ($errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <div>
        <h2 class="text-lg font-heading font-semibold text-agri-dark">Farm location</h2>
        <p class="text-sm text-gray-600 mt-1">Click the map or enter coordinates below. The map updates as you type.</p>
        <div id="farm-location-map" class="mt-4"></div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 max-w-lg">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Latitude</label>
                <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude', 31.1048) }}" required
                    class="w-full rounded-lg border-gray-200 text-sm focus:border-agri-primary focus:ring-agri-primary/20">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Longitude</label>
                <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude', 77.1734) }}" required
                    class="w-full rounded-lg border-gray-200 text-sm focus:border-agri-primary focus:ring-agri-primary/20">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-heading font-semibold text-agri-dark border-b border-agri-primary/10 pb-2">Personal details</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Full name</label>
                <input type="text" name="full_name" value="{{ old('full_name', $user->name) }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Father's name</label>
                <input type="text" name="father_name" value="{{ old('father_name') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Aadhaar</label>
                <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Gender</label>
                <select name="gender" required class="w-full rounded-lg border-gray-200 text-sm">
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Date of birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-heading font-semibold text-agri-dark border-b border-agri-primary/10 pb-2">Address</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Address</label>
                <input type="text" name="address" value="{{ old('address') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Village</label>
                <input type="text" name="village" value="{{ old('village') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">District</label>
                <input type="text" name="district" value="{{ old('district') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">State</label>
                <input type="text" name="state" value="{{ old('state', 'Himachal Pradesh') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Pincode</label>
                <input type="text" name="pincode" value="{{ old('pincode') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-heading font-semibold text-agri-dark border-b border-agri-primary/10 pb-2">Agriculture</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Experience (years)</label>
                <input type="number" name="farming_experience" value="{{ old('farming_experience') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Primary crop</label>
                <input type="text" name="primary_crop" value="{{ old('primary_crop') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Farming system</label>
                <select name="farming_type" required class="w-full rounded-lg border-gray-200 text-sm">
                    <option value="Organic">Organic</option>
                    <option value="Conventional">Conventional</option>
                    <option value="Conservation">Conservation</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Annual income (INR)</label>
                <input type="number" name="annual_income" value="{{ old('annual_income') }}" required class="w-full rounded-lg border-gray-200 text-sm">
            </div>
        </div>
    </div>

    <div class="flex justify-end pt-2">
        <button type="submit" class="px-8 py-3 rounded-full bg-agri-primary hover:bg-agri-dark text-white text-sm font-semibold">
            Save profile and continue
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    let lat = parseFloat(latInput.value);
    let lng = parseFloat(lngInput.value);
    if (Number.isNaN(lat) || Number.isNaN(lng)) { lat = 31.1048; lng = 77.1734; }

    const map = L.map('farm-location-map').setView([lat, lng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    function setMarkerPosition(position, updateInputs = true) {
        marker.setLatLng(position);
        map.panTo(position);
        if (updateInputs) {
            latInput.value = position.lat.toFixed(7);
            lngInput.value = position.lng.toFixed(7);
        }
    }

    marker.on('dragend', function () { setMarkerPosition(marker.getLatLng(), true); });
    map.on('click', function (e) { setMarkerPosition(e.latlng, true); });

    function applyInputsToMap() {
        const newLat = parseFloat(latInput.value);
        const newLng = parseFloat(lngInput.value);
        if (!Number.isNaN(newLat) && !Number.isNaN(newLng) && newLat >= -90 && newLat <= 90 && newLng >= -180 && newLng <= 180) {
            setMarkerPosition(L.latLng(newLat, newLng), false);
        }
    }

    latInput.addEventListener('input', applyInputsToMap);
    lngInput.addEventListener('input', applyInputsToMap);
    latInput.addEventListener('change', applyInputsToMap);
    lngInput.addEventListener('change', applyInputsToMap);
});
</script>
@endpush
