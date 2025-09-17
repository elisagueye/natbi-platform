<?php

namespace App\Http\Controllers;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct()
{
    $this->middleware(['auth']);
}

    public function index()
{
    auth()->user()->unreadNotifications->markAsRead();

    $notifications = auth()->user()->notifications()->latest()->get(); // ✅ plus de `notificationsCustom`

    return view('notifications.index', compact('notifications'));
}

    public function destroy(DatabaseNotification $notification)
{
    if ($notification->notifiable_id !== auth()->id()) abort(403);
    $notification->delete();
    return redirect()->back()->with('success', 'Notification supprimée.');
}

public function markAsRead($id)
{
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();

    return back()->with('success', 'Notification marquée comme lue.');
}

}
