@extends('layouts.app')

@section('title', 'Notification Preferences')

@section('content')
<div class="container mx-auto max-w-4xl">
    <div class="mb-8">
        <a href="{{ url('/notifications') }}" class="text-agri-green font-bold text-sm hover:underline flex items-center gap-2 mb-2">
            &larr; Back to Notifications
        </a>
        <h1 class="text-2xl font-bold text-gray-800">🔧 Notification Preferences</h1>
        <p class="text-sm text-gray-500">Choose how and when you want to be notified.</p>
    </div>

    <form action="{{ route('notifications.savePreferences') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Left - Toggles -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800">Alert Types</h3>
                    </div>
                    <div class="p-0 divide-y divide-gray-50">
                        @php
                            $prefTypes = [
                                ['id' => 'scheme_deadline', 'label' => 'Scheme Deadline (7 days)', 'icon' => '⏳'],
                                ['id' => 'ndvi_drop', 'label' => 'NDVI Score Drop', 'icon' => '📊'],
                                ['id' => 'new_scheme', 'label' => 'New Scheme Match', 'icon' => '🌿'],
                                ['id' => 'land_expiry', 'label' => 'Land Document Expiry', 'icon' => '📋'],
                                ['id' => 'system_updates', 'label' => 'System Updates', 'icon' => '⚙️'],
                            ];
                        @endphp

                        <div class="grid grid-cols-12 px-6 py-3 bg-gray-50/50 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                            <div class="col-span-6">Notification Type</div>
                            <div class="col-span-3 text-center">In-App</div>
                            <div class="col-span-3 text-center">Email</div>
                        </div>

                        @foreach($prefTypes as $type)
                            <div class="grid grid-cols-12 px-6 py-4 items-center hover:bg-gray-50 transition-colors">
                                <div class="col-span-6 flex items-center gap-3">
                                    <span class="text-xl">{{ $type['icon'] }}</span>
                                    <span class="text-sm font-semibold text-gray-700">{{ $type['label'] }}</span>
                                </div>
                                <div class="col-span-3 flex justify-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="prefs[{{ $type['id'] }}][app]" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-agri-green"></div>
                                    </label>
                                </div>
                                <div class="col-span-3 flex justify-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="prefs[{{ $type['id'] }}][email]" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-agri-green"></div>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right - Settings -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email for Alerts</label>
                        <input type="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-agri-green focus:border-agri-green" readonly>
                        <p class="text-[10px] text-gray-400 mt-1 italic">Notifications will be sent to your account email.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Digest Frequency</label>
                        <div class="space-y-2">
                            @foreach(['Instant', 'Daily Summary', 'Weekly Summary'] as $freq)
                                <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                    <input type="radio" name="frequency" value="{{ strtolower($freq) }}" class="text-agri-green focus:ring-agri-green" {{ $freq === 'Instant' ? 'checked' : '' }}>
                                    <span class="text-sm font-medium text-gray-700">{{ $freq }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div x-data="{ quiet: true }">
                        <label class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Quiet Hours</span>
                            <label class="relative inline-flex items-center cursor-pointer scale-75">
                                <input type="checkbox" x-model="quiet" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-agri-green"></div>
                            </label>
                        </label>
                        <div class="grid grid-cols-2 gap-3" x-show="quiet" x-transition>
                            <div>
                                <label class="text-[10px] text-gray-400 font-bold uppercase">From</label>
                                <input type="time" value="22:00" class="w-full px-3 py-2 border border-gray-100 rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="text-[10px] text-gray-400 font-bold uppercase">To</label>
                                <input type="time" value="06:00" class="w-full px-3 py-2 border border-gray-100 rounded-lg text-sm">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-agri-green text-white font-bold rounded-xl hover:bg-agri-dark shadow-lg shadow-green-900/20 transition-all active:scale-95">
                        Save Preferences
                    </button>
                </div>

                <div class="bg-agri-dark p-6 rounded-xl text-white shadow-xl">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="bg-white/10 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-agri-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="font-bold text-sm">Need help?</h4>
                    </div>
                    <p class="text-xs text-gray-400 leading-relaxed">Adjusting these settings will change how the AI Advisor and NDVI monitoring system communicates with you.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
