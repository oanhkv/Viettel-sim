<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $query = $this->notifications->query($request->user(), NotificationCenterService::ADMIN);

        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        return view('admin.notifications.index', [
            'notifications' => $query->latest()->paginate(20)->withQueryString(),
            'status' => $status,
            'unreadCount' => $this->notifications
                ->query($request->user(), NotificationCenterService::ADMIN)
                ->whereNull('read_at')
                ->count(),
        ]);
    }

    public function read(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        abort_unless(
            $this->notifications->belongsTo($request->user(), $notification, NotificationCenterService::ADMIN),
            403,
        );
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('admin.notifications.index'));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $this->notifications
            ->query($request->user(), NotificationCenterService::ADMIN)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Đã đánh dấu tất cả thông báo quản trị là đã đọc.');
    }
}
