<?php

namespace App\Http\Controllers;

use App\Enums\LoginStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\LoginHistoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function loginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request, LoginHistoryService $loginHistory): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $loginHistory->record($request, $user, $credentials['email'], LoginStatus::Failed);
            throw ValidationException::withMessages(['email' => 'Email hoặc mật khẩu không chính xác.']);
        }

        if ($request->user()->status !== UserStatus::Active) {
            $loginHistory->record($request, $request->user(), $credentials['email'], LoginStatus::Blocked);
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Tài khoản đang bị khóa hoặc tạm ngưng.']);
        }

        $request->session()->regenerate();
        $request->user()->update(['last_login_at' => now()]);
        $loginHistory->record($request, $request->user(), $credentials['email'], LoginStatus::Success);

        return redirect()->intended($request->user()->canAccessAdmin() ? route('admin.dashboard') : route('home'));
    }

    public function registerForm(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request, LoginHistoryService $loginHistory): RedirectResponse
    {
        $user = User::create([
            ...$request->safe()->only(['name', 'email', 'phone', 'password']),
            'code' => 'KH'.now()->format('ymd').Str::upper(Str::random(4)),
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        $loginHistory->record($request, $user, $user->email, LoginStatus::Success);

        return redirect()->route('home')->with('success', 'Tạo tài khoản thành công. Chào mừng bạn đến Viettel SIM Store!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất an toàn.');
    }
}
