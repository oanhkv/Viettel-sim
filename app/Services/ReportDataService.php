<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Sim;
use App\Models\SupportMessage;
use App\Models\Warehouse;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class ReportDataService
{
    public function build(int $year, ?int $quarter = null, ?int $warehouseId = null): array
    {
        [$start, $end] = $this->period($year, $quarter);
        $orders = Order::query()
            ->with(['items.sim.warehouse', 'user:id,name'])
            ->where('payment_status', PaymentStatus::Paid)
            ->whereBetween('paid_at', [$start, $end])
            ->get();

        if ($warehouseId) {
            $orders = $orders->filter(fn (Order $order) => $order->items->contains(
                fn ($item) => $item->sim?->warehouse_id === $warehouseId
            ))->values();
        }

        $items = $orders->flatMap->items;
        $monthly = collect(range(1, 12))->map(function (int $month) use ($orders): array {
            $monthOrders = $orders->filter(fn (Order $order) => (int) $order->paid_at?->month === $month);

            return [
                'month' => $month,
                'label' => 'T'.$month,
                'revenue' => (int) $monthOrders->sum('total'),
                'orders' => $monthOrders->count(),
            ];
        });

        $byCategory = $items->groupBy('category_name')->map(fn (Collection $rows, string $name) => [
            'label' => $name,
            'quantity' => (int) $rows->sum('quantity'),
            'revenue' => (int) $rows->sum('total'),
        ])->sortByDesc('revenue')->values();

        $byWarehouse = $items->groupBy(fn ($item) => $item->sim?->warehouse?->name ?? 'Kho không xác định')
            ->map(fn (Collection $rows, string $name) => [
                'label' => $name,
                'quantity' => (int) $rows->sum('quantity'),
                'revenue' => (int) $rows->sum('total'),
            ])->sortByDesc('revenue')->values();

        $byRegion = $orders->groupBy('province')->map(fn (Collection $rows, string $name) => [
            'label' => $name,
            'orders' => $rows->count(),
            'revenue' => (int) $rows->sum('total'),
        ])->sortByDesc('revenue')->values();

        $staffMessages = SupportMessage::query()
            ->with(['user:id,name', 'conversation:id,status,assigned_to'])
            ->where('sender_type', 'staff')
            ->where('is_internal', false)
            ->whereNotNull('user_id')
            ->whereBetween('created_at', [$start, $end])
            ->get();
        $topStaff = $staffMessages->groupBy('user_id')->map(function (Collection $rows): array {
            $user = $rows->first()->user;

            return [
                'name' => $user?->name ?? 'Nhân viên',
                'messages' => $rows->count(),
                'conversations' => $rows->pluck('support_conversation_id')->unique()->count(),
                'resolved' => $rows->filter(fn ($row) => $row->conversation?->status === 'resolved')->pluck('support_conversation_id')->unique()->count(),
            ];
        })->sortByDesc('messages')->take(5)->values();

        $inventory = Sim::query()->select(['status'])->get()->groupBy(fn (Sim $sim) => $sim->status->value)
            ->map(fn (Collection $rows, string $status) => ['status' => $status, 'count' => $rows->count()])
            ->values();
        $estimatedProfit = (int) $items->sum(fn ($item) => max(0, $item->total - (($item->sim?->cost_price ?? 0) * $item->quantity)));

        return [
            'year' => $year,
            'quarter' => $quarter,
            'start' => $start,
            'end' => $end,
            'orders' => $orders,
            'monthly' => $monthly,
            'byCategory' => $byCategory,
            'byWarehouse' => $byWarehouse,
            'byRegion' => $byRegion,
            'topStaff' => $topStaff,
            'inventory' => $inventory,
            'metrics' => [
                'revenue' => (int) $orders->sum('total'),
                'profit' => (int) (round($estimatedProfit / 1000) * 1000),
                'orders' => $orders->count(),
                'sims' => (int) $items->sum('quantity'),
                'average_order' => $orders->count() ? (int) round($orders->avg('total')) : 0,
                'customers' => $orders->pluck('user_id')->filter()->unique()->count(),
            ],
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ];
    }

    private function period(int $year, ?int $quarter): array
    {
        if ($quarter && in_array($quarter, [1, 2, 3, 4], true)) {
            $startMonth = (($quarter - 1) * 3) + 1;
            $start = CarbonImmutable::create($year, $startMonth, 1)->startOfDay();

            return [$start, $start->addMonths(3)->subSecond()];
        }

        $start = CarbonImmutable::create($year, 1, 1)->startOfDay();

        return [$start, $start->endOfYear()];
    }
}
