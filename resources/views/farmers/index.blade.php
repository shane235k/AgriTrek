@extends('layouts.admin')

@section('header_title', 'Farmer Registry & Digital Identity')

@section('content')
<div class="space-y-10 pb-20">
    <!-- Header Node -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Farmer <span class="text-emerald-700">Registry</span></h1>
            <p class="text-sm font-medium text-slate-400 uppercase tracking-widest">National Digital Agriculture Identity Node</p>
        </div>
        <div class="flex gap-4">
            <button class="px-8 py-4 bg-white border border-slate-200 rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:bg-slate-50 transition-all flex items-center gap-3">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export Registry
            </button>
            <a href="{{ route('admin.farmers.create') }}" class="px-8 py-4 bg-emerald-900 text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-2xl hover:scale-105 transition-all flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Initialize Registration
            </a>
        </div>
    </div>

    <!-- Analytics Dashboard Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- KPI Cards Column -->
        <div class="space-y-6">
            <div class="luminous-glass p-8 rounded-[2.5rem] flex items-center justify-between group hover:scale-[1.02] transition-all">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Registrations</p>
                    <h3 class="text-4xl font-black text-slate-900 mt-2">{{ $stats['total'] }}</h3>
                </div>
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-900 group-hover:text-white transition-all duration-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div class="luminous-glass p-8 rounded-[2.5rem] flex items-center justify-between group hover:scale-[1.02] transition-all">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Identity Verified</p>
                    <h3 class="text-4xl font-black text-emerald-700 mt-2">{{ $stats['verified'] }}</h3>
                </div>
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-900 group-hover:text-white transition-all duration-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
            <div class="luminous-glass p-8 rounded-[2.5rem] flex items-center justify-between group hover:scale-[1.02] transition-all">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sustainability Index</p>
                    <h3 class="text-4xl font-black text-slate-900 mt-2">{{ $stats['avg_sustainability'] }}<span class="text-sm text-slate-400">/100</span></h3>
                </div>
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 group-hover:bg-amber-900 group-hover:text-white transition-all duration-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Charts Column -->
        <div class="lg:col-span-2 luminous-glass p-10 rounded-[3rem] relative overflow-hidden">
            <div class="flex items-center justify-between mb-10">
                <h3 class="text-lg font-black text-slate-900 uppercase tracking-widest">Registry Analytics</h3>
                <div class="flex gap-2">
                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="h-64">
                    <canvas id="cropChart"></canvas>
                </div>
                <div class="h-64">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="luminous-glass p-6 rounded-[2.5rem] flex flex-col md:flex-row gap-6 items-center">
        <form method="GET" action="{{ route('admin.farmers.index') }}" class="w-full flex flex-col md:flex-row gap-6">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Node ID, Name, or Village..." class="w-full bg-slate-50/50 border-none rounded-3xl py-4 pl-16 pr-8 text-sm font-bold focus:ring-2 focus:ring-emerald-500/20 transition-all">
            </div>
            <select name="status" class="bg-slate-50/50 border-none rounded-3xl py-4 px-8 text-sm font-bold focus:ring-2 focus:ring-emerald-500/20 transition-all appearance-none min-w-[150px]">
                <option value="">All Statuses</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            <button type="submit" class="px-10 py-4 bg-emerald-900 text-white rounded-3xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-105 transition-all">Initialize Scan</button>
        </form>
    </div>

    <!-- Farmer Table Node -->
    <div class="luminous-glass rounded-[3.5rem] overflow-hidden shadow-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-900/5 border-b border-slate-100">
                    <th class="px-10 py-8 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Farmer Identity</th>
                    <th class="px-10 py-8 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Node Location</th>
                    <th class="px-10 py-8 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Sustainability</th>
                    <th class="px-10 py-8 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Verification</th>
                    <th class="px-10 py-8 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($farmers as $farmer)
                <tr class="hover:bg-emerald-50/30 transition-all group">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-900 overflow-hidden shadow-lg group-hover:scale-110 transition-transform duration-500">
                                @if($farmer->profile_photo)
                                    <img src="{{ asset('storage/' . $farmer->profile_photo) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-emerald-500/20 text-lg font-black">
                                        {{ substr($farmer->full_name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-900">{{ $farmer->full_name }}</p>
                                <p class="text-[10px] font-bold text-emerald-700 tracking-widest mt-1">{{ $farmer->unique_farmer_id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        <p class="text-sm font-bold text-slate-700">{{ $farmer->village }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">{{ $farmer->district }}, {{ $farmer->state }}</p>
                    </td>
                    <td class="px-10 py-8 text-center">
                        <div class="inline-flex items-center gap-3 px-4 py-2 bg-slate-50 rounded-full border border-slate-100">
                            <div class="w-2 h-2 rounded-full {{ $farmer->sustainability_score > 80 ? 'bg-emerald-500' : 'bg-amber-500' }}"></div>
                            <span class="text-[11px] font-black text-slate-700">{{ $farmer->sustainability_score }}%</span>
                        </div>
                    </td>
                    <td class="px-10 py-8">
                        @if($farmer->verification_status === 'verified')
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-full text-[9px] font-black uppercase tracking-widest">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                                Verified Node
                            </div>
                        @else
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-500 rounded-full text-[9px] font-black uppercase tracking-widest">
                                <div class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-pulse"></div>
                                Pending Sync
                            </div>
                        @endif
                    </td>
                    <td class="px-10 py-8 text-right">
                        <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all transform translate-x-4 group-hover:translate-x-0">
                            <a href="{{ route('admin.farmers.show', $farmer->id) }}" class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-emerald-600 hover:shadow-lg transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            <a href="{{ route('admin.farmers.edit', $farmer->id) }}" class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-amber-600 hover:shadow-lg transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.farmers.destroy', $farmer->id) }}" method="POST" onsubmit="return confirm('Erase identity node?')">
                                @csrf @method('DELETE')
                                <button class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-red-600 hover:shadow-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-10 py-10 bg-slate-50/50 border-t border-slate-100">
            {{ $farmers->links() }}
        </div>
    </div>
</div>

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #f0f4f2 0%, #e8efec 100%);
        min-height: 100vh;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Crop Distribution Chart
        const cropCtx = document.getElementById('cropChart').getContext('2d');
        new Chart(cropCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($stats['crop_distribution']->keys()) !!},
                datasets: [{
                    data: {!! json_encode($stats['crop_distribution']->values()) !!},
                    backgroundColor: ['#064e3b', '#059669', '#10b981', '#34d399', '#6ee7b7'],
                    borderWidth: 0,
                    borderRadius: 10,
                    spacing: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right', labels: { font: { weight: 'bold', size: 10 }, usePointStyle: true } },
                    title: { display: true, text: 'Crop Distribution Node', font: { weight: 'black', size: 12 }, align: 'start' }
                }
            }
        });

        // Registration Growth Chart
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($stats['registration_growth']->keys()) !!},
                datasets: [{
                    label: 'Sync Growth',
                    data: {!! json_encode($stats['registration_growth']->values()) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { display: false },
                    y: { display: false }
                },
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Node Synchronization Pulse', font: { weight: 'black', size: 12 }, align: 'start' }
                }
            }
        });

        // Realtime Listener
        if (typeof Echo !== 'undefined') {
            Echo.channel('farmer-registry')
                .listen('FarmerRegistered', (e) => {
                    // Show a toast or notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed bottom-10 right-10 bg-emerald-900 text-white px-8 py-4 rounded-2xl shadow-2xl z-50 animate-bounce flex items-center gap-4 border border-emerald-500/30';
                    notification.innerHTML = `
                        <div class="w-2 h-2 bg-emerald-400 rounded-full"></div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest">New Identity Node Sync</p>
                            <p class="text-sm font-bold">${e.name} (${e.unique_id})</p>
                        </div>
                    `;
                    document.body.appendChild(notification);
                    setTimeout(() => notification.remove(), 5000);
                });
        }
    });
</script>
@endpush
@endsection
