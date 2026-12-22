<?php

namespace App\Notifications;

use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewSupportMessageNotification extends Notification
{
    use Queueable;

    public function __construct(public SupportConversation $conversation, public SupportMessage $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $forStaff = $this->message->sender_type === 'customer';

        return ['audience' => $forStaff ? 'admin' : 'customer', 'category' => 'support', 'icon' => '💬', 'title' => $forStaff ? 'Tin nhắn hỗ trợ mới' : 'Nhân viên đã phản hồi',
            'message' => $this->conversation->subject.': '.str($this->message->message)->limit(100),
            'url' => $forStaff ? route('admin.support.show', $this->conversation) : route('account.support.show', $this->conversation)];
    }
}
