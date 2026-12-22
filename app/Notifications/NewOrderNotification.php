<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['audience' => 'admin', 'category' => 'orders', 'icon' => '🛒', 'title' => 'Đơn hàng mới '.$this->order->order_code,
            'message' => $this->order->customer_name.' vừa đặt đơn '.number_format($this->order->total).'₫.',
            'url' => route('admin.orders.show', $this->order)];
    }
}
