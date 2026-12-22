@extends('layouts.app')
@section('title', 'Tin tức Viettel và kinh nghiệm chọn SIM')
@section('content')
@php
    $categoryLabels = [
        'phong-thuy' => 'Phong thủy',
        'cong-nghe' => 'Công nghệ',
        'huong-dan' => 'Hướng dẫn',
        'sim-so-dep' => 'SIM số đẹp',
        'kinh-doanh' => 'Kinh doanh',
        '5g-viettel' => '5G Viettel',
    ];
    $leadPost = $featuredPosts->first();
@endphp

<section class="relative overflow-hidden bg-slate-950 py-16 text-white lg:py-24">
    <div class="number-grid absolute inset-0 opacity-50"></div>
    <div class="hero-orb absolute -top-32 right-0 size-[500px] rounded-full bg-brand-600/30 blur-3xl"></div>
    <div class="container-site relative">
        <div class="grid min-w-0 items-end gap-10 lg:grid-cols-[1fr_.65fr]">
            <div class="min-w-0 reveal"><span class="eyebrow text-brand-400">Cẩm nang Viettel · {{ number_format($totalPosts) }} bài viết</span><h1 class="mt-5 max-w-4xl text-3xl leading-[1.08] font-black tracking-[-.045em] sm:text-6xl">Thông tin tốt giúp bạn <span class="text-brand-400">chọn số đúng.</span></h1><p class="mt-6 max-w-2xl text-base leading-8 text-slate-300">Phân tích xu hướng SIM số đẹp, công nghệ 5G, quy định thuê bao và những kinh nghiệm thực tế trước khi lựa chọn một số điện thoại lâu dài.</p></div>
            <form method="GET" class="min-w-0 reveal reveal-delay-2 rounded-[2rem] border border-white/10 bg-white/5 p-5 backdrop-blur">
                <label class="text-xs font-black tracking-widest text-slate-400 uppercase">Tìm trong thư viện</label>
                <div class="mt-3 flex min-w-0 rounded-full bg-white p-2"><input name="q" value="{{ request('q') }}" class="min-w-0 grow bg-transparent px-3 text-sm font-semibold text-slate-950" placeholder="Phong thủy, 5G, đăng ký SIM..."><button class="btn-primary shrink-0 px-4 sm:px-6">Tìm bài</button></div>
            </form>
        </div>
    </div>
</section>

<section class="container-site -mt-7 relative z-10">
    <div class="category-rail flex gap-2 overflow-x-auto rounded-[1.5rem] border border-slate-200 bg-white p-3 shadow-xl shadow-slate-900/5">
        <a href="{{ route('news.index') }}" class="shrink-0 rounded-full px-5 py-3 text-sm font-black {{ request('category') ? 'bg-slate-50 text-slate-600' : 'bg-slate-950 text-white' }}">Tất cả</a>
        @foreach($categories as $category)
            <a href="{{ route('news.index', ['category' => $category->category]) }}" class="shrink-0 rounded-full px-5 py-3 text-sm font-black {{ request('category') === $category->category ? 'bg-brand-600 text-white' : 'bg-slate-50 text-slate-600 hover:bg-brand-50 hover:text-brand-600' }}">{{ $categoryLabels[$category->category] ?? Str::headline($category->category) }} <span class="ml-1 text-xs opacity-50">{{ $category->total }}</span></a>
        @endforeach
    </div>
</section>

@if($leadPost && !request()->filled('q') && !request()->filled('category'))
<section class="container-site py-16">
    <div class="mb-8 reveal"><span class="eyebrow">Ban biên tập đề xuất</span><h2 class="section-title">Được quan tâm nhiều nhất</h2></div>
    <div class="grid gap-5 lg:grid-cols-[1.25fr_.75fr]">
        <a href="{{ route('news.show', $leadPost) }}" class="group relative min-h-[520px] overflow-hidden rounded-[2.5rem] bg-slate-950 p-8 text-white reveal sm:p-12">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,rgba(215,25,32,.75),transparent_32%),linear-gradient(145deg,transparent,rgba(124,58,237,.25))]"></div>
            <div class="number-grid absolute inset-0 opacity-30"></div>
            <div class="relative flex h-full flex-col"><div class="flex items-center justify-between"><span class="rounded-full bg-white/10 px-4 py-2 text-xs font-black uppercase">{{ $categoryLabels[$leadPost->category] ?? $leadPost->category }}</span><span class="text-xs text-slate-400">{{ $leadPost->published_at->format('d/m/Y') }}</span></div><div class="mt-auto"><p class="text-sm text-brand-300">{{ max(5, ceil(str_word_count($leadPost->content) / 220)) }} phút đọc · {{ number_format($leadPost->views) }} lượt xem</p><h2 class="mt-4 max-w-3xl text-3xl leading-tight font-black tracking-[-.04em] sm:text-5xl">{{ $leadPost->title }}</h2><p class="mt-5 max-w-2xl text-base leading-8 text-slate-300">{{ $leadPost->excerpt }}</p><span class="mt-7 inline-flex items-center gap-3 font-black">Đọc bài chuyên sâu <span class="grid size-10 place-items-center rounded-full bg-white text-slate-950 transition group-hover:translate-x-1">→</span></span></div></div>
        </a>
        <div class="grid gap-5">
            @foreach($featuredPosts->skip(1) as $post)
                <a href="{{ route('news.show', $post) }}" class="group surface-card flex min-h-[250px] flex-col justify-between p-7 reveal">
                    <div><div class="flex justify-between gap-4"><span class="text-[10px] font-black tracking-widest text-brand-600 uppercase">{{ $categoryLabels[$post->category] ?? $post->category }}</span><span class="text-xs text-slate-400">{{ $post->published_at->diffForHumans() }}</span></div><h3 class="mt-5 text-2xl leading-snug font-black tracking-[-.03em] text-slate-950 group-hover:text-brand-600">{{ $post->title }}</h3><p class="mt-3 text-sm leading-7 text-slate-500">{{ Str::limit($post->excerpt, 145) }}</p></div><span class="mt-5 text-sm font-black text-brand-600">Đọc tiếp →</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bg-white py-20">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end reveal">
            <div><span class="eyebrow">Thư viện kiến thức</span><h2 class="section-title">{{ request()->filled('q') || request()->filled('category') ? 'Kết quả phù hợp' : 'Bài viết mới nhất' }}</h2></div>
            <p class="text-sm text-slate-500">{{ number_format($posts->total()) }} bài viết được tìm thấy</p>
        </div>
        <div class="mt-9 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse($posts as $post)
                <article class="group surface-card tilt-card overflow-hidden reveal">
                    <a href="{{ route('news.show', $post) }}" class="relative block h-56 overflow-hidden bg-slate-950 p-6 text-white">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(215,25,32,.7),transparent_32%)] transition duration-700 group-hover:scale-110"></div>
                        <div class="number-grid absolute inset-0 opacity-40"></div>
                        <div class="relative flex h-full flex-col justify-between"><span class="w-fit rounded-full bg-white/10 px-3 py-1.5 text-[10px] font-black tracking-widest uppercase">{{ $categoryLabels[$post->category] ?? $post->category }}</span><div class="flex items-end justify-between"><span class="text-5xl font-black text-white/20">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="grid size-11 place-items-center rounded-full bg-white text-slate-950 transition group-hover:rotate-45">↗</span></div></div>
                    </a>
                    <div class="p-6"><div class="flex items-center justify-between text-xs text-slate-400"><span>{{ $post->published_at->format('d/m/Y') }}</span><span>{{ max(4, ceil(str_word_count($post->content) / 220)) }} phút đọc</span></div><h3 class="mt-4 text-xl leading-snug font-black tracking-[-.025em] text-slate-950"><a href="{{ route('news.show', $post) }}">{{ $post->title }}</a></h3><p class="mt-3 text-sm leading-7 text-slate-500">{{ Str::limit($post->excerpt, 150) }}</p><div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5"><span class="text-xs font-bold text-slate-500">{{ $post->author?->name ?? 'Ban biên tập' }}</span><a class="text-sm font-black text-brand-600" href="{{ route('news.show', $post) }}">Đọc bài →</a></div></div>
                </article>
            @empty
                <div class="surface-card col-span-full p-12 text-center"><div class="text-5xl">⌕</div><h3 class="mt-4 text-xl font-black text-slate-950">Chưa tìm thấy bài viết phù hợp</h3><p class="mt-2 text-slate-500">Hãy thử một từ khóa hoặc chuyên mục khác.</p><a class="btn-primary mt-6" href="{{ route('news.index') }}">Xem tất cả bài viết</a></div>
            @endforelse
        </div>
        <div class="mt-10">{{ $posts->links() }}</div>
    </div>
</section>

<section class="container-site py-16">
    <div class="grid items-center gap-8 rounded-[2.5rem] bg-brand-600 p-8 text-white sm:p-12 lg:grid-cols-[1fr_auto]">
        <div><span class="text-xs font-black tracking-widest text-brand-100 uppercase">Cần một gợi ý riêng?</span><h2 class="mt-3 text-3xl font-black tracking-[-.04em]">Chuyên viên sẽ giúp bạn chọn số theo mục tiêu.</h2><p class="mt-3 max-w-2xl text-sm leading-7 text-brand-100">Chia sẻ ngân sách, ngành nghề hoặc bộ số yêu thích để nhận danh sách SIM được tuyển chọn.</p></div>
        <a href="{{ route('support.create') }}" class="rounded-full bg-white px-7 py-4 text-center text-sm font-black text-brand-700 shadow-xl">Nhận tư vấn miễn phí →</a>
    </div>
</section>
@endsection
