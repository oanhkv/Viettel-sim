<?php

namespace App\Actions;

use App\Data\PaymentCallbackResult;
use App\Enums\InventoryTransactionType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Models\InventoryTransaction;
use App\Models\Payment;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CompletePaymentAction
{
    public function __construct(private readonly LoyaltyService $loyaltyService) {}

    public function handle(PaymentCallbackResult $result): Payment
    {
        if (! $result->signatureValid) {
            throw new RuntimeException('Chữ ký thanh toán không hợp lệ.');
        }

        $payment = DB::transaction(function () use ($result): Payment {
            $payment = Payment::query()
                ->with(['order.items.sim'])
                ->where('request_id', $result->requestId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status === PaymentStatus::Paid) {
                return $payment;
            }

            if ($payment->amount !== $result->amount) {
                throw new RuntimeException('Số tiền thanh toán không khớp với đơn hàng.');
            }

            $payment->update([
                'transaction_id' => $result->transactionId,
                'status' => $result->successful ? PaymentStatus::Paid : PaymentStatus::Failed,
                'response_code' => $result->responseCode,
                'response_payload' => $result->payload,
                'paid_at' => $result->successful ? now() : null,
                'webhook_received_at' => now(),
            ]);

            if ($result->successful) {
                $payment->order->update([
                    'status' => OrderStatus::Confirmed,
                    'payment_status' => PaymentStatus::Paid,
                    'confirmed_at' => now(),
                    'paid_at' => now(),
                ]);

                foreach ($payment->order->items as $item) {
                    if ($item->sim === null) {
                        continue;
                    }

                    $item->sim->update(['status' => SimStatus::Sold, 'reserved_until' => null]);
                    InventoryTransaction::create([
                        'warehouse_id' => $item->sim->warehouse_id,
                        'sim_id' => $item->sim->id,
                        'type' => InventoryTransactionType::Sale,
                        'quantity' => 0,
                        'reference_type' => $payment->order::class,
                        'reference_id' => $payment->order->id,
                        'note' => 'Đã thanh toán đơn '.$payment->order->order_code,
                    ]);
                }
            } else {
                $payment->order->update([
                    'status' => OrderStatus::Cancelled,
                    'payment_status' => PaymentStatus::Failed,
                    'cancel_reason' => 'Thanh toán không thành công.',
                ]);

                foreach ($payment->order->items as $item) {
                    if ($item->sim === null || $item->sim->status !== SimStatus::Reserved) {
                        continue;
                    }

                    $item->sim->update(['status' => SimStatus::Available, 'reserved_until' => null]);
                    InventoryTransaction::create([
                        'warehouse_id' => $item->sim->warehouse_id,
                        'sim_id' => $item->sim->id,
                        'type' => InventoryTransactionType::Release,
                        'quantity' => 1,
                        'reference_type' => $payment->order::class,
                        'reference_id' => $payment->order->id,
                        'note' => 'Trả SIM về kho do thanh toán thất bại '.$payment->order->order_code,
                    ]);
                }
            }

            return $payment->refresh();
        }, 3);

        if ($payment->status === PaymentStatus::Paid) {
            $this->loyaltyService->rewardPaidOrder($payment->order);
        }

        return $payment;
    }
}
