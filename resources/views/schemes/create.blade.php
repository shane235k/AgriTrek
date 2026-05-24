@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="schemeForm()">
    <div class="flex justify-between items-center" data-aos="fade-down">
        <div>
            <h1 class="text-2xl font-bold text-[#0d3320]">Create New Scheme</h1>
            <p class="text-sm text-gray-500">Add a new agricultural scheme and define its benefits and eligibility criteria.</p>
        </div>
        <a href="{{ route('schemes.index') }}" class="text-gray-500 hover:text-gray-700 font-medium flex items-center gap-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to List
        </a>
    </div>

    <form action="{{ route('schemes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- LEFT COLUMN: Scheme Identity -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="50">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-[#1a5c38] flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Scheme Identity
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Scheme Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700">Scheme Code</label>
                        <input type="text" name="code" id="code" value="{{ old('code', 'SCH-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm bg-gray-50">
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Category <span class="text-red-500">*</span></label>
                        <select name="category" id="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            <option value="">Select Category</option>
                            <option value="Central Government" {{ old('category') == 'Central Government' ? 'selected' : '' }}>Central Government</option>
                            <option value="State Government" {{ old('category') == 'State Government' ? 'selected' : '' }}>State Government</option>
                            <option value="Local Body" {{ old('category') == 'Local Body' ? 'selected' : '' }}>Local Body</option>
                            <option value="NGO" {{ old('category') == 'NGO' ? 'selected' : '' }}>NGO</option>
                        </select>
                        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="issuing_authority" class="block text-sm font-medium text-gray-700">Issuing Authority <span class="text-red-500">*</span></label>
                        <input type="text" name="issuing_authority" id="issuing_authority" value="{{ old('issuing_authority') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        @error('issuing_authority') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Scheme Description</label>
                        <textarea name="description" id="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="target_crop" class="block text-sm font-medium text-gray-700">Target Crop</label>
                        <select name="target_crop[]" id="target_crop" multiple class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            <option value="All">All Crops</option>
                            <option value="Wheat">Wheat</option>
                            <option value="Rice">Rice</option>
                            <option value="Cotton">Cotton</option>
                            <option value="Sugarcane">Sugarcane</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple</p>
                        @error('target_crop') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Benefit & Eligibility -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-[#f5a623] flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Benefit & Eligibility
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="benefit_type" class="block text-sm font-medium text-gray-700">Benefit Type</label>
                            <select name="benefit_type" id="benefit_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                                <option value="Cash">Cash</option>
                                <option value="Subsidy">Subsidy</option>
                                <option value="Equipment">Equipment</option>
                                <option value="Training">Training</option>
                                <option value="Insurance">Insurance</option>
                            </select>
                        </div>
                        <div>
                            <label for="per_unit" class="block text-sm font-medium text-gray-700">Per Unit</label>
                            <select name="per_unit" id="per_unit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                                <option value="Per Acre">Per Acre</option>
                                <option value="Per Farmer">Per Farmer</option>
                                <option value="Fixed">Fixed Amount</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="benefit_amount" class="block text-sm font-medium text-gray-700">Benefit Amount (₹) <span class="text-red-500">*</span></label>
                            <input type="number" name="benefit_amount" id="benefit_amount" value="{{ old('benefit_amount') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            @error('benefit_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="max_benefit_cap" class="block text-sm font-medium text-gray-700">Max Benefit Cap (₹)</label>
                            <input type="number" name="max_benefit_cap" id="max_benefit_cap" value="{{ old('max_benefit_cap') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4 grid grid-cols-2 gap-4">
                        <div>
                            <label for="min_land_area" class="block text-sm font-medium text-gray-700">Min Land Area (acres)</label>
                            <input type="number" step="0.01" name="min_land_area" id="min_land_area" value="{{ old('min_land_area') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        </div>
                        <div>
                            <label for="max_annual_income" class="block text-sm font-medium text-gray-700">Max Annual Income (₹)</label>
                            <input type="number" name="max_annual_income" id="max_annual_income" value="{{ old('max_annual_income') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <div class="mt-2 flex items-center">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="status" value="Active" class="sr-only peer" checked>
                                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#1a5c38]/30 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#1a5c38]"></div>
                                    <span class="ms-3 text-sm font-medium text-gray-700">Active</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label for="max_enrollment_limit" class="block text-sm font-medium text-gray-700">Max Enrollment Limit</label>
                            <input type="number" name="max_enrollment_limit" id="max_enrollment_limit" value="{{ old('max_enrollment_limit') }}" placeholder="Leave blank for unlimited" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DOCUMENTS SECTION -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="150">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-[#0d3320] flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                    Documents & Media
                </h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Circular Document -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Scheme Circular / Document (PDF)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-[#1a5c38] transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <label for="document" class="relative cursor-pointer bg-white rounded-md font-medium text-[#1a5c38] hover:text-[#0d3320] focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-[#1a5c38]">
                                    <span>Upload a file</span>
                                    <input id="document" name="document" type="file" class="sr-only" accept=".pdf,.doc,.docx">
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PDF, DOC up to 10MB</p>
                        </div>
                    </div>
                </div>

                <!-- Banner Image Preview -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Scheme Banner Image</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-[#1a5c38] transition-colors relative" x-bind:class="{ 'border-[#1a5c38] bg-green-50': imagePreview }">
                        <div class="space-y-1 text-center" x-show="!imagePreview">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <label for="banner_image" class="relative cursor-pointer bg-transparent rounded-md font-medium text-[#1a5c38] hover:text-[#0d3320] focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-[#1a5c38]">
                                    <span>Upload an image</span>
                                    <input id="banner_image" name="banner_image" type="file" class="sr-only" accept="image/png, image/jpeg, image/jpg" @change="previewImage">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG up to 5MB</p>
                        </div>
                        <template x-if="imagePreview">
                            <div class="absolute inset-0 w-full h-full p-2">
                                <img :src="imagePreview" class="w-full h-full object-cover rounded shadow-sm">
                                <button type="button" @click="removeImage" class="absolute top-4 right-4 bg-red-600 text-white rounded-full p-1 shadow hover:bg-red-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- ELIGIBILITY CRITERIA BUILDER -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-bold text-[#0d3320] flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#f5a623]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Custom Eligibility Criteria
                </h2>
                <button type="button" @click="addCriteria()" class="text-sm bg-[#1a5c38]/10 text-[#1a5c38] px-3 py-1.5 rounded-md hover:bg-[#1a5c38]/20 font-medium transition-colors">
                    + Add Criteria
                </button>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <template x-for="(item, index) in criteria" :key="index">
                        <div class="flex gap-4 items-start" x-transition>
                            <div class="flex-1">
                                <input type="text" x-model="item.label" :name="`criteria[${index}][label]`" placeholder="e.g. Land Ownership" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            </div>
                            <div class="flex-1">
                                <input type="text" x-model="item.value" :name="`criteria[${index}][value]`" placeholder="e.g. Owned" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#1a5c38] focus:ring-[#1a5c38] sm:text-sm">
                            </div>
                            <button type="button" @click="removeCriteria(index)" class="mt-1 text-red-500 hover:text-red-700 bg-red-50 p-1.5 rounded-md transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </template>
                    <div x-show="criteria.length === 0" class="text-center py-6 text-gray-500 text-sm italic">
                        No custom criteria added. Click "+ Add Criteria" to define specific rules.
                    </div>
                </div>
            </div>
        </div>

        <!-- FORM ACTIONS -->
        <div class="flex justify-end gap-4" data-aos="fade-up" data-aos-delay="250">
            <a href="{{ route('schemes.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#1a5c38] text-white rounded-lg shadow hover:bg-[#0d3320] transition-colors font-medium">
                Save Scheme
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('schemeForm', () => ({
            imagePreview: null,
            criteria: [],
            
            previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imagePreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            },
            
            removeImage() {
                this.imagePreview = null;
                document.getElementById('banner_image').value = '';
            },

            addCriteria() {
                this.criteria.push({ label: '', value: '' });
            },

            removeCriteria(index) {
                this.criteria.splice(index, 1);
            }
        }))
    });
</script>
@endpush
@endsection
