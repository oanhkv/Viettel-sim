<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
        ]);

        if (config('mail.default') === 'log') {
            return back()->withInput()->with('reset_error', 'Trang web chưa cài đặt gửi email nên chưa thể gửi liên kết. Vui lòng liên hệ quản trị viên.');
        }

        try {
            Password::sendResetLink(['email' => $data['email'], 'status' => UserStatus::Active->value]);
        } catch (Throwable $exception) {
            report($exception);
        }

        // Luôn trả về cùng một thông báo để không lộ email nào đã đăng ký.
        return back()->with('reset_status', 'Nếu email này đã đăng ký, bạn sẽ nhận được liên kết đặt lại mật khẩu trong ít phút. Hãy kiểm tra cả thư rác.');
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->string('email')->toString()]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $credentials = [
            ...$request->safe()->only(['email', 'password', 'token']),
            'password_confirmation' => $request->input('password_confirmation'),
            'status' => UserStatus::Active->value,
        ];

        $status = Password::reset($credentials, function (User $user, string $password): void {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();

            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => 'Liên kết không hợp lệ hoặc đã hết hạn. Vui lòng yêu cầu liên kết mới.',
            ]);
        }

        return redirect()->route('login')->with('success', 'Mật khẩu đã được đặt lại. Vui lòng đăng nhập bằng mật khẩu mới.');
    }
}
