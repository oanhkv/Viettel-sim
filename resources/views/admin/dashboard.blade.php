@extends('layouts.admin')
@section('title', 'Tổng quan')
@section('page-title', 'Tổng quan kinh doanh')
@section('content')
@php
    $maxMonthly = max(1, $report['monthly']->max('revenue'));
    $metricCards = [
        ['Doanh thu tháng', number_format($metrics['monthly_revenue']).'₫', 'chart', 'brand'],
        ['Đơn chờ xử lý', number_format($metrics['pending_orders']), 'orders', 'amber'],
        ['SIM sẵn sàng', number_format($metrics['available_sims']), 'sim', 'blue'],
        ['Khách hàng', number_format($metrics['customers']), 'users', 'emerald'],
    ];
@endphp
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-black tracking-[.18em] text-brand-600 uppercase">{{ now()->translatedFormat('l, d/m/Y') }}</p>
        <h1 class="mt-2 text-2xl font-black text-slate-950">Chào {{ Str::before(auth()->user()->name, ' ') }},</h1>
        <p class="mt-1 text-sm text-slate-500">Số liệu vận hành, bán hàng và chăm sóc khách hàng được tổng hợp tại đây.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @if(auth()->user()->hasPermission('reports.view'))
            <a href="{{ route('admin.reports.index') }}" class="btn-secondary"><x-icon name="chart" class="size-4" /> Xem báo cáo</a>
        @endif
        @if(auth()->user()->hasPermission('sims.create'))
            <a href="{{ route('admin.sims.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Thêm SIM mới</a>
        @endif
    </div>
</div>

<div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($metricCards as [$label, $value, $icon, $color])
        <article class="admin-card kpi-card">
            <div class="flex items-start justify-between">
                <div><p class="text-sm font-semibold text-slate-500">{{ $label }}</p><strong class="mt-3 block text-2xl font-black text-slate-950">{{ $value }}</strong></div>
                <span @class(['grid size-11 place-items-center rounded-xl', 'bg-brand-50 text-brand-700' => $color === 'brand', 'bg-amber-50 text-amber-700' => $color === 'amber', 'bg-blue-50 text-blue-700' => $color === 'blue', 'bg-emerald-50 text-emerald-700' => $color === 'emerald'])><x-icon :name="$icon" class="size-5" /></span>
            </div>
        </article>
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1.55fr_.75fr]">
    <section class="admin-card">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div><h2 class="font-black text-slate-950">Doanh thu theo tháng</h2><p class="mt-1 text-xs text-slate-500">Tổng hợp đơn đã thanh toán trong năm {{ now()->year }}</p></div>
            <div class="text-right"><strong class="block text-xl text-brand-600">{{ number_format($report['metrics']['revenue']) }}₫</strong><small class="text-slate-400">{{ $report['metrics']['orders'] }} đơn hoàn tất thanh toán</small></div>
        </div>
        <div class="mt-8 flex h-64 items-end gap-2 border-b border-slate-200 pb-1 sm:gap-3">
            @foreach($report['monthly'] as $point)
                <div class="group flex h-full min-w-0 flex-1 flex-col justify-end">
                    <div class="relative flex flex-1 items-end"><div class="chart-bar w-full rounded-t-lg bg-gradient-to-t from-brand-700 to-brand-400" style="height: {{ max(3, round(($point['revenue'] / $maxMonthly) * 100)) }}%"><span class="chart-tooltip">{{ number_format($point['revenue']) }}₫ · {{ $point['orders'] }} đơn</span></div></div>
                    <span class="mt-2 text-center text-[10px] font-bold text-slate-400">{{ $point['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="admin-card">
        <div class="flex items-start justify-between"><div><h2 class="font-black text-slate-950">Hiệu quả kinh doanh</h2><p class="mt-1 text-xs text-slate-500">Chỉ số năm {{ now()->year }}</p></div><span class="grid size-10 place-items-center rounded-xl bg-emerald-50 text-emerald-700"><x-icon name="chart" class="size-5" /></span></div>
        <div class="mt-6 grid gap-4">
            @foreach([
                ['Giá trị đơn trung bình', $report['metrics']['average_order'], '₫'],
                ['Lợi nhuận ước tính', $report['metrics']['profit'], '₫'],
                ['SIM đã bán', $report['metrics']['sims'], ' SIM'],
                ['Khách mua hàng', $report['metrics']['customers'], ' khách'],
            ] as [$label,$value,$suffix])
                <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4"><span class="text-sm text-slate-500">{{ $label }}</span><strong class="text-slate-950">{{ number_format($value).$suffix }}</strong></div>
            @endforeach
        </div>
    </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1.35fr_.65fr]">
    <section class="admin-card overflow-hidden p-0">
        <div class="flex items-center justify-between p-5"><div><h2 class="font-black text-slate-950">Đơn hàng gần đây</h2><p class="text-xs text-slate-500">Các giao dịch mới nhất trên hệ thống</p></div><a href="{{ route('admin.orders.index') }}" class="flex items-center gap-1 text-xs font-bold text-brand-600">Xem tất cả <x-icon name="chevron-right" class="size-3" /></a></div>
        <div class="overflow-x-auto"><table class="w-full"><thead><tr><th class="table-th">Đơn hàng</th><th class="table-th">Khách hàng</th><th class="table-th">Tổng tiền</th><th class="table-th">Trạng thái</th></tr></thead><tbody>
            @forelse($recentOrders as $order)
                <tr><td class="table-td"><a class="font-bold text-slate-900 hover:text-brand-600" href="{{ route('admin.orders.show',$order) }}">{{ $order->order_code }}</a><p class="text-xs text-slate-400">{{ $order->created_at->diffForHumans() }}</p></td><td class="table-td">{{ $order->customer_name }}<p class="text-xs text-slate-400">{{ $order->items_count }} SIM</p></td><td class="table-td font-bold">{{ number_format($order->total) }}₫</td><td class="table-td"><span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-700">{{ $order->status->label() }}</span></td></tr>
            @empty
                <tr><td colspan="4" class="p-8 text-center text-sm text-slate-400">Chưa có đơn hàng.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
    <section class="admin-card">
        <h2 class="font-black text-slate-950">Tồn kho theo điểm</h2><p class="mt-1 text-xs text-slate-500">Ưu tiên bổ sung các kho có lượng SIM thấp</p>
        <div class="mt-5 grid gap-4">@foreach($lowStockWarehouses as $warehouse)<div><div class="flex justify-between text-sm"><strong class="text-slate-800">{{ $warehouse->name }}</strong><span>{{ $warehouse->sims_count }} SIM</span></div><div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-brand-500" style="width: {{ min(100, max(5, $warehouse->sims_count * 3)) }}%"></div></div></div>@endforeach</div>
        <div class="mt-6 rounded-xl bg-brand-50 p-4"><p class="text-xs font-bold text-brand-700">TỔNG DOANH THU TOÀN HỆ THỐNG</p><strong class="mt-1 block text-2xl text-brand-700">{{ number_format($metrics['revenue']) }}₫</strong></div>
    </section>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    @foreach([
        ['Doanh thu theo loại SIM', $report['byCategory'], 'quantity'],
        ['Doanh thu theo kho', $report['byWarehouse'], 'quantity'],
        ['Khu vực mua hàng nổi bật', $report['byRegion'], 'orders'],
    ] as [$title,$rows,$countKey])
        <section class="admin-card"><h2 class="font-black text-slate-950">{{ $title }}</h2><div class="mt-5 grid gap-4">
            @forelse($rows->take(5) as $row)<div class="flex items-center justify-between gap-4"><div class="min-w-0"><strong class="block truncate text-sm text-slate-800">{{ $row['label'] }}</strong><small class="text-slate-400">{{ $row[$countKey] }} {{ $countKey === 'orders' ? 'đơn' : 'SIM' }}</small></div><strong class="shrink-0 text-sm text-brand-600">{{ number_format($row['revenue']) }}₫</strong></div>@empty<p class="rounded-xl bg-slate-50 p-5 text-center text-sm text-slate-400">Chưa có dữ liệu trong kỳ.</p>@endforelse
        </div></section>
    @endforeach
</div>
@endsection
