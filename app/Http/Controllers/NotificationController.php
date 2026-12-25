<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $roles = [$user->roles];
        if ($roles === 'admin') {
            // Admins see notifications sent FROM non-admin users
            $notifications = DatabaseNotification::whereNull('read_at')
                ->whereJsonContains('data->sender_role', 'user')
                ->get();
        } else {
            // Non-admins see notifications sent FROM admins
            $notifications = DatabaseNotification::whereNull('read_at')
                ->whereJsonContains('data->sender_role', 'admin')
                ->get();
        };
        // $notifications = Auth::user()->unreadNotifications;
        return view('notifications.index', compact('notifications'));
    }
    public function show($id)
    {
        $notification = DatabaseNotification::whereId($id)
            ->where('notifiable_id', Auth::id())
            ->where('notifiable_type', get_class(Auth::user()))
            ->firstOrFail();

        $notification->markAsRead();
        $roles = [Auth::user()->roles];
        $route = in_array('admin', $roles) ? 'sessions.index' : 'reservations.index';
        return redirect()->route($route);
    }
    public function clear(Request $request)
    {
        $user = Auth::user();

        if ($user->roles ==='admin') {
            // Admin clears notifications sent FROM non-admins
            DatabaseNotification::whereNull('read_at')
                ->whereJsonContains('data->sender_role', 'user')
                ->update(['read_at' => now()]);
        } else {
            // Non-admin clears notifications sent FROM admins
            DatabaseNotification::whereNull('read_at')
                ->whereJsonContains('data->sender_role', 'admin')
                ->update(['read_at' => now()]);
        }

        return back()->with('status', 'Notifications cleared!');
    }
}
