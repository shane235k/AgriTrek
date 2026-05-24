@extends('layouts.admin')

@section('header_title', 'Farmer Console')

@section('content')
<!-- Google Fonts & Custom Styling -->
@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<style>
    .font-plus-jakarta {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .font-space-grotesk {
        font-family: 'Space Grotesk', sans-serif;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
    .concentric-donut {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .radar-pulse {
        position: relative;
    }
    .radar-pulse::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: inherit;
        border-radius: 50%;
        animation: radar-ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
    }
    @keyframes radar-ping {
        75%, 100% {
            transform: scale(2.5);
            opacity: 0;
        }
    }
    .custom-scroll::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 99px;
    }
</style>
@endpush

<div class="max-w-7xl mx-auto space-y-6" x-data="farmerConsole(@js($alpineConfig))">

    <!-- Export Overlay Screen compiling simulator -->
    <div x-show="isExporting" style="display: none;" class="fixed inset-0 bg-black/60 backdrop-blur-md z-50 flex items-center justify-center text-white">
        <div class="text-center space-y-4">
            <svg class="w-10 h-10 animate-spin text-agri-primary mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            <h3 class="text-lg font-bold font-space-grotesk tracking-wide">Compiling Farmland Telemetry & Yield Report...</h3>
            <p class="text-xs text-gray-300">Synchronizing database indices with localized map scans.</p>
        </div>
    </div>

    <!-- Interactive Add Task Modal Popup -->
    <div x-show="showNewTaskModal" style="display: none;" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <form action="{{ route('farmer.tasks.store') }}" method="POST" class="bg-white rounded-[32px] p-6 max-w-sm w-full border border-gray-100 shadow-2xl relative" @click.away="showNewTaskModal = false">
            @csrf
            <button type="button" @click="showNewTaskModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            <h3 class="text-sm font-extrabold text-gray-800 tracking-tight font-space-grotesk mb-4 flex items-center gap-1.5">
                Create New Task Node
            </h3>
            
            <div class="space-y-3">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Task Name</label>
                    <input type="text" name="title" required placeholder="e.g. Apply Pest Control" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Assigned To</label>
                    <input type="text" name="assigned_to" placeholder="e.g. Self or worker name" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Detailed Description</label>
                    <textarea name="description" placeholder="Provide detailed steps or notes for this task node..." class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500 min-h-[60px]"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Due Date</label>
                        <input type="date" name="due_date" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Status</label>
                        <select name="status" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-2.5 rounded-xl shadow-sm mt-3">
                    Add Task Node
                </button>
            </div>
        </form>
    </div>

    <!-- Task Details Modal -->
    <div x-show="showTaskDetailsModal" x-cloak style="display: none;" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-[32px] p-6 max-w-md w-full border border-gray-100 shadow-2xl relative" @click.away="showTaskDetailsModal = false">
            <button type="button" @click="showTaskDetailsModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            <h3 class="text-sm font-extrabold text-gray-800 tracking-tight font-space-grotesk mb-4 flex items-center gap-1.5">
                Task Node Details
            </h3>
            
            <template x-if="selectedTask">
                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Task Name</label>
                        <p class="text-xs font-bold text-gray-800" x-text="selectedTask.name"></p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Assigned To</label>
                        <p class="text-xs font-semibold text-gray-600" x-text="selectedTask.assignee"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Due Date</label>
                            <p class="text-xs text-gray-600 font-mono" x-text="selectedTask.date"></p>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Current Status</label>
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase" 
                                      :class="selectedTask.status === 'pending' ? 'bg-amber-100 text-amber-700' : 
                                              (selectedTask.status === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700')"
                                      x-text="selectedTask.status">
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Description</label>
                        <p class="text-xs text-gray-600 bg-gray-50 p-3 rounded-xl border border-gray-100 leading-relaxed font-medium" 
                           x-text="selectedTask.description ? selectedTask.description : 'No description provided for this task node.'"></p>
                    </div>
                    
                    <div class="pt-2 border-t border-gray-100">
                        <label class="text-[10px] font-bold text-gray-400 uppercase block mb-2">Update Task Status</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button @click="updateTaskStatus('pending')" 
                                    :disabled="savingTaskStatus"
                                    class="bg-amber-100 hover:bg-amber-200 text-amber-800 text-[10px] font-bold py-2 rounded-xl border border-amber-200/50 transition">
                                Set Pending
                            </button>
                            <button @click="updateTaskStatus('approved')" 
                                    :disabled="savingTaskStatus"
                                    class="bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[10px] font-bold py-2 rounded-xl border border-emerald-200/50 transition">
                                Set Approved
                            </button>
                            <button @click="updateTaskStatus('cancelled')" 
                                    :disabled="savingTaskStatus"
                                    class="bg-rose-100 hover:bg-rose-200 text-rose-800 text-[10px] font-bold py-2 rounded-xl border border-rose-200/50 transition">
                                Set Cancelled
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- 1. Register Land Modal -->
    <div x-show="showRegisterLandModal" x-cloak class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto" style="display: none;">
        <form action="{{ route('farmer.lands.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-[32px] p-6 max-w-lg w-full border border-gray-100 shadow-2xl relative my-8" @click.away="showRegisterLandModal = false">
            @csrf
            <button type="button" @click="showRegisterLandModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            <h3 class="text-sm font-extrabold text-gray-800 tracking-tight font-space-grotesk mb-4 flex items-center gap-1.5">
                Register New Land Plot
            </h3>
            
            <div class="space-y-4 max-h-[75vh] overflow-y-auto pr-2 custom-scroll">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Khasra Number / Plot Code</label>
                        <input type="text" name="khasra_number" required placeholder="e.g. K-412" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Area (Acres)</label>
                        <input type="number" step="0.01" name="area_in_acres" required placeholder="e.g. 3.5" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Land Type</label>
                        <select name="land_type" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                            <option value="irrigated">Irrigated</option>
                            <option value="non-irrigated">Non-Irrigated</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Soil Type</label>
                        <input type="text" name="soil_type" required placeholder="e.g. Clay Loam" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Irrigation System</label>
                        <select name="irrigation_type" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                            <option value="Drip">Drip Irrigation</option>
                            <option value="Sprinkler">Sprinkler</option>
                            <option value="Canal">Canal</option>
                            <option value="Borewell">Borewell</option>
                            <option value="Rainfed">Rainfed</option>
                        </select>
                    </div>

                <!-- Descriptive Crops Fields -->
                <div class="bg-emerald-50/50 p-3 rounded-2xl border border-emerald-100/50 space-y-3">
                    <p class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Crop Details Registry</p>
                        <div class="space-y-1">
                            <label class="text-[9px] font-bold text-gray-500 uppercase">How many crop types</label>
                            <input type="number" name="crop_count" min="1" value="1" required class="w-full bg-white border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                        </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-bold text-gray-500 uppercase">Exact Crops (comma separated)</label>
                        <input type="text" name="exact_crops" required placeholder="e.g. Wheat, Potatoes, Mustard" class="w-full bg-white border border-gray-200 rounded-xl py-2.5 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <!-- Plot Image Field -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Land Plot Reference Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-1.5 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                </div>

                <!-- Interactive Leaflet Map for Coordinates -->
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase block">Map Location Picker (Click to drop pin)</label>
                    <div id="register-land-map" style="height: 180px; width: 100%; z-index: 1;" class="rounded-xl border border-gray-200 mt-1 mb-2 bg-gray-100"></div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Survey Number</label>
                        <input type="text" name="survey_number" placeholder="Optional" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Latitude</label>
                        <input type="number" step="0.000001" name="latitude" id="reg-latitude" placeholder="e.g. 31.256" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Longitude</label>
                        <input type="number" step="0.000001" name="longitude" id="reg-longitude" placeholder="e.g. 77.102" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                </div>

                <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider pt-1">Initial soil metrics (powers NDVI &amp; disease AI)</p>
                <div class="grid grid-cols-4 gap-2">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Moisture %</label>
                        <input type="number" name="moisture_level" min="0" max="100" value="55" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">N ppm</label>
                        <input type="number" name="nitrogen_level" min="0" max="200" value="45" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">P ppm</label>
                        <input type="number" name="phosphorus_level" min="0" max="200" value="40" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">K ppm</label>
                        <input type="number" name="potassium_level" min="0" max="200" value="38" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-3 rounded-xl shadow-sm mt-3">
                    Register Farmland Plot
                </button>
            </div>
        </form>
    </div>


    <!-- 2. Soil Telemetry Modal -->
    <div x-show="showTelemetryModal" style="display: none;" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <form action="{{ route('farmer.telemetries.store') }}" method="POST" class="bg-white rounded-[32px] p-6 max-w-md w-full border border-gray-100 shadow-2xl relative" @click.away="showTelemetryModal = false">
            @csrf
            <button type="button" @click="showTelemetryModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            <h3 class="text-sm font-extrabold text-gray-800 tracking-tight font-space-grotesk mb-4 flex items-center gap-1.5">
                Log Soil Telemetry Metrics
            </h3>
            
            <div class="space-y-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Target Land Plot</label>
                    <select name="land_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                        @foreach($farmer->lands as $land)
                            <option value="{{ $land->id }}">Land {{ $land->khasra_number }} ({{ $land->current_crop }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nitrogen (N) ppm</label>
                        <input type="number" name="nitrogen_level" min="0" max="200" required placeholder="e.g. 50" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Phosphorus (P) ppm</label>
                        <input type="number" name="phosphorus_level" min="0" max="200" required placeholder="e.g. 40" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Potassium (K) ppm</label>
                        <input type="number" name="potassium_level" min="0" max="200" required placeholder="e.g. 60" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Moisture Level (%)</label>
                        <input type="number" name="moisture_level" min="0" max="100" required placeholder="e.g. 65" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Pesticide Usage</label>
                        <select name="pesticide_use" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                            <option value="None">None (Organic)</option>
                            <option value="Low">Low</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Planting Date</label>
                    <input type="date" name="planting_date" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-3 rounded-xl shadow-sm mt-3">
                    Log Telemetry Node
                </button>
            </div>
        </form>
    </div>

    <!-- 3. Record Harvest Modal -->
    <div x-show="showHarvestModal" style="display: none;" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <form action="{{ route('farmer.harvests.store') }}" method="POST" class="bg-white rounded-[32px] p-6 max-w-md w-full border border-gray-100 shadow-2xl relative" @click.away="showHarvestModal = false">
            @csrf
            <button type="button" @click="showHarvestModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
            <h3 class="text-sm font-extrabold text-gray-800 tracking-tight font-space-grotesk mb-4 flex items-center gap-1.5">
                Record Crop Harvest
            </h3>
            
            <div class="space-y-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Target Land Plot</label>
                    <select name="land_id" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                        @foreach($farmer->lands as $land)
                            <option value="{{ $land->id }}">Land {{ $land->khasra_number }} ({{ $land->current_crop }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Crop Harvested</label>
                    <select name="crop_name" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                        @foreach($farmerCrops as $crop)
                            <option value="{{ $crop }}">{{ $crop }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Yield (Metric Tons)</label>
                        <input type="number" name="tons_harvested" required placeholder="e.g. 15" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Revenue Generated (INR)</label>
                        <input type="number" name="revenue" required placeholder="e.g. 45000" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Harvest Date</label>
                    <input type="date" name="harvest_date" required class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2 px-3 text-xs text-gray-600 focus:outline-none focus:border-emerald-500">
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-3 rounded-xl shadow-sm mt-3">
                    Record Harvest Entry
                </button>
            </div>
        </form>
    </div>
    
    @if($farmer->lands->isEmpty())
    <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 rounded-[32px] p-6 mb-6 border border-emerald-500/20 shadow-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-emerald-500/10 via-transparent to-transparent"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6 z-10">
            <div class="space-y-2">
                <span class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                    Setup Required
                </span>
                <h2 class="text-xl font-extrabold text-white tracking-tight font-space-grotesk mt-2">Register Your First Farmland Plot</h2>
                <p class="text-emerald-200/70 text-xs max-w-2xl leading-relaxed">
                    To start tracking soil nutrition (N-P-K levels), analyzing telemetry, receiving autonomous disease alerts, and monitoring your crop yield production curves, register your land details.
                </p>
            </div>
            <button type="button" @click="openRegisterLand()" class="bg-gradient-to-r from-emerald-400 to-teal-400 hover:from-emerald-300 hover:to-teal-300 text-slate-900 font-extrabold text-xs px-6 py-3.5 rounded-2xl shadow-[0_0_20px_rgba(16,185,129,0.3)] transition transform hover:-translate-y-0.5 whitespace-nowrap">
                Register Land Plot
            </button>
        </div>
    </div>
    @endif
    
    @if($diseaseSuggestions)
    <div class="bg-amber-50 border border-amber-200/80 rounded-2xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-amber-800">Disease AI — suggested inputs from your land</p>
            <p class="text-xs text-amber-900/80 mt-1">
                Crop: <strong>{{ $diseaseSuggestions['crop_type'] }}</strong> ·
                NDVI: <strong>{{ $diseaseSuggestions['ndvi_score'] }}</strong> ·
                Humidity: <strong>{{ $diseaseSuggestions['humidity'] }}%</strong> ·
                Temp: <strong>{{ $diseaseSuggestions['temperature'] }}°C</strong>
            </p>
        </div>
        <p class="text-[10px] text-amber-800/70 shrink-0">Used by admin Disease Intelligence when you log telemetry.</p>
    </div>
    @endif

    <!-- 2. INTEGRATED CONSOLE SWITCHER & USER GREETING -->
    <div class="bg-white rounded-[24px] p-4 mb-6 shadow-sm border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="h-10 w-10 rounded-2xl bg-agri-primary flex items-center justify-center text-white shadow-sm">
                <x-nav-icon name="farm" class="w-5 h-5" />
            </div>
            <div>
                <h2 class="text-sm font-extrabold text-gray-900 leading-tight">AgriTrek Integrated Console</h2>
                <p class="text-xs text-gray-400">Welcome, <strong class="text-emerald-700 font-bold">{{ $farmer->full_name }}</strong> (ID: {{ $farmer->unique_farmer_id }})</p>
            </div>
        </div>
        
        <div class="bg-gray-100/80 p-1 rounded-2xl flex items-center space-x-1 border border-gray-200/50">
            <button @click="currentTab = 'production'" 
                    :class="currentTab === 'production' ? 'bg-white text-emerald-800 shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center space-x-1.5">
                <span>Production Overview</span>
            </button>
            <button @click="currentTab = 'telemetry'" 
                    :class="currentTab === 'telemetry' ? 'bg-white text-emerald-800 shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center space-x-1.5">
                <span>Farmland Sat-Map</span>
            </button>
            <button @click="currentTab = 'tasks'" 
                    :class="currentTab === 'tasks' ? 'bg-white text-emerald-800 shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center space-x-1.5">
                <span>Task Management</span>
            </button>
            <button @click="currentTab = 'schemes'" 
                    :class="currentTab === 'schemes' ? 'bg-white text-emerald-800 shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center space-x-1.5">
                <span>Govt Schemes</span>
            </button>
        </div>
    </div>

    <!-- ========================================== TAB A: PRODUCTION OVERVIEW (IMAGE 2) ========================================== -->
    <div x-show="currentTab === 'production'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
        <div class="bg-white rounded-[32px] p-6 shadow-xl border border-gray-100/80 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900 font-space-grotesk">Dashboard</h1>
                    <p class="text-xs text-gray-400 mt-0.5">Optimize Your Farm Operations with Real-Time Insights</p>
                </div>
                <div class="flex items-center space-x-3">
                    <!-- Dynamic Month selector dropdown -->
                    <div class="relative">
                        <button @click="openMonth = !openMonth" class="bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-semibold px-4 py-2 rounded-xl border border-gray-200/50 flex items-center space-x-1">
                            <span>📅</span> <span x-text="selectedMonth"></span>
                        </button>
                        <div x-show="openMonth" @click.away="openMonth = false" style="display: none;" class="absolute right-0 mt-1 w-32 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-50">
                            <a @click="selectedMonth = 'Oct, 2024'; openMonth = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">Oct, 2024</a>
                            <a @click="selectedMonth = 'Nov, 2024'; openMonth = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-bold">Nov, 2024</a>
                            <a @click="selectedMonth = 'Dec, 2024'; openMonth = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer">Dec, 2024</a>
                        </div>
                    </div>
                    <button @click="triggerExport()" class="bg-[#10b981] hover:bg-[#059669] text-white text-xs font-bold px-4 py-2 rounded-xl flex items-center space-x-1.5 shadow-sm shadow-emerald-500/10 transition">
                        <span>Export Report</span>
                    </button>
                </div>
            </div>

            <!-- Top Row Widgets: Weather, Production Overview Gauge, stats -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- 1. Weather Widget with interactive C/F toggle -->
                <div class="bg-white rounded-3xl p-5 border border-agri-primary/10 shadow-sm flex flex-col justify-between min-h-[14rem] relative overflow-hidden">
                    <div class="flex justify-between items-start">
                        <span class="bg-agri-soft text-agri-primary text-[10px] font-bold px-3 py-1 rounded-full border border-agri-primary/10">
                            📍 {{ $farmer->village }}, {{ $farmer->district }}
                            @if(($weatherSource ?? '') === 'gps')<span class="ml-1 opacity-70">· Live GPS</span>@elseif(($weatherSource ?? '') === 'district')<span class="ml-1 opacity-70">· District</span>@endif
                        </span>
                        <!-- Interactive C / F Toggle -->
                        <div class="bg-gray-100 p-0.5 rounded-lg flex text-[10px] font-bold cursor-pointer transition select-none" @click="weatherUnit = (weatherUnit === 'C' ? 'F' : 'C')">
                            <span :class="weatherUnit === 'C' ? 'bg-emerald-500 text-white shadow-sm' : 'text-gray-400'" class="px-2.5 py-0.5 rounded-md transition">C</span>
                            <span :class="weatherUnit === 'F' ? 'bg-emerald-500 text-white shadow-sm' : 'text-gray-400'" class="px-2.5 py-0.5 rounded-md transition">F</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">{{ now()->format('l') }}</p>
                            <p class="text-[10px] text-gray-500 font-medium">{{ now()->format('d M, Y') }}</p>
                            @if($weather->temperature !== null)
                            <h3 class="text-4xl font-extrabold text-agri-dark tracking-tighter font-heading mt-2" x-text="weatherUnit === 'C' ? '{{ round($weather->temperature, 1) }}° C' : '{{ round($weather->temperature * 9/5 + 32) }}° F'"></h3>
                            <p class="text-[10px] text-gray-500 font-medium mt-1">
                                Humidity {{ $weather->humidity ?? '—' }}% · Wind {{ isset($weather->wind_speed) ? round($weather->wind_speed) : '—' }} km/h
                            </p>
                            @else
                            <h3 class="text-lg font-bold text-agri-dark mt-2">Weather unavailable</h3>
                            <p class="text-xs text-gray-500 mt-1">Complete profile setup with map pin for live OpenWeather data.</p>
                            @endif
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="text-6xl animate-pulse">{{ $weather->weather_icon }}</span>
                            <p class="text-xs font-bold text-agri-primary mt-2">{{ $weather->condition ?? '—' }}</p>
                            @if(isset($weather->rain_probability))
                            <p class="text-[10px] text-gray-500 font-medium">Rain chance {{ round($weather->rain_probability) }}%</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. Production Overview Half-Donut Widget -->
                <div class="bg-gray-50/50 rounded-3xl p-5 border border-gray-100 flex flex-col justify-between h-56">
                    <div class="flex justify-between items-center">
                        <h4 class="text-xs font-extrabold text-gray-800">Production Overview</h4>
                        <span class="text-[10px] font-bold text-gray-400 bg-white px-2.5 py-1 rounded-lg border border-gray-100">Yearly</span>
                    </div>

                    <div class="h-28" id="productionHalfDonut"></div>

                    <div class="flex items-center justify-center gap-4 text-[9px] font-bold text-gray-500">
                        <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-blue-500"></span> Wheat 30%</span>
                        <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-purple-500"></span> Corn 20%</span>
                        <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Rice 50%</span>
                    </div>
                </div>

                <!-- 3. Stat Cards Column linked to dropdown selections -->
                <div class="flex flex-col justify-between gap-4 h-56">
                    <!-- Card A: Total Land Area -->
                    <div class="bg-gray-50/50 rounded-2xl p-4 border border-gray-100 flex-1 flex flex-col justify-between relative group hover:border-emerald-300/40 transition">
                        <div class="flex justify-between items-start">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Land Area</span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight font-space-grotesk">
                                <span x-text="currentField.area"></span> Hectares
                            </h3>
                            <span class="text-[10px] font-bold text-emerald-600 mt-1 block">+6% from last month</span>
                        </div>
                    </div>

                    <!-- Card B: Revenue -->
                    <div class="bg-gray-50/50 rounded-2xl p-4 border border-gray-100 flex-1 flex flex-col justify-between relative group hover:border-emerald-300/40 transition">
                        <div class="flex justify-between items-start">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Revenue</span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight font-space-grotesk">
                                ₹<span x-text="currentField.totalRevenue"></span>
                            </h3>
                            <span class="text-[10px] font-bold text-emerald-600 mt-1 block">Total Harvest Value</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Row Widgets: Yield Line Chart & Corn Field Visual -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Yield Line Chart (2/3 width) -->
                <div class="bg-gray-50/30 rounded-3xl p-5 border border-gray-100 flex flex-col justify-between">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h4 class="text-sm font-extrabold text-gray-800 font-space-grotesk">Month Yield Analysis</h4>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Interactive Crop Yield Chart Toggles -->
                            <div class="relative">
                                <button @click="openCrop = !openCrop" class="bg-white hover:bg-gray-50 text-gray-600 text-[10px] font-bold px-3 py-1.5 rounded-lg border border-gray-200/50">
                                    Crop: <span x-text="activeCrop"></span>
                                </button>
                                <div x-show="openCrop" @click.away="openCrop = false" style="display: none;" class="absolute left-0 mt-1 w-32 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-50">
                                    <a @click="activeCrop = 'All Crops'; openCrop = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-bold">All Crops</a>
                                    <template x-for="crop in Object.keys(currentField.yieldCurves || {})" :key="crop">
                                        <a @click="activeCrop = crop; openCrop = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer" x-text="crop"></a>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="h-64 w-full" id="monthYieldChart"></div>
                </div>

                <!-- Corn Field Visual Banner Card with interactive switcher -->
                <div class="rounded-3xl overflow-hidden border border-gray-100 relative group flex flex-col justify-between p-5 min-h-[300px] lg:min-h-auto">
                    <!-- Interactive backgrounds dynamic binding -->
                    <img x-show="fieldsData[selectedField] && fieldsData[selectedField].image_path" :src="'/serve-image/' + fieldsData[selectedField].image_path" 
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-[4000ms]">
                    <div x-show="!(fieldsData[selectedField] && fieldsData[selectedField].image_path)" class="absolute inset-0 w-full h-full bg-gradient-to-br from-emerald-800 to-emerald-950 group-hover:scale-105 transition-transform duration-[4000ms]"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/85"></div>
                    
                    <div class="flex justify-between items-center relative z-10">
                        <!-- Crop Visual switcher dropdown -->
                        <div class="relative">
                            <button @click="openCropSelect = !openCropSelect" class="bg-white/95 backdrop-blur-sm text-gray-800 text-[10px] font-extrabold px-3 py-1.5 rounded-xl shadow-lg border border-white/20 flex items-center space-x-1">
                                <span x-text="selectedCropVisual"></span>
                                <span>▾</span>
                            </button>
                            <div x-show="openCropSelect" @click.away="openCropSelect = false" style="display: none;" class="absolute left-0 mt-1 w-32 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-50">
                                <a @click="selectedCropVisual = 'Corn Field'; openCropSelect = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-semibold">Corn Field</a>
                                <a @click="selectedCropVisual = 'Wheat Segment'; openCropSelect = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-semibold">Wheat Segment</a>
                                <a @click="selectedCropVisual = 'Rice Plot'; openCropSelect = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-semibold">Rice Plot</a>
                            </div>
                        </div>
                        <button class="bg-white/90 backdrop-blur-sm text-emerald-800 hover:text-emerald-950 text-[9px] font-black px-3 py-1.5 rounded-xl shadow-lg border border-white/20">
                            More Details &rarr;
                        </button>
                    </div>

                    <!-- Bottom Grid Details Overlays -->
                    <div class="grid grid-cols-3 gap-2 mt-auto relative z-10">
                        <div class="bg-white/90 backdrop-blur-sm p-2.5 rounded-2xl border border-white/30 text-center shadow-md">
                            <p class="text-[8px] font-bold text-gray-400 uppercase">Crop Health</p>
                            <p class="text-xs font-black text-emerald-800 mt-1" x-text="currentField.cropHealthText"></p>
                        </div>
                        <div class="bg-white/90 backdrop-blur-sm p-2.5 rounded-2xl border border-white/30 text-center shadow-md">
                            <p class="text-[8px] font-bold text-gray-400 uppercase">Planting Date</p>
                            <p class="text-[10px] font-black text-gray-800 mt-1 font-mono" x-text="currentField.plantingDate"></p>
                        </div>
                        <div class="bg-white/90 backdrop-blur-sm p-2.5 rounded-2xl border border-white/30 text-center shadow-md">
                            <p class="text-[8px] font-bold text-gray-400 uppercase">Pesticide Use</p>
                            <p class="text-xs font-black text-gray-800 mt-1" x-text="currentField.pesticideUse"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Task Management Table & Harvest Summary List -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Task Management with reactive list and modals -->
                <div class="lg:col-span-2 bg-white rounded-3xl p-5 border border-gray-100 flex flex-col justify-between">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                        <h4 class="text-sm font-extrabold text-gray-800 font-space-grotesk">Task Management</h4>
                        <div class="flex items-center space-x-2">
                            <button @click="showNewTaskModal = true" class="bg-[#10b981] hover:bg-[#059669] text-white text-[10px] font-bold px-3 py-1.5 rounded-lg flex items-center space-x-1 transition shadow-sm shadow-emerald-500/10">
                                <span>New Task</span>
                            </button>
                            <div class="relative">
                                <button @click="openFilter = !openFilter" class="bg-gray-50 hover:bg-gray-100 text-gray-600 text-[10px] font-bold px-3 py-1.5 rounded-lg border border-gray-200/50">
                                    Filter: <span x-text="taskFilter" class="capitalize"></span>
                                </button>
                                <div x-show="openFilter" @click.away="openFilter = false" style="display: none;" class="absolute right-0 mt-1 w-28 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-50">
                                    <a @click="taskFilter = 'all'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">All</a>
                                    <a @click="taskFilter = 'pending'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">Pending</a>
                                    <a @click="taskFilter = 'approved'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">Approved</a>
                                    <a @click="taskFilter = 'cancelled'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">Cancelled</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto custom-scroll">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2.5 text-left text-[10px] font-bold text-gray-400 uppercase">Task Name</th>
                                    <th class="px-4 py-2.5 text-left text-[10px] font-bold text-gray-400 uppercase">Assigned To</th>
                                    <th class="px-4 py-2.5 text-left text-[10px] font-bold text-gray-400 uppercase">Due Date</th>
                                    <th class="px-4 py-2.5 text-right text-[10px] font-bold text-gray-400 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="task in tasksList" :key="task.name">
                                    <tr x-show="taskFilter === 'all' || task.status === taskFilter" x-transition>
                                        <td class="px-4 py-3 whitespace-nowrap text-xs font-bold text-gray-800 truncate max-w-[200px]" x-text="task.name"></td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center space-x-2">
                                                <div class="h-6 w-6 rounded-full bg-emerald-100 flex items-center justify-center text-[10px] font-bold text-emerald-800" x-text="task.assignee.substring(0,1)"></div>
                                                <span class="text-xs text-gray-600 font-semibold" x-text="task.assignee"></span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-400 font-mono" x-text="task.date"></td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right">
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase" 
                                                  :class="task.status === 'pending' ? 'bg-amber-100 text-amber-700' : 
                                                          (task.status === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700')"
                                                  x-text="task.status">
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Crop Harvest Summary -->
                <div class="bg-white rounded-3xl p-5 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <h4 class="text-sm font-extrabold text-gray-800 font-space-grotesk">Crop Harvest Summary</h4>
                            <button @click="showHarvestModal = true" class="bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-bold px-3 py-1.5 rounded-lg flex items-center space-x-1 transition shadow-sm">
                                <span>Record Harvest</span>
                            </button>
                        </div>
                        <div class="space-y-4">
                            <template x-for="(tons, crop) in currentField.cropHarvests" :key="crop">
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-gray-50 border border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs font-bold text-gray-700" x-text="crop"></span>
                                    </div>
                                    <span class="text-xs font-extrabold text-gray-800 font-space-grotesk" x-text="tons + ' Tons'"></span>
                                </div>
                            </template>
                            <div x-show="!currentField.cropHarvests || Object.keys(currentField.cropHarvests).length === 0" class="text-center py-6 text-gray-400 text-xs">
                                No harvest logs recorded for this plot yet.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== TAB B: TELEMETRY & SAT-MAP (IMAGE 1) ========================================== -->
    <div x-show="currentTab === 'telemetry'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
        <div class="bg-white rounded-[32px] p-6 shadow-xl border border-gray-100/80 flex flex-col xl:flex-row gap-6">
            
            <!-- Left Side Data Grid -->
            <div class="w-full xl:w-[58%] space-y-6">
                <!-- Dropdowns & Info Strip -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-gray-50/50 p-3 rounded-2xl border border-gray-100">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2 bg-emerald-500 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm">
                            <!-- Dropdown Field selector -->
                            <div class="relative">
                                <button @click="openFieldDrop = !openFieldDrop" class="flex items-center text-xs font-bold text-white hover:text-green-100 transition">
                                    <span x-text="selectedField"></span>
                                    <span class="ml-1">&blacktriangledown;</span>
                                </button>
                                <div x-show="openFieldDrop" @click.away="openFieldDrop = false" style="display: none;" class="absolute left-0 mt-2 w-36 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-50 text-gray-700">
                                    <template x-for="name in Object.keys(fieldsData)" :key="name">
                                        <a @click="selectField(name); openFieldDrop = false" class="block px-3 py-1.5 text-xs hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-bold" x-text="name"></a>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 border border-dashed border-gray-300 text-gray-500 px-4 py-2 rounded-xl text-xs font-bold">
                            <span>NDVI Sync Score</span>
                            <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded-md text-[10px]">{{ $farmer->sustainability_score }}%</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button type="button" @click="openRegisterLand()" class="bg-[#1e293b] hover:bg-[#0f172a] text-white font-bold text-xs px-4 py-2.5 rounded-xl flex items-center justify-center space-x-2 shadow-sm transition">
                            <span>Register Land</span>
                        </button>
                        <button @click="showTelemetryModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl flex items-center justify-center space-x-2 shadow-sm transition">
                            <span>Log Telemetry</span>
                        </button>
                    </div>
                </div>

                <!-- Metrics 2x2 Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Total Plots -->
                    <div class="bg-gray-50/60 rounded-2xl p-4 border border-gray-100 flex flex-col justify-between relative group hover:border-emerald-300/40 transition">
                        <span class="absolute top-4 right-4 text-gray-300 text-xs font-bold">••</span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Total Plots</span>
                        <div class="mt-4 flex items-baseline space-x-1.5">
                            <span class="text-3xl font-extrabold text-gray-800 font-space-grotesk" x-text="currentField.plots"></span>
                            <span class="text-xs font-bold text-gray-500">Plots</span>
                        </div>
                    </div>

                    <!-- Cultivated Crops -->
                    <div class="bg-gray-50/60 rounded-2xl p-4 border border-gray-100 flex flex-col justify-between relative group hover:border-emerald-300/40 transition">
                        <span class="absolute top-4 right-4 text-gray-300 text-xs font-bold">••</span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Cultivated Crops</span>
                        <div class="mt-4">
                            <p class="text-sm font-extrabold text-emerald-800 truncate" :title="currentField.exact_crops" x-text="currentField.exact_crops"></p>
                            <span class="text-[9px] font-bold text-gray-500" x-text="currentField.crop_count + ' active crop(s)'"></span>
                        </div>
                    </div>

                    <!-- Total Area -->
                    <div class="bg-gray-50/60 rounded-2xl p-4 border border-gray-100 flex flex-col justify-between relative group hover:border-emerald-300/40 transition">
                        <span class="absolute top-4 right-4 text-gray-300 text-xs font-bold">••</span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Total Area</span>
                        <div class="mt-4 flex items-baseline space-x-1.5">
                            <span class="text-3xl font-extrabold text-gray-800 font-space-grotesk" x-text="currentField.area"></span>
                            <span class="text-xs font-bold text-gray-500">Hectares</span>
                        </div>
                    </div>

                    <!-- Total Plants -->
                    <div class="bg-gray-50/60 rounded-2xl p-4 border border-gray-100 flex flex-col justify-between relative group hover:border-emerald-300/40 transition">
                        <span class="absolute top-4 right-4 text-gray-300 text-xs font-bold">••</span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider font-space-grotesk">Total Plants</span>
                        <div class="mt-4 flex items-baseline space-x-1.5">
                            <span class="text-3xl font-extrabold text-gray-800 font-space-grotesk" x-text="currentField.plants"></span>
                            <span class="text-xs font-bold text-gray-500">Plots</span>
                        </div>
                    </div>
                </div>

                <!-- Weather, Soil, Performance Widgets Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Weather -->
                    <div class="bg-gray-50/60 rounded-3xl p-5 border border-gray-100 flex flex-col justify-between space-y-4">
                        <div class="flex justify-between items-center">
                            <h4 class="text-xs font-bold text-gray-700">Weather (Live)</h4>
                            <div class="text-[10px] font-bold text-gray-400 flex flex-col items-end">
                                <span class="flex items-center gap-1">{{ $weather->weather_icon ?? '📍' }} {{ $weather->condition ?? 'Cloudy' }}</span>
                                <span class="flex items-center gap-1">💨 Wind: {{ $weather->wind_speed ?? '12' }} km/h</span>
                                <span class="flex items-center gap-1">💧 Humidity: {{ $weather->humidity ?? '62' }}%</span>
                            </div>
                        </div>
                        
                        <div class="text-center py-2">
                            <h3 class="text-5xl font-extrabold text-gray-800 tracking-tighter font-space-grotesk relative inline-block">
                                {{ $weather->temperature !== null ? round($weather->temperature) : '30' }}<span class="text-2xl font-bold align-super absolute -top-1 -right-4">°</span>
                            </h3>
                        </div>

                        <!-- Location Label -->
                        <div class="space-y-1 text-center">
                            <span class="text-[9px] font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">
                                📍 {{ $farmer->village }}, {{ $farmer->district }}
                            </span>
                        </div>
                    </div>

                    <!-- Soil Health Progress Bars -->
                    <div class="bg-gray-50/60 rounded-3xl p-5 border border-gray-100 flex flex-col justify-between space-y-4">
                        <div class="flex justify-between items-center">
                            <h4 class="text-xs font-bold text-gray-700">Soil Health</h4>
                            <span class="text-gray-300 text-xs font-bold">••</span>
                        </div>

                        <div class="space-y-3">
                            <div class="space-y-1">
                                <div class="flex justify-between text-[10px] font-bold text-gray-500">
                                    <span>N Level</span>
                                    <span class="font-mono" x-text="currentField.nText"></span>
                                </div>
                                <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden relative">
                                    <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full transition-all duration-300" :style="'width: ' + currentField.nVal + '%'"></div>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="flex justify-between text-[10px] font-bold text-gray-500">
                                    <span>P Level</span>
                                    <span class="font-mono" x-text="currentField.pText"></span>
                                </div>
                                <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden relative">
                                    <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full transition-all duration-300" :style="'width: ' + currentField.pVal + '%'"></div>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="flex justify-between text-[10px] font-bold text-gray-500">
                                    <span>K Level</span>
                                    <span class="font-mono" x-text="currentField.kText"></span>
                                </div>
                                <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden relative">
                                    <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full transition-all duration-300" :style="'width: ' + currentField.kVal + '%'"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Farm Performance radial circle -->
                    <div class="bg-gray-50/60 rounded-3xl p-5 border border-gray-100 flex flex-col justify-between space-y-4">
                        <div class="flex justify-between items-center">
                            <h4 class="text-xs font-bold text-gray-700">Farm Performance</h4>
                            <span class="text-gray-300 text-xs font-bold">••</span>
                        </div>

                        <div class="concentric-donut py-1">
                            <svg class="w-24 h-24 transform -rotate-90">
                                <circle cx="48" cy="48" r="38" stroke="#f1f5f9" stroke-width="8" fill="transparent" />
                                <circle cx="48" cy="48" r="38" stroke="#10b981" stroke-width="8" fill="transparent" 
                                        :stroke-dasharray="238.7" :stroke-dashoffset="238.7 - (238.7 * currentField.performance / 100)" stroke-linecap="round" class="transition-all duration-500" />
                                <circle cx="48" cy="48" r="28" stroke="#f1f5f9" stroke-width="6" fill="transparent" />
                                <circle cx="48" cy="48" r="28" stroke="#a7f3d0" stroke-width="6" fill="transparent" 
                                        :stroke-dasharray="175.9" :stroke-dashoffset="175.9 - (175.9 * currentField.perfHealth / 100)" stroke-linecap="round" class="transition-all duration-500" />
                            </svg>
                            <div class="absolute flex flex-col items-center justify-center">
                                <span class="text-xs font-extrabold text-gray-800 font-space-grotesk" x-text="currentField.performance + '%'"></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-center gap-2 flex-wrap text-[8px] font-bold text-gray-500">
                            <span class="flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Utilization</span>
                            <span class="flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> Health</span>
                        </div>
                    </div>
                </div>

                <!-- Space block instead of redundant card strip -->
                <div class="h-1"></div>
            </div>

            <!-- Right Column Map Column with interactive zoom and hotspots -->
            <div class="w-full xl:w-[42%] rounded-3xl overflow-hidden relative border border-gray-100/50 shadow-inner group min-h-[500px] xl:min-h-auto bg-slate-900">
                
                <!-- Image View -->
                <div x-show="viewMode === 'image'" class="absolute inset-0 w-full h-full">
                    <img x-show="currentField && currentField.image_path" 
                         :src="'/serve-image/' + currentField.image_path" 
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 ease-out origin-center"
                         :style="'transform: scale(' + zoomLevel + ')'">
                    <div x-show="!(currentField && currentField.image_path)" 
                         class="absolute inset-0 w-full h-full bg-gradient-to-br from-slate-800 to-slate-900 flex flex-col items-center justify-center">
                         <span class="text-gray-500 text-sm">No Image Uploaded</span>
                    </div>
                </div>

                <!-- Map View -->
                <div x-show="viewMode === 'map'" class="absolute inset-0 w-full h-full z-0" id="sat-map-view"></div>

                <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/30 pointer-events-none"></div>

                <!-- Floating Zoom Map Selector -->
                <div class="absolute top-4 left-4 z-10">
                    <div class="relative">
                        <button @click="openMapSelect = !openMapSelect" class="bg-white/95 backdrop-blur-md text-gray-800 text-xs font-extrabold px-4 py-2 rounded-2xl shadow-lg border border-white/20 flex items-center space-x-1.5">
                            <span x-text="viewMode === 'map' ? 'Map View' : 'Land Image'"></span>
                            <span>▾</span>
                        </button>
                        <div x-show="openMapSelect" @click.away="openMapSelect = false" style="display: none;" class="absolute left-0 mt-1 w-32 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-50">
                            <a @click="viewMode = 'map'; openMapSelect = false; setTimeout(() => { if(window.satMap) window.satMap.invalidateSize(); }, 100);" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-semibold">Map View</a>
                            <a @click="viewMode = 'image'; openMapSelect = false;" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer font-semibold">Land Image</a>
                        </div>
                    </div>
                </div>

                <!-- Hotspot Alert Overlay Panel -->
                <template x-for="alert in currentField.alerts" :key="alert.id">
                    <div x-show="activeHotspot === alert.id" style="display: none;" class="absolute inset-x-6 top-16 bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-2xl border border-white/40 z-20" x-transition>
                        <div class="flex justify-between items-start">
                            <h4 class="text-xs font-bold flex items-center gap-1"
                                :class="alert.severity === 'high' ? 'text-rose-700' : (alert.severity === 'medium' ? 'text-orange-600' : 'text-amber-700')"
                                x-text="(alert.severity === 'high' ? '⚠️ ' : '💧 ') + alert.type + ' Alert'"></h4>
                            <button @click="activeHotspot = null" class="text-gray-400 hover:text-gray-600 text-xs">✕</button>
                        </div>
                        <p class="text-[10px] text-gray-600 mt-1 leading-relaxed" x-text="alert.message"></p>
                        <div class="mt-2 flex justify-end" x-show="alert.severity === 'high'">
                            <button @click="activeHotspot = null; alert('Action dispatched!')" class="bg-[#1e293b] text-white text-[8px] font-extrabold px-3 py-1 rounded-lg">Deploy Drone</button>
                        </div>
                    </div>
                </template>

                <!-- Pulsing Hotspots triggers -->
                <template x-for="(alert, index) in currentField.alerts" :key="alert.id">
                    <div class="absolute flex flex-col items-center cursor-pointer select-none" 
                         :style="`top: ${22 + (index * 26)}%; right: ${20 + (index * 12)}%;`"
                         @click="activeHotspot = (activeHotspot === alert.id ? null : alert.id)">
                        <div class="h-4 w-4 rounded-full radar-pulse flex items-center justify-center"
                             :class="alert.severity === 'high' ? 'bg-orange-500 shadow-[0_0_20px_rgba(249,115,22,0.8)]' : 'bg-amber-400 shadow-[0_0_20px_rgba(251,191,36,0.8)]'">
                            <span class="h-1.5 w-1.5 bg-white rounded-full"></span>
                        </div>
                        <div class="mt-2 bg-white/80 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-xl border border-white/40 text-center transition hover:scale-105">
                            <p class="text-[9px] font-extrabold uppercase tracking-wider font-space-grotesk"
                               :class="alert.severity === 'high' ? 'text-[#9a3412]' : 'text-amber-900'"
                               x-text="alert.type"></p>
                        </div>
                    </div>
                </template>
                
                <!-- Healthy indicator -->
                <div class="absolute bottom-[25%] right-[32%] flex flex-col items-center cursor-pointer select-none" x-show="currentField.alerts.length === 0">
                    <div class="h-4 w-4 bg-emerald-500 rounded-full shadow-[0_0_20px_rgba(16,185,129,0.8)] radar-pulse flex items-center justify-center">
                        <span class="h-1.5 w-1.5 bg-white rounded-full"></span>
                    </div>
                    <div class="mt-2 bg-white/80 backdrop-blur-md px-3.5 py-1.5 rounded-2xl shadow-xl border border-white/40 text-center">
                        <p class="text-[9px] font-extrabold text-emerald-950 uppercase tracking-wider font-space-grotesk">Healthy: 92%</p>
                    </div>
                </div>

                <!-- Zoom Controls -->
                <div class="absolute bottom-6 right-6 z-10 flex flex-col space-y-2">
                    <button @click="zoomLevel = Math.min(zoomLevel + 0.25, 2.5)" class="h-9 w-9 bg-white/95 backdrop-blur-md rounded-xl shadow-lg border border-white/30 flex items-center justify-center text-gray-700 text-lg font-bold hover:bg-emerald-50 select-none">+</button>
                    <button @click="zoomLevel = Math.max(zoomLevel - 0.25, 1.0)" class="h-9 w-9 bg-white/95 backdrop-blur-md rounded-xl shadow-lg border border-white/30 flex items-center justify-center text-gray-700 text-lg font-bold hover:bg-emerald-50 select-none">-</button>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================== TAB C: GOVERNMENT SCHEMES ========================================== -->
    <div x-show="currentTab === 'schemes'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" style="display: none;">
        <div class="bg-white rounded-[32px] p-6 shadow-xl border border-gray-100/80 space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900 font-space-grotesk">Government Beneficiary Schemes</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Apply for direct benefit transfers, seed subsidies, and precision equipment grants.</p>
                </div>
            </div>

            <!-- Available Schemes Section -->
            <div>
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">Available Schemes for Application</h3>
                @if($availableSchemes->isEmpty())
                    <div class="text-center py-8 text-gray-400 text-xs bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        No new government schemes are currently open for your profile.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($availableSchemes as $scheme)
                            <div class="border border-gray-150 rounded-3xl p-5 bg-gradient-to-br from-white to-gray-50/50 flex flex-col justify-between hover:border-emerald-300 hover:shadow-lg transition duration-300">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <h4 class="text-sm font-bold text-gray-900 font-space-grotesk">{{ $scheme->scheme_name }}</h4>
                                        <span class="bg-emerald-500/10 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">
                                            ₹{{ number_format($scheme->amount) }} Grant
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $scheme->description }}</p>
                                    <div class="mt-4 bg-gray-100/70 p-3 rounded-2xl border border-gray-200/50">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Eligibility Criteria</p>
                                        <p class="text-[11px] text-gray-700 mt-0.5 leading-relaxed">{{ $scheme->eligibility_criteria }}</p>
                                    </div>
                                </div>
                                <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                                    <div class="text-xs text-gray-400 font-bold">
                                        @if($scheme->last_date)
                                            Deadline: {{ $scheme->last_date->format('d M, Y') }}
                                        @else
                                            Ongoing enrollment
                                        @endif
                                    </div>
                                    <form action="{{ route('farmer.schemes.claim', $scheme->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition">
                                            Claim Scheme
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- My Enrollments Section -->
            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4">My Submitted Applications & Status</h3>
                @if($applications->isEmpty())
                    <div class="text-center py-8 text-gray-400 text-xs bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        You have not claimed any government schemes yet.
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-gray-100">
                        <table class="min-w-full divide-y divide-gray-100 bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Scheme Name</th>
                                    <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Benefit Amount</th>
                                    <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Applied Date</th>
                                    <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Application Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs font-semibold text-gray-700">
                                @foreach($applications as $app)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-5 py-4 font-bold text-gray-900">{{ $app->scheme_name }}</td>
                                        <td class="px-5 py-4 text-gray-800">₹{{ number_format($app->amount) }}</td>
                                        <td class="px-5 py-4 text-gray-500">{{ \Carbon\Carbon::parse($app->pivot->applied_date)->format('d M, Y') }}</td>
                                        <td class="px-5 py-4">
                                            @if($app->pivot->status === 'approved')
                                                <span class="bg-green-50 text-green-700 border border-green-100 px-3 py-1 rounded-full text-[10px] font-bold">Approved / Active</span>
                                            @elseif($app->pivot->status === 'rejected')
                                                <span class="bg-red-50 text-red-700 border border-red-100 px-3 py-1 rounded-full text-[10px] font-bold">Rejected</span>
                                            @else
                                                <span class="bg-blue-50 text-blue-700 border border-blue-100 px-3 py-1 rounded-full text-[10px] font-bold">Under Review</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- ========================================== TAB D: TASK MANAGEMENT ========================================== -->
    <div x-show="currentTab === 'tasks'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" style="display: none;">
        <div class="bg-white rounded-[32px] p-6 shadow-xl border border-gray-100/80 space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900 font-space-grotesk">Task Management</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Organize, track, and update status logs of your farmland operations.</p>
                </div>
                <button @click="showNewTaskModal = true" class="bg-[#10b981] hover:bg-[#059669] text-white text-xs font-bold px-4 py-2 rounded-xl flex items-center space-x-1.5 shadow-sm shadow-emerald-500/10 transition">
                    <span>New Task Node</span>
                </button>
            </div>

            <!-- Task Summary Stats & Status Chart -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Quick Stats Column -->
                <div class="flex flex-col justify-between gap-4">
                    <div class="bg-gray-50/50 rounded-2xl p-4 border border-gray-100 flex-1 flex flex-col justify-between hover:border-emerald-300/40 transition">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Tasks</span>
                        <h3 class="text-3xl font-extrabold text-gray-800 tracking-tight font-space-grotesk mt-2" x-text="tasksList.length"></h3>
                    </div>
                    <div class="bg-amber-50/50 rounded-2xl p-4 border border-amber-100/50 flex-1 flex flex-col justify-between hover:border-amber-300/40 transition">
                        <span class="text-[10px] font-bold text-amber-500 uppercase tracking-wider">Pending Tasks</span>
                        <h3 class="text-3xl font-extrabold text-amber-800 tracking-tight font-space-grotesk mt-2" x-text="tasksList.filter(t => t.status === 'pending').length"></h3>
                    </div>
                    <div class="bg-emerald-50/50 rounded-2xl p-4 border border-emerald-100/50 flex-1 flex flex-col justify-between hover:border-emerald-300/40 transition">
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Approved Tasks</span>
                        <h3 class="text-3xl font-extrabold text-emerald-800 tracking-tight font-space-grotesk mt-2" x-text="tasksList.filter(t => t.status === 'approved').length"></h3>
                    </div>
                </div>

                <!-- Status Distribution Chart -->
                <div class="bg-gray-50/50 rounded-3xl p-5 border border-gray-100 lg:col-span-2 flex flex-col justify-between min-h-[220px]">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xs font-extrabold text-gray-800 font-space-grotesk">Task Status Distribution</h4>
                        <span class="text-[10px] font-bold text-gray-400 bg-white px-2.5 py-1 rounded-lg border border-gray-100">Live Statuses</span>
                    </div>
                    <div class="flex-1 flex items-center justify-center">
                        <div class="h-44 w-full" id="taskStatusDonut"></div>
                    </div>
                </div>
            </div>

            <!-- Task List Table -->
            <div class="border-t border-gray-100 pt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Farm Task Node Operations</h3>
                    <div class="relative">
                        <button @click="openFilter = !openFilter" class="bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1.5 rounded-lg border border-gray-200/50">
                            Filter: <span x-text="taskFilter" class="capitalize"></span>
                        </button>
                        <div x-show="openFilter" @click.away="openFilter = false" style="display: none;" class="absolute right-0 mt-1 w-28 bg-white border border-gray-100 rounded-lg shadow-lg py-1 z-50">
                            <a @click="taskFilter = 'all'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">All</a>
                            <a @click="taskFilter = 'pending'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">Pending</a>
                            <a @click="taskFilter = 'approved'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">Approved</a>
                            <a @click="taskFilter = 'cancelled'; openFilter = false" class="block px-3 py-1.5 text-xs text-gray-700 hover:bg-emerald-50 cursor-pointer">Cancelled</a>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Task Name</th>
                                <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Assigned To</th>
                                <th class="px-5 py-3.5 text-left text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Due Date</th>
                                <th class="px-5 py-3.5 text-right text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs font-semibold text-gray-700">
                            <template x-for="task in tasksList" :key="task.id || task.name">
                                <tr x-show="taskFilter === 'all' || task.status === taskFilter" 
                                    @click="openTaskDetails(task)"
                                    class="hover:bg-gray-50/50 cursor-pointer transition">
                                    <td class="px-5 py-4 font-bold text-gray-900 truncate max-w-[200px]" x-text="task.name"></td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center space-x-2">
                                            <div class="h-6 w-6 rounded-full bg-emerald-100 flex items-center justify-center text-[10px] font-bold text-emerald-800" x-text="task.assignee.substring(0,1)"></div>
                                            <span class="text-xs text-gray-600 font-semibold" x-text="task.assignee"></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-gray-500 font-mono" x-text="task.date"></td>
                                    <td class="px-5 py-4 text-right">
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase" 
                                              :class="task.status === 'pending' ? 'bg-amber-100 text-amber-700' : 
                                                      (task.status === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700')"
                                              x-text="task.status">
                                        </span>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="tasksList.length === 0">
                                <td colspan="4" class="text-center py-8 text-gray-400 text-xs">No tasks currently defined.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- ApexCharts Dynamic Binding Scripts -->
@push('scripts')
<script>
    window.csrfToken = '{{ csrf_token() }}';
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. Concentric Radial Bar / Half Donut for Crop Production Overview
        const halfDonutOptions = {
            chart: {
                height: 240,
                type: 'donut',
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            stroke: {
                width: 2,
                colors: ['#fff']
            },
            series: [30, 20, 50],
            labels: ['Wheat', 'Corn', 'Rice'],
            colors: ['#3b82f6', '#a855f7', '#10b981'],
            plotOptions: {
                pie: {
                    startAngle: -90,
                    endAngle: 90,
                    offsetY: 20,
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            name: { show: false },
                            value: {
                                show: true,
                                fontSize: '16px',
                                fontWeight: '800',
                                color: '#1e293b',
                                offsetY: -10,
                                formatter: function () {
                                    return "1,000 Tons";
                                }
                            }
                        }
                    }
                }
            },
            grid: { padding: { bottom: -80 } },
            legend: { show: false },
            dataLabels: { enabled: false }
        };

        const halfDonutChart = new ApexCharts(document.querySelector("#productionHalfDonut"), halfDonutOptions);
        halfDonutChart.render();
        window.halfDonutChartRef = halfDonutChart;

        // 2. Month Yield Analysis Line Chart
        const yieldLineOptions = {
            chart: {
                height: 250,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            stroke: {
                width: 3.5,
                curve: 'smooth',
                colors: ['#10b981']
            },
            series: [{
                name: 'Yield Tons',
                data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
            }],
            colors: ['#10b981'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.3,
                    opacityTo: 0.0,
                    stops: [0, 95, 100]
                }
            },
            markers: {
                size: 0,
                hover: { size: 6 }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                labels: {
                    style: { colors: '#9ca3af', fontSize: '9px', fontWeight: '600' }
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                min: 0,
                tickAmount: 4,
                labels: {
                    style: { colors: '#9ca3af', fontSize: '9px', fontWeight: '600' }
                }
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } }
            }
        };

        const yieldLineChart = new ApexCharts(document.querySelector("#monthYieldChart"), yieldLineOptions);
        yieldLineChart.render();
        window.yieldLineChartRef = yieldLineChart;

        // 3. Task Status Distribution Donut Chart
        const taskStatusOptions = {
            chart: {
                height: 180,
                type: 'donut',
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            stroke: {
                width: 2,
                colors: ['#fff']
            },
            series: [0, 0, 0],
            labels: ['Pending', 'Approved', 'Cancelled'],
            colors: ['#f59e0b', '#10b981', '#ef4444'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '12px',
                                fontWeight: '600',
                                color: '#64748b'
                            },
                            value: {
                                show: true,
                                fontSize: '18px',
                                fontWeight: '800',
                                color: '#1e293b'
                            },
                            total: {
                                show: true,
                                label: 'Total Node(s)',
                                fontSize: '10px',
                                fontWeight: '700',
                                color: '#64748b',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            legend: { show: true, position: 'bottom', horizontalAlign: 'center', fontSize: '10px', labels: { colors: '#64748b' } },
            dataLabels: { enabled: false }
        };

        const taskStatusChart = new ApexCharts(document.querySelector("#taskStatusDonut"), taskStatusOptions);
        taskStatusChart.render();
        window.taskStatusChartRef = taskStatusChart;

        // Force refitting sizes on sidebar toggles
        const sidebarToggle = document.getElementById('sidebar-toggle');
        if(sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                setTimeout(() => {
                    halfDonutChart.windowResizeHandler();
                    yieldLineChart.windowResizeHandler();
                    taskStatusChart.windowResizeHandler();
                }, 300);
            });
        }

        // Trigger initial chart data updates once Alpine components are ready
        setTimeout(() => {
            const consoleEl = document.querySelector('[x-data]');
            if (consoleEl && window.Alpine) {
                const data = window.Alpine.$data(consoleEl);
                if (data) {
                    if (typeof data.updateChart === 'function') data.updateChart();
                    if (typeof data.updateTaskChart === 'function') data.updateTaskChart();
                }
            }
        }, 300);
    });
</script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let registerMap = null;
    let registerMarker = null;

    window.initRegisterMap = function() {
        let defaultLat = 32.102;
        let defaultLng = 76.535;

        @if(isset($farmer) && $farmer->latitude && $farmer->longitude)
            defaultLat = {{ (float) $farmer->latitude }};
            defaultLng = {{ (float) $farmer->longitude }};
        @endif

        if (!registerMap) {
            registerMap = L.map('register-land-map').setView([defaultLat, defaultLng], 13);
            
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap'
            }).addTo(registerMap);

            registerMarker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(registerMap);

            // Update inputs on marker drag
            registerMarker.on('dragend', function (e) {
                let position = registerMarker.getLatLng();
                document.getElementById('reg-latitude').value = position.lat.toFixed(6);
                document.getElementById('reg-longitude').value = position.lng.toFixed(6);
            });

            // Update marker and inputs on map click
            registerMap.on('click', function (e) {
                registerMarker.setLatLng(e.latlng);
                document.getElementById('reg-latitude').value = e.latlng.lat.toFixed(6);
                document.getElementById('reg-longitude').value = e.latlng.lng.toFixed(6);
            });

            // Pre-fill fields initially
            document.getElementById('reg-latitude').value = defaultLat.toFixed(6);
            document.getElementById('reg-longitude').value = defaultLng.toFixed(6);
        } else {
            registerMap.setView([defaultLat, defaultLng], 13);
            registerMarker.setLatLng([defaultLat, defaultLng]);
            document.getElementById('reg-latitude').value = defaultLat.toFixed(6);
            document.getElementById('reg-longitude').value = defaultLng.toFixed(6);
        }
        
        // Invalidate size in case container size changed while hidden
        setTimeout(() => {
            registerMap.invalidateSize();
        }, 100);
    }

    let satMap = null;
    let satMarker = null;

    window.initSatMap = function(lat, lng) {
        lat = parseFloat(lat);
        lng = parseFloat(lng);

        if (isNaN(lat) || isNaN(lng) || !lat || !lng) {
            lat = 18.5204;
            lng = 73.8567;
        }

        if (!satMap) {
            satMap = L.map('sat-map-view').setView([lat, lng], 13);
            
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap'
            }).addTo(satMap);

            satMarker = L.marker([lat, lng]).addTo(satMap);
            window.satMap = satMap;
        } else {
            satMap.setView([lat, lng], 13);
            satMarker.setLatLng([lat, lng]);
        }

        setTimeout(() => {
            satMap.invalidateSize();
        }, 150);
    }
</script>
@endpush
@endsection
