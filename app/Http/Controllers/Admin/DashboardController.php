<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Sim;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\ReportDataService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(ReportDataService $reports): View
    {
        $revenue = Order::query()->where('payment_status', PaymentStatus::Paid)->sum('total');
        $monthlyRevenue = Order::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->where('paid_at', '>=', now()->startOfMonth())
            ->sum('total');
        $report = $reports->build(now()->year);

        return view('admin.dashboard', [
            'metrics' => [
                'revenue' => $revenue,
                'monthly_revenue' => $monthlyRevenue,
                'pending_orders' => Order::where('status', OrderStatus::Pending)->count(),
                'available_sims' => Sim::where('status', SimStatus::Available)->count(),
                'customers' => User::where('role', UserRole::Customer)->count(),
                'warehouses' => Warehouse::where('is_active', true)->count(),
            ],
            'recentOrders' => Order::with('user:id,name')->withCount('items')->latest('id')->limit(8)->get(),
            'lowStockWarehouses' => Warehouse::withCount(['sims' => fn ($query) => $query->where('status', SimStatus::Available)])->orderBy('sims_count')->limit(5)->get(),
            'report' => $report,
        ]);
    }
}
