<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Routing\Controllers\HasMiddleware;

class NotificationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth'];
    }

    public function show(DatabaseNotification $notification): RedirectResponse
    {
        abort_unless((int) $notification->notifiable_id === request()->user()->id, 403);
        $notification->markAsRead();

        return redirect()->to($notification->data['url'] ?? route('home'));
    }
}
