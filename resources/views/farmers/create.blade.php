@extends('layouts.admin')

@section('header_title', 'Farmer Registration Wizard')

@section('content')
<div class="max-w-5xl mx-auto space-y-12 pb-20" x-data="farmerWizard()">
    <!-- Futuristic Progress Bar -->
    <div class="relative pt-10">
        <div class="flex items-center justify-between relative z-10">
            <template x-for="step in 5" :key="step">
                <div class="flex flex-col items-center gap-4 transition-all duration-500" :class="currentStep >= step ? 'scale-110' : 'opacity-40'">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center font-black text-lg shadow-2xl transition-all duration-700" 
                         :class="currentStep >= step ? 'bg-emerald-600 text-white rotate-[360deg]' : 'bg-white text-slate-400 border border-slate-100'">
                        <span x-text="step"></span>
                    </div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-500" x-text="stepNames[step-1]"></p>
                </div>
            </template>
        </div>
        <!-- Progress Line Background -->
        <div class="absolute top-[68px] left-8 right-8 h-[2px] bg-slate-100 -z-0">
            <div class="h-full bg-emerald-600 transition-all duration-1000 ease-in-out shadow-[0_0_15px_#10b981]" :style="`width: ${(currentStep-1) * 25}%` text-slate-500"></div>
        </div>
    </div>

    <!-- Wizard Form Container -->
    <div class="luminous-glass rounded-[50px] p-16 shadow-2xl relative overflow-hidden group">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-emerald-500/5 rounded-full blur-[100px] group-hover:scale-150 transition-transform duration-[2000ms]"></div>
        
        <form action="{{ route('admin.farmers.store') }}" method="POST" enctype="multipart/form-data" id="wizardForm">
            @csrf

            <!-- STEP 1: Basic Information -->
            <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-10">
                <div class="text-center space-y-4 mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Identity Initialization</h2>
                    <p class="text-sm font-medium text-slate-400">Establish the core digital handshake for the AgriTrek ecosystem.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="relative group/input">
                        <input type="text" name="full_name" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="full_name">
                        <label for="full_name" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Full Legal Name</label>
                    </div>
                    <div class="relative group/input">
                        <input type="text" name="phone" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="phone">
                        <label for="phone" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Primary Mobile Node</label>
                    </div>
                    <div class="relative group/input md:col-span-2">
                        <input type="email" name="email" class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="email">
                        <label for="email" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Digital Communication (Email)</label>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Personal Details -->
            <div x-show="currentStep === 2" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-10">
                <div class="text-center space-y-4 mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Biometric Metadata</h2>
                    <p class="text-sm font-medium text-slate-400">Verifying the human factor behind the digital identity.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="relative">
                        <select name="gender" required class="w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none appearance-none">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <label class="absolute left-8 -top-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest">Biological Gender</label>
                    </div>
                    <div class="relative group/input">
                        <input type="date" name="date_of_birth" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none" id="dob">
                        <label for="dob" class="absolute left-8 -top-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest">Temporal Birth Node (DOB)</label>
                    </div>
                    <div class="relative group/input">
                        <input type="text" name="aadhaar_number" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="aadhaar">
                        <label for="aadhaar" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Aadhaar National ID</label>
                    </div>
                    <div class="relative">
                        <input type="file" name="profile_photo" class="w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-5 text-sm font-bold file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-emerald-50 file:text-emerald-700">
                        <label class="absolute left-8 -top-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest">Profile Synchronization (Photo)</label>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Agricultural Details -->
            <div x-show="currentStep === 3" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-10">
                <div class="text-center space-y-4 mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Agricultural DNA</h2>
                    <p class="text-sm font-medium text-slate-400">Mapping the experience and expertise of the land manager.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="relative group/input">
                        <input type="number" name="farming_experience" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="experience">
                        <label for="experience" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Farming Experience (Years)</label>
                    </div>
                    <div class="relative group/input">
                        <input type="text" name="primary_crop" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="crop">
                        <label for="crop" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Primary Cultivation Node (Crop)</label>
                    </div>
                    <div class="relative">
                        <select name="farming_type" required class="w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none appearance-none">
                            <option value="Traditional">Traditional</option>
                            <option value="Organic">Organic</option>
                            <option value="Advanced Tech">Advanced Tech</option>
                            <option value="Hydroponic">Hydroponic</option>
                        </select>
                        <label class="absolute left-8 -top-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest">Farming Methodology</label>
                    </div>
                    <div class="relative group/input">
                        <input type="number" name="annual_income" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="income">
                        <label for="income" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Projected Annual Yield Value (Income)</label>
                    </div>
                </div>
            </div>

            <!-- STEP 4: Address Information -->
            <div x-show="currentStep === 4" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-10">
                <div class="text-center space-y-4 mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Geospatial Origin</h2>
                    <p class="text-sm font-medium text-slate-400">Defining the physical coordinates of the digital farmer.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="relative group/input">
                        <input type="text" name="state" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="state">
                        <label for="state" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">State Node</label>
                    </div>
                    <div class="relative group/input">
                        <input type="text" name="district" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="district">
                        <label for="district" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">District Sector</label>
                    </div>
                    <div class="relative group/input">
                        <input type="text" name="village" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="village">
                        <label for="village" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Village/Community Node</label>
                    </div>
                    <div class="relative group/input">
                        <input type="text" name="pincode" required class="peer w-full bg-slate-50/50 border-b-2 border-slate-100 rounded-t-2xl px-8 py-6 text-sm font-bold focus:bg-white focus:border-emerald-500 transition-all outline-none placeholder-transparent" id="pincode">
                        <label for="pincode" class="absolute left-8 top-6 text-slate-400 text-xs font-black uppercase tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-[10px] peer-focus:text-emerald-600">Postal Logic (Pincode)</label>
                    </div>
                </div>
            </div>

            <!-- STEP 5: Document Upload -->
            <div x-show="currentStep === 5" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-10">
                <div class="text-center space-y-4 mb-12">
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Evidence Synchronization</h2>
                    <p class="text-sm font-medium text-slate-400">Uploading the legal proof nodes for final verification.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="md:col-span-2 border-4 border-dashed border-slate-100 rounded-[40px] p-20 text-center hover:border-emerald-500/30 transition-all cursor-pointer relative group" 
                         :class="isDragging ? 'bg-emerald-50 border-emerald-500' : ''"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="isDragging = false; handleDrop($event)">
                        <div class="flex flex-col items-center gap-6">
                            <div class="w-20 h-20 bg-emerald-50 rounded-3xl flex items-center justify-center text-emerald-600 shadow-2xl group-hover:scale-110 transition-transform">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            </div>
                            <div>
                                <p class="text-lg font-black text-slate-900">Drop Identity Documents Here</p>
                                <p class="text-xs font-medium text-slate-400 mt-2">PDF, JPEG, or PNG (Max 5MB per node)</p>
                            </div>
                            <div x-show="files.length > 0" class="mt-8 flex flex-wrap gap-4 justify-center">
                                <template x-for="(file, index) in files" :key="index">
                                    <div class="px-4 py-2 bg-emerald-900 text-white rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                        <span x-text="file.name"></span>
                                        <button @click.prevent="files.splice(index, 1)" class="text-emerald-400 hover:text-white">×</button>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <input type="file" name="documents[]" multiple class="absolute inset-0 opacity-0 cursor-pointer" @change="handleFiles($event)">
                    </div>
                </div>
            </div>

            <!-- Wizard Controls -->
            <div class="flex items-center justify-between pt-20">
                <button type="button" @click="prevStep()" x-show="currentStep > 1" class="px-12 py-5 bg-slate-50 text-slate-400 rounded-3xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-100 transition-all">Previous Sequence</button>
                <div x-show="currentStep === 1"></div> <!-- Spacer -->
                
                <button type="button" @click="nextStep()" x-show="currentStep < 5" class="px-12 py-5 bg-emerald-600 text-white rounded-3xl font-black text-[10px] uppercase tracking-widest shadow-[0_20px_50px_rgba(16,185,129,0.3)] hover:scale-105 transition-all">Next Sequence</button>
                
                <button type="submit" x-show="currentStep === 5" @click="isSubmitting = true" class="relative overflow-hidden px-12 py-5 bg-emerald-900 text-white rounded-3xl font-black text-[10px] uppercase tracking-widest shadow-[0_20px_50px_rgba(6,78,59,0.4)] hover:scale-105 transition-all">
                    <span x-show="!isSubmitting">Finalize Registration</span>
                    <span x-show="isSubmitting" class="flex items-center gap-3">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Synchronizing...
                    </span>
                    <div x-show="isSubmitting" class="absolute inset-0 bg-white/10 shimmer"></div>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .shimmer {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
</style>

<script>
    function farmerWizard() {
        return {
            currentStep: 1,
            stepNames: ['Handshake', 'Biometric', 'AgriDNA', 'Origin', 'Evidence'],
            isDragging: false,
            isSubmitting: false,
            files: [],
            nextStep() {
                if (this.currentStep < 5) this.currentStep++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            prevStep() {
                if (this.currentStep > 1) this.currentStep--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            handleFiles(event) {
                const newFiles = Array.from(event.target.files);
                this.files = [...this.files, ...newFiles];
            },
            handleDrop(event) {
                const newFiles = Array.from(event.dataTransfer.files);
                this.files = [...this.files, ...newFiles];
                // Manually trigger file input change if needed or handle via JS
            }
        }
    }
</script>
@endsection
