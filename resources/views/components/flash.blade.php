@if (session('success'))
    <div data-flash role="status" style="z-index:100" class="fixed top-5 right-5 z-50 max-w-sm rounded-2xl border border-emerald-200 bg-white p-4 text-sm font-semibold text-emerald-700 shadow-2xl">
        <div class="flex items-start gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-100">✓</span><p>{{ session('success') }}</p></div>
    </div>
@endif
@if (session('error'))
    <div data-flash role="status" style="z-index:100" class="fixed top-5 right-5 z-50 max-w-sm rounded-2xl border border-rose-200 bg-white p-4 text-sm font-semibold text-rose-700 shadow-2xl">
        <div class="flex items-start gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full bg-rose-100">!</span><p>{{ session('error') }}</p></div>
    </div>
@endif
