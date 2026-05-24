@extends('layouts.admin')

@section('header_title', 'Edit Land Record')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-8">
    <div class="mb-6 border-b pb-4 flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-800">Update Details</h3>
        <a href="{{ route('admin.lands.index') }}" class="text-gray-500 hover:text-gray-800 underline">Back to List</a>
    </div>

    <form action="{{ route('admin.lands.update', $land->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="md:col-span-2">
                <label class="block font-medium text-sm text-gray-700">Select Farmer</label>
                <select class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" name="farmer_id" required>
                    <option value="" disabled>-- Choose a Farmer --</option>
                    @foreach($farmers as $farmer)
                        <option value="{{ $farmer->id }}" {{ old('farmer_id', $land->farmer_id) == $farmer->id ? 'selected' : '' }}>
                            {{ $farmer->full_name }}
                        </option>
                    @endforeach
                </select>
                @error('farmer_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Khasra Number</label>
                <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="khasra_number" value="{{ old('khasra_number', $land->khasra_number) }}" required>
                @error('khasra_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Area (in Acres)</label>
                <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="number" step="0.01" name="area_in_acres" value="{{ old('area_in_acres', $land->area_in_acres) }}" required>
                @error('area_in_acres') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block font-medium text-sm text-gray-700">Land Type</label>
                <select class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" name="land_type" required>
                    <option value="irrigated" {{ old('land_type', $land->land_type) == 'irrigated' ? 'selected' : '' }}>Irrigated</option>
                    <option value="non-irrigated" {{ old('land_type', $land->land_type) == 'non-irrigated' ? 'selected' : '' }}>Non-Irrigated</option>
                    <option value="barren" {{ old('land_type', $land->land_type) == 'barren' ? 'selected' : '' }}>Barren</option>
                </select>
                @error('land_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 border-t pt-6">
            <h4 class="text-lg font-semibold mb-4 text-gray-800">Geo-Coordinates (Trajectory Analysis)</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-medium text-sm text-gray-700">Latitude</label>
                    <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="number" step="0.00000001" name="latitude" value="{{ old('latitude', $land->latitude) }}">
                    @error('latitude') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-medium text-sm text-gray-700">Longitude</label>
                    <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="number" step="0.00000001" name="longitude" value="{{ old('longitude', $land->longitude) }}">
                    @error('longitude') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end mt-8">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                Update Land Record
            </button>
        </div>
    </form>
</div>
@endsection
