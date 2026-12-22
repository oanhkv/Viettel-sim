@extends('layouts.app')
@section('title', 'Hồ sơ cá nhân')
@section('content')
<section class="container-site py-10">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account-sidebar active="profile" />
        <main class="min-w-0">
            <div>
                <p class="eyebrow">TÀI KHOẢN CỦA TÔI</p>
                <h1 class="section-title">Hồ sơ cá nhân</h1>
                <p class="mt-2 text-sm text-slate-500">Cập nhật thông tin liên hệ và bảo mật tài khoản của bạn.</p>
            </div>

            <div class="mt-7 grid gap-6 xl:grid-cols-[1fr_380px]">
                <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="card p-6 sm:p-8">
                    @csrf @method('PUT')
                    <x-form-errors class="mb-6" />
                    <div class="flex flex-col gap-5 border-b border-slate-100 pb-7 sm:flex-row sm:items-center">
                        <div class="relative">
                            @if($user->avatar)
                                <img src="{{ asset('storage/'.$user->avatar) }}" alt="Ảnh đại diện" class="size-24 rounded-3xl object-cover">
                            @else
                                <span class="grid size-24 place-items-center rounded-3xl bg-gradient-to-br from-brand-100 to-brand-50 text-3xl font-black text-brand-700">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                            @endif
                            <span class="absolute -right-2 -bottom-2 grid size-9 place-items-center rounded-full bg-slate-950 text-white"><x-icon name="camera" class="size-4" /></span>
                        </div>
                        <div>
                            <label class="form-label" for="avatar">Ảnh đại diện</label>
                            <input id="avatar" class="block max-w-full text-sm text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-bold file:text-brand-700" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp">
                            <p class="mt-2 text-xs text-slate-400">JPG, PNG hoặc WebP, tối đa 2 MB.</p>
                            <x-input-error field="avatar" :messages="$errors->get('avatar')" />
                        </div>
                    </div>
                    <div class="mt-7 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="form-label" for="name">Họ và tên <span class="text-brand-600">*</span></label>
                            <input id="name" class="form-input" name="name" value="{{ old('name', $user->name) }}" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                            <x-input-error field="name" :messages="$errors->get('name')" />
                        </div>
                        <div>
                            <label class="form-label" for="email">Email <span class="text-brand-600">*</span></label>
                            <input id="email" class="form-input" type="email" name="email" value="{{ old('email', $user->email) }}" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                            <x-input-error field="email" :messages="$errors->get('email')" />
                        </div>
                        <div>
                            <label class="form-label" for="phone">Số điện thoại <span class="text-brand-600">*</span></label>
                            <input id="phone" class="form-input" name="phone" inputmode="numeric" value="{{ old('phone', $user->phone) }}" required aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}">
                            <x-input-error field="phone" :messages="$errors->get('phone')" />
                        </div>
                        <div>
                            <label class="form-label" for="date_of_birth">Ngày sinh</label>
                            <input id="date_of_birth" class="form-input" type="date" name="date_of_birth" max="{{ now()->toDateString() }}" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
                            <x-input-error field="date_of_birth" :messages="$errors->get('date_of_birth')" />
                        </div>
                        <div>
                            <label class="form-label">Mã khách hàng</label>
                            <input class="form-input bg-slate-50" value="{{ $user->code }}" disabled>
                        </div>
                    </div>
                    <button class="btn-primary mt-7" type="submit"><x-icon name="check" class="size-4" /> Lưu thay đổi</button>
                </form>

                <form action="{{ route('account.password.update') }}" method="POST" class="card h-fit p-6 sm:p-7">
                    @csrf @method('PUT')
                    <span class="grid size-11 place-items-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="lock" /></span>
                    <h2 class="mt-4 text-xl font-black text-slate-950">Đổi mật khẩu</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Nên dùng tối thiểu 8 ký tự, gồm chữ và số.</p>
                    <div class="mt-6 grid gap-4">
                        <div>
                            <label class="form-label" for="current_password">Mật khẩu hiện tại</label>
                            <input id="current_password" class="form-input" type="password" name="current_password" required autocomplete="current-password">
                            <x-input-error field="current_password" :messages="$errors->get('current_password')" />
                        </div>
                        <div>
                            <label class="form-label" for="password">Mật khẩu mới</label>
                            <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password">
                            <x-input-error field="password" :messages="$errors->get('password')" />
                        </div>
                        <div>
                            <label class="form-label" for="password_confirmation">Xác nhận mật khẩu mới</label>
                            <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>
                    <button class="btn-secondary mt-5 w-full" type="submit">Cập nhật mật khẩu</button>
                </form>
            </div>
        </main>
    </div>
</section>
@endsection
