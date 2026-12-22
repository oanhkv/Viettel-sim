<?php

namespace App\Services;

use App\Enums\LoginStatus;
use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\Request;

class LoginHistoryService
{
    public function record(Request $request, ?User $user, string $email, LoginStatus $status): LoginHistory
    {
        $userAgent = (string) $request->userAgent();

        return LoginHistory::create([
            'user_id' => $user?->id,
            'email' => mb_strtolower($email),
            'status' => $status,
            'ip_address' => $request->ip(),
            'user_agent' => $userAgent ?: null,
            'device' => $this->device($userAgent),
            'browser' => $this->browser($userAgent),
            'platform' => $this->platform($userAgent),
            'logged_in_at' => now(),
        ]);
    }

    private function device(string $userAgent): string
    {
        return match (true) {
            preg_match('/iPad|Tablet/i', $userAgent) === 1 => 'Máy tính bảng',
            preg_match('/Mobile|Android|iPhone/i', $userAgent) === 1 => 'Điện thoại',
            default => 'Máy tính',
        };
    }

    private function browser(string $userAgent): string
    {
        return match (true) {
            str_contains($userAgent, 'Edg/') => 'Microsoft Edge',
            str_contains($userAgent, 'OPR/') || str_contains($userAgent, 'Opera') => 'Opera',
            str_contains($userAgent, 'Firefox/') => 'Mozilla Firefox',
            str_contains($userAgent, 'Chrome/') => 'Google Chrome',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => 'Trình duyệt khác',
        };
    }

    private function platform(string $userAgent): string
    {
        return match (true) {
            preg_match('/iPhone|iPad|iPod/i', $userAgent) === 1 => 'iOS / iPadOS',
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'Windows') => 'Windows',
            preg_match('/Macintosh|Mac OS X/i', $userAgent) === 1 => 'macOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => 'Hệ điều hành khác',
        };
    }
}
