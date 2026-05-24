@extends('layouts.app')

@section('title', 'Neural Center')

@section('content')
<div class="space-y-12">
    <!-- Dynamic Header Node -->
    <div class="flex flex-col lg:flex-row items-center justify-between gap-10">
        <div class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_#10b981] animate-ping"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-800">Operational Sync: Active</span>
            </div>
            <h1 class="text-6xl font-black text-slate-900 tracking-tighter leading-[0.9]">
                Interactive <br>
                <span class="text-emerald-600 italic">Intelligence.</span>
            </h1>
        </div>
        
        <div class="flex items-center gap-6 p-6 luminous-glass rounded-[40px] floating-nav">
            <div class="text-right">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Network Stability</p>
                <p class="text-2xl font-black text-emerald-900">99.9%</p>
            </div>
            <div class="w-16 h-16 rounded-3xl bg-emerald-100 flex items-center justify-center text-emerald-800">
                <svg class="w-8 h-8 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- 3D KPI Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Asset -->
        <div class="card-3d p-10 group card-glow-wrap">
            <div class="magic-glow"></div>
            <div class="flex items-center justify-between mb-10 relative z-10">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 transition-transform group-hover:rotate-12">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Assets</span>
            </div>
            <div class="relative z-10">
                <h3 class="text-6xl font-black text-slate-900 tracking-tighter">{{ number_format($totalArea, 0) }}</h3>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-2">Managed Acres</p>
            </div>
        </div>

        <!-- Health -->
        <div class="card-3d p-10 group card-glow-wrap">
            <div class="magic-glow"></div>
            <div class="flex items-center justify-between mb-10 relative z-10">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 transition-transform group-hover:scale-110">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Health</span>
            </div>
            <div class="relative z-10">
                <h3 class="text-6xl font-black text-slate-900 tracking-tighter">0.72</h3>
                <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mt-2">Optimal NDVI</p>
            </div>
        </div>

        <!-- Efficiency -->
        <div class="card-3d p-10 group card-glow-wrap">
            <div class="magic-glow"></div>
            <div class="flex items-center justify-between mb-10 relative z-10">
                <div class="w-14 h-14 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 transition-transform group-hover:-rotate-12">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Yield</span>
            </div>
            <div class="relative z-10">
                <h3 class="text-6xl font-black text-slate-900 tracking-tighter">84<span class="text-2xl text-yellow-600">%</span></h3>
                <p class="text-[10px] font-black text-yellow-600 uppercase tracking-widest mt-2">Accuracy Node</p>
            </div>
        </div>

        <!-- Alerts -->
        <div class="card-3d p-10 group card-glow-wrap">
            <div class="magic-glow"></div>
            <div class="flex items-center justify-between mb-10 relative z-10">
                <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 animate-pulse">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Security</span>
            </div>
            <div class="relative z-10">
                <h3 class="text-6xl font-black text-red-600 tracking-tighter">{{ $pendingNotifications }}</h3>
                <p class="text-[10px] font-black text-red-400 uppercase tracking-widest mt-2">Anomalies Detected</p>
            </div>
        </div>
    </div>

    <!-- Immersive Spatial Visualization -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Interactive Map Frame -->
        <div class="lg:col-span-2 luminous-glass p-12 rounded-[50px] relative overflow-hidden group/map shadow-2xl">
            <div class="flex items-center justify-between mb-12 relative z-10">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 tracking-tight underline decoration-emerald-500/20 decoration-8 underline-offset-4">Spatial <span class="text-emerald-700">Analytics.</span></h3>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mt-2">Satellite Orthomosaic Engine</p>
                </div>
                <button class="btn-shimmer shadow-lg">Start Scanning Node</button>
            </div>

            <div class="relative aspect-[21/9] rounded-[40px] overflow-hidden shadow-inner border-[10px] border-white cursor-crosshair">
                <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" class="w-full h-full object-cover grayscale opacity-30 group-hover/map:grayscale-0 group-hover/map:opacity-100 group-hover/map:scale-110 transition-all duration-[3000ms]">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                
                <!-- Pulsing Interactive Hotspots -->
                <div class="absolute top-1/4 left-1/2 group/pin">
                    <div class="w-6 h-6 bg-emerald-500 rounded-full shadow-[0_0_30px_#10b981] animate-ping opacity-60"></div>
                    <div class="w-3 h-3 bg-white rounded-full absolute inset-[6px] shadow-xl group-hover/pin:scale-150 transition-transform"></div>
                    
                    <!-- Floating Map Card on Hover -->
                    <div class="absolute bottom-10 left-10 p-8 luminous-glass rounded-[32px] w-[300px] opacity-0 group-hover/pin:opacity-100 transition-opacity duration-500 shadow-2xl pointer-events-none">
                        <p class="text-[10px] font-black text-emerald-700 uppercase tracking-widest mb-3">Zone: Sector Alpha_9</p>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-[8px] font-bold text-slate-400 uppercase">Yield Node</p>
                                <p class="text-sm font-black text-slate-900">Optimal_Sync</p>
                            </div>
                            <div>
                                <p class="text-[8px] font-bold text-slate-400 uppercase">Moisture</p>
                                <p class="text-sm font-black text-emerald-600">82%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Activity Pulse -->
        <div class="space-y-10">
            <!-- AI insight node -->
            <div class="luminous-glass p-12 rounded-[50px] relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-500/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>
                <h3 class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em] mb-12">Neural Prediction</h3>
                <div class="relative w-48 h-48 mx-auto mb-12">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="96" cy="96" r="80" stroke="#f1f5f9" stroke-width="16" fill="transparent" />
                        <circle cx="96" cy="96" r="80" stroke="#10b981" stroke-width="16" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="502.6 - (502.6 * 0.12)" stroke-linecap="round" class="transition-all duration-1000" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-5xl font-black text-slate-900 tracking-tighter">12%</span>
                        <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest mt-2">Threat Node</span>
                    </div>
                </div>
                <p class="text-xs font-bold text-slate-500 leading-relaxed text-center px-4">AI detected optimal growth window. Protocol synchronized.</p>
            </div>

            <!-- Global Activity Feed -->
            <div class="luminous-glass p-10 rounded-[40px]">
                <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.3em] mb-10">Global Sync Pulse</h3>
                <div class="space-y-8 relative">
                    <div class="absolute left-4 top-2 bottom-2 w-[2px] bg-emerald-50"></div>
                    @foreach(($activities ?? collect())->take(3) as $activity)
                        <div class="flex gap-6 relative group cursor-pointer hover:translate-x-3 transition-transform">
                            <div class="w-10 h-10 rounded-2xl bg-white border border-slate-100 flex items-center justify-center flex-shrink-0 z-10 group-hover:border-emerald-500 shadow-sm transition-all">
                                <div class="w-2 h-2 rounded-full bg-slate-200 group-hover:bg-emerald-500"></div>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-800 uppercase leading-tight tracking-tight">{{ $activity->description }}</p>
                                <p class="text-[8px] font-bold text-slate-400 mt-2 uppercase tracking-widest">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Data Deep Dive -->
    <div class="luminous-glass p-14 rounded-[60px] relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-96 h-96 bg-emerald-500/5 rounded-full blur-[100px] group-hover:scale-150 transition-transform duration-1000"></div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center relative z-10">
            <div class="space-y-8">
                <h3 class="text-4xl font-black text-slate-900 tracking-tight leading-none">Neural <span class="text-emerald-700">Variance.</span></h3>
                <p class="text-sm font-medium text-slate-400 leading-relaxed max-w-lg">Advanced AI-driven variance analysis processing 12.4GB of spectral imagery to predict harvest alignment with 98.2% confidence.</p>
                <div class="grid grid-cols-2 gap-8">
                    <div class="p-8 bg-white border border-white rounded-[32px] shadow-xl hover:scale-105 transition-all">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Sync Confidence</p>
                        <p class="text-3xl font-black text-slate-900">98.2%</p>
                    </div>
                    <div class="p-8 bg-emerald-50 border border-white rounded-[32px] shadow-xl hover:scale-105 transition-all">
                        <p class="text-[9px] font-black text-emerald-800 uppercase tracking-widest mb-2">Variance Node</p>
                        <p class="text-3xl font-black text-emerald-700">+/- 0.4%</p>
                    </div>
                </div>
            </div>
            <div class="h-64">
                <canvas id="neuralSyncChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('neuralSyncChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['01', '02', '03', '04', '05', '06', '07'],
                datasets: [{
                    label: 'Sync Node',
                    data: [30, 45, 35, 70, 55, 90, 85],
                    borderColor: '#059669',
                    borderWidth: 6,
                    pointRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#059669',
                    pointBorderWidth: 4,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { display: false },
                    x: { display: false }
                }
            }
        });
    });
</script>
@endpush
