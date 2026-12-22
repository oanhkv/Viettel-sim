@extends('layouts.app')
@section('title', $promotion->title)
@section('content')
@php
    $details = $promotion->rules['details'] ?? ['Áp dụng trong thời gian chương trình', 'Không quy đổi ưu đãi thành tiền mặt'];
    $benefits = $promotion->rules['benefits'] ?? ['Giá trị tốt hơn khi mua SIM', 'Quy trình áp dụng minh bạch', 'Hỗ trợ bởi chuyên viên'];
    $faqs = $promotion->rules['faqs'] ?? [
        ['Tôi áp dụng mã ở đâu?', 'Nhập mã tại bước thanh toán. Hệ thống sẽ hiển thị số tiền giảm trước khi bạn xác nhận đơn.'],
        ['Có cộng dồn nhiều chương trình không?', 'Mỗi đơn hàng áp dụng một mã giảm giá, trừ khi nội dung chương trình có quy định khác.'],
        ['Khách vãng lai có được tham gia?', 'Có, ngoại trừ chương trình ghi rõ chỉ dành cho một hạng thành viên cụ thể.'],
    ];
@endphp

<section class="relative overflow-hidden bg-slate-950 py-16 text-white lg:py-24">
    <div class="number-grid absolute inset-0 opacity-40"></div>
    <div class="hero-orb absolute -top-32 right-0 size-[520px] rounded-full bg-brand-600/40 blur-3xl"></div>
    <div class="container-site relative max-w-6xl">
        <a href="{{ route('promotions.index') }}" class="text-sm font-black text-brand-400">← Tất cả khuyến mại</a>
        <div class="mt-10 grid items-center gap-10 lg:grid-cols-[1fr_360px]">
            <div class="reveal"><span class="rounded-full bg-brand-600 px-4 py-2 text-xs font-black tracking-widest">{{ $promotion->badge ?: 'KHUYẾN MẠI' }}</span><h1 class="mt-6 max-w-4xl text-4xl leading-[1.06] font-black tracking-[-.05em] sm:text-6xl">{{ $promotion->title }}</h1><p class="mt-6 max-w-3xl text-base leading-8 text-slate-300 sm:text-lg">{{ $promotion->description }}</p><div class="mt-8 flex flex-wrap gap-4 text-xs font-bold text-slate-400"><span>✓ Áp dụng tự động theo điều kiện</span><span>✓ Xác nhận ưu đãi trước thanh toán</span><span>✓ Hỗ trợ 08:00–22:00</span></div></div>
            <div class="reveal reveal-delay-2 rounded-[2rem] border border-white/10 bg-white/5 p-7 backdrop-blur">
                @if($promotion->coupon_code)
                    <p class="text-xs font-black tracking-widest text-slate-400 uppercase">Mã ưu đãi</p><strong class="mt-3 block break-all text-3xl tracking-[.08em] text-brand-400 sm:text-4xl sm:tracking-[.12em]">{{ $promotion->coupon_code }}</strong><button type="button" data-copy="{{ $promotion->coupon_code }}" class="mt-5 w-full rounded-full bg-white px-5 py-3 text-sm font-black text-slate-950">Sao chép mã</button>
                @else
                    <p class="text-xs font-black tracking-widest text-slate-400 uppercase">Cách áp dụng</p><strong class="mt-3 block text-2xl">Tự động khi thanh toán</strong><p class="mt-3 text-sm leading-6 text-slate-400">Chọn đúng sản phẩm và hệ thống sẽ kiểm tra điều kiện.</p>
                @endif
                <div class="mt-6 border-t border-white/10 pt-6"><p class="text-xs text-slate-500">Thời gian còn lại</p><strong class="mt-2 block text-lg" @if($promotion->ends_at) data-countdown="{{ $promotion->ends_at->toIso8601String() }}" @endif>{{ $promotion->ends_at ? $promotion->ends_at->diffForHumans() : 'Đến khi có thông báo mới' }}</strong><p class="mt-1 text-xs text-slate-500">Kết thúc: {{ $promotion->ends_at?->format('d/m/Y H:i') ?: 'Không giới hạn' }}</p></div>
            </div>
        </div>
    </div>
</section>

<section class="container-site max-w-6xl py-16 lg:py-20">
    <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_320px]">
        <div>
            <section class="reveal"><span class="eyebrow">Quyền lợi chương trình</span><h2 class="section-title">Bạn nhận được gì?</h2><div class="mt-7 grid gap-4 sm:grid-cols-3">@foreach($benefits as $index => $benefit)<article class="surface-card p-5"><span class="grid size-10 place-items-center rounded-full bg-brand-50 text-sm font-black text-brand-600">{{ $index + 1 }}</span><p class="mt-4 text-sm leading-6 font-bold text-slate-800">{{ $benefit }}</p></article>@endforeach</div></section>

            <section class="mt-14 reveal"><span class="eyebrow">Điều kiện áp dụng</span><h2 class="section-title">Thông tin cần biết</h2><ul class="mt-7 grid gap-3">@foreach($details as $rule)<li class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-100 text-xs font-black text-emerald-700">✓</span><span class="text-sm leading-7 text-slate-600">{{ $rule }}</span></li>@endforeach</ul></section>

            <section class="mt-14 reveal"><span class="eyebrow">Cách áp dụng</span><h2 class="section-title">Áp dụng trong 3 bước</h2><div class="mt-7 grid gap-4 md:grid-cols-3">@foreach([['Chọn SIM phù hợp', 'Duyệt kho số và chọn sản phẩm nằm trong phạm vi chương trình.'], ['Nhập mã ưu đãi', 'Dùng mã ở bước thanh toán hoặc để hệ thống áp dụng tự động.'], ['Kiểm tra và xác nhận', 'Xem lại số tiền giảm và hoàn tất phương thức thanh toán.']] as $index => [$title, $description])<article class="rounded-[1.75rem] bg-slate-950 p-6 text-white"><span class="text-4xl font-black text-brand-500">0{{ $index + 1 }}</span><h3 class="mt-7 text-lg font-black">{{ $title }}</h3><p class="mt-3 text-sm leading-6 text-slate-400">{{ $description }}</p></article>@endforeach</div></section>

            <section class="mt-14 reveal"><span class="eyebrow">Thông tin cần biết</span><h2 class="section-title">Câu hỏi thường gặp</h2><div class="mt-7 grid gap-3">@foreach($faqs as $faq)<details class="group rounded-2xl border border-slate-200 bg-white p-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-black text-slate-950">{{ $faq[0] }}<span class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-100 transition group-open:rotate-45">+</span></summary><p class="mt-4 max-w-3xl text-sm leading-7 text-slate-500">{{ $faq[1] }}</p></details>@endforeach</div></section>
        </div>

        <aside>
            <div class="sticky top-28 surface-card p-6"><p class="text-xs font-black tracking-widest text-brand-600 uppercase">Sẵn sàng chọn số?</p><h3 class="mt-3 text-2xl font-black tracking-[-.03em] text-slate-950">Áp dụng ưu đãi ngay hôm nay.</h3><p class="mt-3 text-sm leading-7 text-slate-500">Kho SIM được cập nhật liên tục. Số đã chọn sẽ được giữ trong quá trình thanh toán.</p><a class="btn-primary mt-6 w-full" href="{{ route('catalog.index', $promotion->target_type === 'pattern' ? ['pattern' => $promotion->target_value] : []) }}">Chọn SIM áp dụng →</a><a class="btn-secondary mt-3 w-full" href="{{ route('support.create') }}">Nhờ chuyên viên tư vấn</a><div class="mt-6 border-t border-slate-100 pt-5 text-xs leading-6 text-slate-500"><strong class="block text-slate-800">Cần hỗ trợ?</strong> Tổng đài 1800 8098<br>08:00–22:00 hằng ngày</div></div>
        </aside>
    </div>
</section>

@if($relatedPromotions->isNotEmpty())
<section class="bg-white py-20"><div class="container-site max-w-6xl"><div class="reveal"><span class="eyebrow">Dành cho bạn</span><h2 class="section-title">Ưu đãi khác đang diễn ra</h2></div><div class="mt-8 grid gap-5 md:grid-cols-3">@foreach($relatedPromotions as $related)<a href="{{ route('promotions.show', $related) }}" class="group surface-card p-6 reveal"><span class="text-[10px] font-black tracking-widest text-brand-600 uppercase">{{ $related->badge }}</span><h3 class="mt-4 text-xl font-black text-slate-950 group-hover:text-brand-600">{{ $related->title }}</h3><p class="mt-3 text-sm leading-6 text-slate-500">{{ Str::limit($related->description, 120) }}</p><span class="mt-6 inline-flex text-sm font-black text-brand-600">Xem chương trình →</span></a>@endforeach</div></div></section>
@endif
@endsection
