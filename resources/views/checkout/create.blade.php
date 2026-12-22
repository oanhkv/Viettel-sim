@extends('layouts.app')
@section('title', 'Thanh toán đơn hàng')
@section('content')
@php
    $hasSavedContact = (bool) ($user && $address);
    $showContactForm = ! $hasSavedContact || $errors->hasAny(['customer_name','customer_phone','customer_email','province','district','ward','address_line']);
    $defaultDeliveryMethod = $hasPhysicalSims ? old('delivery_method', 'shipping') : 'digital';
    $defaultPayment = old('payment_method', match (true) {
        $hasEsims => 'vnpay',
        $defaultDeliveryMethod === 'store_pickup' => 'store',
        default => 'cod',
    });
    $visibleShippingFee = $defaultDeliveryMethod === 'shipping' ? $shippingFee : 0;
    $total = $subtotal + $visibleShippingFee;
@endphp

<section class="border-b border-slate-200 bg-white">
    <div class="container-site py-8">
        <div class="mx-auto grid max-w-4xl grid-cols-4 items-start">
            @foreach([['1','Giỏ hàng'],['2','Giao nhận'],['3','Thanh toán'],['4','Hoàn tất']] as $index => [$number,$label])
                <div class="relative text-center">
                    @if($index < 3)<div class="absolute top-4 left-1/2 h-0.5 w-full {{ $index < 2 ? 'bg-brand-300' : 'bg-slate-200' }}"></div>@endif
                    <span class="relative z-10 mx-auto grid size-8 place-items-center rounded-full {{ $index <= 1 ? 'bg-brand-600 text-white shadow-lg shadow-brand-200' : 'border border-slate-200 bg-white text-slate-400' }} text-xs font-black">{{ $number }}</span>
                    <span class="mt-2 block text-[10px] font-black {{ $index <= 1 ? 'text-brand-600' : 'text-slate-400' }} sm:text-xs">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="container-site py-10 lg:py-14">
    <div class="mb-8"><span class="eyebrow">Bước 2–3/4</span><h1 class="section-title">Giao nhận và thanh toán</h1><p class="mt-3 text-slate-500">Hệ thống đã phân loại quy trình phù hợp: {{ $fulfillmentType->label() }}.</p></div>
    <x-form-errors class="mb-6" />

    <form action="{{ route('checkout.store') }}" method="POST" class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_410px]" data-checkout-form>@csrf
        <div class="grid gap-6">
            <section class="card p-6 sm:p-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div class="flex items-center gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-2xl bg-brand-600 font-black text-white">1</span><div><h2 class="text-xl font-black text-slate-950">Thông tin người mua</h2><p class="mt-1 text-sm text-slate-500">Dùng để xác nhận đơn và đăng ký thuê bao.</p></div></div>
                    @if($hasSavedContact)<button type="button" class="text-sm font-black text-brand-600 hover:text-brand-700" data-contact-toggle>{{ $showContactForm ? 'Dùng lại thông tin đã lưu' : 'Thay đổi thông tin' }}</button>@endif
                </div>

                @if($hasSavedContact)
                    <div class="mt-6 rounded-[1.5rem] border border-emerald-200 bg-emerald-50 p-5 {{ $showContactForm ? 'hidden' : '' }}" data-contact-summary>
                        <div class="flex items-start gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-white"><x-icon name="check" class="size-5" /></span><div class="min-w-0"><div class="flex flex-wrap items-center gap-2"><strong class="text-slate-950">{{ $address->recipient_name ?: $user->name }}</strong><span class="rounded-full bg-white px-2.5 py-1 text-[10px] font-black text-emerald-700">Thông tin mặc định</span></div><p class="mt-1 text-sm text-slate-600">{{ $address->phone ?: $user->phone }} · {{ $user->email }}</p><p class="mt-2 text-sm leading-6 text-slate-600">{{ $address->address_line }}, {{ $address->ward }}, {{ $address->district }}, {{ $address->province }}</p></div></div>
                    </div>
                @endif

                <div class="mt-6 {{ $showContactForm ? '' : 'hidden' }}" data-contact-fields>
                    <div class="grid gap-5 sm:grid-cols-2">
                        @php
                            $fields = [
                                ['customer_name','Họ và tên','text',old('customer_name', $address?->recipient_name ?? $user?->name),'Nguyễn Văn An'],
                                ['customer_phone','Số điện thoại','tel',old('customer_phone', $address?->phone ?? $user?->phone),'0987654321'],
                                ['customer_email','Email nhận thông báo','email',old('customer_email', $user?->email),'email@example.com'],
                            ];
                        @endphp
                        @foreach($fields as [$name,$label,$type,$value,$placeholder])
                            <div @class(['sm:col-span-2' => $name === 'customer_email'])><label class="form-label" for="{{ $name }}">{{ $label }} <span class="text-brand-600">*</span></label><input id="{{ $name }}" class="form-input" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}" required aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"><x-input-error :field="$name" :messages="$errors->get($name)" /></div>
                        @endforeach
                    </div>
                </div>
            </section>

            @if($hasPhysicalSims)
                <section class="card overflow-hidden" data-delivery-section>
                    <div class="border-b border-sky-100 bg-sky-50 p-6 sm:p-8"><div class="flex items-start gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-sky-600 text-white"><x-icon name="sim" class="size-5" /></span><div><span class="text-[10px] font-black tracking-widest text-sky-700 uppercase">Quy trình SIM vật lý</span><h2 class="mt-1 text-xl font-black text-slate-950">Bạn muốn nhận SIM bằng cách nào?</h2><p class="mt-1 text-sm leading-6 text-slate-600">Chọn giao tận nơi hoặc đến cửa hàng Viettel phù hợp để nhận SIM và được hỗ trợ trực tiếp.</p></div></div></div>
                    <div class="p-6 sm:p-8">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="group cursor-pointer rounded-[1.5rem] border border-slate-200 p-5 hover:border-sky-300 has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50"><input type="radio" name="delivery_method" value="shipping" class="sr-only" @checked($defaultDeliveryMethod === 'shipping') required><span class="flex items-start gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-sky-100 text-sky-700"><x-icon name="home" class="size-5" /></span><span><strong class="block text-slate-950">Giao tận nơi</strong><small class="mt-1 block leading-5 text-slate-500">Giao đến địa chỉ đã đăng ký hoặc địa chỉ mới.</small></span></span><span class="mt-4 flex items-center justify-between text-xs font-bold text-sky-700"><span>{{ $shippingFee ? number_format($shippingFee).'₫' : 'Miễn phí' }}</span><span class="text-transparent group-has-[:checked]:text-sky-600">✓ Đã chọn</span></span></label>
                            <label class="group cursor-pointer rounded-[1.5rem] border border-slate-200 p-5 hover:border-emerald-300 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50"><input type="radio" name="delivery_method" value="store_pickup" class="sr-only" @checked($defaultDeliveryMethod === 'store_pickup') required><span class="flex items-start gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-emerald-100 text-emerald-700"><x-icon name="warehouse" class="size-5" /></span><span><strong class="block text-slate-950">Nhận tại cửa hàng</strong><small class="mt-1 block leading-5 text-slate-500">Miễn phí, chủ động thời gian và được hỗ trợ kích hoạt.</small></span></span><span class="mt-4 flex items-center justify-between text-xs font-bold text-emerald-700"><span>Miễn phí</span><span class="text-transparent group-has-[:checked]:text-emerald-600">✓ Đã chọn</span></span></label>
                        </div>
                        <x-input-error field="delivery_method" :messages="$errors->get('delivery_method')" />

                        <div class="mt-7 {{ $defaultDeliveryMethod === 'shipping' ? '' : 'hidden' }}" data-shipping-fields>
                            <div class="mb-5 flex items-center justify-between gap-4"><div><h3 class="font-black text-slate-950">Địa chỉ giao SIM</h3><p class="mt-1 text-sm text-slate-500">Nhân viên giao nhận sẽ liên hệ trước khi giao.</p></div><span class="rounded-full bg-sky-100 px-3 py-1.5 text-[10px] font-black text-sky-700">GIAO CÓ ĐỐI SOÁT</span></div>
                            @if($hasSavedContact)
                                <div class="mb-5 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm leading-6 text-sky-900 {{ $showContactForm ? 'hidden' : '' }}" data-contact-summary>Địa chỉ giao hàng đang dùng theo <strong>thông tin mặc định đã hiển thị ở phía trên</strong>. Chỉ mở biểu mẫu khi bạn muốn đổi người nhận hoặc địa chỉ.</div>
                            @endif
                            <div class="{{ $showContactForm ? '' : 'hidden' }}" data-contact-fields>
                                <div class="grid gap-5 sm:grid-cols-2">
                                    @foreach([
                                        ['province','Tỉnh / Thành phố',old('province', $address?->province),'TP. Hồ Chí Minh'],
                                        ['district','Quận / Huyện',old('district', $address?->district),'Quận 1'],
                                        ['ward','Phường / Xã',old('ward', $address?->ward),'Phường Bến Nghé'],
                                        ['address_line','Số nhà, tên đường',old('address_line', $address?->address_line),'123 Nguyễn Huệ'],
                                    ] as [$name,$label,$value,$placeholder])
                                        <div @class(['sm:col-span-2' => $name === 'address_line'])><label class="form-label" for="{{ $name }}">{{ $label }} <span class="text-brand-600">*</span></label><input id="{{ $name }}" class="form-input" type="text" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}" data-shipping-required aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"><x-input-error :field="$name" :messages="$errors->get($name)" /></div>
                                    @endforeach
                                    <div class="sm:col-span-2"><label class="form-label" for="preferred_delivery_time">Thời gian nhận hàng mong muốn</label><select id="preferred_delivery_time" class="form-input" name="preferred_delivery_time"><option value="">Nhân viên liên hệ trước khi giao</option>@foreach(['Giờ hành chính (08:00–17:30)','Buổi sáng (08:00–12:00)','Buổi chiều (13:00–17:30)','Buổi tối (18:00–20:00)'] as $time)<option value="{{ $time }}" @selected(old('preferred_delivery_time') === $time)>{{ $time }}</option>@endforeach</select></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-7 {{ $defaultDeliveryMethod === 'store_pickup' ? '' : 'hidden' }}" data-pickup-fields>
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><h3 class="font-black text-slate-950">Chọn cửa hàng nhận SIM</h3><p class="mt-1 text-sm text-slate-500">Hệ thống ưu tiên cửa hàng cùng tỉnh/thành và quận/huyện với địa chỉ của bạn.</p></div><button type="button" class="inline-flex items-center gap-2 text-sm font-black text-emerald-700 hover:text-emerald-800" data-use-location><x-icon name="map-pin" class="size-4" /> Dùng vị trí hiện tại</button></div>
                            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900" data-store-recommendation>Đang đề xuất cửa hàng theo địa chỉ đã đăng ký…</div>
                            <div class="mt-4 grid gap-3" data-pickup-store-list>
                                @foreach($pickupStores as $store)
                                    <label class="group cursor-pointer rounded-2xl border border-slate-200 p-4 hover:border-emerald-300 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50" data-pickup-store data-province="{{ $store->province }}" data-district="{{ $store->district }}" data-latitude="{{ $store->latitude }}" data-longitude="{{ $store->longitude }}">
                                        <input type="radio" name="pickup_warehouse_id" value="{{ $store->id }}" class="sr-only" @checked((string) old('pickup_warehouse_id') === (string) $store->id)>
                                        <div class="flex items-start justify-between gap-4"><div class="flex min-w-0 gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-700"><x-icon name="warehouse" class="size-5" /></span><div><div class="flex flex-wrap items-center gap-2"><strong class="text-slate-950">{{ $store->name }}</strong><span class="hidden rounded-full bg-emerald-600 px-2.5 py-1 text-[9px] font-black text-white" data-nearest-badge>GẦN BẠN NHẤT</span></div><p class="mt-1 text-sm leading-6 text-slate-500">{{ $store->address }}</p><p class="mt-2 text-xs text-slate-400">{{ $store->opening_hours }} · {{ $store->available_sims_count }} SIM sẵn sàng</p></div></div><span class="grid size-6 shrink-0 place-items-center rounded-full border border-slate-200 text-transparent group-has-[:checked]:border-emerald-600 group-has-[:checked]:bg-emerald-600 group-has-[:checked]:text-white">✓</span></div>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error field="pickup_warehouse_id" :messages="$errors->get('pickup_warehouse_id')" />
                        </div>

                        <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm leading-6 text-slate-700"><input type="checkbox" name="physical_sim_confirmation" value="1" class="mt-1 size-4 accent-sky-600" @checked(old('physical_sim_confirmation')) required data-label="mua và nhận SIM vật lý theo hình thức đã chọn"><span><strong class="block text-slate-950">Tôi xác nhận đây là SIM vật lý</strong>Tôi sẽ kiểm tra đúng số thuê bao, chuẩn bị giấy tờ đăng ký chính chủ và nhận SIM theo hình thức đã chọn.</span></label><x-input-error field="physical_sim_confirmation" :messages="$errors->get('physical_sim_confirmation')" />
                    </div>
                </section>
            @else
                <input type="hidden" name="delivery_method" value="digital"><input type="hidden" name="province" value=""><input type="hidden" name="district" value=""><input type="hidden" name="ward" value=""><input type="hidden" name="address_line" value="">
            @endif

            @if($hasEsims)
                <section class="card overflow-hidden">
                    <div class="border-b border-violet-100 bg-violet-50 p-6 sm:p-8"><div class="flex items-start gap-4"><span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-violet-600 text-white"><x-icon name="send" class="size-5" /></span><div><span class="text-[10px] font-black tracking-widest text-violet-700 uppercase">Quy trình eSIM</span><h2 class="mt-1 text-xl font-black text-slate-950">Thiết bị và email nhận QR</h2><p class="mt-1 text-sm leading-6 text-slate-600">Không giao thẻ SIM. Mã QR được phát hành sau khi thanh toán và xác minh chính chủ.</p></div></div></div>
                    <div class="p-6 sm:p-8">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div><label class="form-label" for="delivery_email">Email nhận mã QR <span class="text-brand-600">*</span></label><input id="delivery_email" class="form-input" type="email" name="delivery_email" value="{{ old('delivery_email', $user?->email) }}" placeholder="email@example.com" required><x-input-error field="delivery_email" :messages="$errors->get('delivery_email')" /></div>
                            <div><label class="form-label" for="device_model">Thiết bị sẽ cài eSIM <span class="text-brand-600">*</span></label><input id="device_model" class="form-input" name="device_model" value="{{ old('device_model') }}" placeholder="Ví dụ: iPhone 15 Pro" required><x-input-error field="device_model" :messages="$errors->get('device_model')" /></div>
                        </div>
                        <div class="mt-6 grid gap-3">
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-violet-200 p-4 text-sm leading-6"><input type="checkbox" name="esim_compatible" value="1" class="mt-1 size-4 accent-violet-600" @checked(old('esim_compatible')) required data-label="thiết bị hỗ trợ eSIM"><span><strong class="block text-slate-950">Thiết bị hỗ trợ eSIM và không bị khóa mạng</strong>Tôi đã kiểm tra trong phần Cài đặt hoặc thông số chính thức của thiết bị.</span></label><x-input-error field="esim_compatible" :messages="$errors->get('esim_compatible')" />
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-violet-200 p-4 text-sm leading-6"><input type="checkbox" name="activation_consent" value="1" class="mt-1 size-4 accent-violet-600" @checked(old('activation_consent')) required data-label="nhận và cài đặt mã QR eSIM"><span><strong class="block text-slate-950">Tôi hiểu quy trình cài đặt mã QR</strong>Mã QR chỉ quét trên thiết bị sử dụng; không xóa hồ sơ eSIM trước khi được hướng dẫn chuyển đổi.</span></label><x-input-error field="activation_consent" :messages="$errors->get('activation_consent')" />
                        </div>
                        <div class="mt-6 grid gap-3 sm:grid-cols-4">@foreach([['1','Thanh toán'],['2','Xác minh'],['3','Nhận QR'],['4','Kích hoạt']] as [$step,$label])<div class="rounded-2xl bg-violet-50 p-3 text-center"><span class="mx-auto grid size-7 place-items-center rounded-full bg-violet-600 text-[10px] font-black text-white">{{ $step }}</span><strong class="mt-2 block text-xs text-violet-900">{{ $label }}</strong></div>@endforeach</div>
                    </div>
                </section>
            @endif

            <section class="card p-6 sm:p-8">
                <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-2xl bg-brand-600 font-black text-white">{{ $hasPhysicalSims && $hasEsims ? '4' : '3' }}</span><div><h2 class="text-xl font-black text-slate-950">Xác minh và ghi chú</h2><p class="mt-1 text-sm text-slate-500">Áp dụng cho mọi thuê bao trước khi kích hoạt.</p></div></div>
                <label class="mt-6 flex cursor-pointer items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm leading-6"><input type="checkbox" name="identity_verification_consent" value="1" class="mt-1 size-4 accent-emerald-600" @checked(old('identity_verification_consent')) required data-label="xác minh thông tin thuê bao chính chủ"><span><strong class="block text-slate-950">Tôi đồng ý xác minh thuê bao chính chủ</strong>Nhân viên có thể liên hệ để hướng dẫn đối chiếu giấy tờ và ảnh chân dung theo quy định.</span></label><x-input-error field="identity_verification_consent" :messages="$errors->get('identity_verification_consent')" />
                <div class="mt-5"><label class="form-label" for="customer_note">Ghi chú cho đơn hàng</label><textarea id="customer_note" class="form-input" rows="3" name="customer_note" maxlength="1000" placeholder="Yêu cầu hỗ trợ, thời gian liên hệ hoặc thông tin cần lưu ý">{{ old('customer_note') }}</textarea><x-input-error field="customer_note" :messages="$errors->get('customer_note')" /></div>
            </section>

            <section class="card p-6 sm:p-8">
                <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-2xl bg-brand-600 font-black text-white">{{ $hasPhysicalSims && $hasEsims ? '5' : '4' }}</span><div><h2 class="text-xl font-black text-slate-950">Phương thức thanh toán</h2><p class="mt-1 text-sm text-slate-500" data-payment-hint>{{ $hasEsims ? 'eSIM cần thanh toán trực tuyến trước khi phát hành QR.' : ($defaultDeliveryMethod === 'store_pickup' ? 'Thanh toán tại cửa hàng được chọn mặc định; bạn cũng có thể trả trước trực tuyến.' : 'Chọn thanh toán khi nhận hàng hoặc thanh toán trực tuyến.') }}</p></div></div>
                <div class="mt-6 grid gap-3">
                    @foreach($paymentMethods as $method)
                        @php
                            $availability = match ($method) {
                                \App\Enums\PaymentMethod::Cod => 'shipping',
                                \App\Enums\PaymentMethod::Store => 'store_pickup',
                                default => 'all',
                            };
                            $availableInitially = $availability === 'all' || $availability === $defaultDeliveryMethod;
                            $description = match ($method) {
                                \App\Enums\PaymentMethod::Cod => 'Thanh toán cho nhân viên giao nhận khi nhận SIM.',
                                \App\Enums\PaymentMethod::Store => 'Thanh toán trực tiếp tại quầy sau khi kiểm tra SIM và hồ sơ.',
                                default => 'Thanh toán trước qua cổng bảo mật; xác nhận giao dịch ngay.',
                            };
                        @endphp
                        <label
                            class="group {{ $availableInitially ? '' : 'hidden' }} flex cursor-pointer items-center gap-4 rounded-2xl border border-slate-200 p-4 hover:border-brand-300 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/50"
                            data-payment-option="{{ $availability }}"
                        >
                            <input type="radio" name="payment_method" value="{{ $method->value }}" @checked($defaultPayment === $method->value && $availableInitially) @disabled(! $availableInitially) class="size-4 accent-brand-600" required>
                            <span class="grid size-12 place-items-center rounded-2xl {{ $method === \App\Enums\PaymentMethod::Momo ? 'bg-pink-100 text-pink-700' : ($method === \App\Enums\PaymentMethod::Vnpay ? 'bg-blue-100 text-blue-700' : ($method === \App\Enums\PaymentMethod::Store ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700')) }} font-black">
                                @if($method === \App\Enums\PaymentMethod::Store)
                                    <x-icon name="warehouse" class="size-5" />
                                @else
                                    {{ $method === \App\Enums\PaymentMethod::Momo ? 'M' : ($method === \App\Enums\PaymentMethod::Vnpay ? 'V' : '₫') }}
                                @endif
                            </span>
                            <span class="grow"><strong class="block text-slate-950">{{ $method->label() }}</strong><small class="mt-1 block text-slate-500">{{ $description }}</small></span>
                            <span class="grid size-6 place-items-center rounded-full border border-slate-200 text-transparent group-has-[:checked]:border-brand-600 group-has-[:checked]:bg-brand-600 group-has-[:checked]:text-white">✓</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error field="payment_method" :messages="$errors->get('payment_method')" />
            </section>
        </div>

        <aside class="h-fit xl:sticky xl:top-24">
            <div class="card p-6 sm:p-7">
                <div class="flex items-center justify-between gap-3"><h2 class="text-xl font-black text-slate-950">Đơn hàng</h2><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600">{{ $items->count() }} SIM</span></div>
                <div class="mt-5 grid gap-3">
                    @foreach($items as $sim)
                        <div class="rounded-2xl border border-slate-100 p-4"><div class="flex items-start justify-between gap-3"><div><div class="flex items-center gap-2"><strong class="text-slate-950">{{ $sim->formattedPhoneNumber() }}</strong><span class="rounded-full {{ $sim->sim_type->isEsim() ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' }} px-2 py-0.5 text-[9px] font-black">{{ $sim->sim_type->isEsim() ? 'eSIM' : 'VẬT LÝ' }}</span></div><p class="mt-1 text-xs text-slate-500">Gói {{ $sim->servicePackage?->code ?? $sim->package_name }} · {{ $sim->servicePackage?->data_benefit ?? $sim->data_allowance }}</p></div><strong class="whitespace-nowrap text-sm">{{ number_format($sim->price) }}₫</strong></div></div>
                    @endforeach
                </div>
                <div class="mt-5"><label class="form-label" for="coupon_code">Mã ưu đãi</label><div class="relative"><input id="coupon_code" class="form-input pr-24 uppercase" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="VIETTEL100"><span class="absolute top-1/2 right-4 -translate-y-1/2 text-[10px] font-black text-brand-600">ÁP DỤNG KHI ĐẶT</span></div><x-input-error field="coupon_code" :messages="$errors->get('coupon_code')" /></div>
                <div class="mt-5 grid gap-3 border-t border-slate-100 pt-5 text-sm"><div class="flex justify-between"><span class="text-slate-500">Tạm tính</span><strong>{{ number_format($subtotal) }}₫</strong></div>@if($hasPhysicalSims)<div class="flex justify-between"><span class="text-slate-500" data-delivery-fee-label>{{ $defaultDeliveryMethod === 'store_pickup' ? 'Nhận tại cửa hàng' : 'Phí giao SIM vật lý' }}</span><strong class="{{ $visibleShippingFee ? '' : 'text-emerald-600' }}" data-delivery-fee data-shipping-fee="{{ $shippingFee }}">{{ $visibleShippingFee ? number_format($visibleShippingFee).'₫' : 'Miễn phí' }}</strong></div>@endif @if($hasEsims)<div class="flex justify-between"><span class="text-slate-500">Phát hành QR eSIM</span><strong class="text-emerald-600">Miễn phí</strong></div>@endif<div class="flex items-end justify-between border-t border-slate-100 pt-4"><span class="font-black text-slate-950">Tổng cộng</span><strong class="text-3xl font-black text-brand-600" data-checkout-total data-subtotal="{{ $subtotal }}">{{ number_format($total) }}₫</strong></div></div>
                <p class="mt-2 text-right text-[11px] leading-5 text-slate-400">Mã ưu đãi hợp lệ sẽ được trừ khi tạo đơn. Phí gói cước định kỳ được hiển thị riêng trên từng sản phẩm.</p>
                <label class="mt-5 flex items-start gap-3 text-xs leading-5 text-slate-500"><input type="checkbox" name="terms" value="1" class="mt-1 size-4 accent-brand-600" @checked(old('terms')) required>Tôi đồng ý với điều khoản mua hàng, chính sách bảo mật và xác nhận thông tin cung cấp là chính xác.</label><x-input-error field="terms" :messages="$errors->get('terms')" />
                <button class="btn-primary mt-5 w-full py-4" type="submit" data-checkout-submit><x-icon name="lock" class="size-4" /> <span data-checkout-submit-label>{{ $hasEsims ? 'Đặt hàng và thanh toán' : ($defaultDeliveryMethod === 'store_pickup' ? 'Đặt SIM và nhận tại cửa hàng' : 'Xác nhận đặt hàng') }}</span></button>
                <a class="btn-secondary mt-3 w-full" href="{{ route('cart.index') }}">Quay lại giỏ hàng</a>
                <p class="mt-4 flex items-center justify-center gap-1 text-center text-[11px] text-slate-400"><x-icon name="shield" class="size-3.5" /> Thông tin được mã hóa và bảo mật</p>
            </div>
        </aside>
    </form>
</div>
@endsection
