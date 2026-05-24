@if(session('success') || session('error'))
<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" class="fixed top-20 right-6 z-50">
    <div x-show="show" x-transition class="px-5 py-3 rounded-xl text-white text-sm font-semibold shadow-2xl {{ session('success') ? 'bg-emerald-600' : 'bg-rose-600' }}">
        {{ session('success') ?? session('error') }}
    </div>
</div>
@endif
