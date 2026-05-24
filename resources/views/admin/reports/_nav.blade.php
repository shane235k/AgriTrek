@php
    $active = $active ?? 'farmers';
    $tabs = [
        'farmers' => ['route' => 'admin.reports.farmers', 'label' => 'Farmers'],
        'lands' => ['route' => 'admin.reports.lands', 'label' => 'Land records'],
        'schemes' => ['route' => 'admin.reports.schemes', 'label' => 'Schemes'],
        'clusters' => ['route' => 'admin.reports.clusters', 'label' => 'Trajectory clusters'],
    ];
@endphp
<nav class="flex flex-wrap gap-2 border-b border-agri-primary/10 pb-4 mb-6">
    @foreach($tabs as $key => $tab)
    <a href="{{ route($tab['route']) }}"
       class="px-4 py-2 rounded-full text-sm font-semibold transition
       {{ $active === $key ? 'bg-agri-primary text-white' : 'text-gray-600 hover:bg-agri-soft hover:text-agri-primary' }}">
        {{ $tab['label'] }}
    </a>
    @endforeach
</nav>
