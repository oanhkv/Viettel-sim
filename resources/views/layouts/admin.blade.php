<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f172a">
    <title>@yield('title','Quản trị') · Viettel SIM</title>
    <script>
        (() => {
            const saved = localStorage.getItem('viettel-theme');
            const dark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="admin-body bg-slate-100">
<x-flash />
@php $menu = app(\App\Services\PermissionService::class)->adminMenu(auth()->user()); @endphp
<div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
    <aside class="admin-sidebar hidden bg-slate-950 p-5 text-slate-300 lg:block">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-2"><span class="grid size-11 place-items-center rounded-xl bg-brand-600 font-black text-white">V</span><span><strong class="block whitespace-nowrap text-white">VIETTEL SIM</strong><small class="block whitespace-nowrap text-[9px] tracking-[.14em] text-brand-400">TRUNG TÂM QUẢN TRỊ</small></span></a>
        <nav class="mt-9 grid gap-1 text-sm">
            <p class="mb-2 px-3 text-[10px] font-bold tracking-widest text-slate-500 uppercase">Điều hành hệ thống</p>
            @foreach($menu as $item)
                @php $active = request()->routeIs($item['route']) || ($item['route'] !== 'admin.dashboard' && request()->routeIs(Str::beforeLast($item['route'], '.').'.*')); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold {{ $active ? 'bg-brand-600 text-white shadow-lg shadow-brand-900/40' : 'hover:bg-white/5 hover:text-white' }}">
                    <x-icon :name="$item['icon']" class="size-5 shrink-0" />
                    <span class="min-w-0 grow">{{ $item['label'] }}</span>
                    @if($item['route'] === 'admin.support.index' && ($supportUnread ?? 0) > 0)<span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-black text-brand-700">{{ min(99, $supportUnread) }}</span>@endif
                </a>
            @endforeach
            <p class="mb-2 mt-7 px-3 text-[10px] font-bold tracking-widest text-slate-500 uppercase">Tài khoản</p>
            <a href="{{ route('account.notifications.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold hover:bg-white/5 hover:text-white"><x-icon name="bell" class="size-5" /> Thông báo @if(($unreadNotifications ?? 0) > 0)<span class="ml-auto rounded-full bg-brand-600 px-2 py-0.5 text-[10px] text-white">{{ $unreadNotifications }}</span>@endif</a>
            <a href="{{ route('account.profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold hover:bg-white/5 hover:text-white"><x-icon name="user" class="size-5" /> Hồ sơ cá nhân</a>
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 font-semibold hover:bg-white/5 hover:text-white"><x-icon name="external" class="size-5" /> Xem trang bán hàng</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left font-semibold hover:bg-white/5 hover:text-white"><x-icon name="logout" class="size-5" /> Đăng xuất</button></form>
        </nav>
    </aside>
    <div class="min-w-0">
        <header class="admin-header sticky top-0 z-30 flex min-h-18 items-center justify-between border-b border-slate-200 bg-white/95 px-4 py-3 backdrop-blur-xl sm:px-7">
            <details class="relative lg:hidden"><summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl bg-slate-100 px-3 py-2"><x-icon name="menu" class="size-4" /> Menu</summary><div class="absolute left-0 mt-3 max-h-[75vh] w-72 overflow-y-auto rounded-2xl border border-slate-200 bg-white p-3 shadow-xl">@foreach($menu as $item)<a class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold hover:bg-slate-50" href="{{ route($item['route']) }}"><x-icon :name="$item['icon']" class="size-4" /> {{ $item['label'] }}</a>@endforeach</div></details>
            <div class="hidden lg:block"><p class="text-xs text-slate-400">Trung tâm vận hành</p><strong class="text-slate-900">@yield('page-title','Tổng quan')</strong></div>
            <div class="flex items-center gap-2 sm:gap-3">
                <x-theme-toggle />
                <a href="{{ route('account.notifications.index') }}" class="relative grid size-10 place-items-center rounded-xl bg-slate-100" aria-label="Thông báo"><x-icon name="bell" class="size-5" />@if(($unreadNotifications ?? 0) > 0)<span class="absolute -top-1 -right-1 grid size-5 place-items-center rounded-full bg-brand-600 text-[10px] font-black text-white">{{ min(99,$unreadNotifications) }}</span>@endif</a>
                @if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="Ảnh đại diện" class="size-10 rounded-full object-cover">@else<span class="grid size-10 place-items-center rounded-full bg-brand-100 font-black text-brand-700">{{ Str::upper(Str::substr(auth()->user()->name,0,1)) }}</span>@endif
                <div class="hidden text-sm sm:block"><strong class="block text-slate-900">{{ auth()->user()->name }}</strong><small class="text-slate-500">{{ auth()->user()->roles()->pluck('name')->join(', ') ?: auth()->user()->role->label() }}</small></div>
            </div>
        </header>
        <main class="p-4 sm:p-7"><x-form-errors class="mb-6" />@yield('content')</main>
    </div>
</div>
</body>
</html>
