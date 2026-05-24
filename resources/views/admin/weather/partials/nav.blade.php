{{-- Weather module sub-navigation --}}
<nav class="flex flex-wrap gap-2 p-1.5 rounded-2xl bg-white/50 backdrop-blur-md border border-white/60 shadow-sm">
    @foreach([
        ['route' => 'admin.weather.dashboard', 'label' => 'Dashboard', 'icon' => '🌦️'],
        ['route' => 'admin.weather.districts', 'label' => 'Districts', 'icon' => '📍'],
        ['route' => 'admin.weather.analytics', 'label' => 'Analytics', 'icon' => '📊'],
        ['route' => 'admin.weather.alerts', 'label' => 'Alerts', 'icon' => '⚠️'],
        ['route' => 'admin.weather.history', 'label' => 'History', 'icon' => '📜'],
        ['route' => 'admin.weather.map', 'label' => 'Weather Map', 'icon' => '🗺️'],
    ] as $item)
    <a href="{{ route($item['route']) }}"
       class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs($item['route']) ? 'bg-emerald-600 text-white shadow-md' : 'text-gray-600 hover:bg-white/80' }}">
        <span>{{ $item['icon'] }}</span> {{ $item['label'] }}
    </a>
    @endforeach
</nav>
