<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Hệ thống thương mại điện tử SIM số Viettel chính chủ, giao hàng toàn quốc.">
    <title>@yield('title', 'Viettel SIM Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-flash />
    <div class="bg-slate-950 py-2 text-center text-xs font-semibold text-slate-200">Miễn phí giao hàng đơn từ 1.000.000₫ · Hỗ trợ đăng ký chính chủ toàn quốc</div>
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-xl">
        <div class="container-site flex h-18 items-center justify-between gap-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-xl bg-brand-600 font-black text-white shadow-lg shadow-brand-600/20">V</span>
                <span><strong class="block text-lg leading-none text-slate-950">VIETTEL SIM</strong><small class="font-semibold tracking-widest text-brand-600">PREMIUM STORE</small></span>
            </a>
            <nav class="hidden items-center gap-7 text-sm font-bold text-slate-600 lg:flex">
                <a class="hover:text-brand-600" href="{{ route('home') }}">Trang chủ</a>
                <a class="hover:text-brand-600" href="{{ route('catalog.index') }}">Kho SIM số</a>
                <a class="hover:text-brand-600" href="{{ route('catalog.index', ['type' => 'data']) }}">SIM Data</a>
                <a class="hover:text-brand-600" href="{{ route('catalog.index', ['type' => 'postpaid']) }}">SIM trả sau</a>
                <a class="hover:text-brand-600" href="#support">Hỗ trợ</a>
            </nav>
            <div class="flex items-center gap-2">
                @auth
                    @if(auth()->user()->canAccessAdmin())<a href="{{ route('admin.dashboard') }}" class="hidden rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700 sm:block">Quản trị</a>@endif
                    <a href="{{ route('account.index') }}" class="hidden rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100 sm:block">{{ Str::limit(auth()->user()->name, 15) }}</a>
                @else
                    <a href="{{ route('login') }}" class="hidden px-3 py-2 text-sm font-bold text-slate-700 sm:block">Đăng nhập</a>
                @endauth
                <a href="{{ route('cart.index') }}" class="relative grid size-11 place-items-center rounded-xl bg-brand-50 text-xl text-brand-700 hover:bg-brand-100" aria-label="Giỏ hàng">🛒
                    <span class="absolute -top-1 -right-1 grid size-5 place-items-center rounded-full bg-brand-600 text-[10px] font-black text-white">{{ count(session('cart.sim_ids', [])) }}</span>
                </a>
                <details class="relative lg:hidden"><summary class="grid size-11 cursor-pointer list-none place-items-center rounded-xl bg-slate-100 text-xl">☰</summary><div class="absolute right-0 mt-3 w-60 rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl"><a class="block rounded-lg px-4 py-3 font-semibold hover:bg-slate-50" href="{{ route('home') }}">Trang chủ</a><a class="block rounded-lg px-4 py-3 font-semibold hover:bg-slate-50" href="{{ route('catalog.index') }}">Kho SIM số</a>@guest<a class="block rounded-lg px-4 py-3 font-semibold hover:bg-slate-50" href="{{ route('login') }}">Đăng nhập</a>@endguest</div></details>
            </div>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer id="support" class="mt-20 bg-slate-950 text-slate-300">
        <div class="container-site grid gap-10 py-14 md:grid-cols-4">
            <div class="md:col-span-2"><div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-brand-600 font-black text-white">V</span><strong class="text-xl text-white">VIETTEL SIM STORE</strong></div><p class="mt-4 max-w-lg text-sm leading-7 text-slate-400">Nền tảng tìm kiếm, lựa chọn và đăng ký SIM Viettel chính chủ với quy trình minh bạch, thanh toán an toàn và hỗ trợ chuyên nghiệp.</p></div>
            <div><h3 class="font-bold text-white">Hỗ trợ khách hàng</h3><div class="mt-4 grid gap-3 text-sm"><p>Hotline: <strong class="text-white">1800 8098</strong></p><p>Email: support@viettel-sim.vn</p><p>08:00 – 22:00, Thứ 2 – CN</p></div></div>
            <div><h3 class="font-bold text-white">Cam kết</h3><div class="mt-4 grid gap-3 text-sm"><p>✓ SIM chính chủ Viettel</p><p>✓ Bảo mật thông tin</p><p>✓ Giá niêm yết minh bạch</p></div></div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-slate-500">Đồ án phân tích, thiết kế và xây dựng website thương mại điện tử SIM số Viettel.</div>
    </footer>
</body>
</html>
