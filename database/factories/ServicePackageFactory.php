<?php

namespace Database\Factories;

use App\Models\ServicePackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ServicePackage> */
class ServicePackageFactory extends Factory
{
    public function definition(): array
    {
        $code = fake()->unique()->bothify('PKG###');

        return [
            'code' => $code,
            'name' => 'Gói '.$code,
            'price' => 120000,
            'billing_cycle' => 'month',
            'cycle_label' => 'Tháng',
            'data_benefit' => '2GB/ngày',
            'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 20 phút',
            'offnet_benefit' => '50 phút ngoại mạng/tháng',
            'sms_benefit' => '50 SMS trong nước',
            'utilities' => ['TV360'],
            'free_data_apps' => [],
            'promotion_duration_months' => 12,
            'minimum_commitment_fee' => 120000,
            'commitment_months' => 12,
            'policy_items' => ['Ưu đãi áp dụng theo chu kỳ tháng.'],
            'usage_instructions' => ['Đăng ký thông tin thuê bao trước khi kích hoạt.'],
            'priority_privileges' => [],
            'renewal_instruction' => 'Gói được tự động gia hạn khi tài khoản đủ số dư.',
            'balance_check_instruction' => 'Soạn KTTK gửi 191 để kiểm tra dung lượng.',
            'is_active' => true,
        ];
    }
}
