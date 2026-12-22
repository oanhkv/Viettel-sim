@props(['active' => 'orders'])
@php
    $links = [
        ['orders', 'account.index', 'orders', 'Lịch sử đơn hàng'],
        ['profile', 'account.profile.edit', 'user', 'Hồ sơ cá nhân'],
        ['addresses', 'account.addresses.index', 'map-pin', 'Địa chỉ nhận hàng'],
        ['login-history', 'account.login-history', 'shield', 'Lịch sử đăng nhập'],
        ['membership', 'account.membership', 'star', 'Hạng thành viên'],
        ['support', 'account.support.index', 'message-circle', 'Hỗ trợ & trò chuyện'],
        ['notifications', 'account.notifications.index', 'bell', 'Thông báo'],
    ];
@endphp
<aside class="account-sidebar card h-fit p-5 lg:sticky lg:top-24">
    <div class="flex items-center gap-3 border-b border-slate-100 pb-5">
        @if(auth()->user()->avatar)
            <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="Ảnh đại diện {{ auth()->user()->name }}" class="size-14 rounded-full object-cover ring-4 ring-brand-50">
        @else
            <span class="grid size-14 place-items-center rounded-full bg-brand-100 text-lg font-black text-brand-700">{{ Str::upper(Str::substr(auth()->user()->name,0,1)) }}</span>
        @endif
        <div class="min-w-0">
            <strong class="block truncate text-slate-950">{{ auth()->user()->name }}</strong>
            <small class="block truncate text-slate-500">{{ auth()->user()->code }}</small>
        </div>
    </div>
    <nav class="mt-4 grid gap-1">
        @foreach($links as [$key, $routeName, $icon, $label])
            <a href="{{ route($routeName) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm {{ $active === $key ? 'bg-brand-50 font-black text-brand-700' : 'font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}">
                <x-icon :name="$icon" class="size-4.5" /> {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('cart.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-950">
            <x-icon name="cart" class="size-4.5" /> Giỏ hàng
            <span class="ml-auto rounded-full bg-slate-100 px-2 py-0.5 text-[10px]">{{ count(session('cart.sim_ids', [])) }}</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-semibold text-slate-500 hover:bg-slate-50 hover:text-brand-600">
                <x-icon name="logout" class="size-4.5" /> Đăng xuất
            </button>
        </form>
    </nav>
</aside>
