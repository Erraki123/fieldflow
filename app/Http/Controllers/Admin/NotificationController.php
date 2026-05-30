<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
                            ->latest()->paginate(15);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markLu(Notification $n)
    {
        $n->update(['lu' => true]);
        return redirect()->back();
    }
}
