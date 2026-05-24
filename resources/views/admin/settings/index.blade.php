@extends('layouts.admin')

@section('header_title', 'System Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Global Application Settings</h3>
        
        <form method="POST" action="{{ route('admin.settings.store') }}">
            @csrf
            
            <div class="space-y-6">
                <!-- App Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Application Name</label>
                    <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'AgriTrek' }}" class="w-full rounded-md border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200">
                    <p class="text-xs text-gray-500 mt-1">This will be displayed in the header and reports.</p>
                </div>

                <!-- Admin Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">System Admin Email</label>
                    <input type="email" name="admin_email" value="{{ $settings['admin_email'] ?? auth()->user()->email }}" class="w-full rounded-md border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200">
                    <p class="text-xs text-gray-500 mt-1">Receive system alerts and contact form submissions here.</p>
                </div>

                <!-- Default Scheme Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Default Scheme Enrollment Status</label>
                    <select name="default_scheme_status" class="w-full rounded-md border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200">
                        <option value="applied" {{ ($settings['default_scheme_status'] ?? '') == 'applied' ? 'selected' : '' }}>Applied (Pending Review)</option>
                        <option value="approved" {{ ($settings['default_scheme_status'] ?? '') == 'approved' ? 'selected' : '' }}>Auto-Approved</option>
                    </select>
                </div>

                <div class="pt-4 border-t">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded shadow transition duration-150">
                        Save Settings
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
