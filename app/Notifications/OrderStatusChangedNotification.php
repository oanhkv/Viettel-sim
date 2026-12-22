<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['audience' => 'customer', 'category' => 'orders', 'icon' => '📦', 'title' => 'Đơn '.$this->order->order_code.' đã cập nhật',
            'message' => 'Trạng thái mới: '.$this->order->status->label().'.', 'url' => route('account.orders.show', $this->order)];
    }
}
