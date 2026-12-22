<?php

namespace App\Http\Controllers;

use App\Services\NotificationCenterService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationCenterService $notifications) {}

    public function index(Request $request): View
    {
        $status = in_array($request->string('status')->toString(), ['all', 'unread', 'read'], true)
            ? $request->string('status')->toString()
            : 'all';
        $preference = $request->user()->notificationPreference()->firstOrCreate([], [
            'in_app' => true, 'email' => true, 'sms' => false, 'zalo' => false,
            'categories' => ['orders', 'promotions', 'support', 'system'],
        ]);
        $query = $this->notifications->query($request->user(), NotificationCenterService::CUSTOMER);

        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        return view('account.notifications', [
            'notifications' => $query->latest()->paginate(20)->withQueryString(),
            'preference' => $preference,
            'status' => $status,
            'unreadCount' => $this->notifications
                ->query($request->user(), NotificationCenterService::CUSTOMER)
                ->whereNull('read_at')
                ->count(),
        ]);
    }

    public function read(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        abort_unless(
            $this->notifications->belongsTo($request->user(), $notification, NotificationCenterService::CUSTOMER),
            403,
        );
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('account.notifications.index'));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $this->notifications
            ->query($request->user(), NotificationCenterService::CUSTOMER)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Đã đánh dấu tất cả thông báo tài khoản là đã đọc.');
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
