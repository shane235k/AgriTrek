<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Farmer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <form action="{{ route('operator.farmers.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Personal Info -->
                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="name">Farmer Name</label>
                                <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="name" id="name" value="{{ old('name') }}" required />
                                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="father_name">Father's Name</label>
                                <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="father_name" id="father_name" value="{{ old('father_name') }}" required />
                                @error('father_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="phone">Phone Number (10 digits)</label>
                                <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="phone" id="phone" value="{{ old('phone') }}" required maxlength="10" />
                                @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="aadhar_number">Aadhar Number (12 digits)</label>
                                <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="aadhar_number" id="aadhar_number" value="{{ old('aadhar_number') }}" required maxlength="12" />
                                @error('aadhar_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="mt-8 border-t pt-6">
                            <h4 class="text-lg font-semibold mb-4 text-gray-800">Address Details</h4>
                            
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700" for="address">Full Address / House Info</label>
                                <textarea class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" name="address" id="address" rows="2" required>{{ old('address') }}</textarea>
                                @error('address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div>
                                    <label class="block font-medium text-sm text-gray-700" for="village">Village</label>
                                    <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="village" id="village" value="{{ old('village') }}" required />
                                    @error('village') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block font-medium text-sm text-gray-700" for="district">District</label>
                                    <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="district" id="district" value="{{ old('district') }}" required />
                                    @error('district') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                
                                <div>
                                    <label class="block font-medium text-sm text-gray-700" for="state">State</label>
                                    <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="state" id="state" value="{{ old('state') }}" required />
                                    @error('state') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block font-medium text-sm text-gray-700" for="pincode">Pincode</label>
                                    <input class="border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm block mt-1 w-full" type="text" name="pincode" id="pincode" value="{{ old('pincode') }}" required maxlength="6" />
                                    @error('pincode') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8">
                            <a href="{{ route('operator.dashboard') }}" class="text-gray-600 hover:text-gray-900 underline mr-4">Cancel</a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-150 ease-in-out">
                                Save Farmer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
