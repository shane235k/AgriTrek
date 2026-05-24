@extends('layouts.admin')
@section('header_title', 'Contact Messages')

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">📬 Contact Messages from Website</h2>
            <span class="text-sm text-gray-500">{{ $messages->total() }} total</span>
        </div>
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Email</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Message</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Received</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($messages as $msg)
                <tr class="hover:bg-gray-50 {{ !$msg->is_read ? 'bg-blue-50/30' : '' }}">
                    <td class="px-5 py-4 font-semibold text-gray-800">{{ $msg->first_name }} {{ $msg->last_name }}</td>
                    <td class="px-5 py-4 text-gray-600"><a href="mailto:{{ $msg->email }}" class="text-blue-600 hover:underline">{{ $msg->email }}</a></td>
                    <td class="px-5 py-4 text-gray-600 max-w-xs truncate">{{ $msg->message }}</td>
                    <td class="px-5 py-4 text-gray-400 text-xs">{{ \Carbon\Carbon::parse($msg->created_at)->diffForHumans() }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $msg->is_read ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-700' }}">
                            {{ $msg->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        @if(!$msg->is_read)
                        <form method="POST" action="{{ route('admin.messages.read', $msg->id) }}">
                            @csrf @method('PATCH')
                            <button class="text-xs text-green-600 hover:underline font-semibold">Mark Read</button>
                        </form>
                        @else
                        <span class="text-xs text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-10 text-gray-400">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $messages->links() }}</div>
    </div>
</div>
@endsection
