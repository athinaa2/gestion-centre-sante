<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        return view('notifications.index', [
            'notifications' => Notification::where('user_id', auth()->id())->latest()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function readAll()
    {
        Notification::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);

        return to_route('notifications.index');
    }
}
