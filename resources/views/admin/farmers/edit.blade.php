@extends('layouts.admin')

@section('header_title', 'Edit Farmer: ' . $farmer->name)

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-8">
    <div class="mb-6 border-b pb-4 flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-800">Update Details</h3>
        <a href="{{ route('admin.farmers.index') }}" class="text-gray-500 hover:text-gray-800 underline">Back to List</a>
    </div>

    <form action="{{ route('admin.farmers.update', $farmer->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-medium text-sm text-gray-700">Full Name</label>
                <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="name" value="{{ old('name', $farmer->name) }}" required>
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Father's Name</label>
                <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="father_name" value="{{ old('father_name', $farmer->father_name) }}" required>
                @error('father_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Phone Number</label>
                <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="phone" value="{{ old('phone', $farmer->phone) }}" required maxlength="10">
                @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Aadhar Number</label>
                <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="aadhar_number" value="{{ old('aadhar_number', $farmer->aadhar_number) }}" required maxlength="12">
                @error('aadhar_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 border-t pt-6">
            <h4 class="text-lg font-semibold mb-4 text-gray-800">Address Info</h4>
            
            <div class="mb-4">
                <label class="block font-medium text-sm text-gray-700">Full Address</label>
                <textarea class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" name="address" rows="2" required>{{ old('address', $farmer->address) }}</textarea>
                @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label class="block font-medium text-sm text-gray-700">Village</label>
                    <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="village" value="{{ old('village', $farmer->village) }}" required>
                    @error('village') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-medium text-sm text-gray-700">District</label>
                    <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="district" value="{{ old('district', $farmer->district) }}" required>
                    @error('district') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-medium text-sm text-gray-700">State</label>
                    <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="state" value="{{ old('state', $farmer->state) }}" required>
                    @error('state') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-medium text-sm text-gray-700">Pincode</label>
                    <input class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 mt-1" type="text" name="pincode" value="{{ old('pincode', $farmer->pincode) }}" required maxlength="6">
                    @error('pincode') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end mt-8">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                Update Farmer
            </button>
        </div>
    </form>
</div>
@endsection
