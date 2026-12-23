@extends('layouts.app')

@section('title', 'Quên mật khẩu')

@section('content')
<section class="relative overflow-hidden bg-slate-950 py-14 text-white sm:py-20">
    <div class="absolute -top-32 right-0 size-80 rounded-full bg-brand-600/20 blur-3xl"></div>
    <div class="container-site relative grid gap-8 lg:grid-cols-[.9fr_1.1fr] lg:items-start">
        <div class="py-4">
            <p class="text-xs font-black tracking-[.2em] text-brand-400 uppercase">Khôi phục tài khoản an toàn</p>
            <h1 class="mt-4 max-w-xl text-3xl font-black leading-tight sm:text-5xl">Tạo mật khẩu mới chỉ trong vài phút</h1>
            <p class="mt-5 max-w-xl leading-8 text-slate-300">
                Mật khẩu cũ được mã hóa một chiều nên nhân viên không thể xem hoặc gửi lại. Bạn sẽ tự tạo mật khẩu mới bằng liên kết dùng một lần.
            </p>

            <ol class="mt-8 grid gap-4">
                @foreach([
                    ['1', 'Nhập email đăng ký', 'Hệ thống kiểm tra tài khoản mà không công khai email có tồn tại hay không.'],
                    ['2', 'Mở liên kết trong email', 'Liên kết có thời hạn và tự hết hiệu lực sau khi sử dụng thành công.'],
                    ['3', 'Tạo mật khẩu mới', 'Mọi phiên đăng nhập cũ sẽ được đăng xuất để bảo vệ tài khoản.'],
                ] as [$number, $title, $description])
                    <li class="flex gap-4 rounded-2xl border border-white/10 bg-white/5 p-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-600 font-black">{{ $number }}</span>
                        <span>
                            <strong class="block text-white">{{ $title }}</strong>
                            <small class="mt-1 block leading-5 text-slate-400">{{ $description }}</small>
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="rounded-[2rem] bg-white p-6 text-slate-700 shadow-2xl shadow-black/20 sm:p-9">
            <h2 class="text-2xl font-black text-slate-950">Nhận liên kết đặt lại mật khẩu</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Nhập đúng email bạn đã dùng khi đăng ký tài khoản.</p>

            <x-form-errors class="mt-6" />

            @if(session('reset_status'))
                <div role="status" class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold leading-6 text-emerald-700">
                    ✓ {{ session('reset_status') }}
                </div>
            @endif

            @if(session('reset_error'))
                <div role="alert" class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold leading-6 text-amber-800">
                    {{ session('reset_error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-7 grid gap-5">
                @csrf
                <div>
                    <label class="form-label" for="email">Email đăng ký <span class="text-brand-600">*</span></label>
                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="vidu@email.com"
                        required
                        autocomplete="email"
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    >
                    <x-input-error field="email" :messages="$errors->get('email')" />
                </div>
                <button class="btn-primary w-full justify-center py-4">Gửi liên kết khôi phục</button>
            </form>

            <div class="my-7 flex items-center gap-3 text-xs font-bold text-slate-400">
                <span class="h-px grow bg-slate-200"></span>
                KHÔNG CÒN TRUY CẬP EMAIL?
                <span class="h-px grow bg-slate-200"></span>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <h3 class="font-black text-slate-950">Liên hệ quản trị viên để xác minh</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Hãy cung cấp họ tên, số điện thoại và email đã đăng ký. Sau khi xác minh, nhân viên chỉ gửi liên kết đặt lại mật khẩu, không yêu cầu mật khẩu hay mã OTP của bạn.
                </p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <button
                        type="button"
                        data-open-chat
                        data-chat-message="Tôi quên mật khẩu và cần hỗ trợ xác minh tài khoản để nhận liên kết đặt lại mật khẩu."
                        class="btn-primary justify-center"
                    >
                        <x-icon name="message-circle" class="size-4" /> Chat với hỗ trợ
                    </button>
                    <a class="btn-secondary justify-center" href="{{ route('support.create', ['topic' => 'password-recovery']) }}">
                        Gửi phiếu hỗ trợ
                    </a>
                </div>
            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                Đã nhớ mật khẩu?
                <a class="font-black text-brand-600 hover:text-brand-700" href="{{ route('login') }}">Quay lại đăng nhập</a>
            </p>
        </div>
    </div>
</section>
@endsection
