<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth('admin')->check() ? auth('admin')->user() : auth('web')->user();
        $notifications = $user->notifications()->paginate(15);
        
        $layout = auth('admin')->check() ? 'layouts.admin' : 'layouts.user';
        
        return view('notifications.index', compact('notifications', 'layout'));
    }

    public function markAsRead($id)
    {
        $user = auth('admin')->check() ? auth('admin')->user() : auth('web')->user();
        $notification = $user->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
            
            if (isset($notification->data['url'])) {
                return redirect($notification->data['url']);
            }
        }
        
        return back();
    }

    public function markAllAsRead()
    {
        $user = auth('admin')->check() ? auth('admin')->user() : auth('web')->user();
        $user->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
