<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Hệ thống thương mại điện tử SIM số Viettel chính chủ, giao hàng toàn quốc.">
    <meta name="theme-color" content="#d71920">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Viettel SIM Store')</title>
    <script>
        (() => {
            const saved = localStorage.getItem('viettel-theme');
            const dark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="reading-progress" data-reading-progress></div>
    <x-flash />

    <div class="promo-marquee bg-slate-950 py-2.5 text-[11px] font-bold tracking-wider text-white uppercase">
        <div class="promo-marquee-track">
            @foreach(range(1, 2) as $repeat)
                <div class="flex items-center gap-10 px-5">
                    <span>✦ Miễn phí giao hàng từ 1.000.000₫</span>
                    <span class="text-brand-300">● Giữ số tức thời 15 phút</span>
                    <span>✦ Hỗ trợ đăng ký chính chủ toàn quốc</span>
                    <span class="text-brand-300">● Thanh toán an toàn VNPAY · MoMo</span>
                    <span>✦ Tổng đài 1800 8098</span>
                </div>
            @endforeach
        </div>
    </div>

    <header class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur-2xl">
        <div class="container-site flex h-[76px] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3">
                <span class="relative grid size-11 place-items-center overflow-hidden rounded-2xl bg-brand-600 font-black text-white shadow-lg shadow-brand-600/20">
                    <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/30 to-transparent transition duration-700 group-hover:translate-x-full"></span>
                    V
                </span>
                <span class="hidden sm:block">
                    <strong class="block text-base leading-none tracking-[-.03em] text-slate-950">VIETTEL SIM</strong>
                    <small class="mt-1 block text-[9px] font-black tracking-[.22em] text-brand-600">CỬA HÀNG CAO CẤP</small>
                </span>
            </a>

            <nav class="hidden items-center gap-1 rounded-full border border-slate-200/80 bg-slate-50/80 p-1 text-sm font-bold text-slate-600 lg:flex">
                @foreach([
                    ['home', 'Trang chủ'],
                    ['catalog.index', 'Kho SIM'],
                    ['promotions.index', 'Khuyến mại'],
                    ['news.index', 'Tin tức'],
                    ['support.create', 'Hỗ trợ'],
                ] as [$routeName, $label])
                    <a href="{{ route($routeName) }}" class="rounded-full px-4 py-2.5 {{ request()->routeIs($routeName) ? 'bg-white text-brand-600 shadow-sm' : 'hover:bg-white hover:text-slate-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('catalog.index') }}" class="hidden size-11 place-items-center rounded-full border border-slate-200 bg-white text-slate-700 hover:border-brand-200 hover:text-brand-600 md:grid" aria-label="Tìm kiếm SIM"><x-icon name="search" class="size-5" /></a>
                <x-theme-toggle />
                @auth
                    @if(auth()->user()->canAccessAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden rounded-full bg-slate-950 px-4 py-2.5 text-xs font-black text-white hover:bg-brand-600 xl:block">Quản trị</a>
                    @endif
                    <a href="{{ route('account.notifications.index') }}" class="relative grid size-11 place-items-center rounded-full border border-slate-200 bg-white" aria-label="Thông báo">
                        <x-icon name="bell" class="size-5" />
                        @if(auth()->user()->unreadNotifications()->count())
                            <span class="absolute -top-1 -right-1 grid size-5 place-items-center rounded-full bg-brand-600 text-[10px] font-black text-white">{{ min(9, auth()->user()->unreadNotifications()->count()) }}</span>
                        @endif
                    </a>
                    <a href="{{ route('account.index') }}" class="hidden max-w-28 truncate rounded-full px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100 sm:block">{{ auth()->user()->name }}</a>
                @else
                    <a href="{{ route('login') }}" class="hidden px-3 py-2 text-sm font-bold text-slate-700 hover:text-brand-600 sm:block">Đăng nhập</a>
                @endauth

                <a href="{{ route('cart.index') }}" class="relative grid size-11 place-items-center rounded-full bg-brand-600 text-lg text-white shadow-lg shadow-brand-600/20" aria-label="Giỏ hàng">
                    <x-icon name="cart" class="size-5" />
                    <span class="absolute -top-1 -right-1 grid size-5 place-items-center rounded-full bg-slate-950 text-[10px] font-black text-white">{{ count(session('cart.sim_ids', [])) }}</span>
                </a>

                <details class="relative lg:hidden">
                    <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full bg-slate-100 text-lg" aria-label="Mở menu"><x-icon name="menu" class="size-5" /></summary>
                    <div class="absolute right-0 mt-3 w-72 overflow-hidden rounded-3xl border border-slate-200 bg-white p-3 shadow-2xl">
                        @foreach([
                            ['home', 'Trang chủ', '01'],
                            ['catalog.index', 'Kho SIM', '02'],
                            ['promotions.index', 'Khuyến mại', '03'],
                            ['news.index', 'Tin tức', '04'],
                            ['support.create', 'Hỗ trợ', '05'],
                        ] as [$routeName, $label, $number])
                            <a class="flex items-center justify-between rounded-2xl px-4 py-3.5 font-bold hover:bg-slate-50" href="{{ route($routeName) }}">
                                {{ $label }} <small class="text-slate-300">{{ $number }}</small>
                            </a>
                        @endforeach
                        @guest
                            <a class="mt-2 block rounded-2xl bg-brand-600 px-4 py-3.5 text-center font-black text-white" href="{{ route('login') }}">Đăng nhập tài khoản</a>
                        @else
                            <a class="mt-2 flex items-center gap-2 rounded-2xl bg-brand-50 px-4 py-3.5 font-black text-brand-700" href="{{ route('account.profile.edit') }}"><x-icon name="user" class="size-4" /> Quản lý tài khoản</a>
                        @endguest
                    </div>
                </details>
            </div>
        </div>
    </header>

    <main>@yield('content')</main>

    <x-chat-widget />

    <footer id="support" class="relative mt-20 overflow-hidden bg-slate-950 text-slate-300">
        <div class="absolute -top-40 right-0 size-96 rounded-full bg-brand-600/15 blur-3xl"></div>
        <div class="container-site relative py-16">
            <div class="grid gap-10 lg:grid-cols-[1.4fr_.7fr_.7fr_1fr]">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand-600 font-black text-white">V</span>
                        <div><strong class="block text-xl text-white">VIETTEL SIM STORE</strong><small class="font-bold tracking-widest text-brand-400">SỐ ĐẸP · KẾT NỐI ĐẸP</small></div>
                    </div>
                    <p class="mt-5 max-w-xl text-sm leading-7 text-slate-400">Nền tảng tìm kiếm và đăng ký SIM Viettel chính chủ với kho số được tuyển chọn, giá minh bạch, giữ số tức thời và dịch vụ chăm sóc xuyên suốt.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="rounded-full border border-white/10 px-4 py-2 text-xs">✓ Chính chủ</span>
                        <span class="rounded-full border border-white/10 px-4 py-2 text-xs">✓ Bảo mật</span>
                        <span class="rounded-full border border-white/10 px-4 py-2 text-xs">✓ Toàn quốc</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-black text-white">Khám phá</h3>
                    <div class="mt-5 grid gap-3 text-sm text-slate-400">
                        <a class="hover:text-white" href="{{ route('catalog.index') }}">Kho SIM số</a>
                        <a class="hover:text-white" href="{{ route('promotions.index') }}">Khuyến mại</a>
                        <a class="hover:text-white" href="{{ route('news.index') }}">Tin tức</a>
                        <a class="hover:text-white" href="{{ route('support.create') }}">Trung tâm hỗ trợ</a>
                    </div>
                </div>
                <div>
                    <h3 class="font-black text-white">Chính sách</h3>
                    <div class="mt-5 grid gap-3 text-sm text-slate-400">
                        <span>Đăng ký chính chủ</span>
                        <span>Giao nhận SIM</span>
                        <span>Thanh toán an toàn</span>
                        <span>Quyền riêng tư</span>
                    </div>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                    <p class="text-xs font-black tracking-widest text-brand-400 uppercase">Tư vấn nhanh</p>
                    <a href="tel:18008098" class="mt-3 block text-3xl font-black text-white">1800 8098</a>
                    <p class="mt-2 text-xs leading-5 text-slate-400">08:00–22:00, từ thứ Hai đến Chủ nhật</p>
                    <a class="mt-5 inline-flex text-sm font-black text-white hover:text-brand-400" href="mailto:support@viettel-sim.vn">support@viettel-sim.vn →</a>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-5">
            <div class="container-site flex flex-col justify-between gap-3 text-xs text-slate-500 sm:flex-row">
                <span>© {{ now()->year }} Viettel SIM Store · Laravel MVC.</span>
                <span>Thiết kế cho trải nghiệm chọn số hiện đại.</span>
            </div>
        </div>
    </footer>
</body>
</html>
