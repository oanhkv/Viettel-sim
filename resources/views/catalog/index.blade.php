@extends('layouts.app')
@section('title', 'Kho SIM số Viettel')
@section('content')
<section class="relative overflow-hidden bg-white py-12 lg:py-16">
    <div class="hero-orb absolute -right-24 -top-44 size-[520px] rounded-full bg-brand-100 blur-3xl"></div>
    <div class="absolute -bottom-48 left-1/4 size-96 rounded-full bg-violet-100 blur-3xl"></div>
    <div class="container-site relative">
        <div class="grid min-w-0 items-end gap-10 lg:grid-cols-[1fr_460px]">
            <div class="min-w-0 reveal"><span class="eyebrow">Kho số tuyển chọn · Cập nhật liên tục</span><h1 class="mt-4 max-w-4xl text-3xl leading-[1.08] font-black tracking-[-.045em] text-slate-950 sm:text-6xl">Tìm số điện thoại<br><span class="gradient-text">mang dấu ấn của bạn.</span></h1><p class="mt-6 max-w-2xl text-base leading-8 text-slate-500 sm:text-lg">Khám phá SIM số đẹp, eSIM và gói 5G Viettel theo dạng số, ngân sách và nhu cầu sử dụng thực tế.</p></div>
            <div class="min-w-0 reveal reveal-delay-2 rounded-[2rem] bg-slate-950 p-6 text-white number-grid"><div class="flex items-center justify-between gap-5"><div class="min-w-0"><p class="text-xs font-black tracking-widest text-brand-400 uppercase">Tìm nhanh theo dãy số</p><p class="mt-2 text-sm text-slate-400">Nhập các chữ số bạn muốn xuất hiện.</p></div><span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-600 font-black">#</span></div><form method="GET" class="mt-5 flex min-w-0 gap-2"><input class="min-w-0 flex-1 rounded-full border border-white/10 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-brand-400" name="q" value="{{ request('q') }}" placeholder="Ví dụ: 6868, 3979, 888..."><button class="btn-primary shrink-0 px-4 sm:px-5">Tìm SIM</button></form></div>
        </div>
        <div class="mt-10 grid gap-4 md:grid-cols-2">
            <a href="{{ route('catalog.index', ['format' => 'physical']) }}" class="group rounded-[1.75rem] border p-5 transition hover:-translate-y-1 hover:shadow-xl {{ request('format') === 'physical' ? 'border-sky-500 bg-sky-50 shadow-lg shadow-sky-100' : 'border-slate-200 bg-white hover:border-sky-300' }}">
                <div class="flex items-start gap-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-sky-600 text-white"><x-icon name="sim" class="size-6" /></span><div><div class="flex flex-wrap items-center gap-2"><strong class="text-lg text-slate-950">SIM vật lý</strong><span class="rounded-full bg-sky-100 px-2.5 py-1 text-[9px] font-black text-sky-700">GIAO / NHẬN TẠI CỬA HÀNG</span></div><p class="mt-2 text-sm leading-6 text-slate-500">Thẻ SIM truyền thống; chọn giao tận nơi hoặc cửa hàng Viettel gần địa chỉ của bạn.</p></div></div>
            </a>
            <a href="{{ route('catalog.index', ['format' => 'esim']) }}" class="group rounded-[1.75rem] border p-5 transition hover:-translate-y-1 hover:shadow-xl {{ request('format') === 'esim' ? 'border-violet-500 bg-violet-50 shadow-lg shadow-violet-100' : 'border-slate-200 bg-white hover:border-violet-300' }}">
                <div class="flex items-start gap-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-violet-600 text-white"><x-icon name="send" class="size-6" /></span><div><div class="flex flex-wrap items-center gap-2"><strong class="text-lg text-slate-950">eSIM</strong><span class="rounded-full bg-violet-100 px-2.5 py-1 text-[9px] font-black text-violet-700">NHẬN QR TRỰC TUYẾN</span></div><p class="mt-2 text-sm leading-6 text-slate-500">Không cần thẻ SIM; thanh toán, xác minh và nhận QR qua email để kích hoạt.</p></div></div>
            </a>
        </div>
        <div class="category-rail mt-10 flex gap-3 overflow-x-auto pb-2">
            <a href="{{ route('catalog.index') }}" class="shrink-0 rounded-full px-5 py-3 text-sm font-black {{ request()->except('page') === [] ? 'bg-slate-950 text-white' : 'border border-slate-200 bg-white text-slate-700' }}">Tất cả kho số</a>
            @foreach([['pattern' => 'Lộc phát', 'label' => '68 · 86 Lộc phát'], ['pattern' => 'Thần tài', 'label' => '39 · 79 Thần tài'], ['pattern' => 'Tứ quý', 'label' => 'Tứ quý'], ['pattern' => 'Tiến lên', 'label' => 'Số tiến'], ['format' => 'esim', 'label' => 'eSIM'], ['type' => 'data', 'label' => 'SIM dữ liệu 5G']] as $quick)
                <a href="{{ route('catalog.index', \Illuminate\Support\Arr::except($quick, 'label')) }}" class="shrink-0 rounded-full border px-5 py-3 text-sm font-black {{ (request('pattern') === ($quick['pattern'] ?? null) || request('type') === ($quick['type'] ?? null) || request('format') === ($quick['format'] ?? null)) ? 'border-brand-600 bg-brand-50 text-brand-700' : 'border-slate-200 bg-white text-slate-700 hover:border-brand-200 hover:text-brand-600' }}">{{ $quick['label'] }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="border-y border-slate-200 bg-[#f7f7f8] py-12 lg:py-16">
    <div class="container-site">
        <div class="grid gap-8 lg:grid-cols-[300px_1fr]">
            <aside>
                <form method="GET" class="card sticky top-28 p-6">
                    @if(request('format'))<input type="hidden" name="format" value="{{ request('format') }}">@endif
                    <div class="flex items-center justify-between"><div><p class="text-[10px] font-black tracking-widest text-brand-600 uppercase">Bộ lọc thông minh</p><h2 class="mt-1 text-xl font-black text-slate-950">Chọn SIM phù hợp</h2></div><a class="text-xs font-black text-slate-400 hover:text-brand-600" href="{{ route('catalog.index') }}">Đặt lại</a></div>
                    <div class="mt-6 grid gap-5">
                        <div><label class="form-label">Dãy số mong muốn</label><input class="form-input" name="q" value="{{ request('q') }}" placeholder="6868, 888..."></div>
                        <div><label class="form-label">Đầu số Viettel</label><select class="form-input" name="prefix"><option value="">Tất cả đầu số</option>@foreach($prefixes as $prefix)<option value="{{ $prefix }}" @selected(request('prefix') === $prefix)>{{ $prefix }}</option>@endforeach</select></div>
                        <div><label class="form-label">Danh mục</label><select class="form-input" name="category"><option value="">Tất cả danh mục</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach</select></div>
                        <div><label class="form-label">Loại SIM</label><select class="form-input" name="type"><option value="">Tất cả loại SIM</option>@foreach($simTypes as $type)<option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>@endforeach</select></div>
                        <div><label class="form-label">Dạng số nổi bật</label><select class="form-input" name="pattern"><option value="">Tất cả dạng số</option>@foreach($patterns as $pattern)<option value="{{ $pattern }}" @selected(request('pattern') === $pattern)>{{ $pattern }}</option>@endforeach</select></div>
                        <div><label class="form-label">Khoảng ngân sách</label><div class="grid grid-cols-2 gap-2"><input class="form-input px-3" type="number" min="0" name="min_price" value="{{ request('min_price') }}" placeholder="Từ"><input class="form-input px-3" type="number" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="Đến"></div></div>
                        <button class="btn-primary w-full">Áp dụng bộ lọc →</button>
                    </div>
                    <div class="mt-6 rounded-2xl bg-brand-50 p-4"><p class="text-xs font-black text-brand-800">Chưa tìm được số ưng ý?</p><p class="mt-2 text-xs leading-5 text-brand-700">Gửi ngân sách và dạng số mong muốn, chuyên viên sẽ lọc danh sách riêng cho bạn.</p><button type="button" data-open-chat class="mt-3 inline-flex text-xs font-black text-brand-700 underline underline-offset-4">Chat tư vấn miễn phí</button></div>
                </form>
            </aside>

            <div>
                <div class="mb-7 flex flex-col justify-between gap-4 rounded-[1.5rem] border border-slate-200 bg-white p-5 sm:flex-row sm:items-center">
                    <div><p class="text-xs text-slate-400">Kết quả theo bộ lọc hiện tại</p><p class="mt-1 text-sm text-slate-600">Tìm thấy <strong class="text-lg font-black text-slate-950">{{ number_format($sims->total()) }}</strong> SIM đang sẵn sàng</p></div>
                    <form class="flex items-center gap-3">
                        @foreach(request()->except('sort', 'page') as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
                        <label class="text-xs font-bold text-slate-400">Sắp xếp</label><select class="form-input w-auto py-2.5" name="sort" onchange="this.form.submit()"><option value="newest" @selected(request('sort') === 'newest')>Mới cập nhật</option><option value="price_asc" @selected(request('sort') === 'price_asc')>Giá thấp đến cao</option><option value="price_desc" @selected(request('sort') === 'price_desc')>Giá cao đến thấp</option><option value="number_asc" @selected(request('sort') === 'number_asc')>Số tăng dần</option></select>
                    </form>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse($sims as $sim)
                        <div class="reveal"><x-sim-card :sim="$sim" /></div>
                    @empty
                        <div class="surface-card col-span-full p-12 text-center"><div class="mx-auto grid size-16 place-items-center rounded-full bg-slate-100 text-3xl">⌕</div><h3 class="mt-5 text-2xl font-black text-slate-950">Chưa tìm thấy SIM phù hợp</h3><p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">Hãy thử bỏ bớt điều kiện, mở rộng khoảng giá hoặc gửi yêu cầu để chuyên viên hỗ trợ tìm số.</p><div class="mt-6 flex flex-wrap justify-center gap-3"><a class="btn-primary" href="{{ route('catalog.index') }}">Xem toàn bộ kho</a><button type="button" data-open-chat class="btn-secondary">Chat tìm số phù hợp</button></div></div>
                    @endforelse
                </div>
                <div class="mt-9">{{ $sims->links() }}</div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16">
    <div class="container-site"><div class="grid gap-5 md:grid-cols-3">@foreach([['Số thật · giá thật', 'Mỗi sản phẩm gắn với một mã kho và trạng thái riêng, hạn chế đặt trùng số.'], ['Đăng ký chính chủ', 'Được hướng dẫn hồ sơ và xác thực thông tin thuê bao theo quy định.'], ['Hỗ trợ xuyên suốt', 'Tư vấn chọn gói, kích hoạt, eSIM và chăm sóc sau khi hoàn tất đơn hàng.']] as $index => [$title, $description])<article class="reveal flex gap-4 rounded-[1.75rem] border border-slate-200 p-6"><span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-black text-brand-600">0{{ $index + 1 }}</span><div><h3 class="font-black text-slate-950">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-slate-500">{{ $description }}</p></div></article>@endforeach</div></div>
</section>
@endsection
