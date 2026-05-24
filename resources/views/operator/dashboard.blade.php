<x-app-layout>
    <!-- Google Fonts & Custom Styling -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        .font-plus-jakarta {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-space-grotesk {
            font-family: 'Space Grotesk', sans-serif;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08);
        }
        .custom-scroll::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 99px;
        }
    </style>

    <div class="py-6 font-plus-jakarta bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Toast Notification -->
            @if(session('success'))
                <div class="flex items-center p-4 mb-4 text-emerald-800 border-l-4 border-l-emerald-500 rounded-2xl bg-emerald-50 shadow-sm animate-fade-in" role="alert">
                    <span class="text-xl mr-2">✓</span>
                    <div class="text-sm font-semibold">{{ session('success') }}</div>
                </div>
            @endif

            <!-- 1. Header Hero Panel -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gradient-to-r from-emerald-600 to-green-800 rounded-[32px] p-6 text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-16 -top-16 w-48 h-48 bg-white/5 rounded-full blur-2xl"></div>
                <div class="flex items-center space-x-4">
                    <div class="h-14 w-14 rounded-2xl bg-white/10 flex items-center justify-center text-2xl border border-white/20">
                        🛰️
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-200 font-space-grotesk">Operator Network Node</span>
                        </div>
                        <h2 class="text-2xl font-extrabold tracking-tight mt-0.5 font-space-grotesk">Operator Console & Registry</h2>
                    </div>
                </div>
                <div>
                    <a href="{{ route('operator.farmers.create') }}" class="flex items-center space-x-2 bg-white hover:bg-emerald-50 text-emerald-800 font-bold py-2.5 px-5 rounded-2xl shadow transition-all duration-200 hover:-translate-y-0.5">
                        ➕ <span>Onboard Farmer</span>
                    </a>
                </div>
            </div>

            <!-- 2. Interactive Operator Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat 1: Total Onboarded -->
                <div class="glass-panel rounded-3xl p-5 shadow-sm hover-lift border-l-4 border-l-emerald-500 flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Onboarded Farmers</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 tracking-tight mt-1 font-space-grotesk">{{ $farmers->count() }}</h3>
                    </div>
                    <div class="p-3 bg-emerald-500/10 text-emerald-600 rounded-2xl text-2xl">👨‍🌾</div>
                </div>

                <!-- Stat 2: Total Plots -->
                <div class="glass-panel rounded-3xl p-5 shadow-sm hover-lift border-l-4 border-l-blue-500 flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Managed Land Plots</p>
                        <h3 class="text-3xl font-extrabold text-gray-800 tracking-tight mt-1 font-space-grotesk">{{ $totalLands }}</h3>
                    </div>
                    <div class="p-3 bg-blue-500/10 text-blue-600 rounded-2xl text-2xl">🗺️</div>
                </div>

                <!-- Stat 3: Operations Efficiency -->
                <div class="glass-panel rounded-3xl p-5 shadow-sm hover-lift border-l-4 border-l-amber-500 flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">System Operations Status</p>
                        <h3 class="text-xl font-extrabold text-amber-700 tracking-tight mt-2 font-space-grotesk">100% Synchronized</h3>
                    </div>
                    <div class="p-3 bg-amber-500/10 text-amber-600 rounded-2xl text-2xl">🛡️</div>
                </div>
            </div>

            <!-- 3. Farmers Directory Data Console -->
            <div class="glass-panel rounded-[32px] shadow-sm overflow-hidden border border-gray-100 bg-white">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 tracking-tight">Active Farmers Registry</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Manage digital profile parameters, coordinate schemes, and attach spatial records.</p>
                    </div>
                </div>

                <div class="overflow-x-auto custom-scroll">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/70">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Farmer Name & ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Contact Number</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Village / Region</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Registered Lands</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Enrolled Schemes</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Actions Matrix</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($farmers as $farmer)
                            <tr class="hover:bg-emerald-50/10 transition duration-150 group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-10 w-10 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-800 font-bold flex items-center justify-center flex-shrink-0">
                                            {{ substr($farmer->full_name ?? $farmer->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-gray-800">{{ $farmer->full_name ?? $farmer->name }}</h4>
                                            <p class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $farmer->unique_farmer_id ?? 'AGT-ID-PENDING' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-semibold font-mono">
                                    {{ $farmer->phone }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200/50">
                                        📍 {{ $farmer->village ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                        {{ $farmer->lands->count() }} Land Plots
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex flex-col gap-1 max-w-[200px]">
                                        @forelse($farmer->schemes as $scheme)
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 truncate inline-block" title="{{ $scheme->scheme_name }}">
                                                📜 {{ $scheme->scheme_name }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-gray-400 italic">No schemes enrolled</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold space-x-2">
                                    <a href="{{ route('operator.lands.create', $farmer->id) }}" class="inline-flex items-center space-x-1 text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-xl border border-blue-200 transition">
                                        <span>➕</span> <span>Add Land</span>
                                    </a>
                                    <a href="{{ route('operator.schemes.enroll', $farmer->id) }}" class="inline-flex items-center space-x-1 text-purple-600 hover:text-purple-800 bg-purple-50 hover:bg-purple-100 px-3 py-1.5 rounded-xl border border-purple-200 transition">
                                        <span>📜</span> <span>Enroll Scheme</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <span class="text-3xl">📭</span>
                                        <p class="text-sm font-semibold">No farmers onboarded yet.</p>
                                        <p class="text-xs text-gray-400">Click "+ Onboard Farmer" to register your first record.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
