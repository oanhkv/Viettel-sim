@extends('layouts.app')
@section('title', $sim->phone_number.' - SIM Viettel chính chủ')
@section('content')
@php
    $patterns = $sim->number_patterns ?? [];
    $package = $sim->servicePackage;
    $digitSum = array_sum(array_map('intval', str_split($sim->phone_number)));
    $digitalRoot = $digitSum;
    while ($digitalRoot > 9) {
        $digitalRoot = array_sum(array_map('intval', str_split((string) $digitalRoot)));
    }
    $saving = $sim->original_price && $sim->original_price > $sim->price
        ? $sim->original_price - $sim->price
        : 0;
    $patternMeanings = [
        'Lộc phát' => 'Cặp 68 và 86 gợi liên tưởng đến tài lộc, phù hợp người kinh doanh và xây dựng thương hiệu cá nhân.',
        'Thần tài' => 'Các cặp 39, 79 thường được yêu thích với mong muốn gặp nhiều thuận lợi trong công việc.',
        'Tứ quý' => 'Bốn chữ số giống nhau tạo nhịp đọc mạnh, độ nhận diện cao và thể hiện dấu ấn riêng.',
        'Ngũ quý' => 'Năm chữ số liên tiếp giống nhau thuộc nhóm số hiếm, nổi bật và có giá trị sưu tầm cao.',
        'Tiến lên' => 'Dãy số tăng đều tạo cảm giác phát triển, tiến bước và dễ ghi nhớ khi giao tiếp.',
        'Gánh đảo' => 'Cấu trúc đối xứng hoặc lặp ngược giúp số điện thoại cân đối và dễ đọc.',
        'Dễ nhớ' => 'Nhịp số rõ ràng, thuận tiện đọc lại, chia sẻ và sử dụng trong hoạt động kinh doanh.',
    ];
@endphp

<section class="relative overflow-hidden bg-slate-950 py-10 text-white lg:py-16">
    <div class="number-grid absolute inset-0 opacity-50"></div>
    <div class="hero-orb absolute -top-44 right-0 size-[580px] rounded-full bg-brand-600/35 blur-3xl"></div>
    <div class="absolute -bottom-56 -left-36 size-[440px] rounded-full bg-violet-600/20 blur-3xl"></div>
    <div class="container-site relative">
        <nav class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-white">Trang chủ</a><span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-white">Kho SIM</a><span>/</span>
            <span class="text-brand-400">{{ $sim->phone_number }}</span>
        </nav>

        <div class="mt-8 grid items-center gap-10 lg:grid-cols-[minmax(0,1.05fr)_minmax(380px,.75fr)]">
            <div class="reveal">
                <div class="relative mx-auto max-w-2xl">
                    <div class="pulse-ring absolute inset-8 rounded-[3rem] border border-brand-400/30"></div>
                    <div class="tilt-card relative overflow-hidden rounded-[2.5rem] border border-white/10 bg-gradient-to-br from-slate-900 via-[#171923] to-brand-900 p-7 shadow-2xl sm:p-10">
                        <div class="absolute -right-20 -top-24 size-72 rounded-full bg-brand-500/25 blur-3xl"></div>
                        <div class="absolute -bottom-28 -left-20 size-64 rounded-full bg-violet-500/20 blur-3xl"></div>
                        <div class="relative flex items-start justify-between gap-6">
                            <div><p class="text-sm font-black tracking-[.28em]">VIETTEL</p><p class="mt-1 text-[10px] tracking-[.2em] text-slate-500 uppercase">Kết nối số</p></div>
                            <div class="flex flex-col items-end gap-2">
                                <span class="rounded-full border border-white/10 bg-white/10 px-4 py-2 text-xs font-black">{{ $sim->sim_type->isEsim() ? 'eSIM kỹ thuật số' : 'SIM vật lý · '.$sim->sim_type->label() }}</span>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-emerald-300"><span class="size-1.5 rounded-full bg-emerald-300"></span> Sẵn sàng kích hoạt</span>
                            </div>
                        </div>
                        <div class="relative py-16 text-center sm:py-20">
                            <p class="text-[10px] font-black tracking-[.34em] text-slate-500 uppercase">Số thuê bao tuyển chọn</p>
                            <h1 class="mt-5 text-[2rem] font-black tracking-[.055em] sm:text-5xl lg:text-6xl">{{ $sim->formattedPhoneNumber() }}</h1>
                            <div class="mt-6 flex flex-wrap justify-center gap-2">
                                @forelse($patterns as $pattern)
                                    <span class="rounded-full border border-brand-400/20 bg-brand-500/10 px-4 py-2 text-xs font-black text-brand-300">{{ $pattern }}</span>
                                @empty
                                    <span class="rounded-full bg-white/10 px-4 py-2 text-xs font-black">Dãy số cân bằng</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="relative grid grid-cols-[1fr_auto_auto] items-end gap-4">
                            <div><p class="text-[10px] tracking-widest text-slate-500 uppercase">Mã sản phẩm</p><strong class="mt-1 block text-sm">{{ $sim->sku }}</strong></div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center"><p class="text-[9px] font-bold tracking-wider text-slate-500 uppercase">Nút số</p><strong class="mt-1 block text-xl">{{ $digitalRoot }}</strong></div>
                            <div class="grid size-14 place-items-center rounded-full border-4 border-brand-500/80 bg-brand-500/10 text-[10px] font-black">5G</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="reveal reveal-delay-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="eyebrow text-brand-400">{{ $sim->category->name }}</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[10px] font-black text-white">{{ $sim->sim_type->isEsim() ? 'KHÔNG CẦN THẺ SIM' : 'GIAO TẬN NƠI / NHẬN TẠI CỬA HÀNG' }}</span>
                </div>
                <h2 class="mt-4 text-3xl leading-tight font-black tracking-[-.045em] sm:text-5xl">Một số điện thoại.<br><span class="text-brand-400">Một dấu ấn riêng.</span></h2>
                <p class="mt-5 max-w-xl text-base leading-8 text-slate-300">{{ $sim->description }}</p>

                <div class="mt-8 flex flex-wrap items-end gap-x-4 gap-y-2">
                    <strong class="text-3xl font-black text-white sm:text-4xl">{{ number_format($sim->price) }}₫</strong>
                    @if($sim->original_price)
                        <span class="pb-1 text-base text-slate-500 line-through">{{ number_format($sim->original_price) }}₫</span>
                    @endif
                    @if($saving > 0)
                        <span class="mb-1 rounded-full bg-emerald-400/10 px-3 py-1 text-xs font-black text-emerald-300">Tiết kiệm {{ number_format($saving) }}₫</span>
                    @endif
                </div>

                <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach([
                        ['Gói cước', $package?->code ?? $sim->package_name ?? 'Tùy chọn'],
                        ['Dung lượng', $package?->data_benefit ?? $sim->data_allowance ?? 'Theo gói'],
                        ['Loại nhận SIM', $sim->sim_type->isEsim() ? 'QR eSIM' : 'SIM vật lý'],
                        ['Phí chu kỳ', number_format($package?->price ?? $sim->monthly_fee).'₫'],
                    ] as [$label, $value])
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur"><p class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">{{ $label }}</p><strong class="mt-2 block text-sm">{{ $value }}</strong></div>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @if($sim->isAvailable())
                        <form action="{{ route('cart.store', $sim) }}" method="POST" class="sm:flex-1">@csrf<button class="btn-primary shimmer-button w-full py-4 text-base">Giữ số và thêm vào giỏ →</button></form>
                    @else
                        <button disabled class="w-full rounded-full bg-slate-700 px-6 py-4 font-black text-slate-400 sm:flex-1">SIM hiện không khả dụng</button>
                    @endif
                    <button type="button" data-open-chat class="btn-secondary border-white/15 bg-white/10 py-4 text-white hover:bg-white hover:text-slate-950">Tư vấn miễn phí</button>
                </div>
                <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm leading-6 text-slate-300">
                    @if($sim->sim_type->isEsim())
                        <strong class="text-white">Bạn đang chọn eSIM:</strong> thanh toán trực tuyến, xác minh chính chủ, nhận mã QR qua email và quét trên thiết bị hỗ trợ eSIM.
                    @else
                        <strong class="text-white">Bạn đang chọn SIM vật lý:</strong> chọn giao tận nơi hoặc nhận tại cửa hàng Viettel phù hợp ở bước thanh toán.
                    @endif
                </div>
                <p class="mt-4 text-center text-xs text-slate-500 sm:text-left">🔒 Giữ số 15 phút · Thanh toán VNPAY/MoMo · Hỗ trợ đăng ký chính chủ</p>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-slate-200 bg-white">
    <div class="container-site">
        <div class="category-rail flex gap-8 overflow-x-auto py-5 text-sm font-black whitespace-nowrap text-slate-500">
            <a href="#goi-cuoc" class="hover:text-brand-600">Gói cước</a>
            <a href="#y-nghia" class="hover:text-brand-600">Ý nghĩa dãy số</a>
            <a href="#quy-trinh" class="hover:text-brand-600">Quy trình mua</a>
            <a href="#cam-ket" class="hover:text-brand-600">Cam kết dịch vụ</a>
            <a href="#faq" class="hover:text-brand-600">Câu hỏi thường gặp</a>
        </div>
    </div>
</section>

<section id="goi-cuoc" class="container-site py-16 lg:py-24">
    <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div>
            <div class="reveal">
                <span class="eyebrow">Thông tin gói cước</span>
                <h2 class="section-title">{{ $package?->name ?? 'Gói cước đi kèm thuê bao' }}</h2>
                <p class="mt-4 max-w-3xl leading-8 text-slate-500">Quyền lợi, mức phí, điều kiện duy trì và hướng dẫn sử dụng được trình bày đầy đủ để bạn kiểm tra trước khi đặt mua.</p>
            </div>
            <div class="mt-8 overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-700 via-brand-600 to-rose-500 p-6 text-white shadow-xl sm:p-8">
                <div class="grid gap-6 md:grid-cols-[1fr_auto] md:items-center">
                    <div>
                        <p class="text-xs font-black tracking-[.2em] text-white/70 uppercase">Tên gói cước</p>
                        <div class="mt-2 flex flex-wrap items-end gap-3">
                            <strong class="text-4xl font-black">{{ $package?->code ?? $sim->package_name ?? 'Tùy chọn' }}</strong>
                            <span class="pb-1 text-sm text-white/80">{{ $package?->name }}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-2xl bg-white/12 px-5 py-4 backdrop-blur"><span class="block text-[10px] font-bold tracking-widest text-white/70 uppercase">Giá gói</span><strong class="mt-1 block text-xl">{{ number_format($package?->price ?? $sim->monthly_fee) }}₫</strong></div>
                        <div class="rounded-2xl bg-white/12 px-5 py-4 backdrop-blur"><span class="block text-[10px] font-bold tracking-widest text-white/70 uppercase">Chu kỳ</span><strong class="mt-1 block text-xl">{{ $package?->cycle_label ?? 'Tháng' }}</strong></div>
                    </div>
                </div>
            </div>
            <div class="mt-9 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach([
                    ['5G', 'Dung lượng tốc độ cao', $package?->data_benefit ?? $sim->data_allowance ?: 'Theo chính sách gói', 'Dùng cho công việc, giải trí và liên lạc trên vùng phủ sóng phù hợp.'],
                    ['☎', 'Thoại nội mạng', $package?->onnet_benefit ?? number_format($sim->voice_minutes).' phút/tháng', 'Quyền lợi gọi tới thuê bao Viettel trong nước.'],
                    ['↗', 'Thoại ngoại mạng', $package?->offnet_benefit ?? number_format($sim->voice_minutes).' phút/tháng', 'Gọi tới thuê bao của các nhà mạng khác trong nước.'],
                    ['✉', 'Tin nhắn', $package?->sms_benefit ?? number_format($sim->sms_allowance).' SMS/tháng', 'Hạn mức SMS được làm mới theo chu kỳ gói.'],
                    ['◉', 'Tiện ích đi kèm', $package && count($package->utilities ?? []) ? implode(', ', $package->utilities) : 'My Viettel', 'Dịch vụ số được kích hoạt theo điều kiện của từng gói.'],
                    ['★', 'Ứng dụng ưu đãi', $package && count($package->free_data_apps ?? []) ? implode(', ', $package->free_data_apps) : 'Theo lưu lượng chung', 'Dung lượng riêng có thể áp dụng hạn mức sử dụng hợp lý.'],
                ] as $index => [$icon, $title, $value, $description])
                    <article class="surface-card tilt-card p-6 reveal reveal-delay-{{ ($index % 3) + 1 }}"><span class="grid size-11 place-items-center rounded-2xl bg-brand-50 text-lg font-black text-brand-600">{{ $icon }}</span><h3 class="mt-5 text-sm font-bold text-slate-500">{{ $title }}</h3><strong class="mt-1 block text-xl font-black text-slate-950">{{ $value }}</strong><p class="mt-3 text-sm leading-6 text-slate-500">{{ $description }}</p></article>
                @endforeach
            </div>

            @if($package)
                <div class="mt-10 grid gap-5">
                    <article class="surface-card overflow-hidden">
                        <div class="border-b border-slate-100 bg-slate-50 px-6 py-5 sm:px-8"><p class="text-xs font-black tracking-widest text-brand-600 uppercase">Giới thiệu</p><h3 class="mt-1 text-2xl font-black text-slate-950">1. Chính sách gói cước</h3></div>
                        <div class="grid gap-4 p-6 sm:p-8">
                            @foreach($package->policy_items ?? [] as $item)
                                <div class="flex gap-3 leading-7 text-slate-600"><span class="mt-2 grid size-5 shrink-0 place-items-center rounded-full bg-brand-50 text-[10px] font-black text-brand-600">✓</span><p>{{ $item }}</p></div>
                            @endforeach
                            @if($package->promotion_duration_months)
                                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900"><strong>Thời gian hưởng ưu đãi dự kiến:</strong> {{ $package->promotion_duration_months }} tháng kể từ thời điểm kích hoạt hợp lệ.</div>
                            @endif
                        </div>
                    </article>

                    <article class="surface-card overflow-hidden">
                        <div class="border-b border-slate-100 bg-slate-50 px-6 py-5 sm:px-8"><h3 class="text-2xl font-black text-slate-950">2. Hướng dẫn sử dụng</h3></div>
                        <div class="grid gap-4 p-6 sm:p-8">
                            @foreach($package->usage_instructions ?? [] as $item)
                                <div class="flex gap-3 leading-7 text-slate-600"><span class="mt-1 text-lg font-black text-brand-500">+</span><p>{{ $item }}</p></div>
                            @endforeach
                            @if($package->minimum_commitment_fee)
                                <p class="rounded-2xl bg-slate-950 p-5 text-sm leading-7 text-slate-200"><strong class="text-white">Cước cam kết tối thiểu:</strong> {{ number_format($package->minimum_commitment_fee) }}₫/tháng{{ $package->commitment_months ? ' trong '.$package->commitment_months.' tháng' : '' }}.</p>
                            @endif
                            <p class="text-sm leading-7 text-slate-600"><strong class="text-slate-950">Gia hạn:</strong> {{ $package->renewal_instruction }}</p>
                            <p class="text-sm leading-7 text-slate-600"><strong class="text-slate-950">Kiểm tra ưu đãi:</strong> {{ $package->balance_check_instruction }}</p>
                        </div>
                    </article>

                    <article class="overflow-hidden rounded-[2rem] border border-violet-200 bg-gradient-to-br from-violet-50 to-white p-6 sm:p-8">
                        <h3 class="text-2xl font-black text-slate-950">3. Đặc quyền ưu tiên</h3>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @forelse($package->priority_privileges ?? [] as $privilege)
                                <div class="flex gap-3 rounded-2xl bg-white p-4 shadow-sm"><span class="text-xl">✦</span><p class="text-sm leading-6 text-slate-600">{{ $privilege }}</p></div>
                            @empty
                                <p class="text-sm text-slate-500">Tích điểm Viettel++ và nhận các chương trình ưu đãi theo từng thời kỳ.</p>
                            @endforelse
                        </div>
                    </article>
                </div>
            @endif

            <section id="y-nghia" class="mt-20 reveal">
                <span class="eyebrow">Phân tích dãy số</span><h2 class="section-title">Điều gì làm nên sức hút của {{ $sim->formattedPhoneNumber() }}?</h2>
                <div class="mt-8 overflow-hidden rounded-[2.25rem] bg-slate-950 p-7 text-white number-grid sm:p-10">
                    <div class="grid gap-8 md:grid-cols-[220px_1fr]">
                        <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 text-center backdrop-blur"><p class="text-xs font-black tracking-widest text-slate-500 uppercase">Tổng các chữ số</p><strong class="mt-3 block text-6xl font-black text-brand-400">{{ $digitSum }}</strong><p class="mt-3 text-sm text-slate-400">Nút số rút gọn: <strong class="text-white">{{ $digitalRoot }}</strong></p></div>
                        <div><h3 class="text-2xl font-black">Cấu trúc rõ nhịp, dễ tạo nhận diện</h3><p class="mt-4 leading-8 text-slate-300">Dãy số được đánh giá theo cấu trúc lặp, nhịp đọc và khả năng ghi nhớ. Các diễn giải phong thủy chỉ mang tính tham khảo văn hóa; quyết định phù hợp nhất vẫn nên dựa trên ngân sách, nhu cầu sử dụng và cảm nhận cá nhân.</p><div class="mt-6 flex flex-wrap gap-2">@foreach(str_split($sim->phone_number) as $digit)<span class="grid size-10 place-items-center rounded-xl border border-white/10 bg-white/5 font-black">{{ $digit }}</span>@endforeach</div></div>
                    </div>
                </div>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @forelse($patterns as $pattern)
                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6"><div class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-full bg-brand-50 text-brand-600">✦</span><h3 class="text-lg font-black text-slate-950">{{ $pattern }}</h3></div><p class="mt-4 text-sm leading-7 text-slate-500">{{ $patternMeanings[$pattern] ?? 'Dạng số có cấu trúc đặc trưng, tạo nhịp đọc rõ và tăng khả năng ghi nhớ.' }}</p></article>
                    @empty
                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 md:col-span-2"><h3 class="text-lg font-black text-slate-950">Dãy số sử dụng linh hoạt</h3><p class="mt-3 text-sm leading-7 text-slate-500">Phù hợp cho nhu cầu liên lạc cá nhân, thiết bị phụ hoặc sử dụng cùng các gói dung lượng Viettel.</p></article>
                    @endforelse
                </div>
            </section>

            <section id="quy-trinh" class="mt-20 reveal">
                <span class="eyebrow">Từ trực tuyến đến chính chủ</span><h2 class="section-title">Nhận SIM nhanh trong 4 bước</h2>
                <div class="mt-9 grid gap-4 md:grid-cols-4">
                    @foreach([
                        ['01', 'Giữ số', 'Thêm SIM vào giỏ để hệ thống tạm giữ trong thời gian thanh toán.'],
                        ['02', 'Xác nhận', $sim->sim_type->isEsim() ? 'Kiểm tra thiết bị hỗ trợ eSIM và email nhận mã QR.' : 'Kiểm tra thông tin người nhận và địa chỉ giao SIM vật lý.'],
                        ['03', 'Đăng ký chính chủ', 'Nhân viên hướng dẫn xác minh thông tin thuê bao theo quy định.'],
                        ['04', 'Kích hoạt', $sim->sim_type->isEsim() ? 'Nhận QR qua email, quét trên thiết bị và hoàn tất kích hoạt.' : 'Nhận SIM, kiểm tra đúng số thuê bao và lắp vào thiết bị.'],
                    ] as [$number, $title, $description])
                        <article class="group rounded-[1.75rem] border border-slate-200 bg-white p-6 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl"><span class="text-3xl font-black text-brand-200 group-hover:text-brand-500">{{ $number }}</span><h3 class="mt-8 text-lg font-black text-slate-950">{{ $title }}</h3><p class="mt-3 text-sm leading-6 text-slate-500">{{ $description }}</p></article>
                    @endforeach
                </div>
            </section>
        </div>

        <aside>
            <div class="sticky top-28 space-y-5">
                <div class="surface-card p-6">
                    <span class="eyebrow">Tóm tắt đơn hàng</span><h3 class="mt-3 text-2xl font-black text-slate-950">{{ $sim->formattedPhoneNumber() }}</h3>
                    <div class="mt-5 space-y-3 border-y border-slate-100 py-5 text-sm">
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Giá SIM</span><strong class="text-slate-950">{{ number_format($sim->price) }}₫</strong></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Gói {{ $package?->code ?? $sim->package_name }}</span><strong class="text-slate-950">{{ number_format($package?->price ?? $sim->monthly_fee) }}₫/{{ $package?->cycle_label ?? 'tháng' }}</strong></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">{{ $sim->sim_type->isEsim() ? 'Nhận mã QR' : 'Phí giao hàng' }}</span><strong class="text-emerald-600">{{ $sim->sim_type->isEsim() ? 'Qua email' : 'Tính ở giỏ hàng' }}</strong></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Kích hoạt</span><strong class="text-slate-950">Hỗ trợ chính chủ</strong></div>
                    </div>
                    <div class="mt-5 flex items-end justify-between gap-4"><span class="text-sm text-slate-500">Tạm tính</span><strong class="text-2xl font-black text-brand-600">{{ number_format($sim->price) }}₫</strong></div>
                    @if($sim->isAvailable())
                        <form action="{{ route('cart.store', $sim) }}" method="POST" class="mt-6">@csrf<button class="btn-primary w-full">Chọn số này →</button></form>
                    @endif
                    <p class="mt-4 rounded-2xl bg-brand-50 p-4 text-xs leading-5 text-brand-900">Bạn đã chọn gói <strong>{{ $package?->code ?? $sim->package_name }}</strong> với mức phí <strong>{{ number_format($package?->price ?? $sim->monthly_fee) }}₫/{{ $package?->cycle_label ?? 'Tháng' }}</strong>. Phí gói cước được tách biệt với giá sở hữu SIM.</p>
                    <button type="button" data-open-chat class="btn-secondary mt-3 w-full">Hỏi chuyên viên</button>
                </div>
                <div class="rounded-[1.75rem] bg-brand-600 p-6 text-white"><p class="text-xs font-black tracking-widest text-brand-100 uppercase">Ưu đãi hội viên</p><h3 class="mt-3 text-xl font-black">Tích điểm và nhận giá tốt hơn.</h3><p class="mt-3 text-sm leading-6 text-brand-100">Đăng nhập để áp dụng đặc quyền hạng thành viên, mã khuyến mại và theo dõi đơn hàng.</p><a href="{{ route('login') }}" class="mt-5 inline-flex text-sm font-black underline underline-offset-4">Đăng nhập tài khoản →</a></div>
            </div>
        </aside>
    </div>
</section>

<section id="cam-ket" class="bg-white py-16 lg:py-20">
    <div class="container-site">
        <div class="reveal text-center"><span class="eyebrow">Vì sao chọn chúng tôi</span><h2 class="section-title">Cam kết cho một giao dịch an tâm</h2></div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['01', 'Kho số minh bạch', 'Trạng thái và mức giá được đồng bộ để hạn chế trùng số hoặc phát sinh ngoài dự kiến.'],
                ['02', 'Thông tin chính chủ', 'Hướng dẫn hồ sơ và xác thực thuê bao đúng quy trình trước khi kích hoạt.'],
                ['03', 'Thanh toán bảo mật', 'Hỗ trợ cổng thanh toán trực tuyến và lưu vết giao dịch rõ ràng.'],
                ['04', 'Đồng hành sau mua', 'Tư vấn gói cước, kích hoạt, đổi eSIM và hỗ trợ trong quá trình sử dụng.'],
            ] as [$number, $title, $description])
                <article class="surface-card p-7 reveal"><span class="text-xs font-black text-brand-600">{{ $number }}</span><h3 class="mt-5 text-xl font-black text-slate-950">{{ $title }}</h3><p class="mt-3 text-sm leading-7 text-slate-500">{{ $description }}</p></article>
            @endforeach
        </div>
    </div>
</section>

<section id="faq" class="container-site max-w-5xl py-16 lg:py-24">
    <div class="reveal text-center"><span class="eyebrow">FAQ</span><h2 class="section-title">Thông tin thường được quan tâm</h2></div>
    <div class="mt-9 grid gap-3">
        @foreach([
            ['Tôi có được kiểm tra SIM trước khi nhận không?', 'Đơn hàng được đối soát theo số thuê bao và mã sản phẩm. Nhân viên sẽ liên hệ xác nhận lần cuối trước khi giao hoặc kích hoạt eSIM.'],
            ['Giá hiển thị đã bao gồm gói cước chưa?', 'Giá SIM và phí gói cước tháng được tách riêng trên trang. Chi phí thực tế có thể thay đổi theo chương trình khuyến mại và lựa chọn tại bước thanh toán.'],
            ['Mất bao lâu để đăng ký chính chủ?', 'Sau khi hồ sơ hợp lệ, quy trình thường được xử lý trong ngày làm việc. Thời gian có thể khác nhau tùy phương thức giao nhận và yêu cầu xác minh.'],
            ['Tôi có thể đổi sang eSIM không?', 'Có, với thiết bị tương thích và thuê bao đáp ứng điều kiện. Chuyên viên sẽ kiểm tra và hướng dẫn quy trình chuyển đổi phù hợp.'],
        ] as [$question, $answer])
            <details class="group rounded-2xl border border-slate-200 bg-white p-5 reveal"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-black text-slate-950">{{ $question }}<span class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-100 transition group-open:rotate-45">+</span></summary><p class="mt-4 max-w-3xl text-sm leading-7 text-slate-500">{{ $answer }}</p></details>
        @endforeach
    </div>
</section>

@if($relatedSims->isNotEmpty())
<section class="bg-slate-950 py-16 text-white lg:py-20">
    <div class="container-site"><div class="flex items-end justify-between gap-6 reveal"><div><span class="eyebrow text-brand-400">Khám phá thêm</span><h2 class="mt-3 text-2xl font-black tracking-[-.035em] sm:text-4xl">SIM cùng phong cách</h2></div><a class="hidden text-sm font-black text-brand-400 sm:block" href="{{ route('catalog.index', ['category' => $sim->category->slug]) }}">Xem tất cả →</a></div><div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach($relatedSims as $related)<x-sim-card :sim="$related" />@endforeach</div></div>
</section>
@endif
@endsection
