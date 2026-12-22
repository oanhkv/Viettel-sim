@extends('layouts.app')
@section('title', 'Giỏ hàng')
@section('content')
@php
    $hasEsims = $items->contains(fn ($sim) => $sim->sim_type->isEsim());
    $hasPhysicalSims = $items->contains(fn ($sim) => ! $sim->sim_type->isEsim());
    $shippingFee = $hasPhysicalSims && $subtotal < 1000000 ? 30000 : 0;
@endphp

<section class="border-b border-slate-200 bg-white">
    <div class="container-site py-8">
        <div class="mx-auto grid max-w-4xl grid-cols-4 items-start">
            @foreach([['1','Giỏ hàng'],['2','Giao nhận'],['3','Thanh toán'],['4','Hoàn tất']] as $index => [$number,$label])
                <div class="relative text-center">
                    @if($index < 3)<div class="absolute top-4 left-1/2 h-0.5 w-full {{ $index === 0 ? 'bg-brand-200' : 'bg-slate-200' }}"></div>@endif
                    <span class="relative z-10 mx-auto grid size-8 place-items-center rounded-full {{ $index === 0 ? 'bg-brand-600 text-white shadow-lg shadow-brand-200' : 'border border-slate-200 bg-white text-slate-400' }} text-xs font-black">{{ $number }}</span>
                    <span class="mt-2 block text-[10px] font-black {{ $index === 0 ? 'text-brand-600' : 'text-slate-400' }} sm:text-xs">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="container-site py-10 lg:py-14">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div><span class="eyebrow">Bước 1/4</span><h1 class="section-title">Giỏ hàng của bạn</h1><p class="mt-3 text-slate-500">Kiểm tra đúng số thuê bao, loại SIM và gói cước trước khi tiếp tục.</p></div>
        @if($items->isNotEmpty())
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">@csrf @method('DELETE')<button class="inline-flex items-center gap-2 text-sm font-bold text-rose-600 hover:text-rose-700"><x-icon name="trash" class="size-4" /> Xóa toàn bộ</button></form>
        @endif
    </div>

    @if($items->isEmpty())
        <div class="card mt-8 overflow-hidden p-10 text-center sm:p-16">
            <div class="absolute"></div>
            <span class="mx-auto grid size-20 place-items-center rounded-[1.75rem] bg-brand-50 text-brand-700"><x-icon name="cart" class="size-9" /></span>
            <h2 class="mt-6 text-2xl font-black text-slate-950">Giỏ hàng đang trống</h2>
            <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">Khám phá kho SIM số đẹp, SIM dữ liệu và eSIM có thể kích hoạt trực tuyến.</p>
            <a class="btn-primary mt-7" href="{{ route('catalog.index') }}">Khám phá kho SIM</a>
        </div>
    @else
        <div class="mt-8 grid gap-8 xl:grid-cols-[minmax(0,1fr)_390px]">
            <div class="grid gap-5">
                @if($hasPhysicalSims && $hasEsims)
                    <div class="rounded-[1.75rem] border border-violet-200 bg-violet-50 p-5 text-sm leading-6 text-violet-900"><strong>Đơn hàng kết hợp:</strong> SIM vật lý sẽ được giao tới địa chỉ của bạn, còn eSIM được gửi mã QR qua email sau khi xác minh và thanh toán.</div>
                @endif

                @foreach($items as $sim)
                    @php $package = $sim->servicePackage; $isEsim = $sim->sim_type->isEsim(); @endphp
                    <article class="card group overflow-hidden">
                        <div class="grid md:grid-cols-[230px_minmax(0,1fr)_170px]">
                            <a href="{{ route('catalog.show', $sim) }}" class="relative grid min-h-44 place-items-center overflow-hidden bg-gradient-to-br {{ $isEsim ? 'from-violet-950 via-violet-800 to-fuchsia-700' : 'from-slate-950 via-slate-900 to-brand-900' }} p-6 text-white">
                                <div class="number-grid absolute inset-0 opacity-40"></div>
                                <div class="relative text-center"><span class="rounded-full bg-white/10 px-3 py-1.5 text-[10px] font-black tracking-wider uppercase">{{ $isEsim ? 'eSIM kỹ thuật số' : 'SIM vật lý' }}</span><strong class="mt-5 block text-2xl tracking-wider">{{ $sim->formattedPhoneNumber() }}</strong><span class="mt-3 block text-xs text-white/60">{{ $sim->sku }}</span></div>
                            </a>
                            <div class="p-5 sm:p-6">
                                <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-black text-brand-700">{{ $sim->category->name }}</span><span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-black text-slate-600">Gói {{ $package?->code ?? $sim->package_name }}</span></div>
                                <h2 class="mt-4 text-lg font-black text-slate-950">{{ $package?->name ?? 'SIM Viettel chính chủ' }}</h2>
                                <div class="mt-4 grid gap-2 text-sm text-slate-500 sm:grid-cols-2">
                                    <p class="flex gap-2"><span class="text-brand-500">●</span>{{ $package?->data_benefit ?? $sim->data_allowance }}</p>
                                    <p class="flex gap-2"><span class="text-brand-500">●</span>{{ number_format($package?->price ?? $sim->monthly_fee) }}₫/{{ $package?->cycle_label ?? 'tháng' }}</p>
                                    <p class="flex gap-2 sm:col-span-2"><span class="text-emerald-500">●</span>{{ $isEsim ? 'Nhận QR qua email, không chờ giao hàng' : 'Chọn giao tận nơi hoặc nhận tại cửa hàng Viettel' }}</p>
                                </div>
                            </div>
                            <div class="flex flex-row items-center justify-between border-t border-slate-100 p-5 md:flex-col md:items-end md:justify-center md:border-t-0 md:border-l md:text-right">
                                <div><span class="block text-[10px] font-bold text-slate-400 uppercase">Giá SIM</span><strong class="mt-1 block text-xl text-brand-600">{{ number_format($sim->price) }}₫</strong></div>
                                <form class="md:mt-5" action="{{ route('cart.destroy', $sim) }}" method="POST">@csrf @method('DELETE')<button class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 hover:text-rose-600"><x-icon name="trash" class="size-3.5" /> Xóa</button></form>
                            </div>
                        </div>
                    </article>
                @endforeach

                <div class="grid gap-4 sm:grid-cols-2">
                    @if($hasPhysicalSims)
                        <article class="rounded-[1.75rem] border border-sky-200 bg-sky-50 p-5"><div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-2xl bg-sky-600 text-white"><x-icon name="sim" class="size-5" /></span><div><strong class="text-slate-950">SIM vật lý</strong><p class="text-xs text-sky-800">Giao tận nơi hoặc nhận tại cửa hàng</p></div></div><ol class="mt-4 grid gap-2 text-xs leading-5 text-slate-600"><li>1. Chọn hình thức nhận SIM phù hợp.</li><li>2. Chuẩn bị giấy tờ đăng ký chính chủ.</li><li>3. Kiểm tra đúng số trước khi kích hoạt.</li></ol></article>
                    @endif
                    @if($hasEsims)
                        <article class="rounded-[1.75rem] border border-violet-200 bg-violet-50 p-5"><div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-2xl bg-violet-600 text-white"><x-icon name="send" class="size-5" /></span><div><strong class="text-slate-950">eSIM kỹ thuật số</strong><p class="text-xs text-violet-800">Xác minh và nhận QR</p></div></div><ol class="mt-4 grid gap-2 text-xs leading-5 text-slate-600"><li>1. Kiểm tra thiết bị hỗ trợ eSIM.</li><li>2. Thanh toán trực tuyến và xác minh.</li><li>3. Nhận QR qua email để cài đặt.</li></ol></article>
                    @endif
                </div>
            </div>

            <aside class="h-fit xl:sticky xl:top-24">
                <div class="card p-6 sm:p-7">
                    <h2 class="text-xl font-black text-slate-950">Tóm tắt đơn hàng</h2>
                    <div class="mt-5 grid gap-3 border-b border-slate-100 pb-5 text-sm">
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Tạm tính ({{ $items->count() }} SIM)</span><strong class="text-slate-950">{{ number_format($subtotal) }}₫</strong></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Phí giao SIM vật lý</span><strong class="{{ $shippingFee ? 'text-slate-950' : 'text-emerald-600' }}">{{ $shippingFee ? number_format($shippingFee).'₫' : 'Miễn phí' }}</strong></div>
                        @if($hasEsims)<div class="flex justify-between gap-4"><span class="text-slate-500">Gửi QR eSIM</span><strong class="text-emerald-600">Miễn phí</strong></div>@endif
                    </div>
                    <div class="mt-5 flex items-end justify-between gap-4"><span class="font-bold text-slate-700">Tổng dự kiến</span><strong class="text-3xl font-black text-brand-600">{{ number_format($subtotal + $shippingFee) }}₫</strong></div>
                    <p class="mt-2 text-right text-[11px] leading-5 text-slate-400">Chưa cộng phí gói cước định kỳ; mã giảm giá được áp dụng tại bước thanh toán.</p>
                    <a href="{{ route('checkout.create') }}" class="btn-primary mt-6 w-full py-4"><x-icon name="lock" class="size-4" /> Tiếp tục thanh toán</a>
                    <a href="{{ route('catalog.index') }}" class="btn-secondary mt-3 w-full">Chọn thêm SIM</a>
                    <div class="mt-6 grid grid-cols-3 gap-2 border-t border-slate-100 pt-5 text-center text-[10px] font-bold text-slate-500"><div><x-icon name="shield" class="mx-auto mb-2 size-5 text-emerald-600" />Bảo mật</div><div><x-icon name="sim" class="mx-auto mb-2 size-5 text-brand-600" />Chính chủ</div><div><x-icon name="message-circle" class="mx-auto mb-2 size-5 text-sky-600" />Hỗ trợ</div></div>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
