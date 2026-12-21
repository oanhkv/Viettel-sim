<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $preference = $request->user()->notificationPreference()->firstOrCreate([], [
            'in_app' => true, 'email' => true, 'sms' => false, 'zalo' => false,
            'categories' => ['orders', 'promotions', 'support', 'system'],
        ]);

        return view('account.notifications', [
            'notifications' => $request->user()->notifications()->paginate(20),
            'preference' => $preference,
        ]);
    }

    public function read(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        abort_unless((int) $notification->notifiable_id === (int) $request->user()->id, 403);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('account.notifications.index'));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    public function preferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'in_app' => ['nullable', 'boolean'], 'email' => ['nullable', 'boolean'],
            'sms' => ['nullable', 'boolean'], 'zalo' => ['nullable', 'boolean'],
            'categories' => ['nullable', 'array'], 'categories.*' => ['in:orders,promotions,support,system'],
        ]);
        $request->user()->notificationPreference()->updateOrCreate([], [
            'in_app' => (bool) ($validated['in_app'] ?? false),
            'email' => (bool) ($validated['email'] ?? false),
            'sms' => (bool) ($validated['sms'] ?? false),
            'zalo' => (bool) ($validated['zalo'] ?? false),
            'categories' => $validated['categories'] ?? [],
        ]);

        return back()->with('success', 'Đã lưu tùy chọn nhận thông báo.');
    }
}
