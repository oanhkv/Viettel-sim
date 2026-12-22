@extends('layouts.app')
@section('title', $post->seo_title ?: $post->title)
@section('content')
@php
    $blocks = preg_split('/\n{2,}/', trim($post->content));
    preg_match_all('/[\p{L}\p{N}]+/u', strip_tags($post->content), $wordMatches);
    $wordCount = count($wordMatches[0]);
    $readingMinutes = max(5, (int) ceil($wordCount / 220));
    $categoryLabels = ['phong-thuy' => 'Phong thủy', 'cong-nghe' => 'Công nghệ', 'huong-dan' => 'Hướng dẫn', 'sim-so-dep' => 'SIM số đẹp', 'kinh-doanh' => 'Kinh doanh', '5g-viettel' => '5G Viettel'];
@endphp

<article data-article>
    <header class="relative overflow-hidden bg-slate-950 py-16 text-white lg:py-24">
        <div class="number-grid absolute inset-0 opacity-40"></div>
        <div class="hero-orb absolute -top-40 right-0 size-[520px] rounded-full bg-brand-600/35 blur-3xl"></div>
        <div class="container-site relative max-w-6xl">
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-400">← Trở lại Cẩm nang Viettel</a>
            <div class="mt-10 grid items-end gap-10 lg:grid-cols-[1fr_280px]">
                <div class="reveal"><span class="rounded-full bg-white/10 px-4 py-2 text-xs font-black tracking-widest uppercase">{{ $categoryLabels[$post->category] ?? $post->category }}</span><h1 class="mt-6 max-w-5xl text-3xl leading-[1.12] font-black tracking-[-.045em] sm:text-5xl lg:text-6xl">{{ $post->title }}</h1><p class="mt-6 max-w-3xl text-base leading-8 text-slate-300 sm:text-lg">{{ $post->excerpt }}</p></div>
                <div class="reveal reveal-delay-2 rounded-[1.75rem] border border-white/10 bg-white/5 p-6 backdrop-blur"><p class="text-xs text-slate-400">Biên tập bởi</p><strong class="mt-1 block text-lg">{{ $post->author?->name ?? 'Ban biên tập Viettel SIM' }}</strong><div class="mt-5 grid grid-cols-2 gap-3 border-t border-white/10 pt-5 text-xs"><div><span class="block text-slate-500">Ngày đăng</span><strong class="mt-1 block">{{ $post->published_at->format('d/m/Y') }}</strong></div><div><span class="block text-slate-500">Thời gian đọc</span><strong class="mt-1 block">{{ $readingMinutes }} phút</strong></div><div><span class="block text-slate-500">Lượt xem</span><strong class="mt-1 block">{{ number_format($post->views) }}</strong></div><div><span class="block text-slate-500">Cập nhật</span><strong class="mt-1 block">{{ $post->updated_at->format('d/m/Y') }}</strong></div></div></div>
            </div>
        </div>
    </header>

    <div class="container-site max-w-6xl py-14 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-[220px_minmax(0,1fr)]">
            <aside class="hidden lg:block">
                <div class="sticky top-28 space-y-6">
                    <div><p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Chia sẻ bài viết</p><div class="mt-3 flex gap-2"><button type="button" data-copy="{{ request()->url() }}" class="grid size-10 place-items-center rounded-full border border-slate-200 bg-white text-xs font-black hover:border-brand-200 hover:text-brand-600">URL</button><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-full border border-slate-200 bg-white text-xs font-black hover:border-brand-200 hover:text-brand-600">f</a></div></div>
                    <div class="border-l-2 border-slate-200 pl-5"><p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Trong bài viết</p><nav class="mt-4 grid gap-3 text-sm font-bold text-slate-500"><a href="#tom-tat" class="hover:text-brand-600">Tóm tắt nhanh</a><a href="#noi-dung" class="hover:text-brand-600">Phân tích chi tiết</a><a href="#goi-y" class="hover:text-brand-600">Gợi ý lựa chọn</a><a href="#bai-lien-quan" class="hover:text-brand-600">Bài liên quan</a></nav></div>
                </div>
            </aside>

            <div>
                <section id="tom-tat" class="reveal rounded-[2rem] border border-brand-100 bg-brand-50 p-7 sm:p-9"><span class="eyebrow">Tóm tắt dành cho bạn</span><p class="mt-4 text-lg leading-8 font-semibold text-brand-900">{{ $post->excerpt }} Nội dung dưới đây phân tích từng khía cạnh, đưa ra ví dụ thực tế và danh sách kiểm tra để bạn có thể áp dụng ngay khi chọn SIM.</p></section>

                <div id="noi-dung" class="article-copy mt-12">
                    @foreach($blocks as $block)
                        @php($trimmed = trim($block))
                        @if(Str::startsWith($trimmed, '## '))
                            <h2 class="reveal">{{ Str::after($trimmed, '## ') }}</h2>
                        @elseif(Str::startsWith($trimmed, '### '))
                            <h3 class="reveal">{{ Str::after($trimmed, '### ') }}</h3>
                        @elseif(Str::startsWith($trimmed, '- '))
                            <ul class="reveal">
                                @foreach(preg_split('/\n- /', Str::after($trimmed, '- ')) as $item)
                                    <li>{{ trim($item) }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="reveal">{{ $trimmed }}</p>
                        @endif
                    @endforeach
                </div>

                <section id="goi-y" class="reveal mt-14 overflow-hidden rounded-[2.25rem] bg-slate-950 p-8 text-white number-grid sm:p-10">
                    <span class="eyebrow text-brand-400">Gợi ý từ chuyên viên</span><h2 class="mt-4 text-2xl font-black tracking-[-.035em] sm:text-3xl">Đừng chỉ chọn một dãy số đẹp — hãy chọn số phù hợp cách bạn sử dụng.</h2><p class="mt-4 max-w-2xl leading-8 text-slate-300">Đội ngũ tư vấn có thể lọc theo ngân sách, ngành nghề, ngày sinh, gói dung lượng và mục tiêu xây dựng thương hiệu cá nhân.</p><div class="mt-7 flex flex-wrap gap-3"><a class="btn-primary" href="{{ route('support.create') }}">Nhận danh sách gợi ý</a><a class="btn-secondary border-white/20 bg-white/10 text-white hover:bg-white hover:text-slate-950" href="{{ route('catalog.index') }}">Tự khám phá kho SIM</a></div>
                </section>

                <div class="mt-12 flex flex-col justify-between gap-5 border-y border-slate-200 py-7 sm:flex-row sm:items-center"><div><p class="text-xs text-slate-400">Chuyên mục</p><a href="{{ route('news.index', ['category' => $post->category]) }}" class="mt-1 block font-black text-brand-600">{{ $categoryLabels[$post->category] ?? $post->category }}</a></div><button type="button" data-copy="{{ request()->url() }}" class="btn-secondary">Sao chép liên kết</button></div>
            </div>
        </div>
    </div>
</article>

@if($relatedPosts->isNotEmpty())
<section id="bai-lien-quan" class="bg-white py-20">
    <div class="container-site max-w-6xl"><div class="flex items-end justify-between reveal"><div><span class="eyebrow">Đọc thêm</span><h2 class="section-title">Bài viết liên quan</h2></div><a class="hidden text-sm font-black text-brand-600 sm:block" href="{{ route('news.index') }}">Xem tất cả →</a></div><div class="mt-9 grid gap-5 md:grid-cols-3">@foreach($relatedPosts as $related)<a href="{{ route('news.show', $related) }}" class="group surface-card p-6 reveal"><span class="text-[10px] font-black tracking-widest text-brand-600 uppercase">{{ $categoryLabels[$related->category] ?? $related->category }}</span><h3 class="mt-4 text-xl leading-snug font-black text-slate-950 group-hover:text-brand-600">{{ $related->title }}</h3><p class="mt-3 text-sm leading-6 text-slate-500">{{ Str::limit($related->excerpt, 120) }}</p><span class="mt-6 inline-flex text-sm font-black text-brand-600">Đọc tiếp →</span></a>@endforeach</div></div>
</section>
@endif
@endsection
