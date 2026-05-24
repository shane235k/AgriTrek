<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Land for: ') }} <span class="text-indigo-600">{{ $farmer->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <form action="{{ route('operator.lands.store', $farmer->id) }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Land Info -->
                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="khasra_number">Khasra Number</label>
                                <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="khasra_number" id="khasra_number" value="{{ old('khasra_number') }}" required placeholder="e.g. K-105" />
                                @error('khasra_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="area_in_acres">Area in Acres</label>
                                <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" type="number" step="0.01" name="area_in_acres" id="area_in_acres" value="{{ old('area_in_acres') }}" required placeholder="e.g. 2.50" />
                                @error('area_in_acres') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block font-medium text-sm text-gray-700" for="land_type">Land Type</label>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" name="land_type" id="land_type" required>
                                    <option value="" disabled selected>Select Land Type</option>
                                    <option value="irrigated" {{ old('land_type') == 'irrigated' ? 'selected' : '' }}>Irrigated</option>
                                    <option value="non-irrigated" {{ old('land_type') == 'non-irrigated' ? 'selected' : '' }}>Non-Irrigated</option>
                                    <option value="barren" {{ old('land_type') == 'barren' ? 'selected' : '' }}>Barren</option>
                                </select>
                                @error('land_type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Geo Coordinates -->
                        <div class="mt-8 border-t pt-6">
                            <h4 class="text-lg font-semibold mb-4 text-gray-800">Geo-Coordinates (Precision Clustering)</h4>
                            <p class="text-sm text-gray-500 mb-4">Provide latitude and longitude to enable Trajectory Analysis and Aerial Object Mapping.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700" for="latitude">Latitude</label>
                                    <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" type="number" step="0.00000001" name="latitude" id="latitude" value="{{ old('latitude') }}" placeholder="e.g. 32.1167" />
                                    @error('latitude') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block font-medium text-sm text-gray-700" for="longitude">Longitude</label>
                                    <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" type="number" step="0.00000001" name="longitude" id="longitude" value="{{ old('longitude') }}" placeholder="e.g. 76.5333" />
                                    @error('longitude') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8">
                            <a href="{{ route('operator.dashboard') }}" class="text-gray-600 hover:text-gray-900 underline mr-4">Cancel</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-150 ease-in-out">
                                Save Land Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
