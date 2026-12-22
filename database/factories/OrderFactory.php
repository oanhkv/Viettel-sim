<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\FulfillmentType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomElement([500000, 1200000, 2500000]);

        return [
            'uuid' => Str::uuid(),
            'order_code' => 'VT'.now()->format('ymd').fake()->unique()->numerify('####'),
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => '09'.fake()->numerify('########'),
            'fulfillment_type' => FulfillmentType::Physical,
            'delivery_method' => 'shipping',
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'ward' => 'Phường Bến Nghé',
            'address_line' => fake()->streetAddress(),
            'physical_sim_confirmation' => true,
            'identity_verification_consent' => true,
            'subtotal' => $subtotal,
            'discount' => 0,
            'shipping_fee' => 0,
            'total' => $subtotal,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Pending,
        ];
    }
}
