<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'AgriTrek')) - Dynamic Intelligence</title>

    <!-- Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        agri: {
                            primary: '#1a5c38',
                            neon: '#22c55e',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        body {
            background: linear-gradient(135deg, #f0f4f2 0%, #e8efec 100%);
            min-height: 100vh;
        }

        .sidebar-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(30px);
            border-right: 1px solid rgba(255, 255, 255, 0.5);
        }

        .active-link {
            background: linear-gradient(135deg, #1a5c38 0%, #22c55e 100%) !important;
            color: white !important;
            box-shadow: 0 15px 35px -5px rgba(26, 92, 56, 0.3) !important;
            transform: scale(1.05);
        }
        
        .active-link svg { color: white !important; }

        .floating-nav {
            box-shadow: 0 30px 60px -12px rgba(50, 50, 93, 0.1), 0 18px 36px -18px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="antialiased font-sans text-slate-900 particle-bg" x-data="{ collapsed: false }">

    <!-- DYNAMIC SIDEBAR -->
    <aside 
        class="fixed inset-y-6 left-6 z-50 flex flex-col sidebar-glass rounded-[40px] transition-all duration-700 ease-[cubic-bezier(0.34,1.56,0.64,1)] floating-nav"
        :class="collapsed ? 'w-24' : 'w-80'">
        
        <!-- Animated Brand -->
        <div class="h-32 flex flex-col items-center justify-center relative">
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-800 to-emerald-400 rounded-2xl flex items-center justify-center shadow-2xl animate-bounce-slow">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <p class="mt-4 text-[10px] font-black tracking-[0.4em] uppercase text-emerald-900" x-show="!collapsed">AgriVision AI</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-6 space-y-3 py-6 no-scrollbar">
            <div class="pb-4 px-6" x-show="!collapsed">
                <p class="text-[9px] font-black text-emerald-900/30 uppercase tracking-widest">Command Center</p>
            </div>

            <a href="{{ url('/dashboard') }}" class="flex items-center gap-5 px-6 py-5 rounded-[24px] transition-all duration-300 group {{ request()->is('dashboard*') ? 'active-link' : 'text-slate-400 hover:bg-emerald-50 hover:text-emerald-800' }}" :class="collapsed ? 'justify-center px-0' : ''">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="font-black text-[11px] uppercase tracking-widest" x-show="!collapsed">Dashboard</span>
            </a>

            <div class="pt-8 pb-4 px-6" x-show="!collapsed">
                <p class="text-[9px] font-black text-emerald-900/30 uppercase tracking-widest">Infrastructure</p>
            </div>

            <a href="{{ url('/farmers') }}" class="flex items-center gap-5 px-6 py-5 rounded-[24px] transition-all duration-300 text-slate-400 hover:bg-emerald-50 hover:text-emerald-800 {{ request()->is('farmers*') ? 'active-link' : '' }}" :class="collapsed ? 'justify-center px-0' : ''">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-black text-[11px] uppercase tracking-widest" x-show="!collapsed">Farmers</span>
            </a>

            <a href="{{ url('/lands') }}" class="flex items-center gap-5 px-6 py-5 rounded-[24px] transition-all duration-300 text-slate-400 hover:bg-emerald-50 hover:text-emerald-800 {{ request()->is('lands*') ? 'active-link' : '' }}" :class="collapsed ? 'justify-center px-0' : ''">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-black text-[11px] uppercase tracking-widest" x-show="!collapsed">Zones</span>
            </a>

            <div class="pt-8 pb-4 px-6" x-show="!collapsed">
                <p class="text-[9px] font-black text-emerald-900/30 uppercase tracking-widest">Neural Logic</p>
            </div>

            <a href="{{ url('/yield-predictor') }}" class="flex items-center gap-5 px-6 py-5 rounded-[24px] transition-all duration-300 text-slate-400 hover:bg-emerald-50 hover:text-emerald-800 {{ request()->is('yield-predictor*') ? 'active-link' : '' }}" :class="collapsed ? 'justify-center px-0' : ''">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span class="font-black text-[11px] uppercase tracking-widest" x-show="!collapsed">Predictor</span>
            </a>

            <a href="{{ url('/disease-intelligence') }}" class="flex items-center gap-5 px-6 py-5 rounded-[24px] transition-all duration-300 text-slate-400 hover:bg-emerald-50 hover:text-emerald-800 {{ request()->is('disease-intelligence*') ? 'active-link' : '' }}" :class="collapsed ? 'justify-center px-0' : ''">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span class="font-black text-[11px] uppercase tracking-widest" x-show="!collapsed">Outbreak</span>
            </a>
        </nav>

        <!-- Toggle -->
        <div class="p-8">
            <button @click="collapsed = !collapsed" class="w-full py-4 bg-emerald-50 rounded-[20px] flex items-center justify-center text-emerald-800 hover:bg-emerald-100 transition-all">
                <svg class="w-5 h-5 transition-transform duration-700" :class="collapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
            </button>
        </div>
    </aside>

    <!-- INTERACTIVE VIEWPORT -->
    <main class="transition-all duration-700" :class="collapsed ? 'pl-40' : 'pl-96'">
        <!-- Luminous Header -->
        <header class="h-28 flex items-center justify-between px-16 sticky top-0 z-40 bg-white/40 backdrop-blur-3xl">
            <div class="flex items-center gap-12 w-full max-w-2xl">
                <div class="flex items-center bg-white border border-white px-8 py-3.5 rounded-[24px] w-full shadow-[0_15px_40px_rgba(0,0,0,0.03)] focus-within:shadow-[0_20px_60px_rgba(34,197,94,0.1)] transition-all">
                    <svg class="w-5 h-5 text-slate-300 mr-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Neural Search Engine..." class="bg-transparent border-none focus:ring-0 text-[11px] font-black uppercase tracking-widest text-slate-800 w-full placeholder-slate-200">
                </div>
            </div>

            <div class="flex items-center gap-10">
                <!-- Profile -->
                <div class="flex items-center gap-5 bg-white border border-white p-1.5 pr-8 rounded-[24px] shadow-lg hover:scale-105 transition-all cursor-pointer">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-800 flex items-center justify-center font-black text-white text-xs">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="hidden xl:block">
                        <p class="text-[11px] font-black text-slate-900 uppercase tracking-widest leading-none">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-[9px] font-black text-emerald-600 uppercase tracking-[0.2em] mt-1">Operational Role</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Viewport -->
        <div class="px-16 pt-6 pb-20">
            @yield('content')
        </div>
    </main>

    <script>
        // Track mouse for card glow effects
        document.addEventListener('mousemove', e => {
            document.querySelectorAll('.card-glow-wrap').forEach(wrap => {
                const rect = wrap.getBoundingClientRect();
                wrap.style.setProperty('--x', `${e.clientX - rect.left}px`);
                wrap.style.setProperty('--y', `${e.clientY - rect.top}px`);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
