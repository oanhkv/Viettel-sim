@extends('layouts.app')
@section('title', 'SIM số đẹp Viettel chính chủ')
@section('content')
@php
    $categoryIcons = ['✦', '◉', '5G', 'e', '∞'];
    $collectionMeta = [
        'Lộc phát' => ['68 · 86', 'Thu hút tài lộc và cơ hội'],
        'Thần tài' => ['39 · 79', 'Biểu tượng may mắn trong kinh doanh'],
        'Tứ quý' => ['AAAA', 'Dấu ấn khác biệt, dễ nhận diện'],
        'Dễ nhớ' => ['AB · AB', 'Gọn gàng cho công việc và thương hiệu'],
    ];
@endphp

<section class="relative overflow-hidden bg-white pb-12 pt-8 lg:pb-16 lg:pt-12">
    <div class="hero-orb absolute -top-20 -right-24 size-[420px] rounded-full bg-brand-100/80 blur-3xl"></div>
    <div class="hero-orb absolute -bottom-40 left-1/3 size-96 rounded-full bg-violet-100/70 blur-3xl" style="animation-delay: -3s"></div>

    <div class="container-site relative">
        <div class="grid min-h-[650px] items-center gap-12 overflow-hidden rounded-[2.5rem] border border-slate-200 bg-[#f4f4f5] px-6 py-10 shadow-[0_35px_100px_-55px_rgba(15,23,42,.45)] sm:px-10 lg:grid-cols-[.86fr_1.14fr] lg:px-14 lg:py-14">
            <div class="relative z-10 min-w-0 reveal">
                <span class="eyebrow"><span class="size-2 rounded-full bg-brand-600"></span> Khám phá · Lựa chọn · Kết nối</span>
                <h1 class="mt-5 max-w-2xl text-4xl leading-[.98] font-black tracking-[-.055em] text-slate-950 sm:text-6xl xl:text-7xl">
                    Số đẹp.<br><span class="gradient-text">Chất riêng.</span><br>Kết nối lớn.
                </h1>
                <p class="mt-7 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">Khám phá kho SIM Viettel được tuyển chọn theo phong thủy, ngành nghề và ngân sách. Giữ số tức thời, đăng ký chính chủ và giao tận nơi.</p>

                <form action="{{ route('catalog.index') }}" class="mt-8 flex max-w-xl items-center rounded-full border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/5">
                    <span class="pl-4 text-xl text-slate-400">⌕</span>
                    <input name="q" class="min-w-0 grow bg-transparent px-3 py-3 text-sm font-semibold text-slate-900 placeholder:text-slate-400" placeholder="Nhập số mong muốn: 6868, 888...">
                    <button class="btn-primary shimmer-button shrink-0 px-4 sm:px-7"><span class="sm:hidden">Tìm SIM</span><span class="hidden sm:inline">Tìm số đẹp →</span></button>
                </form>

                <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-3 text-xs font-bold text-slate-500">
                    <span class="flex min-w-0 items-center gap-2"><span class="shrink-0 text-lg">🇻🇳</span><span>Chính chủ Viettel</span></span>
                    <span class="flex w-full min-w-0 items-start gap-2 leading-5 sm:w-auto"><span class="mt-1.5 size-2 shrink-0 rounded-full bg-emerald-500"></span><span class="min-w-0">Kho số cập nhật theo thời gian thực</span></span>
                    <span class="flex min-w-0 items-center gap-2"><span class="shrink-0">♢</span><span>Thanh toán bảo mật</span></span>
                </div>
            </div>

            <div class="relative min-h-[450px] reveal reveal-delay-2 lg:min-h-[560px]">
                <div class="pulse-ring absolute top-1/2 left-1/2 size-[360px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-brand-300/50 sm:size-[470px]"></div>
                <div class="absolute top-1/2 left-1/2 size-[290px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-600 sm:size-[390px]"></div>
                <div class="number-grid absolute top-1/2 left-1/2 size-[250px] -translate-x-1/2 -translate-y-1/2 rounded-full opacity-70 sm:size-[350px]"></div>

                <div class="float-card absolute top-14 left-[8%] z-20 w-[210px] -rotate-6 rounded-[2rem] border border-white/15 bg-slate-950 p-5 text-white shadow-2xl sm:top-20 sm:left-[14%] sm:w-[260px]">
                    <div class="flex items-center justify-between text-[10px] font-black tracking-[.2em]"><span>VIETTEL 5G</span><span class="rounded-full bg-brand-600 px-2 py-1">CAO CẤP</span></div>
                    <div class="py-12 text-center sm:py-16"><small class="text-slate-500">SỐ TÀI LỘC</small><strong class="mt-3 block text-2xl tracking-wider sm:text-3xl">098.888.6868</strong><span class="mt-2 block text-xs text-brand-300">Lộc phát · Dễ nhớ</span></div>
                    <div class="flex items-end justify-between"><small class="text-slate-500">Sẵn sàng eSIM</small><span class="size-7 rounded-full border-4 border-brand-500"></span></div>
                </div>

                <div class="float-card-delayed absolute right-[4%] bottom-12 z-30 w-[185px] rotate-6 rounded-[2rem] border border-white/70 bg-white p-5 shadow-2xl sm:right-[10%] sm:bottom-16 sm:w-[230px]">
                    <div class="flex justify-between"><span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-black text-brand-600">MỚI CẬP NHẬT</span><span>✦</span></div>
                    <div class="my-9 grid place-items-center"><div class="grid size-20 place-items-center rounded-[1.7rem] bg-gradient-to-br from-brand-600 to-violet-600 text-3xl font-black text-white shadow-xl">5G</div></div>
                    <p class="text-xs text-slate-400">Gói dung lượng nổi bật</p><strong class="mt-1 block text-xl text-slate-950">5G150</strong><p class="mt-1 text-xs text-slate-500">4GB/ngày · Tốc độ cao</p>
                </div>

                <div class="absolute top-9 right-[8%] z-40 grid size-24 rotate-6 place-items-center rounded-full border-[7px] border-white bg-slate-950 text-center text-[11px] font-black leading-4 text-white shadow-xl sm:right-[15%]">SỐ MỚI<br>MỖI NGÀY</div>
                <div class="absolute bottom-6 left-[2%] z-40 rounded-2xl border border-slate-200 bg-white/90 px-5 py-4 shadow-xl backdrop-blur sm:left-[8%]"><span class="block text-[10px] font-black text-slate-400 uppercase">Đang có sẵn</span><strong class="mt-1 block text-2xl text-slate-950" data-counter="{{ $availableCount }}" data-suffix="+">0</strong></div>
            </div>
        </div>

        <a href="#trending" class="scroll-cue mx-auto mt-7 flex w-fit flex-col items-center gap-1 text-[10px] font-black tracking-widest text-slate-400 uppercase">Cuộn để khám phá</a>
    </div>
</section>

<section class="container-site -mt-1 pb-8 reveal">
    <div class="category-rail flex gap-3 overflow-x-auto rounded-[1.8rem] border border-slate-200 bg-white p-3 shadow-soft">
        @foreach($categories as $category)
            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="group flex min-w-[220px] flex-1 items-center gap-4 rounded-2xl px-4 py-4 hover:bg-slate-950 hover:text-white">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-slate-100 text-lg font-black text-brand-600 group-hover:bg-white/10 group-hover:text-white">{{ $categoryIcons[$loop->index % count($categoryIcons)] }}</span>
                <span><strong class="block text-sm text-slate-950 group-hover:text-white">{{ $category->name }}</strong><small class="mt-1 block text-slate-400">{{ number_format($category->sims_count) }} số phù hợp</small></span>
                <span class="ml-auto text-brand-600 group-hover:text-white">→</span>
            </a>
        @endforeach
    </div>
</section>

@if($promotions->isNotEmpty())
<section class="container-site py-8 reveal">
    <div class="grid gap-4 lg:grid-cols-[1.35fr_.65fr]">
        @php($leadPromotion = $promotions->first())
        <a href="{{ route('promotions.show', $leadPromotion) }}" class="group relative min-h-[280px] overflow-hidden rounded-[2rem] bg-slate-950 p-8 text-white sm:p-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_40%,rgba(215,25,32,.8),transparent_32%)]"></div>
            <div class="absolute -right-16 -bottom-28 size-80 rounded-full border-[45px] border-white/5 transition duration-700 group-hover:scale-110"></div>
            <div class="relative max-w-lg">
                <span class="rounded-full bg-brand-600 px-4 py-2 text-xs font-black">{{ $leadPromotion->badge ?: 'ƯU ĐÃI NỔI BẬT' }}</span>
                <h2 class="mt-6 text-3xl font-black tracking-[-.04em] sm:text-4xl">{{ $leadPromotion->title }}</h2>
                <p class="mt-4 leading-7 text-slate-300">{{ $leadPromotion->description }}</p>
                <span class="mt-7 inline-flex items-center gap-3 font-black">Khám phá chương trình <span class="grid size-9 place-items-center rounded-full bg-white text-slate-950 transition group-hover:translate-x-1">→</span></span>
            </div>
        </a>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
            @foreach($promotions->skip(1) as $promotion)
                <a href="{{ route('promotions.show', $promotion) }}" class="group flex items-center justify-between overflow-hidden rounded-[2rem] border border-brand-100 bg-brand-50 p-6 hover:bg-brand-600 hover:text-white">
                    <div><span class="text-[10px] font-black tracking-widest text-brand-600 uppercase group-hover:text-brand-100">{{ $promotion->badge }}</span><h3 class="mt-2 text-xl font-black text-slate-950 group-hover:text-white">{{ $promotion->title }}</h3><p class="mt-2 text-xs leading-5 text-slate-500 group-hover:text-brand-100">{{ Str::limit($promotion->description, 75) }}</p></div>
                    <span class="ml-4 grid size-11 shrink-0 place-items-center rounded-full bg-white text-brand-600 shadow-sm">→</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="trending" class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end reveal">
            <div><span class="eyebrow">Dãy số nổi bật</span><h2 class="section-title">SIM được săn đón hôm nay</h2><p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">Những dãy số có cấu trúc đẹp, giá hợp lý và gói cước linh hoạt đang được nhiều khách hàng quan tâm.</p></div>
            <a href="{{ route('catalog.index') }}" class="btn-secondary shrink-0">Xem toàn bộ kho →</a>
        </div>
        <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($featuredSims as $sim)
                <div class="reveal reveal-delay-{{ ($loop->index % 3) + 1 }}"><x-sim-card :sim="$sim" /></div>
            @empty
                <p class="col-span-full py-12 text-center text-slate-500">Dữ liệu SIM đang được cập nhật.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="container-site py-16">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 reveal">
        @foreach([
            ['▣', 'Giao hàng toàn quốc', 'Theo dõi minh bạch, hỗ trợ nhận SIM tận nơi.'],
            ['♢', 'Thanh toán bảo mật', 'VNPAY, MoMo, COD và xác minh giao dịch.'],
            ['↻', 'Giữ số tự động', 'Khóa SIM trong quá trình thanh toán, tránh bán trùng.'],
            ['◎', 'Chuyên viên đồng hành', 'Tư vấn số đẹp, gói cước và đăng ký chính chủ.'],
        ] as [$icon, $title, $description])
            <article class="surface-card tilt-card p-6"><span class="grid size-12 place-items-center rounded-2xl bg-brand-50 text-xl text-brand-600">{{ $icon }}</span><h3 class="mt-5 font-black text-slate-950">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-slate-500">{{ $description }}</p></article>
        @endforeach
    </div>
</section>

<section class="overflow-hidden bg-slate-950 py-20 text-white">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end reveal">
            <div><span class="eyebrow text-brand-400">Gợi ý tạo dấu ấn</span><h2 class="mt-3 text-2xl font-black tracking-[-.035em] sm:text-4xl">Chọn số theo dấu ấn riêng</h2></div>
            <p class="max-w-xl text-sm leading-7 text-slate-400">Không chỉ là số liên lạc — một dãy số phù hợp còn giúp thương hiệu cá nhân dễ nhớ và tạo ấn tượng chuyên nghiệp.</p>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach($simCollections as $pattern => $collection)
                @if($collection->isNotEmpty())
                    @php($meta = $collectionMeta[$pattern] ?? ['', 'Bộ số được tuyển chọn'])
                    <a href="{{ route('catalog.index', ['pattern' => $pattern]) }}" class="group relative min-h-[330px] overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-6 reveal">
                        <div class="absolute inset-0 opacity-0 transition duration-500 group-hover:opacity-100" style="background: radial-gradient(circle at 80% 20%, rgba(215,25,32,.5), transparent 40%)"></div>
                        <div class="relative flex h-full flex-col">
                            <span class="text-[11px] font-black tracking-[.2em] text-brand-400 uppercase">{{ $meta[0] }}</span>
                            <h3 class="mt-3 text-3xl font-black">{{ $pattern }}</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-400">{{ $meta[1] }}</p>
                            <div class="my-9 space-y-2">
                                @foreach($collection->take(3) as $sim)
                                    <div class="flex items-center justify-between rounded-xl bg-white/5 px-4 py-3 text-sm"><strong>{{ $sim->formattedPhoneNumber() }}</strong><span class="text-xs text-slate-500">{{ number_format($sim->price / 1000000, 1) }}tr</span></div>
                                @endforeach
                            </div>
                            <span class="mt-auto flex items-center justify-between text-sm font-black">Khám phá bộ số <span class="grid size-10 place-items-center rounded-full bg-white text-slate-950 transition group-hover:rotate-45">↗</span></span>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if($sections->isNotEmpty())
<section class="container-site py-20">
    <div class="grid gap-5 md:grid-cols-3">
        @foreach($sections as $section)
            <article class="surface-card tilt-card relative overflow-hidden p-7 reveal">
                <span class="absolute -right-8 -bottom-8 text-[120px] font-black leading-none text-brand-50">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="relative"><span class="eyebrow">{{ $section->name }}</span><h2 class="mt-4 text-2xl font-black tracking-[-.03em] text-slate-950">{{ $section->title }}</h2><p class="mt-3 text-sm leading-7 text-slate-500">{{ $section->content['text'] ?? $section->subtitle }}</p>@if($section->link_url)<a class="mt-6 inline-flex text-sm font-black text-brand-600" href="{{ $section->link_url }}">{{ $section->link_text ?: 'Xem thêm' }} →</a>@endif</div>
            </article>
        @endforeach
    </div>
</section>
@endif

<section class="container-site pb-8">
    <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-r from-brand-700 via-brand-600 to-rose-500 px-7 py-10 text-white sm:px-12 lg:px-16">
        <div class="absolute -right-20 -bottom-32 size-96 rounded-full border-[60px] border-white/10"></div>
        <div class="relative grid items-center gap-8 lg:grid-cols-[1fr_auto]">
            <div class="reveal"><span class="text-xs font-black tracking-[.2em] text-brand-100 uppercase">Ưu đãi dành riêng cho bạn</span><h2 class="mt-4 max-w-2xl text-2xl font-black tracking-[-.035em] sm:text-4xl">Đăng ký thành viên, nhận ưu đãi đúng nhu cầu.</h2><p class="mt-4 max-w-2xl text-sm leading-7 text-brand-100">Tích điểm từ mỗi đơn hàng, nâng hạng tự động và nhận quyền lợi riêng cho thành viên Bạc, Vàng và VIP Kim cương.</p></div>
            <div class="reveal reveal-delay-2"><a href="{{ auth()->check() ? route('account.membership') : route('register') }}" class="inline-flex rounded-full bg-white px-7 py-4 text-sm font-black text-brand-700 shadow-xl hover:-translate-y-1">Khám phá hội viên →</a></div>
        </div>
    </div>
</section>

@if($posts->isNotEmpty())
<section class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end reveal">
            <div><span class="eyebrow">Cẩm nang Viettel</span><h2 class="section-title">Câu chuyện, xu hướng và tư vấn</h2></div>
            <a class="btn-secondary" href="{{ route('news.index') }}">Đọc tất cả bài viết →</a>
        </div>
        <div class="mt-9 grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
            @php($leadPost = $posts->first())
            <a href="{{ route('news.show', $leadPost) }}" class="group relative min-h-[440px] overflow-hidden rounded-[2.25rem] bg-slate-950 p-8 text-white reveal sm:p-10">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_20%,rgba(215,25,32,.7),transparent_35%),linear-gradient(135deg,transparent,rgba(124,58,237,.22))]"></div>
                <div class="number-grid absolute inset-0 opacity-40"></div>
                <div class="relative flex h-full flex-col"><span class="w-fit rounded-full bg-white/10 px-4 py-2 text-xs font-black uppercase">{{ $leadPost->category }}</span><div class="mt-auto"><p class="text-xs text-slate-400">{{ $leadPost->published_at->format('d/m/Y') }} · {{ max(4, ceil(str_word_count($leadPost->content) / 220)) }} phút đọc</p><h3 class="mt-4 max-w-2xl text-3xl leading-tight font-black tracking-[-.04em] sm:text-4xl">{{ $leadPost->title }}</h3><p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">{{ $leadPost->excerpt }}</p><span class="mt-6 inline-flex items-center gap-3 font-black">Đọc bài chuyên sâu <span class="grid size-10 place-items-center rounded-full bg-white text-slate-950 transition group-hover:translate-x-1">→</span></span></div></div>
            </a>
            <div class="grid gap-5">
                @foreach($posts->skip(1) as $post)
                    <a href="{{ route('news.show', $post) }}" class="group surface-card flex min-h-[205px] flex-col justify-between p-6 reveal">
                        <div><div class="flex items-center justify-between"><span class="text-[10px] font-black tracking-widest text-brand-600 uppercase">{{ $post->category }}</span><span class="text-xs text-slate-400">{{ $post->published_at->format('d/m/Y') }}</span></div><h3 class="mt-4 text-xl font-black leading-snug tracking-[-.025em] text-slate-950 group-hover:text-brand-600">{{ $post->title }}</h3><p class="mt-3 text-sm leading-6 text-slate-500">{{ Str::limit($post->excerpt, 115) }}</p></div><span class="mt-4 text-sm font-black text-brand-600">Đọc tiếp →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endsection
