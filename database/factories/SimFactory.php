<?php

namespace Database\Factories;

use App\Enums\SimStatus;
use App\Enums\SimType;
use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Sim;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Sim> */
class SimFactory extends Factory
{
    public function definition(): array
    {
        $prefix = fake()->randomElement(['032', '033', '034', '035', '036', '037', '038', '039', '096', '097', '098', '086']);
        $phone = $prefix.fake()->unique()->numerify('#######');
        $price = fake()->randomElement([350000, 500000, 890000, 1200000, 2500000, 5200000, 9900000]);

        return [
            'category_id' => Category::factory(),
            'warehouse_id' => Warehouse::factory(),
            'service_package_id' => ServicePackage::factory(),
            'sku' => 'VT-'.$phone,
            'phone_number' => $phone,
            'prefix' => $prefix,
            'sim_type' => SimType::Prepaid,
            'number_patterns' => ['Dễ nhớ'],
            'package_name' => fake()->randomElement(['V120B', 'MXH120', 'SD90', '5G150']),
            'data_allowance' => fake()->randomElement(['1.5GB/ngày', '2GB/ngày', '4GB/ngày']),
            'voice_minutes' => fake()->randomElement([0, 50, 100, 150]),
            'sms_allowance' => fake()->randomElement([0, 50, 100]),
            'commitment_months' => 0,
            'monthly_fee' => fake()->randomElement([90000, 120000, 150000]),
            'cost_price' => (int) ($price * 0.72),
            'price' => $price,
            'original_price' => (int) ($price * 1.12),
            'iccid' => '898404'.fake()->unique()->numerify('#############'),
            'status' => SimStatus::Available,
            'is_featured' => fake()->boolean(25),
            'is_active' => true,
            'description' => 'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin và giao hàng toàn quốc.',
        ];
    }

    public function reserved(): static
    {
        return $this->state(fn (): array => [
            'status' => SimStatus::Reserved,
            'reserved_until' => now()->addMinutes(15),
        ]);
    }
}
