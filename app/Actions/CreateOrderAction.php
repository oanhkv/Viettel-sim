<?php

namespace App\Actions;

use App\Enums\InventoryTransactionType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Exceptions\SimUnavailableException;
use App\Models\Coupon;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Sim;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class CreateOrderAction
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, int>  $simIds
     */
    public function handle(array $data, array $simIds, ?User $user): Order
    {
        $order = DB::transaction(function () use ($data, $simIds, $user): Order {
            $sims = Sim::query()
                ->with('category:id,name')
                ->whereIn('id', $simIds)
                ->lockForUpdate()
                ->get();

            if ($sims->count() !== count(array_unique($simIds))) {
                throw new SimUnavailableException('không xác định');
            }

            foreach ($sims as $sim) {
                if (! $sim->isAvailable()) {
                    throw new SimUnavailableException($sim->phone_number);
                }
            }

            $subtotal = (int) $sims->sum('price');
            $coupon = $this->findCoupon($data['coupon_code'] ?? null, $subtotal);
            $discount = $coupon?->discountFor($subtotal) ?? 0;
            $shippingFee = $subtotal >= 1000000 ? 0 : 30000;
            $paymentMethod = PaymentMethod::from($data['payment_method']);

            $order = Order::create([
                'uuid' => Str::uuid(),
                'order_code' => $this->nextOrderCode(),
                'user_id' => $user?->id,
                'coupon_id' => $coupon?->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'province' => $data['province'],
                'district' => $data['district'],
                'ward' => $data['ward'],
                'address_line' => $data['address_line'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal - $discount + $shippingFee,
                'status' => OrderStatus::Pending,
                'payment_method' => $paymentMethod,
                'payment_status' => PaymentStatus::Pending,
                'customer_note' => $data['customer_note'] ?? null,
            ]);

            foreach ($sims as $sim) {
                $order->items()->create([
                    'sim_id' => $sim->id,
                    'sku' => $sim->sku,
                    'phone_number' => $sim->phone_number,
                    'category_name' => $sim->category->name,
                    'package_name' => $sim->package_name,
                    'unit_price' => $sim->price,
                    'quantity' => 1,
                    'total' => $sim->price,
                ]);

                $sim->update([
                    'status' => SimStatus::Reserved,
                    'reserved_until' => $paymentMethod === PaymentMethod::Cod ? now()->addDay() : now()->addMinutes(15),
                ]);

                InventoryTransaction::create([
                    'warehouse_id' => $sim->warehouse_id,
                    'sim_id' => $sim->id,
                    'performed_by' => $user?->id,
                    'type' => InventoryTransactionType::Reserve,
                    'quantity' => -1,
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                    'note' => 'Giữ SIM cho đơn '.$order->order_code,
                ]);
            }

            if ($coupon !== null) {
                $coupon->increment('used_count');
            }

            if ($paymentMethod !== PaymentMethod::Cod) {
                Payment::create([
                    'order_id' => $order->id,
                    'provider' => $paymentMethod->value,
                    'request_id' => $order->order_code.'-'.Str::upper(Str::random(6)),
                    'amount' => $order->total,
                    'status' => PaymentStatus::Pending,
                ]);
            }

            return $order->load(['items', 'payments']);
        }, 3);

        $staff = User::query()->get()->filter(fn (User $staffUser): bool => $staffUser->hasPermission('orders.view'));
        Notification::send($staff, new NewOrderNotification($order));

        return $order;
    }

    private function findCoupon(?string $code, int $subtotal): ?Coupon
    {
        if (blank($code)) {
            return null;
        }

        $coupon = Coupon::query()->where('code', Str::upper($code))->lockForUpdate()->first();

        return $coupon?->isAvailable($subtotal) ? $coupon : null;
    }

    private function nextOrderCode(): string
    {
        return 'VT'.now()->format('ymdHis').Str::upper(Str::random(3));
    }
}
