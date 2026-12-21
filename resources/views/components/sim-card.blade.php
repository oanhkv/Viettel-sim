@props(['sim'])
<article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl">
    <div class="relative bg-gradient-to-br from-slate-950 via-slate-900 to-brand-900 p-5 text-white">
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 80% 20%, #fff 0, transparent 25%)"></div>
        <div class="relative flex items-center justify-between">
            <span class="rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold tracking-wider uppercase">Viettel {{ $sim->sim_type->label() }}</span>
            @if ($sim->is_featured)<span class="rounded-full bg-amber-400 px-2.5 py-1 text-[10px] font-black text-amber-950">NỔI BẬT</span>@endif
        </div>
        <a href="{{ route('catalog.show', $sim) }}" class="relative mt-7 block text-center text-2xl font-black tracking-wider sm:text-[26px]">{{ $sim->formattedPhoneNumber() }}</a>
        <div class="relative mt-5 flex flex-wrap justify-center gap-2">
            @foreach (array_slice($sim->number_patterns ?? [], 0, 2) as $pattern)
                <span class="rounded-lg bg-white/10 px-2.5 py-1 text-xs font-semibold">{{ $pattern }}</span>
            @endforeach
        </div>
    </div>
    <div class="p-5">
        <div class="flex items-end justify-between gap-3">
            <div><p class="text-xs font-semibold text-slate-400">Giá bán</p><p class="mt-1 text-xl font-black text-brand-600">{{ number_format($sim->price) }}₫</p></div>
            @if ($sim->original_price)<p class="text-xs text-slate-400 line-through">{{ number_format($sim->original_price) }}₫</p>@endif
        </div>
        <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-slate-600">
            <div class="rounded-lg bg-slate-50 px-3 py-2"><span class="font-bold text-slate-800">Gói:</span> {{ $sim->package_name ?: 'Tùy chọn' }}</div>
            <div class="rounded-lg bg-slate-50 px-3 py-2"><span class="font-bold text-slate-800">Data:</span> {{ $sim->data_allowance ?: 'Theo gói' }}</div>
        </div>
        <form action="{{ route('cart.store', $sim) }}" method="POST" class="mt-4">@csrf
            <button class="btn-primary w-full" type="submit">Chọn mua SIM này <span>→</span></button>
        </form>
    </div>
</article>
