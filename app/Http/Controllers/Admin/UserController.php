<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\PasswordRecoveryService;
use App\Support\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with(['roles:id,name,slug'])
            ->withCount('orders')
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'like', '%'.$request->string('q')->toString().'%')
                ->orWhere('email', 'like', '%'.$request->string('q')->toString().'%')
                ->orWhere('phone', 'like', '%'.$request->string('q')->toString().'%')))
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')->toString()))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users, 'roles' => UserRole::cases(), 'statuses' => UserStatus::cases(),
            'rbacRoles' => Role::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'Bạn không thể tự thay đổi quyền hoặc khóa tài khoản của mình.');

        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
            'status' => ['required', Rule::enum(UserStatus::class)],
            'department' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
            'role_ids' => ['nullable', 'array'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
        ]);
        $roleIds = $validated['role_ids'] ?? [];
        unset($validated['role_ids']);
        $user->update($validated);
        $user->roles()->syncWithPivotValues($roleIds, ['assigned_by' => $request->user()->id]);

        return back()->with('success', 'Thông tin tài khoản đã được cập nhật.');
    }

    public function passwordReset(
        Request $request,
        User $user,
        AuditLogger $auditLogger,
        PasswordRecoveryService $passwordRecovery
    ): RedirectResponse {
        abort_unless(
            $user->status === UserStatus::Active,
            422,
            'Chỉ có thể khôi phục mật khẩu cho tài khoản đang hoạt động.'
        );

        $recovery = $passwordRecovery->createLink($user);
        $delivery = $passwordRecovery->sendEmail($user, $recovery['token']) ? 'email' : 'secure_copy';

        $auditLogger->log(
            $request,
            'password_reset_link_created',
            $user,
            newValues: ['delivery' => $delivery]
        );

        if ($delivery === 'email') {
            return back()->with('success', "Đã gửi liên kết đặt lại mật khẩu tới email {$user->email}.");
        }

        return back()
            ->with('success', 'Đã tạo liên kết khôi phục một lần. Chỉ gửi liên kết này sau khi đã xác minh đúng chủ tài khoản.')
            ->with('admin_password_reset_url', $recovery['url'])
            ->with('admin_password_reset_user', $user->only(['name', 'email', 'phone']));
    }
}
