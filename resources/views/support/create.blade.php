@extends('layouts.app')

@section('title', $isPasswordRecovery ? 'Hỗ trợ khôi phục tài khoản' : 'Trung tâm hỗ trợ khách hàng')

@section('content')
<section class="bg-slate-950 py-16 text-white">
    <div class="container-site grid gap-10 lg:grid-cols-2">
        <div>
            <p class="text-xs font-black tracking-widest text-brand-400 uppercase">
                {{ $isPasswordRecovery ? 'Xác minh tài khoản' : 'Chăm sóc khách hàng' }}
            </p>
            <h1 class="mt-4 text-3xl font-black sm:text-4xl">
                {{ $isPasswordRecovery ? 'Chúng tôi giúp bạn lấy lại quyền truy cập' : 'Chúng tôi luôn sẵn sàng hỗ trợ' }}
            </h1>
            <p class="mt-5 leading-8 text-slate-300">
                @if($isPasswordRecovery)
                    Nhân viên sẽ đối chiếu thông tin tài khoản và cấp liên kết đặt lại mật khẩu dùng một lần. Chúng tôi không thể xem mật khẩu cũ.
                @else
                    Tư vấn chọn số, đăng ký chính chủ, thanh toán, giao hàng và chăm sóc sau bán hàng.
                @endif
            </p>

            @if($isPasswordRecovery)
                <div class="mt-8 rounded-3xl border border-amber-300/20 bg-amber-300/10 p-5 text-sm leading-7 text-amber-100">
                    <strong class="block text-white">Lưu ý bảo mật</strong>
                    Không gửi mật khẩu, mã OTP, số thẻ hoặc mã bảo mật ngân hàng. Nhân viên chỉ cần thông tin nhận diện cơ bản để hỗ trợ xác minh.
                </div>
            @endif

            <div class="mt-8 grid gap-3 text-sm">
                <p>☎ Tổng đài: <strong>1800 8098</strong></p>
                <p>💬 Chat trực tuyến: 08:00–22:00</p>
                <p>✉ support@viettel-sim.vn</p>
            </div>
        </div>

        <form class="rounded-3xl bg-white p-7 text-slate-700" action="{{ route('support.store') }}" method="POST">
            @csrf
            <h2 class="text-xl font-black text-slate-950">Gửi yêu cầu hỗ trợ</h2>
            <x-form-errors class="mt-5" />
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="form-label" for="subject">Chủ đề <span class="text-brand-600">*</span></label>
                    <input id="subject" class="form-input" name="subject" value="{{ old('subject', $defaults['subject']) }}" required>
                    <x-input-error field="subject" :messages="$errors->get('subject')" />
                </div>
                <div>
                    <label class="form-label" for="customer_name">Họ và tên <span class="text-brand-600">*</span></label>
                    <input id="customer_name" class="form-input" name="customer_name" value="{{ old('customer_name', $user?->name) }}" required autocomplete="name">
                    <x-input-error field="customer_name" :messages="$errors->get('customer_name')" />
                </div>
                <div>
                    <label class="form-label" for="customer_phone">Số điện thoại</label>
                    <input id="customer_phone" class="form-input" name="customer_phone" value="{{ old('customer_phone', $user?->phone) }}" autocomplete="tel">
                    <x-input-error field="customer_phone" :messages="$errors->get('customer_phone')" />
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="customer_email">Email đăng ký <span class="text-brand-600">*</span></label>
                    <input id="customer_email" class="form-input" type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required autocomplete="email">
                    <x-input-error field="customer_email" :messages="$errors->get('customer_email')" />
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label" for="message">Nội dung <span class="text-brand-600">*</span></label>
                    <textarea id="message" class="form-input" rows="6" name="message" required>{{ old('message', $defaults['message']) }}</textarea>
                    <x-input-error field="message" :messages="$errors->get('message')" />
                </div>
            </div>
            <button class="btn-primary mt-5 w-full justify-center">Gửi yêu cầu</button>
        </form>
    </div>
</section>
@endsection
