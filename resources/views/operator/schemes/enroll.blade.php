<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Enroll Farmer in Scheme: ') }} <span class="text-purple-600">{{ $farmer->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <form action="{{ route('operator.schemes.store', $farmer->id) }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Scheme Info -->
                            <div class="md:col-span-2">
                                <label class="block font-medium text-sm text-gray-700" for="scheme_id">Select Beneficiary Scheme</label>
                                <select class="border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm block mt-1 w-full" name="scheme_id" id="scheme_id" required>
                                    <option value="" disabled selected>-- Choose a Scheme --</option>
                                    @foreach($schemes as $scheme)
                                        <option value="{{ $scheme->id }}" {{ old('scheme_id') == $scheme->id ? 'selected' : '' }}>
                                            {{ $scheme->scheme_name }} (₹{{ number_format($scheme->amount, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('scheme_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="status">Application Status</label>
                                <select class="border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm block mt-1 w-full" name="status" id="status" required>
                                    <option value="applied" {{ old('status') == 'applied' ? 'selected' : '' }}>Applied</option>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700" for="applied_date">Applied Date</label>
                                <input class="border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm block mt-1 w-full" type="date" name="applied_date" id="applied_date" value="{{ old('applied_date', date('Y-m-d')) }}" required />
                                @error('applied_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block font-medium text-sm text-gray-700" for="approved_date">Approved Date (Optional)</label>
                                <input class="border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm block mt-1 w-full" type="date" name="approved_date" id="approved_date" value="{{ old('approved_date') }}" />
                                <p class="text-xs text-gray-500 mt-1">Leave blank if the scheme is not yet approved.</p>
                                @error('approved_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8">
                            <a href="{{ route('operator.dashboard') }}" class="text-gray-600 hover:text-gray-900 underline mr-4">Cancel</a>
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-150 ease-in-out">
                                Enroll Farmer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
