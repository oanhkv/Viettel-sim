@extends('layouts.app')
@section('title', 'Khuyến mại SIM Viettel')
@section('content')
@php
    $typeLabels = ['percent' => 'Giảm theo %', 'fixed' => 'Giảm trực tiếp', 'gift' => 'Quà tặng và dung lượng'];
    $hero = $featuredPromotion ?? $promotions->first();
@endphp

<section class="relative overflow-hidden bg-slate-950 py-14 text-white lg:py-20">
    <div class="number-grid absolute inset-0 opacity-40"></div>
    <div class="hero-orb absolute -top-32 right-0 size-[500px] rounded-full bg-brand-600/35 blur-3xl"></div>
    <div class="container-site relative">
        <div class="grid items-center gap-10 lg:grid-cols-[.82fr_1.18fr]">
            <div class="reveal"><span class="eyebrow text-brand-400">Ưu đãi Viettel · {{ $activeCount }} chương trình đang diễn ra</span><h1 class="mt-5 text-4xl leading-[1.05] font-black tracking-[-.055em] sm:text-6xl">Chọn số đẹp.<br><span class="text-brand-400">Nhận nhiều hơn.</span></h1><p class="mt-6 max-w-xl text-base leading-8 text-slate-300">Tổng hợp chương trình giảm giá, quà tặng dung lượng và đặc quyền dành riêng cho hội viên Viettel SIM Store.</p><div class="mt-8 flex flex-wrap gap-3"><a href="#all-promotions" class="btn-primary shimmer-button">Xem ưu đãi ngay</a><a href="{{ route('account.membership') }}" class="btn-secondary border-white/20 bg-white/10 text-white hover:bg-white hover:text-slate-950">Đặc quyền hội viên</a></div></div>

            @if($hero)
                <a href="{{ route('promotions.show', $hero) }}" class="group relative min-h-[420px] overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-brand-600 to-brand-800 p-8 shadow-2xl reveal reveal-delay-2 sm:p-10">
                    <div class="absolute -right-24 -bottom-32 size-[420px] rounded-full border-[70px] border-white/10 transition duration-700 group-hover:scale-110"></div>
                    <div class="absolute top-8 right-8 grid size-24 rotate-6 place-items-center rounded-full bg-white text-center text-xs font-black text-brand-700 shadow-xl">ƯU ĐÃI<br>NỔI BẬT</div>
                    <div class="relative flex h-full max-w-xl flex-col"><span class="w-fit rounded-full bg-white/15 px-4 py-2 text-xs font-black">{{ $hero->badge ?: 'ƯU ĐÃI NỔI BẬT' }}</span><div class="mt-auto"><p class="text-sm text-brand-100">Chương trình nổi bật</p><h2 class="mt-3 text-3xl leading-tight font-black tracking-[-.045em] sm:text-5xl">{{ $hero->title }}</h2><p class="mt-4 max-w-lg leading-7 text-brand-100">{{ $hero->description }}</p>@if($hero->coupon_code)<div class="mt-6 flex w-fit items-center gap-4 rounded-full bg-white p-2 pl-5 text-brand-700"><span class="text-xs font-bold">Mã: <strong class="text-base">{{ $hero->coupon_code }}</strong></span><span class="grid size-10 place-items-center rounded-full bg-slate-950 text-white">→</span></div>@else<span class="mt-6 inline-flex items-center gap-3 font-black">Xem chi tiết <span class="grid size-10 place-items-center rounded-full bg-white text-brand-700">→</span></span>@endif</div></div>
                </a>
            @endif
        </div>
    </div>
</section>

<section class="container-site -mt-8 relative z-10">
    <div class="grid gap-3 rounded-[2rem] border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/5 sm:grid-cols-3">
        <div class="rounded-2xl bg-slate-50 p-5"><span class="text-xs font-black tracking-widest text-slate-400 uppercase">Đang hoạt động</span><strong class="mt-2 block text-3xl text-slate-950" data-counter="{{ $activeCount }}">0</strong><p class="mt-1 text-xs text-slate-500">Chương trình có thể áp dụng</p></div>
        <div class="rounded-2xl bg-slate-50 p-5"><span class="text-xs font-black tracking-widest text-slate-400 uppercase">Mã khuyến mại</span><strong class="mt-2 block text-3xl text-slate-950" data-counter="{{ $couponCount }}">0</strong><p class="mt-1 text-xs text-slate-500">Mã có thể sao chép ngay</p></div>
        <div class="rounded-2xl bg-slate-950 p-5 text-white"><span class="text-xs font-black tracking-widest text-slate-500 uppercase">Thành viên VIP</span><strong class="mt-2 block text-3xl text-brand-400">x2 điểm</strong><p class="mt-1 text-xs text-slate-400">Cùng nhiều đặc quyền riêng</p></div>
    </div>
</section>

<section id="all-promotions" class="container-site py-20">
    <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end reveal">
        <div><span class="eyebrow">Tất cả chương trình</span><h2 class="section-title">Ưu đãi dành cho bạn</h2><p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">Chọn chương trình phù hợp, xem rõ điều kiện và áp dụng trực tiếp khi mua SIM.</p></div>
        <div class="category-rail flex gap-2 overflow-x-auto">
            <a href="{{ route('promotions.index') }}" class="shrink-0 rounded-full px-5 py-3 text-sm font-black {{ request('type') ? 'bg-white text-slate-600' : 'bg-slate-950 text-white' }}">Tất cả</a>
            @foreach($typeLabels as $type => $label)
                <a href="{{ route('promotions.index', ['type' => $type]) }}" class="shrink-0 rounded-full px-5 py-3 text-sm font-black {{ request('type') === $type ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 hover:text-brand-600' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <div class="mt-9 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse($promotions as $promotion)
            <article class="group surface-card tilt-card overflow-hidden reveal">
                <a href="{{ route('promotions.show', $promotion) }}" class="relative block min-h-[230px] overflow-hidden bg-slate-950 p-7 text-white number-grid">
                    <div class="absolute -top-20 -right-20 size-64 rounded-full bg-brand-600/60 blur-3xl transition duration-700 group-hover:scale-125"></div>
                    <div class="relative flex h-full min-h-[175px] flex-col"><div class="flex items-start justify-between gap-3"><span class="rounded-full bg-brand-600 px-3 py-1.5 text-[10px] font-black">{{ $promotion->badge ?: 'KHUYẾN MẠI' }}</span><span class="text-xs text-slate-400">#{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div><div class="mt-auto"><p class="text-xs text-brand-300">{{ $typeLabels[$promotion->discount_type] ?? 'Ưu đãi đặc biệt' }}</p><h3 class="mt-2 text-2xl leading-tight font-black tracking-[-.035em]">{{ $promotion->title }}</h3></div></div>
                </a>
                <div class="p-6"><p class="min-h-14 text-sm leading-7 text-slate-500">{{ $promotion->description }}</p>@if($promotion->coupon_code)<button type="button" data-copy="{{ $promotion->coupon_code }}" class="mt-5 flex w-full items-center justify-between rounded-2xl border border-dashed border-brand-300 bg-brand-50 px-4 py-3 text-left text-brand-700"><span><small class="block text-[9px] font-black tracking-widest uppercase">Mã ưu đãi</small><strong class="mt-1 block tracking-widest">{{ $promotion->coupon_code }}</strong></span><span class="text-xs font-black">Sao chép</span></button>@endif<div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-5"><div><small class="block text-slate-400">Thời hạn</small><strong class="mt-1 block text-xs text-slate-700">{{ $promotion->ends_at?->format('d/m/Y') ?: 'Đến khi có thông báo' }}</strong></div><a class="text-sm font-black text-brand-600" href="{{ route('promotions.show', $promotion) }}">Chi tiết →</a></div></div>
            </article>
        @empty
            <div class="surface-card col-span-full p-12 text-center"><div class="text-5xl">◇</div><h3 class="mt-4 text-xl font-black text-slate-950">Chưa có ưu đãi thuộc nhóm này</h3><a class="btn-primary mt-6" href="{{ route('promotions.index') }}">Xem tất cả chương trình</a></div>
        @endforelse
    </div>
    <div class="mt-10">{{ $promotions->links() }}</div>
</section>

<section class="bg-white py-20">
    <div class="container-site">
        <div class="grid gap-5 lg:grid-cols-3">
            @foreach([
                ['01', 'Chọn chương trình', 'Đọc rõ đối tượng, thời gian và sản phẩm được áp dụng.'],
                ['02', 'Sao chép mã', 'Lưu mã ưu đãi hoặc đăng nhập để hệ thống nhận diện hạng thành viên.'],
                ['03', 'Áp dụng khi thanh toán', 'Nhập mã ở bước thanh toán và kiểm tra số tiền giảm trước khi xác nhận.'],
            ] as [$number, $title, $description])
                <article class="surface-card p-7 reveal"><span class="text-5xl font-black text-brand-100">{{ $number }}</span><h3 class="mt-5 text-xl font-black text-slate-950">{{ $title }}</h3><p class="mt-3 text-sm leading-7 text-slate-500">{{ $description }}</p></article>
            @endforeach
        </div>
    </div>
</section>

<section class="container-site py-16">
    <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-r from-violet-700 to-slate-950 p-8 text-white sm:p-12">
        <div class="absolute -right-16 -bottom-24 size-80 rounded-full border-[50px] border-white/10"></div>
        <div class="relative grid items-center gap-8 lg:grid-cols-[1fr_auto]"><div><span class="text-xs font-black tracking-widest text-violet-200 uppercase">Đặc quyền thành viên</span><h2 class="mt-4 text-2xl font-black tracking-[-.035em] sm:text-4xl">Ưu đãi tốt hơn khi bạn là thành viên.</h2><p class="mt-4 max-w-2xl text-sm leading-7 text-violet-100">Tích điểm, nâng hạng tự động, miễn phí vận chuyển và nhận các chiến dịch riêng phù hợp với nhu cầu mua sắm.</p></div><a href="{{ auth()->check() ? route('account.membership') : route('register') }}" class="rounded-full bg-white px-7 py-4 text-center text-sm font-black text-violet-800 shadow-xl">Khám phá đặc quyền →</a></div>
    </div>
</section>
@endsection
