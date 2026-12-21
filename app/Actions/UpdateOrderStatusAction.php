<?php

namespace App\Actions;

use App\Enums\InventoryTransactionType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Notifications\OrderStatusChangedNotification;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\DB;

class UpdateOrderStatusAction
{
    public function __construct(private readonly LoyaltyService $loyaltyService) {}

    public function handle(Order $order, OrderStatus $status, ?string $adminNote): Order
    {
        $updatedOrder = DB::transaction(function () use ($order, $status, $adminNote): Order {
            $lockedOrder = Order::query()
                ->with('items.sim')
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($status === OrderStatus::Cancelled && $lockedOrder->status !== OrderStatus::Cancelled) {
                $this->releaseReservedSims($lockedOrder);
            }

            $lockedOrder->update([
                'status' => $status,
                'admin_note' => $adminNote,
                'confirmed_at' => $status === OrderStatus::Confirmed
                    ? ($lockedOrder->confirmed_at ?? now())
                    : $lockedOrder->confirmed_at,
                'completed_at' => $status === OrderStatus::Completed
                    ? ($lockedOrder->completed_at ?? now())
                    : $lockedOrder->completed_at,
                'cancel_reason' => $status === OrderStatus::Cancelled
                    ? ($adminNote ?: 'Đơn hàng được hủy bởi nhân viên quản trị.')
                    : $lockedOrder->cancel_reason,
                'payment_status' => $status === OrderStatus::Completed && $lockedOrder->payment_method === PaymentMethod::Cod
                    ? PaymentStatus::Paid
                    : $lockedOrder->payment_status,
                'paid_at' => $status === OrderStatus::Completed && $lockedOrder->payment_method === PaymentMethod::Cod
                    ? ($lockedOrder->paid_at ?? now())
                    : $lockedOrder->paid_at,
            ]);

            return $lockedOrder->refresh();
        }, 3);

        if ($updatedOrder->payment_status === PaymentStatus::Paid) {
            $this->loyaltyService->rewardPaidOrder($updatedOrder);
        }

        $updatedOrder->user?->notify(new OrderStatusChangedNotification($updatedOrder));

        return $updatedOrder;
    }

    private function releaseReservedSims(Order $order): void
    {
        foreach ($order->items as $item) {
            $sim = $item->sim;

            if ($sim === null || $sim->status !== SimStatus::Reserved) {
                continue;
            }

            $sim->update([
                'status' => SimStatus::Available,
                'reserved_until' => null,
            ]);

            InventoryTransaction::create([
                'warehouse_id' => $sim->warehouse_id,
                'sim_id' => $sim->id,
                'performed_by' => auth()->id(),
                'type' => InventoryTransactionType::Release,
                'quantity' => 1,
                'reference_type' => Order::class,
                'reference_id' => $order->id,
                'note' => 'Trả SIM về kho do hủy đơn '.$order->order_code,
            ]);
        }
    }
}
