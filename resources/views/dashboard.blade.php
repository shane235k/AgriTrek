@extends('layouts.app')

@section('title', 'AgriTrek Neural Center')

@section('content')
<!-- Google Fonts & Custom Styling Injections -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
    .font-plus-jakarta {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .font-space-grotesk {
        font-family: 'Space Grotesk', sans-serif;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
    .hover-lift {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08);
    }
</style>

<div class="font-plus-jakarta max-w-full space-y-8 pb-12">
    
    <!-- 1. Header Node -->
    <div class="flex flex-col lg:flex-row items-center justify-between gap-6 bg-white/40 border border-white/50 backdrop-blur-md p-6 rounded-[32px] shadow-sm">
        <div class="space-y-1 text-center lg:text-left">
            <div class="flex items-center justify-center lg:justify-start space-x-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-800">Operational Sync: Active</span>
            </div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight font-space-grotesk mt-1">
                AgriTrek <span class="text-emerald-600 italic">Neural Center</span>
            </h1>
            <p class="text-xs text-gray-500">Autonomous agricultural observation telemetry stream.</p>
        </div>
        
        <div class="flex items-center gap-6 p-4 bg-white/75 rounded-2xl border border-white/40 shadow-sm">
            <div class="text-right">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Network Stability</p>
                <p class="text-xl font-bold text-emerald-900">99.9%</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-800 text-xl">
                🌱
            </div>
        </div>
    </div>

    <!-- 2. Highly Polished Telemetry Stat Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Stat Card 1 -->
        <div class="glass-card hover-lift rounded-3xl p-6 shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Onboarded Farmers</p>
                <h3 class="text-3xl font-extrabold text-gray-800 tracking-tight mt-1 font-space-grotesk">1,450</h3>
                <span class="inline-block text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md mt-2">+12.5% MoM</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl shadow-inner">
                👨‍🌾
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="glass-card hover-lift rounded-3xl p-6 shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Active Welfare Schemes</p>
                <h3 class="text-3xl font-extrabold text-gray-800 tracking-tight mt-1 font-space-grotesk">204</h3>
                <span class="inline-block text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md mt-2">+3.2% MoM</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 text-xl shadow-inner">
                📜
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="glass-card hover-lift rounded-3xl p-6 shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Mapped Farmland Area</p>
                <h3 class="text-3xl font-extrabold text-gray-800 tracking-tight mt-1 font-space-grotesk">54.2k <span class="text-xs text-gray-400 font-normal">ac</span></h3>
                <span class="inline-block text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md mt-2">+8.4% MoM</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl shadow-inner">
                🗺️
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="glass-card hover-lift rounded-3xl p-6 shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Active Threat Indicators</p>
                <h3 class="text-3xl font-extrabold text-rose-600 tracking-tight mt-1 font-space-grotesk">12</h3>
                <span class="inline-block text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md mt-2">Optimal Sync</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-600 text-xl shadow-inner animate-pulse">
                🔬
            </div>
        </div>

    </div>

    <!-- 3. Primary Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Live Chart Container -->
        <div class="lg:col-span-2 glass-card rounded-[32px] p-6 shadow-sm flex flex-col justify-between bg-white border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 tracking-tight">Agricultural Growth Trajectory</h3>
                    <p class="text-xs text-gray-400">Comparing network registrations and spatial mapping progress.</p>
                </div>
            </div>
            <div class="w-full h-80" id="growthTrajectoryChart"></div>
        </div>

        <!-- AI Threat Level Donut -->
        <div class="glass-card rounded-[32px] p-6 shadow-sm flex flex-col justify-between bg-white border border-gray-100">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800 tracking-tight">Environmental Threat Matrix</h3>
                <p class="text-xs text-gray-400">Current AI forecast risk distribution.</p>
            </div>
            <div class="relative w-48 h-48 mx-auto flex items-center justify-center">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="96" cy="96" r="80" stroke="#f1f5f9" stroke-width="16" fill="transparent" />
                    <circle cx="96" cy="96" r="80" stroke="#10b981" stroke-width="16" fill="transparent" stroke-dasharray="502.6" stroke-dashoffset="502.6 - (502.6 * 0.12)" stroke-linecap="round" class="transition-all duration-1000" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-4xl font-extrabold text-slate-900 tracking-tight font-space-grotesk">12%</span>
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest mt-2">Threat Node</span>
                </div>
            </div>
            <p class="text-xs font-bold text-slate-500 leading-relaxed text-center px-4 mt-6">
                AI detected optimal growth window. Protocol synchronized.
            </p>
        </div>

    </div>

</div>

<!-- Interactive ApexCharts Rendering -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const growthOptions = {
            chart: {
                height: 320,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            stroke: {
                width: 3,
                curve: 'smooth'
            },
            series: [
                {
                    name: 'Registered Farmers',
                    data: [110, 180, 240, 390, 520, 710, 890]
                },
                {
                    name: 'Lands Mapped (Acres)',
                    data: [150, 220, 310, 480, 690, 850, 1100]
                }
            ],
            colors: ['#10b981', '#3b82f6'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.35,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul']
            },
            grid: {
                borderColor: '#f3f4f6',
                strokeDashArray: 4
            }
        };
        new ApexCharts(document.querySelector("#growthTrajectoryChart"), growthOptions).render();
    });
</script>
@endsection
