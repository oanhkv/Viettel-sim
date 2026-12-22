@props(['sim'])
<article class="group tilt-card overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm">
    <div class="relative overflow-hidden bg-slate-950 p-5 text-white number-grid">
        <div class="absolute -top-20 -right-16 size-44 rounded-full bg-brand-600/50 blur-3xl transition duration-700 group-hover:scale-125"></div>
        <div class="relative flex items-center justify-between">
            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[9px] font-black tracking-[.12em] uppercase">{{ $sim->sim_type->isEsim() ? 'eSIM · NHẬN QR' : 'SIM VẬT LÝ · '.$sim->sim_type->label() }}</span>
            @if($sim->is_featured)
                <span class="rounded-full bg-brand-600 px-2.5 py-1.5 text-[9px] font-black">NỔI BẬT</span>
            @endif
        </div>
        <a href="{{ route('catalog.show', $sim) }}" class="relative mt-9 block text-center text-[25px] font-black tracking-[.08em] transition group-hover:scale-105 sm:text-[28px]">{{ $sim->formattedPhoneNumber() }}</a>
        <div class="relative mt-5 flex min-h-7 flex-wrap justify-center gap-2">
            @foreach(array_slice($sim->number_patterns ?? [], 0, 2) as $pattern)
                <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[10px] font-bold text-slate-300">{{ $pattern }}</span>
            @endforeach
        </div>
    </div>
    <div class="p-5">
        <div class="flex items-end justify-between gap-3">
            <div><p class="text-[10px] font-black tracking-widest text-slate-400 uppercase">Giá bán</p><p class="mt-1 text-xl font-black tracking-[-.03em] text-brand-600">{{ number_format($sim->price) }}₫</p></div>
            @if($sim->original_price)
                <p class="text-xs text-slate-400 line-through">{{ number_format($sim->original_price) }}₫</p>
            @endif
        </div>
        <div class="mt-4 grid grid-cols-2 gap-2 text-[11px] text-slate-600">
            <div class="rounded-xl bg-slate-50 px-3 py-2.5"><span class="block text-[9px] font-black tracking-wider text-slate-400 uppercase">Gói cước</span><strong class="mt-1 block text-slate-800">{{ $sim->package_name ?: 'Tùy chọn' }}</strong></div>
            <div class="rounded-xl bg-slate-50 px-3 py-2.5"><span class="block text-[9px] font-black tracking-wider text-slate-400 uppercase">Dung lượng</span><strong class="mt-1 block truncate text-slate-800">{{ $sim->data_allowance ?: 'Theo gói' }}</strong></div>
        </div>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('catalog.show', $sim) }}" class="grid size-11 shrink-0 place-items-center rounded-full border border-slate-200 font-black text-slate-700 hover:border-brand-200 hover:text-brand-600">↗</a>
            <form action="{{ route('cart.store', $sim) }}" method="POST" class="grow">@csrf
                <button class="btn-primary w-full px-4">Chọn số này <span>→</span></button>
            </form>
        </div>
    </div>
</article>
