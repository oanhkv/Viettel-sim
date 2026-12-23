<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Password;
use Throwable;

class PasswordRecoveryService
{
    /**
     * @return array{token: string, url: string}
     */
    public function createLink(User $user): array
    {
        $token = Password::broker()->createToken($user);

        return [
            'token' => $token,
            'url' => rtrim((string) config('app.url'), '/').route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ], false),
        ];
    }

    public function sendEmail(User $user, string $token): bool
    {
        if (config('mail.default') === 'log') {
            return false;
        }

        try {
            $user->notify(new ResetPasswordNotification($token));

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
