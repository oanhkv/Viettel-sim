@extends('layouts.admin')

@section('title', 'Khách hàng và nhân sự')
@section('page-title', 'Quản lý người dùng')

@section('content')
<div>
    <h1 class="text-2xl font-black text-slate-950">Khách hàng và nhân sự</h1>
    <p class="mt-1 text-sm text-slate-500">Quản lý hồ sơ, vai trò, trạng thái truy cập và hỗ trợ khôi phục tài khoản.</p>
</div>

@if(session('admin_password_reset_url'))
    @php($resetUser = session('admin_password_reset_user', []))
    <section class="mt-6 rounded-3xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-xs font-black tracking-widest text-amber-700 uppercase">Liên kết khôi phục dùng một lần</p>
                <h2 class="mt-2 font-black text-slate-950">{{ $resetUser['name'] ?? 'Người dùng' }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $resetUser['email'] ?? '' }}
                    @if(!empty($resetUser['phone'])) · {{ $resetUser['phone'] }} @endif
                </p>
            </div>
            <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-amber-700">Hết hạn sau {{ config('auth.passwords.users.expire') }} phút</span>
        </div>
        <p class="mt-4 text-sm leading-6 text-slate-700">
            Chỉ sao chép và gửi liên kết sau khi đã xác minh đúng chủ tài khoản qua số điện thoại, email hoặc cuộc hội thoại hỗ trợ. Không lưu liên kết vào ghi chú nội bộ.
        </p>
        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
            <input
                class="form-input min-w-0 grow bg-white font-mono text-xs"
                value="{{ session('admin_password_reset_url') }}"
                readonly
                aria-label="Liên kết đặt lại mật khẩu"
            >
            <button type="button" class="btn-primary shrink-0 justify-center" data-copy="{{ session('admin_password_reset_url') }}">
                Sao chép liên kết
            </button>
        </div>
    </section>
@endif

<form class="admin-card mt-6 grid gap-3 sm:grid-cols-[1fr_220px_auto]">
    <input class="form-input" name="q" value="{{ request('q') }}" placeholder="Tên, email hoặc điện thoại">
    <select class="form-input" name="role">
        <option value="">Mọi vai trò</option>
        @foreach($roles as $role)
            <option value="{{ $role->value }}" @selected(request('role') === $role->value)>{{ $role->label() }}</option>
        @endforeach
    </select>
    <button class="btn-secondary justify-center">Lọc</button>
</form>

<div class="mt-6 grid gap-4">
    @foreach($users as $user)
        <article class="admin-card">
            <div class="flex flex-col justify-between gap-5 xl:flex-row xl:items-start">
                <div class="flex min-w-0 items-center gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-slate-100 font-black text-slate-700">
                        {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-slate-950">{{ $user->name }}</strong>
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-600">{{ $user->status->label() }}</span>
                        </div>
                        <p class="mt-1 break-all text-xs text-slate-500">{{ $user->code }} · {{ $user->email }} · {{ $user->phone }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ $user->orders_count }} đơn hàng</p>
                    </div>
                </div>

                @if(auth()->user()->hasPermission('users.update'))
                    <div class="grid w-full gap-3 xl:max-w-3xl">
                        @if(! $user->is(auth()->user()))
                            <form class="grid gap-2 sm:grid-cols-4" action="{{ route('admin.users.update', $user) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select class="form-input py-2" name="role" aria-label="Vai trò chính">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                    @endforeach
                                </select>
                                <select class="form-input py-2" name="status" aria-label="Trạng thái">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->value }}" @selected($user->status === $status)>{{ $status->label() }}</option>
                                    @endforeach
                                </select>
                                <input class="form-input py-2" name="department" value="{{ $user->department }}" placeholder="Phòng ban">
                                <button class="btn-primary justify-center py-2">Lưu thay đổi</button>
                                <div class="flex flex-wrap gap-2 sm:col-span-4">
                                    @foreach($rbacRoles as $rbacRole)
                                        <label class="rounded-lg bg-slate-50 px-3 py-2 text-xs">
                                            <input
                                                type="checkbox"
                                                name="role_ids[]"
                                                value="{{ $rbacRole->id }}"
                                                class="mr-1 accent-brand-600"
                                                @checked($user->roles->contains($rbacRole))
                                            >
                                            {{ $rbacRole->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </form>
                        @else
                            <p class="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-500">Đây là tài khoản đang đăng nhập; quyền của chính bạn không thể chỉnh sửa tại đây.</p>
                        @endif

                        <div class="flex flex-col gap-3 border-t border-slate-200 pt-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs leading-5 text-slate-500">
                                Hệ thống không thể xem mật khẩu cũ. Liên kết mới chỉ dùng một lần.
                            </p>
                            <form action="{{ route('admin.users.password-reset', $user) }}" method="POST">
                                @csrf
                                <button
                                    class="btn-secondary w-full justify-center whitespace-nowrap sm:w-auto"
                                    @disabled($user->status !== \App\Enums\UserStatus::Active)
                                    onclick="return confirm('Bạn đã xác minh đúng chủ tài khoản và muốn tạo liên kết đặt lại mật khẩu?')"
                                >
                                    <x-icon name="lock" class="size-4" /> Khôi phục mật khẩu
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="text-sm text-slate-500">
                        {{ $user->role->label() }} · {{ $user->department ?: 'Chưa có phòng ban' }}
                    </div>
                @endif
            </div>
        </article>
    @endforeach
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
