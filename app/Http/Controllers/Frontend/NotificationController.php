<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(20);
        return view('frontend.profile.notifications', compact('notifications'));
    }

    public function recent()
    {
        $user = auth()->user();

        $notifications = $user->notifications()->latest()->take(8)->get()->map(function ($n) {
            return [
                'id'      => $n->id,
                'title'   => $n->data['title'] ?? 'Notification',
                'message' => $n->data['message'] ?? '',
                'icon'    => $n->data['icon'] ?? 'bx bx-bell',
                'color'   => $n->data['color'] ?? '#696cff',
                'url'     => $n->data['url'] ?? '#',
                'read'    => !is_null($n->read_at),
                'time'    => $n->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'notifications'  => $notifications,
            'unread_count'   => $user->unreadNotifications()->count(),
        ]);
    }

    public function markRead(string $id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();
        $notification?->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }
}
