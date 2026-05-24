<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Full notifications page
    public function index(Request $request)
    {
        $query = Notification::where('user_id', auth()->id())
            ->latest();

        if ($request->filter && $request->filter !== 'all') {
            if ($request->filter === 'unread') {
                $query->where('read', false);
            } elseif ($request->filter === 'read') {
                $query->where('read', true);
            } else {
                $query->where('type', $request->filter);
            }
        }

        $notifications = $query->paginate(20);
        
        $totalCount  = Notification::where('user_id', auth()->id())->count();
        $unreadCount = Notification::where('user_id', auth()->id())
            ->where('read', false)->count();
        $thisWeekCount = Notification::where('user_id', auth()->id())
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();

        return view('notifications.index', compact(
            'notifications', 'unreadCount', 'totalCount', 'thisWeekCount'
        ));
    }

    // Latest 5 for bell dropdown (AJAX)
    public function latest()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()->take(5)->get()
            ->map(fn($n) => [
                'id'      => $n->id,
                'type'    => $n->type,
                'title'   => $n->title,
                'message' => $n->message,
                'read'    => (bool) $n->read,
                'time'    => $n->created_at->diffForHumans(),
                'link'    => $n->url,
            ]);

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => Notification::where('user_id', auth()->id())
                ->where('read', false)->count(),
        ]);
    }

    // Mark single as read
    public function markRead($id)
    {
        Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->first()?->markAsRead();
            
        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back();
    }

    // Mark all as read
    public function markAllRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('read', false)
            ->update(['read' => true, 'read_at' => now()]);
            
        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('status', 'All notifications marked as read.');
    }

    // Delete single
    public function destroy($id)
    {
        Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();
            
        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('status', 'Notification deleted.');
    }

    // Bulk delete read
    public function deleteRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('read', true)->delete();
        return back()->with('status', 'Read notifications cleared.');
    }

    // Preferences page
    public function preferences()
    {
        $prefs = NotificationPreference::firstOrCreate(
            ['user_id' => auth()->id()]
        );
        return view('notifications.preferences', compact('prefs'));
    }

    // Save preferences
    public function savePreferences(Request $request)
    {
        NotificationPreference::updateOrCreate(
            ['user_id' => auth()->id()],
            $request->except('_token')
        );
        return back()->with('status', 'Preferences saved!');
    }
}
