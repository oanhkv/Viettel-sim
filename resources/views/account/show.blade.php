@extends('layouts.app')
@section('title','Đơn hàng '.$order->order_code)
@section('content')
@php
    $hasEsims = $order->items->contains(fn ($item) => $item->fulfillment_type === 'esim');
    $hasPhysicalSims = $order->items->contains(fn ($item) => $item->fulfillment_type === 'physical');
    $isStorePickup = $order->delivery_method->value === 'store_pickup';
@endphp
<div class="container-site py-12">
    <a class="text-sm font-bold text-brand-600" href="{{ route('account.index') }}">← Danh sách đơn hàng</a>
    <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><p class="text-sm text-slate-500">Mã đơn hàng</p><h1 class="text-3xl font-black text-slate-950">{{ $order->order_code }}</h1><p class="mt-2 text-sm text-slate-500">{{ $order->fulfillment_type->label() }}</p></div><span class="w-fit rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-700">{{ $order->status->label() }}</span></div>
    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="card p-6"><h2 class="font-black text-slate-950">Sản phẩm</h2><div class="mt-4 grid gap-3">@foreach($order->items as $item)<div class="flex items-center justify-between rounded-xl border border-slate-200 p-4"><div><div class="flex flex-wrap items-center gap-2"><strong class="text-lg text-slate-950">{{ substr($item->phone_number,0,4).'.'.substr($item->phone_number,4,3).'.'.substr($item->phone_number,7) }}</strong><span class="rounded-full {{ $item->fulfillment_type === 'esim' ? 'bg-violet-100 text-violet-700' : 'bg-sky-100 text-sky-700' }} px-2 py-1 text-[9px] font-black">{{ $item->fulfillment_type === 'esim' ? 'eSIM' : 'SIM VẬT LÝ' }}</span></div><p class="text-xs text-slate-500">{{ $item->category_name }} · {{ $item->package_name }}</p></div><strong>{{ number_format($item->total) }}₫</strong></div>@endforeach</div><div class="mt-6 grid gap-2 border-t border-slate-200 pt-5 text-sm"><div class="flex justify-between"><span>Tạm tính</span><span>{{ number_format($order->subtotal) }}₫</span></div><div class="flex justify-between"><span>Giảm giá</span><span>-{{ number_format($order->discount) }}₫</span></div><div class="flex justify-between"><span>{{ $isStorePickup ? 'Nhận tại cửa hàng' : 'Phí giao hàng' }}</span><span>{{ $order->shipping_fee ? number_format($order->shipping_fee).'₫' : 'Miễn phí' }}</span></div><div class="mt-2 flex justify-between text-lg font-black"><span>Tổng cộng</span><span class="text-brand-600">{{ number_format($order->total) }}₫</span></div></div></div>
        <aside class="grid h-fit gap-5">
            @if($hasPhysicalSims)
                <div class="card p-5">
                    <h2 class="font-black text-slate-950">{{ $isStorePickup ? 'Nhận SIM tại cửa hàng' : 'Giao SIM vật lý' }}</h2>
                    <div class="mt-4 grid gap-2 text-sm">
                        <p><strong>{{ $order->customer_name }}</strong> · {{ $order->customer_phone }}</p>
                        @if($isStorePickup)
                            <p class="font-bold text-emerald-700">{{ $order->pickupWarehouse?->name ?? 'Cửa hàng đang được xác nhận' }}</p>
                            <p>{{ $order->pickupWarehouse?->address }}</p>
                            @if($order->pickupWarehouse?->opening_hours)<p class="text-slate-500">Giờ phục vụ: {{ $order->pickupWarehouse->opening_hours }}</p>@endif
                        @else
                            <p>{{ $order->address_line }}, {{ $order->ward }}, {{ $order->district }}, {{ $order->province }}</p>
                            @if($order->preferred_delivery_time)<p class="text-slate-500">{{ $order->preferred_delivery_time }}</p>@endif
                        @endif
                    </div>
                </div>
            @endif
            @if($hasEsims)<div class="card border-violet-200 p-5"><h2 class="font-black text-slate-950">Kích hoạt eSIM</h2><div class="mt-4 grid gap-2 text-sm"><p><strong>Email nhận QR:</strong> {{ $order->delivery_email ?: $order->customer_email }}</p><p><strong>Thiết bị:</strong> {{ $order->device_model }}</p><p class="mt-2 text-xs leading-5 text-violet-700">QR được gửi sau khi thanh toán và xác minh chính chủ.</p></div></div>@endif
            <div class="card p-5"><h2 class="font-black text-slate-950">Thanh toán</h2><div class="mt-4 grid gap-2 text-sm"><div class="flex justify-between"><span>Phương thức</span><strong>{{ $order->payment_method->label() }}</strong></div><div class="flex justify-between"><span>Trạng thái</span><strong>{{ $order->payment_status->label() }}</strong></div></div></div>
        </aside>
    </div>
</div>
@endsection
