@extends('layouts.admin')

@section('header_title', 'Edit Scheme')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-8">
    <div class="mb-6 border-b pb-4 flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-800">Update Details</h3>
        <a href="{{ route('admin.schemes.index') }}" class="text-gray-500 hover:text-gray-800 underline">Back to List</a>
    </div>

    <form action="{{ route('admin.schemes.update', $scheme->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label class="block font-medium text-sm text-gray-700">Scheme Name</label>
                <input class="w-full rounded-md border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 mt-1" type="text" name="scheme_name" value="{{ old('scheme_name', $scheme->scheme_name) }}" required>
                @error('scheme_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Description</label>
                <textarea class="w-full rounded-md border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 mt-1" name="description" rows="3" required>{{ old('description', $scheme->description) }}</textarea>
                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Eligibility Criteria</label>
                <textarea class="w-full rounded-md border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 mt-1" name="eligibility_criteria" rows="2" required>{{ old('eligibility_criteria', $scheme->eligibility_criteria) }}</textarea>
                @error('eligibility_criteria') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Financial Amount (₹)</label>
                <input class="w-full md:w-1/2 rounded-md border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 mt-1" type="number" step="0.01" name="amount" value="{{ old('amount', $scheme->amount) }}" required>
                @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex items-center justify-end mt-8">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-lg shadow">
                Update Scheme
            </button>
        </div>
    </form>
</div>
@endsection
