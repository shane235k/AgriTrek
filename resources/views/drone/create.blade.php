@extends('layouts.admin')
@section('header_title', 'Upload Drone File')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-green-800 p-8 text-white">
            <div class="text-4xl mb-3">🚁</div>
            <h2 class="text-2xl font-bold">Upload Drone Imagery</h2>
            <p class="text-green-200 mt-1">Upload aerial images or videos for AI-powered object detection</p>
        </div>

        {{-- CSRF + multipart (Syllabus: CSRF Protection, Uploaded Files) --}}
        <form method="POST" action="{{ route('admin.drone.store') }}" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">👨‍🌾 Farmer <span class="text-red-500">*</span></label>
                <select name="farmer_id" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 @error('farmer_id') border-red-400 @enderror">
                    <option value="">— Select Farmer —</option>
                    @foreach($farmers as $f)
                        <option value="{{ $f->id }}" {{ old('farmer_id') == $f->id ? 'selected' : '' }}>
                            {{ $f->full_name }} ({{ $f->unique_farmer_id }})
                        </option>
                    @endforeach
                </select>
                @error('farmer_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">🗺️ Land Parcel <span class="text-red-500">*</span></label>
                <select name="land_id" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 @error('land_id') border-red-400 @enderror">
                    <option value="">— Select Land —</option>
                    @foreach($lands as $land)
                        <option value="{{ $land->id }}" {{ old('land_id') == $land->id ? 'selected' : '' }}>
                            {{ $land->khasra_number }} — {{ $land->farmer->full_name ?? 'N/A' }} ({{ $land->area_in_acres }} ac)
                        </option>
                    @endforeach
                </select>
                @error('land_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div x-data="{ fileName: '' }">
                <label class="block text-sm font-bold text-gray-700 mb-2">📁 File (Image/Video) <span class="text-red-500">*</span></label>
                <div class="border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center cursor-pointer hover:border-green-400 transition"
                     @click="$refs.fi.click()">
                    <div class="text-5xl mb-3">📤</div>
                    <p class="text-gray-500 font-medium" x-text="fileName || 'Click to upload'"></p>
                    <p class="text-gray-400 text-sm mt-1">JPG, PNG, MP4, AVI, MOV — max 100MB</p>
                </div>
                <input type="file" name="file" x-ref="fi" class="hidden" required
                       accept="image/jpeg,image/png,video/mp4,video/avi,video/quicktime"
                       @change="fileName = $event.target.files[0]?.name || ''">
                @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">📝 Notes (Optional)</label>
                <textarea name="notes" rows="3"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 resize-none"
                    placeholder="Flight details, weather conditions...">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-bold text-sm transition shadow">
                    🚀 Upload & Analyze
                </button>
                <a href="{{ route('admin.drone.index') }}"
                   class="flex-1 text-center border border-gray-200 text-gray-600 py-3 rounded-xl font-semibold text-sm hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
