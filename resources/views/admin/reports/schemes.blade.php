@extends('layouts.admin')
@section('header_title', 'Reports — Schemes')
@section('content')
<div class="space-y-6 max-w-7xl">
    @include('admin.reports._nav', ['active' => 'schemes'])
    <div class="bg-white border border-agri-primary/10 rounded-2xl overflow-hidden">
        <table class="min-w-full text-sm divide-y divide-gray-100">
            <thead class="bg-agri-soft/50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Scheme</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Enrollments</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Active</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($schemes as $scheme)
                <tr class="hover:bg-agri-soft/30">
                    <td class="px-4 py-3 font-medium text-agri-dark">{{ $scheme->scheme_name }}</td>
                    <td class="px-4 py-3">{{ number_format($scheme->subsidy_amount ?? $scheme->amount ?? 0) }}</td>
                    <td class="px-4 py-3">{{ $scheme->farmers_count }}</td>
                    <td class="px-4 py-3">{{ $scheme->is_active ? 'Yes' : 'No' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">No schemes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
