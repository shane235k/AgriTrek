@extends('layouts.admin')

@section('header_title', 'System Activity Logs')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-md border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200">
            </div>
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-md border-gray-300 focus:border-green-500 focus:ring focus:ring-green-200">
            </div>
            <div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-6 rounded shadow">Filter Logs</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="ml-2 text-gray-600 hover:text-gray-900 underline">Clear</a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details / Description</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $log->created_at->format('M d, Y H:i A') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                    {{ substr($log->causer->name ?? $log->causer->full_name ?? '?', 0, 1) }}
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $log->causer->name ?? $log->causer->full_name ?? 'System' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $color = 'gray';
                                $evt = strtolower($log->event ?? $log->description);
                                $subjectType = $log->subject_type;
                                $displayEvent = $evt;

                                if ($evt === 'created') {
                                    $color = 'green';
                                    if ($subjectType === 'App\Models\Farmer') $displayEvent = 'Profile Created';
                                    elseif ($subjectType === 'App\Models\Land') $displayEvent = 'Land Registered';
                                    elseif ($subjectType === 'App\Models\BeneficiaryScheme') $displayEvent = 'Scheme Applied';
                                    elseif ($subjectType === 'App\Models\FarmTask') $displayEvent = 'Task Assigned';
                                    elseif ($subjectType === 'App\Models\HarvestLog') $displayEvent = 'Harvest Logged';
                                    elseif ($subjectType === 'App\Models\DroneUpload') $displayEvent = 'Scan Uploaded';
                                    else $displayEvent = 'Created';
                                } elseif ($evt === 'updated') {
                                    $color = 'blue';
                                    if ($subjectType === 'App\Models\Farmer') $displayEvent = 'Profile Updated';
                                    elseif ($subjectType === 'App\Models\Land') $displayEvent = 'Land Updated';
                                    elseif ($subjectType === 'App\Models\FarmTask') $displayEvent = 'Task Updated';
                                    else $displayEvent = 'Updated';
                                } elseif ($evt === 'deleted') {
                                    $color = 'red';
                                    if ($subjectType === 'App\Models\Farmer') $displayEvent = 'Profile Deleted';
                                    elseif ($subjectType === 'App\Models\Land') $displayEvent = 'Land Removed';
                                    elseif ($subjectType === 'App\Models\FarmTask') $displayEvent = 'Task Cancelled';
                                    else $displayEvent = 'Deleted';
                                }
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{$color}}-100 text-{{$color}}-800 capitalize">
                                {{ $displayEvent }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            @php
                                $subjectType = $log->subject_type;
                                $event = strtolower($log->event ?? $log->description);
                                $subject = $log->subject;
                                $subjectName = $subjectType ? class_basename($subjectType) : 'Record';
                                $actionText = "";

                                switch ($subjectType) {
                                    case 'App\Models\Farmer':
                                        $nameStr = $subject ? "({$subject->full_name})" : "";
                                        if ($event === 'created') $actionText = "Registered new farmer profile {$nameStr}";
                                        elseif ($event === 'updated') $actionText = "Updated farmer profile details {$nameStr}";
                                        elseif ($event === 'deleted') $actionText = "Removed farmer profile {$nameStr}";
                                        break;
                                    case 'App\Models\Land':
                                        $khasraStr = $subject ? "Khasra #{$subject->khasra_number}" : "";
                                        if ($event === 'created') $actionText = "Registered new land parcel {$khasraStr}";
                                        elseif ($event === 'updated') $actionText = "Updated land parcel details {$khasraStr}";
                                        elseif ($event === 'deleted') $actionText = "Removed land parcel {$khasraStr}";
                                        break;
                                    case 'App\Models\BeneficiaryScheme':
                                        $schemeStr = $subject ? "({$subject->scheme_name})" : "";
                                        if ($event === 'created') $actionText = "Launched new government scheme {$schemeStr}";
                                        elseif ($event === 'updated') $actionText = "Modified government scheme {$schemeStr}";
                                        elseif ($event === 'deleted') $actionText = "Deactivated government scheme {$schemeStr}";
                                        break;
                                    case 'App\Models\FarmTask':
                                        $taskStr = $subject ? "({$subject->title})" : "";
                                        if ($event === 'created') $actionText = "Assigned agricultural task {$taskStr}";
                                        elseif ($event === 'updated') $actionText = "Updated agricultural task status {$taskStr}";
                                        elseif ($event === 'deleted') $actionText = "Cancelled agricultural task {$taskStr}";
                                        break;
                                    case 'App\Models\HarvestLog':
                                        $cropStr = $subject ? "for {$subject->crop_name}" : "";
                                        if ($event === 'created') $actionText = "Logged crop harvest production entry {$cropStr}";
                                        elseif ($event === 'updated') $actionText = "Updated harvest production entry {$cropStr}";
                                        elseif ($event === 'deleted') $actionText = "Deleted harvest log {$cropStr}";
                                        break;
                                    case 'App\Models\DroneUpload':
                                        if ($event === 'created') $actionText = "Uploaded drone aerial crop imagery";
                                        elseif ($event === 'updated') $actionText = "Updated drone aerial analysis";
                                        elseif ($event === 'deleted') $actionText = "Removed drone imagery log";
                                        break;
                                    default:
                                        $actionText = ucfirst($event);
                                        if ($actionText === 'Created' || $actionText === 'Updated' || $actionText === 'Deleted') {
                                            $actionText = "{$actionText} {$subjectName}";
                                        }
                                        break;
                                }

                                if (empty($actionText)) {
                                    $actionText = ucfirst($event) . " " . $subjectName;
                                }
                            @endphp
                            {{ $actionText }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No activity logs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
