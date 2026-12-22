@extends('layouts.app')
@section('title', 'Đơn hàng '.$order->order_code)
@section('content')
@php
    $hasEsims = $order->items->contains(fn ($item) => $item->fulfillment_type === 'esim');
    $hasPhysicalSims = $order->items->contains(fn ($item) => $item->fulfillment_type === 'physical');
    $isStorePickup = $order->delivery_method->value === 'store_pickup';
    $paysAtStore = $order->payment_method === \App\Enums\PaymentMethod::Store;
@endphp

<div class="container-site py-12 lg:py-16">
    <div class="mx-auto max-w-5xl">
        <div class="overflow-hidden rounded-[2.5rem] bg-slate-950 text-white shadow-2xl">
            <div class="number-grid relative px-6 py-12 text-center sm:px-10">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 via-transparent to-brand-500/20"></div>
                <div class="relative"><span class="mx-auto grid size-20 place-items-center rounded-full border border-emerald-300/30 bg-emerald-400/15 text-4xl text-emerald-300">✓</span><span class="mt-6 inline-flex rounded-full bg-white/10 px-4 py-2 text-xs font-black tracking-wider text-emerald-300 uppercase">Đã tiếp nhận đơn hàng</span><h1 class="mt-4 text-3xl font-black sm:text-5xl">Cảm ơn bạn đã đặt SIM</h1><p class="mx-auto mt-4 max-w-2xl leading-7 text-slate-300">Mã đơn <strong class="text-white">{{ $order->order_code }}</strong> · Quy trình tiếp theo đã được tách rõ cho từng loại SIM để bạn không bị nhầm lẫn.</p></div>
            </div>
            <div class="grid border-t border-white/10 sm:grid-cols-3"><div class="p-5 text-center"><p class="text-[10px] tracking-widest text-slate-500 uppercase">Trạng thái</p><strong class="mt-1 block text-amber-300">{{ $order->status->label() }}</strong></div><div class="border-white/10 p-5 text-center sm:border-x"><p class="text-[10px] tracking-widest text-slate-500 uppercase">Thanh toán</p><strong class="mt-1 block">{{ $order->payment_status->label() }}</strong></div><div class="p-5 text-center"><p class="text-[10px] tracking-widest text-slate-500 uppercase">Hình thức nhận</p><strong class="mt-1 block">{{ $order->fulfillment_type->label() }}</strong></div></div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="grid gap-6">
                @if($hasPhysicalSims)
                    <section class="card overflow-hidden">
                        <div class="border-b border-sky-100 bg-sky-50 p-6"><div class="flex items-center gap-3"><span class="grid size-11 place-items-center rounded-2xl bg-sky-600 text-white"><x-icon name="{{ $isStorePickup ? 'warehouse' : 'sim' }}" class="size-5" /></span><div><span class="text-[10px] font-black tracking-widest text-sky-700 uppercase">SIM vật lý</span><h2 class="text-xl font-black text-slate-950">{{ $isStorePickup ? 'Quy trình nhận tại cửa hàng' : 'Quy trình giao hàng' }}</h2></div></div></div>
                        <div class="grid gap-5 p-6 sm:grid-cols-4">
                            @foreach($isStorePickup
                                ? [['1','Xác nhận','Nhân viên xác nhận đơn và giữ SIM.'],['2','Chuẩn bị','Đối soát đúng số thuê bao tại cửa hàng.'],['3','Đến cửa hàng','Mang giấy tờ chính chủ và mã đơn hàng.'],['4','Kích hoạt','Nhận SIM và được hỗ trợ kích hoạt.']]
                                : [['1','Xác nhận','Nhân viên gọi xác nhận đơn và hồ sơ.'],['2','Đóng gói','Đối soát đúng số thuê bao đã chọn.'],['3','Giao SIM','Giao đến địa chỉ của người nhận.'],['4','Kích hoạt','Đăng ký chính chủ và bắt đầu sử dụng.']]
                                as [$step,$title,$text])
                                <div><span class="grid size-8 place-items-center rounded-full bg-sky-100 text-xs font-black text-sky-700">{{ $step }}</span><strong class="mt-3 block text-sm text-slate-950">{{ $title }}</strong><p class="mt-1 text-xs leading-5 text-slate-500">{{ $text }}</p></div>
                            @endforeach
                        </div>
                        <div class="mx-6 mb-6 rounded-2xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">
                            @if($isStorePickup)
                                <strong class="text-slate-950">{{ $order->pickupWarehouse?->name ?? 'Cửa hàng nhận SIM' }}</strong><br>{{ $order->pickupWarehouse?->address }}@if($order->pickupWarehouse?->opening_hours)<br><strong class="text-slate-950">Giờ phục vụ:</strong> {{ $order->pickupWarehouse->opening_hours }}@endif
                            @else
                                <strong class="text-slate-950">Địa chỉ nhận:</strong> {{ $order->address_line }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}@if($order->preferred_delivery_time)<br><strong class="text-slate-950">Thời gian mong muốn:</strong> {{ $order->preferred_delivery_time }}@endif
                            @endif
                        </div>
                        @if($paysAtStore)
                            <div class="mx-6 mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm leading-6 text-emerald-900">
                                <strong>Thanh toán tại cửa hàng khi nhận SIM.</strong>
                                SIM được giữ trong 24 giờ. Vui lòng mang CCCD/giấy tờ chính chủ và cung cấp mã đơn
                                <strong>{{ $order->order_code }}</strong> tại quầy.
                            </div>
                        @endif
                    </section>
                @endif

                @if($hasEsims)
                    <section class="card overflow-hidden"><div class="border-b border-violet-100 bg-violet-50 p-6"><div class="flex items-center gap-3"><span class="grid size-11 place-items-center rounded-2xl bg-violet-600 text-white"><x-icon name="send" class="size-5" /></span><div><span class="text-[10px] font-black tracking-widest text-violet-700 uppercase">eSIM kỹ thuật số</span><h2 class="text-xl font-black text-slate-950">Quy trình nhận mã QR</h2></div></div></div><div class="grid gap-5 p-6 sm:grid-cols-4">@foreach([['1','Thanh toán','Hệ thống xác nhận giao dịch trực tuyến.'],['2','Xác minh','Nhân viên đối chiếu thông tin chính chủ.'],['3','Gửi QR','Mã kích hoạt được gửi qua email.'],['4','Cài đặt','Quét QR trong cài đặt di động.']] as [$step,$title,$text])<div><span class="grid size-8 place-items-center rounded-full bg-violet-100 text-xs font-black text-violet-700">{{ $step }}</span><strong class="mt-3 block text-sm text-slate-950">{{ $title }}</strong><p class="mt-1 text-xs leading-5 text-slate-500">{{ $text }}</p></div>@endforeach</div><div class="mx-6 mb-6 rounded-2xl border border-violet-200 bg-violet-50 p-4 text-sm leading-6 text-violet-900"><strong>Email nhận QR:</strong> {{ $order->delivery_email ?: $order->customer_email }}<br><strong>Thiết bị đăng ký:</strong> {{ $order->device_model ?: 'Chưa ghi nhận' }}<br><span class="mt-2 block text-xs">Không chia sẻ mã QR và không xóa hồ sơ eSIM trước khi được hướng dẫn.</span></div></section>
                @endif

                <section class="card p-6"><h2 class="text-lg font-black text-slate-950">SIM đã đặt</h2><div class="mt-4 grid gap-3">@foreach($order->items as $item)<div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 p-4 sm:flex-row sm:items-center"><div><div class="flex flex-wrap items-center gap-2"><strong class="text-lg text-slate-950">{{ substr($item->phone_number,0,4).'.'.substr($item->phone_number,4,3).'.'.substr($item->phone_number,7) }}</strong><span class="rounded-full {{ $item->fulfillment_type === 'esim' ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' }} px-2.5 py-1 text-[9px] font-black">{{ $item->fulfillment_type === 'esim' ? 'eSIM' : 'SIM VẬT LÝ' }}</span></div><p class="mt-1 text-xs text-slate-500">Gói {{ $item->package_name }}@if(data_get($item->package_snapshot, 'data_benefit')) · {{ data_get($item->package_snapshot, 'data_benefit') }}@endif</p></div><strong>{{ number_format($item->unit_price) }}₫</strong></div>@endforeach</div></section>
            </div>

            <aside class="grid h-fit gap-5 lg:sticky lg:top-24">
                <div class="card p-6"><h2 class="font-black text-slate-950">Tổng thanh toán</h2><div class="mt-5 grid gap-3 text-sm"><div class="flex justify-between"><span class="text-slate-500">Tạm tính</span><span>{{ number_format($order->subtotal) }}₫</span></div><div class="flex justify-between"><span class="text-slate-500">Giảm giá</span><span>-{{ number_format($order->discount) }}₫</span></div><div class="flex justify-between"><span class="text-slate-500">{{ $isStorePickup ? 'Nhận tại cửa hàng' : 'Giao hàng' }}</span><span>{{ $order->shipping_fee ? number_format($order->shipping_fee).'₫' : 'Miễn phí' }}</span></div><div class="flex justify-between"><span class="text-slate-500">Phương thức</span><strong class="text-right text-slate-950">{{ $order->payment_method->label() }}</strong></div><div class="mt-2 flex items-end justify-between border-t border-slate-100 pt-4"><span class="font-black text-slate-950">Tổng cộng</span><strong class="text-2xl font-black text-brand-600">{{ number_format($order->total) }}₫</strong></div></div></div>
                <div class="card p-6"><h2 class="font-black text-slate-950">Thông tin liên hệ</h2><div class="mt-4 grid gap-2 text-sm text-slate-600"><strong class="text-slate-950">{{ $order->customer_name }}</strong><p>{{ $order->customer_phone }}</p><p>{{ $order->customer_email }}</p></div></div>
                @auth<a href="{{ route('account.orders.show', $order) }}" class="btn-primary w-full">Theo dõi đơn hàng</a>@else<a href="{{ route('home') }}" class="btn-primary w-full">Về trang chủ</a>@endauth
                <a href="{{ route('catalog.index') }}" class="btn-secondary w-full">Tiếp tục chọn SIM</a>
            </aside>
        </div>
    </div>
</div>
@endsection
