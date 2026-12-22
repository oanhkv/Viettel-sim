<?php

namespace Tests\Feature\Admin;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_export_business_report(): void
    {
        $admin = User::factory()->admin()->create();
        Order::create([
            'uuid' => Str::uuid(),
            'order_code' => 'VT-REPORT-001',
            'customer_name' => 'Khách báo cáo',
            'customer_email' => 'report@example.com',
            'customer_phone' => '0987654321',
            'province' => 'Hà Nội',
            'district' => 'Ba Đình',
            'ward' => 'Điện Biên',
            'address_line' => '1 Hùng Vương',
            'subtotal' => 1000000,
            'discount' => 0,
            'shipping_fee' => 0,
            'total' => 1000000,
            'status' => 'completed',
            'payment_method' => PaymentMethod::Vnpay,
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Báo cáo kinh doanh')
            ->assertSee('1,000,000');

        $this->actingAs($admin)->get(route('admin.reports.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
