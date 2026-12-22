<?php

namespace App\Http\Controllers\Admin;

use App\Actions\UpdateOrderStatusAction;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user:id,name')
            ->withCount('items')
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('order_code', 'like', '%'.$request->string('q')->toString().'%')
                ->orWhere('customer_phone', 'like', '%'.$request->string('q')->toString().'%')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'statuses' => OrderStatus::cases()]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.sim', 'payments', 'user', 'pickupWarehouse']);

        return view('admin.orders.show', ['order' => $order, 'statuses' => OrderStatus::cases()]);
    }

    public function update(Request $request, Order $order, UpdateOrderStatusAction $updateOrderStatus): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $updateOrderStatus->handle(
            $order,
            OrderStatus::from($validated['status']),
            $validated['admin_note'] ?? null,
        );

        return back()->with('success', 'Trạng thái đơn hàng đã được cập nhật.');
    }
}
