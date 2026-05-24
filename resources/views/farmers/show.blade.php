@extends('layouts.admin')

@section('header_title', 'Farmer Intelligence Profile')

@section('content')
<div class="space-y-12 pb-20">
    <!-- Profile Header Node -->
    <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
        <div class="flex items-center gap-10">
            <div class="relative group">
                <div class="w-44 h-44 rounded-[3.5rem] bg-emerald-900 overflow-hidden shadow-2xl relative z-10 border-4 border-white/10">
                    @if($farmer->profile_photo)
                        <img src="{{ asset('storage/' . $farmer->profile_photo) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl font-black text-emerald-500/20">
                            {{ substr($farmer->full_name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="absolute -inset-4 bg-emerald-500/20 rounded-[4rem] blur-2xl group-hover:scale-125 transition-transform duration-1000 opacity-50"></div>
            </div>
            <div class="space-y-4 text-center lg:text-left">
                <div class="flex items-center gap-4 justify-center lg:justify-start">
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter">{{ $farmer->full_name }}</h1>
                    @if($farmer->verification_status === 'verified')
                        <div class="px-5 py-2 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2 shadow-lg shadow-emerald-500/10">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Verified Digital Identity
                        </div>
                    @else
                        <div class="px-5 py-2 bg-slate-100 text-slate-500 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                            <div class="w-2 h-2 bg-slate-400 rounded-full animate-pulse"></div>
                            Verification Pending
                        </div>
                    @endif
                </div>
                <div class="flex items-center gap-10 justify-center lg:justify-start">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Digital ID Node</p>
                        <p class="text-2xl font-black text-emerald-800 tracking-widest mt-1">{{ $farmer->unique_farmer_id }}</p>
                    </div>
                    <div class="h-12 w-[1px] bg-slate-100"></div>
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Aadhaar Reference</p>
                        <p class="text-2xl font-black text-slate-700 mt-1">XXXX-XXXX-{{ substr($farmer->aadhaar_number, -4) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('admin.farmers.identityCard', $farmer->id) }}" class="px-10 py-5 bg-white border border-slate-200 rounded-[2.5rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-slate-50 transition-all flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Identity Card
            </a>
            <button class="px-10 py-5 bg-emerald-900 text-white rounded-[2.5rem] font-black text-[10px] uppercase tracking-widest shadow-2xl hover:scale-105 transition-all">
                Update Registry
            </button>
        </div>
    </div>

    <!-- Analytics & Score Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Sustainability Meter -->
        <div class="lg:col-span-1 luminous-glass p-10 rounded-[3rem] text-center flex flex-col justify-between group">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Sustainability Score</p>
            <div class="relative w-44 h-44 mx-auto my-6">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="88" cy="88" r="80" stroke="#f1f5f9" stroke-width="14" fill="transparent" />
                    <circle cx="88" cy="88" r="80" stroke="#10b981" stroke-width="14" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="502.6 - (502.6 * {{ $farmer->sustainability_score / 100 }})" stroke-linecap="round" class="transition-all duration-1000 ease-out" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-5xl font-black text-slate-900">{{ $farmer->sustainability_score }}</span>
                    <span class="text-[8px] font-black text-emerald-600 uppercase tracking-widest">Index</span>
                </div>
            </div>
            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">A+ Environmental Node</p>
        </div>

        <!-- KPI Node 2 -->
        <div class="luminous-glass p-10 rounded-[3rem] flex flex-col justify-between group hover:bg-emerald-900 hover:text-white transition-all duration-500">
            <div class="flex items-center justify-between">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-white/10 group-hover:text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.064M15 20.488V18a2 2 0 012-2h3.064"></path></svg>
                </div>
                <span class="text-[10px] font-black opacity-40 uppercase tracking-widest">Experience</span>
            </div>
            <div class="mt-10">
                <h3 class="text-6xl font-black tracking-tighter">{{ $farmer->farming_experience }}<span class="text-xl">y</span></h3>
                <p class="text-[10px] font-black opacity-50 uppercase tracking-widest mt-2">Active Farming Tenure</p>
            </div>
        </div>

        <!-- KPI Node 3 -->
        <div class="luminous-glass p-10 rounded-[3rem] flex flex-col justify-between group hover:bg-emerald-900 hover:text-white transition-all duration-500">
            <div class="flex items-center justify-between">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-white/10 group-hover:text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.823.362 2.25 2.25 0 00-.393 2.415 4.5 4.5 0 008.08-1.319l.307-1.137a4.502 4.502 0 018.19.444 2.25 2.25 0 00.393 2.415z"></path></svg>
                </div>
                <span class="text-[10px] font-black opacity-40 uppercase tracking-widest">Assets</span>
            </div>
            <div class="mt-10">
                <h3 class="text-6xl font-black tracking-tighter">{{ $farmer->lands->count() }}</h3>
                <p class="text-[10px] font-black opacity-50 uppercase tracking-widest mt-2">Verified Land Parcels</p>
            </div>
        </div>

        <!-- KPI Node 4 -->
        <div class="luminous-glass p-10 rounded-[3rem] flex flex-col justify-between group hover:bg-emerald-900 hover:text-white transition-all duration-500">
            <div class="flex items-center justify-between">
                <div class="w-14 h-14 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 group-hover:bg-white/10 group-hover:text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-[10px] font-black opacity-40 uppercase tracking-widest">Economic</span>
            </div>
            <div class="mt-10">
                <h3 class="text-5xl font-black tracking-tighter">₹{{ number_format($farmer->annual_income / 100000, 1) }}<span class="text-xl">L</span></h3>
                <p class="text-[10px] font-black opacity-50 uppercase tracking-widest mt-2">Annual Economic Yield</p>
            </div>
        </div>
    </div>

    <!-- Intelligence Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- AI Recommendations & Eligibility -->
        <div class="lg:col-span-2 space-y-12">
            <div class="luminous-glass p-14 rounded-[4rem] relative overflow-hidden group">
                <div class="absolute -right-20 -top-20 w-80 h-80 bg-emerald-500/5 rounded-full blur-[100px] group-hover:scale-125 transition-transform duration-[2000ms]"></div>
                <h3 class="text-3xl font-black text-slate-900 tracking-tight mb-12 flex items-center gap-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Neural Profile <span class="text-emerald-700">Analysis</span>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-6">
                        @foreach($aiInsights as $insight)
                            <div class="p-8 bg-white border border-slate-100 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all group/item">
                                <div class="flex gap-6">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover/item:scale-110 transition-transform">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-700 leading-relaxed">{{ $insight }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="p-12 bg-emerald-900 rounded-[4rem] text-white shadow-2xl relative overflow-hidden flex flex-col justify-between">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-400 mb-10">Scheme Eligibility Node</h4>
                            <div class="space-y-6">
                                @foreach($eligibleSchemes as $scheme)
                                    <div class="flex items-center gap-5 p-5 bg-white/5 rounded-[2.5rem] border border-white/10 hover:bg-white/10 transition-colors">
                                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                                        <p class="text-[11px] font-black uppercase tracking-widest">{{ $scheme }}</p>
                                    </div>
                                @endforeach
                                @if(empty($eligibleSchemes))
                                    <p class="text-xs font-bold text-emerald-400/60 italic">No direct matches. Neural scan ongoing...</p>
                                @endif
                            </div>
                        </div>
                        <button class="w-full mt-12 py-6 bg-emerald-500 rounded-[2.5rem] text-[10px] font-black uppercase tracking-widest shadow-xl hover:bg-emerald-400 transition-all transform active:scale-95">Initialize Application Sequence</button>
                    </div>
                </div>
            </div>

            <!-- Land Assets Sub-grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($farmer->lands as $land)
                    <div class="luminous-glass p-10 rounded-[3.5rem] group hover:scale-[1.02] transition-all border border-transparent hover:border-emerald-500/20">
                        <div class="flex items-center justify-between mb-8">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:text-emerald-600 transition-colors">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Verified Asset</span>
                        </div>
                        <h4 class="text-3xl font-black text-slate-900">{{ $land->area }} <span class="text-sm text-slate-400 uppercase">Acres</span></h4>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-2">{{ $land->village }}, {{ $land->district }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Activity & Timeline Nodes -->
        <div class="space-y-12">
            <!-- Digital Identity Tracking -->
            <div class="luminous-glass p-12 rounded-[4rem]">
                <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.4em] mb-12 border-b border-slate-50 pb-6 flex items-center gap-3">
                    <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                    Identity Pulse
                </h3>
                <div class="space-y-10 relative">
                    <div class="absolute left-[19px] top-4 bottom-4 w-[1px] bg-slate-100"></div>
                    @foreach($farmer->internalLogs as $log)
                        <div class="flex gap-6 relative group">
                            <div class="w-10 h-10 rounded-2xl bg-white border border-slate-100 flex items-center justify-center flex-shrink-0 z-10 group-hover:border-emerald-500 transition-all shadow-sm">
                                <div class="w-2 h-2 rounded-full bg-slate-200 group-hover:bg-emerald-500"></div>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-800 uppercase tracking-tight leading-tight">{{ $log->activity }}</p>
                                <p class="text-[8px] font-bold text-slate-400 mt-2 uppercase tracking-widest">{{ $log->created_at->diffForHumans() }} • {{ $log->ip_address }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Documents Registry -->
            <div class="luminous-glass p-12 rounded-[4rem]">
                <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.4em] mb-12">Registry Evidence</h3>
                <div class="space-y-6">
                    @forelse($farmer->documents as $doc)
                        <div class="p-6 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex items-center justify-between group cursor-pointer hover:bg-white hover:shadow-xl transition-all">
                            <div class="flex items-center gap-5">
                                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-slate-400 group-hover:text-emerald-600 transition-colors shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-900 uppercase tracking-tight">{{ $doc->document_type }}</p>
                                    <p class="text-[8px] font-bold text-slate-400 mt-1 uppercase tracking-widest">{{ $doc->verification_status }} • {{ $doc->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-slate-200 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    @empty
                        <p class="text-xs font-bold text-slate-400 italic text-center">No digital evidence synchronized.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
