<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public function __construct(private readonly string $token) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Dùng APP_URL thay vì tên miền của request để liên kết không bị giả mạo qua header Host.
        $url = rtrim((string) config('app.url'), '/').route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false);

        return (new MailMessage)
            ->subject('Đặt lại mật khẩu - '.config('app.name'))
            ->view('emails.reset-password', [
                'name' => $notifiable->name,
                'url' => $url,
                'minutes' => config('auth.passwords.users.expire'),
            ]);
    }
}
