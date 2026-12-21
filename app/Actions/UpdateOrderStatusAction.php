<?php

namespace App\Actions;

use App\Enums\InventoryTransactionType;
use App\Enums\OrderStatus;
use App\Enums\SimStatus;
use App\Models\InventoryTransaction;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class UpdateOrderStatusAction
{
    public function handle(Order $order, OrderStatus $status, ?string $adminNote): Order
    {
        return DB::transaction(function () use ($order, $status, $adminNote): Order {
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
            ]);

            return $lockedOrder->refresh();
        }, 3);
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
