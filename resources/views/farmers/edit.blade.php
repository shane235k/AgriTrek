@extends('layouts.app')

@section('title', 'Edit Farmer')

@section('content')

    <!-- TOP BAR -->
    <div class="flex items-center mb-6" data-aos="fade-down" data-aos-duration="500">
        <a href="{{ route('admin.farmers.index') }}" class="text-gray-500 hover:text-agri-green mr-4 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Edit Farmer: {{ $farmer->name }}</h2>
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

    <form method="POST" action="{{ route('admin.farmers.update', $farmer->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- LEFT COLUMN — Personal Info -->
            <div class="bg-white rounded-xl shadow p-6" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b pb-2">Personal Information</h3>
                
                <div class="space-y-5">
                    
                    <!-- Profile Photo (Alpine JS preview) -->
                    <div x-data="photoPreview('{{ $farmer->photo ? asset('storage/'.$farmer->photo) : '' }}')">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Profile Photo</label>
                        <div class="mt-1 flex items-center space-x-5">
                            <div class="h-20 w-20 rounded-full overflow-hidden bg-gray-100 border border-gray-200">
                                <template x-if="imageUrl">
                                    <img :src="imageUrl" class="h-full w-full object-cover">
                                </template>
                                <template x-if="!imageUrl">
                                    <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </template>
                            </div>
                            <label class="cursor-pointer bg-white py-2 px-3 border border-gray-300 rounded-lg shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-agri-green transition-colors">
                                <span>Replace Photo</span>
                                <input type="file" name="photo" class="sr-only" accept="image/*" @change="fileChosen">
                            </label>
                        </div>
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $farmer->name) }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Phone Number -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $farmer->phone) }}" required maxlength="10" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                        <!-- Alternate Phone -->
                        <div>
                            <label for="alt_phone" class="block text-sm font-medium text-gray-700 mb-1">Alternate Phone</label>
                            <input type="text" name="alt_phone" id="alt_phone" value="{{ old('alt_phone', $farmer->alt_phone) }}" maxlength="15" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $farmer->email) }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Date of Birth -->
                        <div>
                            <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input type="date" name="dob" id="dob" value="{{ old('dob', $farmer->dob) }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="gender" value="Male" class="text-agri-green focus:ring-agri-green border-gray-300" {{ old('gender', $farmer->gender) == 'Male' ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-700">Male</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="gender" value="Female" class="text-agri-green focus:ring-agri-green border-gray-300" {{ old('gender', $farmer->gender) == 'Female' ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-700">Female</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Aadhaar Number -->
                    <div>
                        <label for="aadhar_number" class="block text-sm font-medium text-gray-700 mb-1">Aadhaar Number (12 digit) <span class="text-red-500">*</span></label>
                        <input type="text" name="aadhar_number" id="aadhar_number" value="{{ old('aadhar_number', $farmer->aadhar_number) }}" required maxlength="12" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors tracking-widest font-mono">
                    </div>

                </div>
            </div>

            <!-- RIGHT COLUMN — Location & Farm Info -->
            <div class="bg-white rounded-xl shadow p-6" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-lg font-bold text-gray-900 mb-6 border-b pb-2">Location & Farm Details</h3>
                
                <div class="space-y-5">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Village -->
                        <div>
                            <label for="village" class="block text-sm font-medium text-gray-700 mb-1">Village <span class="text-red-500">*</span></label>
                            <input type="text" name="village" id="village" value="{{ old('village', $farmer->village) }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                        <!-- Tehsil -->
                        <div>
                            <label for="tehsil" class="block text-sm font-medium text-gray-700 mb-1">Tehsil</label>
                            <input type="text" name="tehsil" id="tehsil" value="{{ old('tehsil', $farmer->tehsil) }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- District -->
                        <div>
                            <label for="district" class="block text-sm font-medium text-gray-700 mb-1">District <span class="text-red-500">*</span></label>
                            <input type="text" name="district" id="district" value="{{ old('district', $farmer->district) }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                        <!-- PIN Code -->
                        <div>
                            <label for="pincode" class="block text-sm font-medium text-gray-700 mb-1">PIN Code</label>
                            <input type="text" name="pincode" id="pincode" value="{{ old('pincode', $farmer->pincode) }}" maxlength="6" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                    </div>

                    <!-- State -->
                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State <span class="text-red-500">*</span></label>
                        <select name="state" id="state" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white transition-colors">
                            <option value="">Select State</option>
                            @php
                                $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'];
                            @endphp
                            @foreach($states as $state)
                                <option value="{{ $state }}" {{ old('state', $farmer->state) == $state ? 'selected' : '' }}>{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Farming Experience -->
                        <div>
                            <label for="farming_experience" class="block text-sm font-medium text-gray-700 mb-1">Farming Experience (Years)</label>
                            <input type="number" name="farming_experience" id="farming_experience" value="{{ old('farming_experience', $farmer->farming_experience) }}" min="0" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 transition-colors">
                        </div>
                        <!-- Primary Crop -->
                        <div>
                            <label for="primary_crop" class="block text-sm font-medium text-gray-700 mb-1">Primary Crop</label>
                            <select name="primary_crop" id="primary_crop" class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-agri-green focus:border-agri-green sm:text-sm py-2.5 bg-white transition-colors">
                                <option value="">Select Crop</option>
                                @foreach(['Wheat', 'Rice', 'Cotton', 'Sugarcane', 'Soybean', 'Other'] as $crop)
                                    <option value="{{ $crop }}" {{ old('primary_crop', $farmer->primary_crop) == $crop ? 'selected' : '' }}>{{ $crop }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Status Toggle -->
                    <div class="pt-4 border-t border-gray-100" x-data="{ status: '{{ old('status', $farmer->status ?? 'Active') }}' }">
                        <input type="hidden" name="status" :value="status">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Account Status</label>
                        <button type="button" class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-agri-gold"
                            :class="{ 'bg-agri-gold': status === 'Active', 'bg-gray-200': status === 'Inactive' }"
                            @click="status = status === 'Active' ? 'Inactive' : 'Active'">
                            <span class="sr-only">Use setting</span>
                            <span aria-hidden="true" class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"
                                :class="{ 'translate-x-5': status === 'Active', 'translate-x-0': status === 'Inactive' }"></span>
                        </button>
                        <span class="ml-3 text-sm" :class="{ 'text-agri-gold font-medium': status === 'Active', 'text-gray-500': status === 'Inactive' }" x-text="status"></span>
                    </div>

                </div>
            </div>
        </div>

        <!-- BOTTOM BUTTONS -->
        <div class="mt-6 flex justify-end space-x-4 bg-white p-6 rounded-xl shadow border-t border-gray-100" data-aos="fade-up" data-aos-delay="300">
            <a href="{{ route('admin.farmers.index') }}" class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-agri-green transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-agri-gold border border-transparent rounded-lg text-sm font-medium text-white hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-agri-gold transition-colors">
                Update Farmer
            </button>
        </div>

    </form>

@endsection

@push('scripts')
<script>
    function photoPreview(initialUrl) {
        return {
            imageUrl: initialUrl,
            fileChosen(event) {
                const file = event.target.files[0];
                if (!file) return;
                this.imageUrl = URL.createObjectURL(file);
            }
        }
    }
</script>
@endpush
