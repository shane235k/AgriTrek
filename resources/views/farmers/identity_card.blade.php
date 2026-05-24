@extends('layouts.app')

@section('title', 'Farmer Digital Identity')

@section('content')
<div class="max-w-4xl mx-auto space-y-12">
    <!-- ID Card Container -->
    <div class="relative group" id="printableIdCard">
        <!-- Holographic Background Layer -->
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-950 rounded-[4rem] shadow-2xl overflow-hidden">
            <!-- Simulated Chip/Circuit Pattern -->
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            
            <!-- Shimmer effect -->
            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-[2000ms] ease-in-out"></div>
        </div>

        <!-- Content Layer -->
        <div class="relative z-10 p-16 text-white grid grid-cols-1 md:grid-cols-3 gap-12 items-center">
            <!-- Left: Photo & QR -->
            <div class="flex flex-col items-center gap-8">
                <div class="w-48 h-48 rounded-full border-8 border-white/10 overflow-hidden shadow-2xl relative">
                    @if($farmer->profile_photo)
                        <img src="{{ asset('storage/' . $farmer->profile_photo) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-white/5 flex items-center justify-center text-4xl font-black text-white/20">
                            {{ substr($farmer->full_name, 0, 1) }}
                        </div>
                    @endif
                    <!-- Verified Badge overlay -->
                    <div class="absolute bottom-2 right-2 w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center shadow-xl border-4 border-emerald-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </div>
                
                <!-- QR Simulated -->
                <div class="w-32 h-32 bg-white rounded-3xl p-4 shadow-2xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $farmer->unique_farmer_id }}" class="w-full h-full">
                </div>
            </div>

            <!-- Middle: Personal Details -->
            <div class="md:col-span-2 space-y-10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.5em] text-emerald-400">National Farmer Registry</p>
                        <h1 class="text-4xl font-black tracking-tight mt-2">{{ $farmer->full_name }}</h1>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black uppercase tracking-[0.5em] text-emerald-400">ID Issue Date</p>
                        <p class="text-lg font-bold">{{ $farmer->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-y-10 gap-x-12">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-emerald-400/60 mb-2">Unique Farmer ID</p>
                        <p class="text-xl font-black tracking-[0.1em]">{{ $farmer->unique_farmer_id }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-emerald-400/60 mb-2">Aadhaar (Redacted)</p>
                        <p class="text-xl font-black tracking-[0.1em]">XXXX XXXX {{ substr($farmer->aadhaar_number, -4) }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-emerald-400/60 mb-2">Primary Crop Node</p>
                        <p class="text-xl font-black">{{ $farmer->primary_crop }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-emerald-400/60 mb-2">State Sector</p>
                        <p class="text-xl font-black">{{ $farmer->state }}</p>
                    </div>
                </div>

                <!-- Footer Bar -->
                <div class="pt-8 border-t border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                        <p class="text-[9px] font-black uppercase tracking-[0.3em]">Status: Verified Digital Identity</p>
                    </div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] opacity-40">AgriTrek Neural Node Alpha-9</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-center gap-8">
        <button onclick="window.print()" class="px-12 py-5 bg-white border border-slate-200 rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-slate-50 transition-all flex items-center gap-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print Digital Identity
        </button>
        <button class="px-12 py-5 bg-emerald-900 text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-2xl hover:scale-105 transition-all flex items-center gap-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Download Secure Profile
        </button>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        #printableIdCard, #printableIdCard * { visibility: visible; }
        #printableIdCard { position: absolute; left: 0; top: 0; width: 100%; }
    }
</style>
@endsection
