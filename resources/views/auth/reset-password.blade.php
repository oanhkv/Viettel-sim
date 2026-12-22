@extends('layouts.app')
@section('title', 'Đặt lại mật khẩu')
@section('content')
<div class="container-site py-16"><form method="POST" action="{{ route('password.store') }}" class="mx-auto max-w-xl card p-8 sm:p-10">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h1 class="text-2xl font-black text-slate-950 sm:text-3xl">Đặt lại mật khẩu</h1>
    <p class="mt-2 text-sm text-slate-500">Mật khẩu cần ít nhất 8 ký tự, bao gồm chữ và số.</p>
    <x-form-errors class="mt-6" />
    <div class="mt-8 grid gap-5">
        <div>
            <label class="form-label" for="email">Email <span class="text-brand-600">*</span></label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            <x-input-error field="email" :messages="$errors->get('email')" />
        </div>
        <div>
            <label class="form-label" for="password">Mật khẩu mới <span class="text-brand-600">*</span></label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
            <x-input-error field="password" :messages="$errors->get('password')" />
        </div>
        <div>
            <label class="form-label" for="password_confirmation">Nhập lại mật khẩu mới <span class="text-brand-600">*</span></label>
            <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}">
            <x-input-error field="password_confirmation" :messages="$errors->get('password_confirmation')" />
        </div>
        <button class="btn-primary w-full py-4">Lưu mật khẩu mới</button>
    </div>
    <p class="mt-6 text-center text-sm text-slate-500">Liên kết hết hạn? <a class="font-bold text-brand-600" href="{{ route('password.request') }}">Gửi lại liên kết</a></p>
</form></div>
@endsection
