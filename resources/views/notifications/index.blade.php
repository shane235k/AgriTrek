@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container mx-auto" x-data="{ selected: [] }">
    <!-- Top Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">🔔 Notifications</h1>
            <p class="text-sm text-gray-500 mt-1">Stay updated with your farm alerts and system messages.</p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('notifications.markAllRead') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-agri-green text-agri-green text-sm font-semibold rounded-lg hover:bg-green-50 transition-colors">
                    Mark All Read
                </button>
            </form>
            <form action="{{ route('notifications.deleteRead') }}" method="POST" onsubmit="return confirm('Delete all read notifications?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-white border border-red-500 text-red-500 text-sm font-semibold rounded-lg hover:bg-red-50 transition-colors">
                    Delete All Read
                </button>
            </form>
            <a href="{{ url('/notifications/preferences') }}" class="p-2 text-gray-500 hover:text-agri-green transition-colors" title="Preferences">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-agri-green flex items-center space-x-4" data-aos="fade-up">
            <div class="bg-green-100 p-3 rounded-lg text-agri-green">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Notifications</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalCount }}</p>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-red-500 flex items-center space-x-4" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-red-100 p-3 rounded-lg text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Unread Alerts</p>
                <p class="text-2xl font-bold text-gray-800">{{ $unreadCount }}</p>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-agri-gold flex items-center space-x-4" data-aos="fade-up" data-aos-delay="200">
            <div class="bg-yellow-100 p-3 rounded-lg text-agri-gold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">This Week</p>
                <p class="text-2xl font-bold text-gray-800">{{ $thisWeekCount }}</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-2 rounded-xl shadow-sm mb-6 flex flex-wrap gap-2">
        @php
            $filters = [
                'all' => 'All',
                'scheme' => '🌿 Scheme',
                'ndvi' => '📊 NDVI Alert',
                'system' => '⚙️ System',
                'read' => '✅ Read',
                'unread' => '🔵 Unread'
            ];
            $currentFilter = request('filter', 'all');
        @endphp
        @foreach($filters as $key => $label)
            <a href="{{ request()->fullUrlWithQuery(['filter' => $key]) }}" 
               class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $currentFilter === $key ? 'bg-agri-green text-white shadow-md' : 'text-gray-600 hover:bg-gray-100' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Notification List -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
        @forelse($notifications as $notification)
            <div class="group flex items-start p-4 hover:bg-gray-50 transition-colors border-b border-gray-50 {{ !$notification->read ? 'bg-green-50/30 border-l-4 border-agri-green' : '' }}" data-aos="fade-up">
                <!-- Checkbox -->
                <div class="pt-1 pr-4">
                    <input type="checkbox" value="{{ $notification->id }}" x-model="selected" class="rounded border-gray-300 text-agri-green focus:ring-agri-green">
                </div>

                <!-- Icon -->
                <div class="flex-shrink-0 mr-4">
                    @php
                        $iconClass = match($notification->type) {
                            'scheme' => 'bg-green-100 text-green-600',
                            'ndvi' => 'bg-red-100 text-red-600',
                            'deadline' => 'bg-yellow-100 text-agri-gold',
                            default => 'bg-gray-100 text-gray-600'
                        };
                        $icon = match($notification->type) {
                            'scheme' => '🌿',
                            'ndvi' => '📊',
                            'deadline' => '⏳',
                            default => '🔔'
                        };
                    @endphp
                    <div class="w-10 h-10 {{ $iconClass }} rounded-full flex items-center justify-center text-lg">
                        {{ $icon }}
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0 pr-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-800">{{ $notification->title }}</h3>
                        <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                    @if($notification->link)
                        <a href="{{ $notification->link }}" class="inline-flex items-center mt-2 text-xs font-bold text-agri-green hover:underline">
                            View Details &rarr;
                        </a>
                    @endif
                </div>

                <!-- Actions -->
                <div class="flex items-center space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    @if(!$notification->read)
                        <form action="{{ route('notifications.mark-read', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-agri-green transition-colors" title="Mark Read">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Delete this notification?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 transition-colors" title="Delete">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-20 text-center">
                <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-4xl">🎉</span>
                </div>
                <h3 class="text-lg font-bold text-gray-800">No notifications here!</h3>
                <p class="text-gray-500">You're all caught up with your alerts.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>

    <!-- Bulk Action Bar -->
    <div x-show="selected.length > 0" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         class="fixed bottom-8 left-1/2 transform -translate-x-1/2 z-50 bg-gray-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-6 border border-white/10">
        <span class="text-sm font-bold"><span x-text="selected.length"></span> Selected</span>
        <div class="h-4 w-px bg-white/20"></div>
        <div class="flex items-center space-x-4">
            <button class="text-sm font-semibold hover:text-agri-gold transition-colors">Mark as Read</button>
            <button class="text-sm font-semibold hover:text-red-400 transition-colors">Delete Selected</button>
        </div>
        <button @click="selected = []" class="text-white/50 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
</div>
@endsection
