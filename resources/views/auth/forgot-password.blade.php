@extends('layouts.app')
@section('title', 'Quên mật khẩu')
@section('content')
<div class="container-site py-16"><form method="POST" action="{{ route('password.email') }}" class="mx-auto max-w-xl card p-8 sm:p-10">
    @csrf
    <h1 class="text-2xl font-black text-slate-950 sm:text-3xl">Quên mật khẩu</h1>
    <p class="mt-2 text-sm text-slate-500">Nhập email đã đăng ký, chúng tôi sẽ gửi liên kết để bạn đặt mật khẩu mới.</p>
    <x-form-errors class="mt-6" />
    @if(session('reset_status'))
        <div role="status" class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">✓ {{ session('reset_status') }}</div>
    @endif
    @if(session('reset_error'))
        <div role="alert" class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-700">{{ session('reset_error') }}</div>
    @endif
    <div class="mt-8 grid gap-5">
        <div>
            <label class="form-label" for="email">Email <span class="text-brand-600">*</span></label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            <x-input-error field="email" :messages="$errors->get('email')" />
        </div>
        <button class="btn-primary w-full py-4">Gửi liên kết</button>
    </div>
    <p class="mt-6 text-center text-sm text-slate-500"><a class="font-bold text-brand-600" href="{{ route('login') }}">Quay lại đăng nhập</a></p>
</form></div>
@endsection
