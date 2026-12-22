@extends('layouts.app')
@section('title', 'Thanh toán đơn hàng')
@section('content')
<div class="container-site py-12">
    <div class="mb-8"><p class="text-sm font-bold text-brand-600">Giỏ hàng / Thanh toán</p><h1 class="mt-2 text-3xl font-black text-slate-950 sm:text-4xl">Thông tin thanh toán</h1></div>
    <x-form-errors class="mb-6" />
    <form action="{{ route('checkout.store') }}" method="POST" class="grid gap-8 lg:grid-cols-[1fr_400px]">@csrf
        <div class="grid gap-6">
            <section class="card p-6 sm:p-8">
                <div class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-full bg-brand-600 font-black text-white">1</span><h2 class="text-xl font-black text-slate-950">Thông tin nhận hàng</h2></div>
                @if($address)<div class="mt-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm"><x-icon name="map-pin" class="mt-0.5 size-5 shrink-0 text-emerald-700" /><div><strong class="text-emerald-800">Đang dùng địa chỉ mặc định</strong><p class="mt-1 text-emerald-700">{{ $address->address_line }}, {{ $address->ward }}, {{ $address->district }}, {{ $address->province }}</p></div></div>@endif
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    @php
                        $fields = [
                            ['customer_name','Họ và tên','text',old('customer_name', $address?->recipient_name ?? $user?->name),'Nguyễn Văn An'],
                            ['customer_phone','Số điện thoại','tel',old('customer_phone', $address?->phone ?? $user?->phone),'0987654321'],
                            ['customer_email','Email nhận thông báo','email',old('customer_email', $user?->email),'email@example.com'],
                            ['province','Tỉnh / Thành phố','text',old('province', $address?->province),'TP. Hồ Chí Minh'],
                            ['district','Quận / Huyện','text',old('district', $address?->district),'Quận 1'],
                            ['ward','Phường / Xã','text',old('ward', $address?->ward),'Phường Bến Nghé'],
                            ['address_line','Địa chỉ chi tiết','text',old('address_line', $address?->address_line),'Số nhà, tên đường'],
                        ];
                    @endphp
                    @foreach($fields as [$name,$label,$type,$value,$placeholder])
                        <div @class(['sm:col-span-2' => $name === 'customer_email'])>
                            <label class="form-label" for="{{ $name }}">{{ $label }} <span class="text-brand-600">*</span></label>
                            <input id="{{ $name }}" class="form-input" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}" required aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}">
                            <x-input-error :field="$name" :messages="$errors->get($name)" />
                        </div>
                    @endforeach
                    <div class="sm:col-span-2"><label class="form-label" for="customer_note">Ghi chú đơn hàng</label><textarea id="customer_note" class="form-input" rows="3" name="customer_note" maxlength="1000" placeholder="Thời gian nhận hàng hoặc yêu cầu khác">{{ old('customer_note') }}</textarea><x-input-error field="customer_note" :messages="$errors->get('customer_note')" /></div>
                </div>
            </section>
            <section class="card p-6 sm:p-8">
                <div class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-full bg-brand-600 font-black text-white">2</span><h2 class="text-xl font-black text-slate-950">Phương thức thanh toán</h2></div>
                <div class="mt-6 grid gap-3">@foreach($paymentMethods as $method)<label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-slate-200 p-4 hover:border-brand-300"><input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method','cod')===$method->value) class="size-4 accent-brand-600" required><span class="grid size-11 place-items-center rounded-xl {{ $method->value==='momo' ? 'bg-pink-100 text-pink-700' : ($method->value==='vnpay' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }} font-black">{{ $method->value==='momo' ? 'M' : ($method->value==='vnpay' ? 'V' : '₫') }}</span><span><strong class="block text-slate-900">{{ $method->label() }}</strong><small class="text-slate-500">{{ $method->value==='cod' ? 'Thanh toán khi nhận SIM' : 'Chuyển đến cổng thanh toán bảo mật' }}</small></span></label>@endforeach</div>
                <x-input-error field="payment_method" :messages="$errors->get('payment_method')" />
            </section>
        </div>
        <aside class="card h-fit p-6 lg:sticky lg:top-24">
            <h2 class="text-lg font-black text-slate-950">Đơn hàng</h2><div class="mt-5 grid gap-3">@foreach($items as $sim)<div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3"><div><strong class="text-sm text-slate-900">{{ $sim->formattedPhoneNumber() }}</strong><p class="text-xs text-slate-500">{{ $sim->package_name }}</p></div><strong class="text-sm">{{ number_format($sim->price) }}₫</strong></div>@endforeach</div>
            <div class="mt-5"><label class="form-label" for="coupon_code">Mã ưu đãi</label><input id="coupon_code" class="form-input uppercase" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="VIETTEL100"><x-input-error field="coupon_code" :messages="$errors->get('coupon_code')" /></div>
            <div class="mt-5 grid gap-3 border-t border-slate-200 pt-5 text-sm"><div class="flex justify-between"><span>Tạm tính</span><strong>{{ number_format($subtotal) }}₫</strong></div><div class="flex justify-between"><span>Giao hàng</span><strong>{{ $subtotal >= 1000000 ? 'Miễn phí' : '30.000₫' }}</strong></div><div class="flex items-end justify-between pt-2"><span class="font-bold">Tổng cộng</span><strong class="text-2xl text-brand-600">{{ number_format($subtotal + ($subtotal >= 1000000 ? 0 : 30000)) }}₫</strong></div></div>
            <label class="mt-5 flex items-start gap-3 text-xs leading-5 text-slate-500"><input type="checkbox" name="terms" value="1" class="mt-1 accent-brand-600" @checked(old('terms')) required>Tôi đồng ý với điều khoản mua hàng, chính sách bảo mật và xác nhận thông tin cung cấp là chính xác.</label><x-input-error field="terms" :messages="$errors->get('terms')" />
            <button class="btn-primary mt-5 w-full py-4" type="submit"><x-icon name="lock" class="size-4" /> Xác nhận đặt hàng</button><p class="mt-3 flex items-center justify-center gap-1 text-center text-[11px] text-slate-400"><x-icon name="shield" class="size-3.5" /> Thông tin được mã hóa và bảo mật</p>
        </aside>
    </form>
</div>
@endsection
