<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriTrek | @yield('header_title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .hero-pattern {
            background-color: #f9fcf8;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231a5c38' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
    @stack('styles')
</head>
<body class="bg-agri-light text-gray-800 font-sans antialiased hero-pattern" x-data="{ sidebarOpen: window.innerWidth >= 768 }">

    <div class="flex min-h-screen">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-agri-dark/40 z-20 md:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               class="fixed md:sticky top-0 left-0 z-30 h-screen w-64 shrink-0 bg-white border-r border-agri-primary/10 flex flex-col transition-transform duration-300">
            <div class="h-16 flex items-center gap-2 px-5 border-b border-agri-primary/10">
                <svg class="w-8 h-8 text-agri-primary shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                <span class="font-heading font-bold text-xl text-agri-dark">Agri<span class="text-agri-primary">Trek</span></span>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'icon' => 'farm', 'label' => 'My Farm Console', 'roles' => ['farmer']],
                        ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard', 'roles' => ['admin']],
                        ['route' => 'admin.farmers.index', 'icon' => 'farmers', 'label' => 'Farmers', 'roles' => ['admin']],
                        ['route' => 'admin.lands.index', 'icon' => 'lands', 'label' => 'Land Records', 'roles' => ['admin']],
                        ['route' => 'admin.schemes.index', 'icon' => 'schemes', 'label' => 'Govt Schemes', 'roles' => ['admin']],
                        ['route' => 'admin.map.index', 'icon' => 'map', 'label' => 'Aerial Map', 'roles' => ['admin']],
                        ['route' => 'admin.trajectory.index', 'icon' => 'trajectory', 'label' => 'Trajectory Clusters', 'roles' => ['admin']],
                        ['route' => 'admin.reports.farmers', 'icon' => 'reports', 'label' => 'Reports Engine', 'roles' => ['admin']],
                    ];
                    $userRole = strtolower(auth()->user()->role ?? 'farmer');
                    $navItems = array_filter($navItems, fn ($item) => in_array($userRole, $item['roles'] ?? ['admin'], true));
                    $navClass = fn ($route) => request()->routeIs($route.'*')
                        ? 'bg-agri-primary text-white shadow-sm'
                        : 'text-gray-600 hover:bg-agri-soft hover:text-agri-primary';
                @endphp

                @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $navClass($item['route']) }}">
                    <x-nav-icon :name="$item['icon']" class="w-5 h-5 shrink-0" />
                    <span>{{ $item['label'] }}</span>
                </a>
                @endforeach

                @if(auth()->user()->role === 'admin')
                <p class="px-3 pt-6 pb-2 text-[10px] font-bold uppercase tracking-wider text-gray-400">Admin tools</p>
                @foreach([
                    ['route' => 'admin.activity-logs.index', 'icon' => 'activity', 'label' => 'Activity Logs'],
                    ['route' => 'admin.settings.index', 'icon' => 'settings', 'label' => 'Settings'],
                    ['route' => 'admin.users.index', 'icon' => 'users', 'label' => 'Security & Users'],
                    ['route' => 'admin.messages.index', 'icon' => 'messages', 'label' => 'Contact Messages'],
                ] as $tool)
                <a href="{{ route($tool['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $navClass($tool['route']) }}">
                    <x-nav-icon :name="$tool['icon']" class="w-5 h-5 shrink-0" />
                    <span>{{ $tool['label'] }}</span>
                </a>
                @endforeach
                @endif
            </nav>

            <div class="p-4 border-t border-agri-primary/10">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full bg-agri-primary text-white flex items-center justify-center font-semibold text-sm shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-agri-dark truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            <header class="sticky top-0 z-10 bg-white/95 backdrop-blur-md border-b border-agri-primary/10 px-4 md:px-6 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" id="sidebar-toggle" @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-lg text-gray-500 hover:bg-agri-soft">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="text-sm text-gray-500 hidden sm:block">
                        <span class="text-agri-primary font-medium">AgriTrek</span>
                        <span class="mx-1">/</span>
                        <span class="text-agri-dark font-semibold">@yield('header_title')</span>
                    </div>
                </div>
                <div class="flex items-center gap-3" x-data="{ openNotifications: false, openProfile: false }">
                    @php $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('read', false)->count(); @endphp
                    <div class="relative">
                        <button type="button" @click="openNotifications = !openNotifications" class="relative p-2 rounded-lg text-gray-500 hover:bg-agri-soft hover:text-agri-primary">
                            <x-nav-icon name="bell" class="w-5 h-5" />
                            @if($unreadCount > 0)<span class="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full"></span>@endif
                        </button>
                        <div x-show="openNotifications" x-cloak @click.away="openNotifications = false" class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-lg border border-gray-100 z-50">
                            <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
                                <h3 class="text-sm font-bold text-agri-dark">Notifications</h3>
                                @if($unreadCount > 0)
                                <form method="POST" action="{{ route('admin.notifications.markAllRead') }}">@csrf
                                    <button type="submit" class="text-xs text-agri-primary font-semibold">Mark all read</button>
                                </form>
                                @endif
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse(\App\Models\Notification::where('user_id', auth()->id())->latest()->take(5)->get() as $notification)
                                <div class="px-4 py-3 border-b border-gray-50 text-sm {{ !$notification->read ? 'bg-agri-soft/40' : '' }}">
                                    <p class="font-semibold text-agri-dark">{{ $notification->title }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $notification->message }}</p>
                                </div>
                                @empty
                                <p class="px-4 py-6 text-sm text-gray-400 text-center">No notifications</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <button type="button" @click="openProfile = !openProfile" class="flex items-center gap-2 text-sm font-semibold text-agri-dark">
                            <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="openProfile" x-cloak @click.away="openProfile = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-agri-soft">Edit profile</a>
                            <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-agri-soft">Public site</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="px-4 md:px-6 py-4">
                <h1 class="text-2xl font-heading font-bold text-agri-dark">@yield('header_title')</h1>
            </div>

            <main class="flex-1 px-4 md:px-6 pb-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                <div class="mb-4 rounded-xl border border-agri-primary/20 bg-agri-soft px-4 py-3 text-sm text-agri-primary">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('table:not(.no-wrap)').forEach(function (table) {
                if (table.parentElement?.classList.contains('table-responsive')) return;
                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive overflow-x-auto w-full rounded-xl border border-agri-primary/10 bg-white mb-4';
                table.parentNode.insertBefore(wrapper, table);
                wrapper.appendChild(table);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
