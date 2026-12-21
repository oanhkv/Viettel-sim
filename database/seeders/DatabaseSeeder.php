<?php

namespace Database\Seeders;

use App\Enums\InventoryTransactionType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Enums\SimType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Sim;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'code' => 'NV0001', 'name' => 'Nguyễn Minh Quản Trị', 'email' => 'admin@viettel-sim.vn',
            'phone' => '0981000001', 'password' => 'Admin@123', 'role' => UserRole::Admin,
            'status' => UserStatus::Active, 'department' => 'Công nghệ thông tin',
            'position' => 'Quản trị hệ thống', 'hired_at' => '2023-01-10',
        ]);
        $manager = User::create([
            'code' => 'NV0002', 'name' => 'Trần Hoàng Nam', 'email' => 'manager@viettel-sim.vn',
            'phone' => '0971000002', 'password' => 'Manager@123', 'role' => UserRole::Manager,
            'status' => UserStatus::Active, 'department' => 'Kinh doanh', 'position' => 'Trưởng phòng kinh doanh',
            'hired_at' => '2023-05-15',
        ]);
        User::factory()->count(4)->employee()->create();
        $customers = User::factory()->count(12)->create();

        $categories = collect([
            ['name' => 'SIM số đẹp', 'slug' => 'sim-so-dep', 'description' => 'SIM phong thủy, số lặp và dãy số dễ nhớ.', 'icon' => 'sparkles', 'sort_order' => 1],
            ['name' => 'SIM trả trước', 'slug' => 'sim-tra-truoc', 'description' => 'Chủ động chi tiêu, nhiều gói data linh hoạt.', 'icon' => 'wallet', 'sort_order' => 2],
            ['name' => 'SIM trả sau', 'slug' => 'sim-tra-sau', 'description' => 'Ưu đãi thoại và data dành cho khách hàng thường xuyên.', 'icon' => 'receipt', 'sort_order' => 3],
            ['name' => 'SIM Data 5G', 'slug' => 'sim-data-5g', 'description' => 'Dung lượng tốc độ cao cho thiết bị kết nối.', 'icon' => 'signal', 'sort_order' => 4],
            ['name' => 'eSIM Viettel', 'slug' => 'esim-viettel', 'description' => 'Kích hoạt nhanh, không cần SIM vật lý.', 'icon' => 'chip', 'sort_order' => 5],
        ])->map(fn (array $data): Category => Category::create([...$data, 'is_active' => true]));

        $warehouses = collect([
            ['code' => 'KHO-HCM01', 'name' => 'Kho trung tâm TP.HCM', 'phone' => '02862556688', 'address' => '285 Cách Mạng Tháng Tám, Quận 10, TP.HCM', 'manager_id' => $manager->id],
            ['code' => 'KHO-HN01', 'name' => 'Kho trung tâm Hà Nội', 'phone' => '02462556688', 'address' => '1 Giang Văn Minh, Ba Đình, Hà Nội', 'manager_id' => $admin->id],
            ['code' => 'KHO-DN01', 'name' => 'Kho khu vực Đà Nẵng', 'phone' => '02366255668', 'address' => '95 Hùng Vương, Hải Châu, Đà Nẵng', 'manager_id' => $manager->id],
        ])->map(fn (array $data): Warehouse => Warehouse::create([...$data, 'is_active' => true]));

        $numbers = [
            ['0988886868', ['Lộc phát', 'Dễ nhớ'], 9900000], ['0977777979', ['Tứ quý', 'Gánh đảo'], 12500000],
            ['0966668686', ['Tứ quý', 'Lộc phát'], 16800000], ['0868686868', ['Lộc phát', 'Dễ nhớ'], 22000000],
            ['0399993939', ['Tứ quý', 'Gánh đảo'], 14500000], ['0388883838', ['Tứ quý', 'Gánh đảo'], 13800000],
            ['0376868686', ['Lộc phát', 'Dễ nhớ'], 6200000], ['0367896789', ['Tiến lên', 'Dễ nhớ'], 8500000],
            ['0353535353', ['Gánh đảo', 'Dễ nhớ'], 4800000], ['0345678989', ['Tiến lên', 'Dễ nhớ'], 5900000],
            ['0333336868', ['Ngũ quý', 'Lộc phát'], 32000000], ['0322227979', ['Ngũ quý', 'Thần tài'], 28500000],
            ['0981268686', ['Lộc phát'], 2500000], ['0972686868', ['Lộc phát'], 2900000],
            ['0968397979', ['Thần tài'], 1800000], ['0865393939', ['Thần tài'], 1600000],
            ['0395686789', ['Tiến lên'], 2200000], ['0381256868', ['Lộc phát'], 1200000],
            ['0372467979', ['Thần tài'], 1350000], ['0361352468', ['Dễ nhớ'], 890000],
            ['0352468135', ['Dễ nhớ'], 650000], ['0341357246', ['Dễ nhớ'], 550000],
            ['0332468246', ['Gánh đảo'], 950000], ['0321357135', ['Gánh đảo'], 850000],
            ['0985123456', ['Tiến lên'], 3500000], ['0976123456', ['Tiến lên'], 3200000],
            ['0965121212', ['Dễ nhớ'], 1100000], ['0863123123', ['Dễ nhớ'], 990000],
            ['0395123456', ['Tiến lên'], 1450000], ['0386121212', ['Dễ nhớ'], 790000],
        ];

        foreach ($numbers as $index => [$phone, $patterns, $price]) {
            $simType = match ($index % 4) {
                1 => SimType::Postpaid, 2 => SimType::Data, 3 => SimType::Esim, default => SimType::Prepaid
            };
            $category = match ($simType) {
                SimType::Postpaid => $categories->firstWhere('slug', 'sim-tra-sau'),
                SimType::Data => $categories->firstWhere('slug', 'sim-data-5g'),
                SimType::Esim => $categories->firstWhere('slug', 'esim-viettel'),
                default => $price >= 2000000 ? $categories->firstWhere('slug', 'sim-so-dep') : $categories->firstWhere('slug', 'sim-tra-truoc'),
            };
            $monthlyFee = [90000, 120000, 150000][$index % 3];
            $sim = Sim::create([
                'category_id' => $category->id,
                'warehouse_id' => $warehouses[$index % $warehouses->count()]->id,
                'sku' => 'VT-'.$phone,
                'phone_number' => $phone,
                'prefix' => substr($phone, 0, 3),
                'sim_type' => $simType,
                'number_patterns' => $patterns,
                'package_name' => ['SD90', 'V120B', '5G150'][$index % 3],
                'data_allowance' => ['1.5GB/ngày', '2GB/ngày', '4GB/ngày'][$index % 3],
                'voice_minutes' => [0, 50, 100][$index % 3],
                'sms_allowance' => [0, 50, 100][$index % 3],
                'commitment_months' => $simType === SimType::Postpaid ? 12 : 0,
                'monthly_fee' => $monthlyFee,
                'cost_price' => (int) ($price * 0.7),
                'price' => $price,
                'original_price' => (int) ($price * 1.12),
                'iccid' => '898404'.str_pad((string) (1000000000000 + $index), 13, '0', STR_PAD_LEFT),
                'status' => SimStatus::Available,
                'is_featured' => $index < 8,
                'is_active' => true,
                'description' => 'SIM Viettel chính chủ, hỗ trợ đăng ký thông tin thuê bao và giao hàng toàn quốc.',
            ]);
            InventoryTransaction::create([
                'warehouse_id' => $sim->warehouse_id, 'sim_id' => $sim->id, 'performed_by' => $admin->id,
                'type' => InventoryTransactionType::Import, 'quantity' => 1, 'note' => 'Nhập kho dữ liệu mẫu.',
            ]);
        }

        Coupon::create(['code' => 'VIETTEL100', 'name' => 'Giảm 100.000₫ đơn từ 1 triệu', 'discount_type' => 'fixed', 'discount_value' => 100000, 'minimum_order' => 1000000, 'maximum_discount' => 100000, 'usage_limit' => 200, 'used_count' => 8, 'starts_at' => now()->subMonth(), 'ends_at' => now()->addMonths(3), 'is_active' => true]);
        Coupon::create(['code' => 'SO10', 'name' => 'Giảm 10% SIM số đẹp', 'discount_type' => 'percent', 'discount_value' => 10, 'minimum_order' => 3000000, 'maximum_discount' => 500000, 'usage_limit' => 100, 'used_count' => 12, 'starts_at' => now()->subWeek(), 'ends_at' => now()->addMonth(), 'is_active' => true]);

        foreach (['site_name' => 'Viettel SIM Store', 'hotline' => '1800 8098', 'support_email' => 'support@viettel-sim.vn', 'company_address' => '285 Cách Mạng Tháng Tám, Quận 10, TP.HCM', 'free_shipping_threshold' => '1000000', 'reservation_minutes' => '15', 'maintenance_notice' => ''] as $key => $value) {
            Setting::create(['group' => 'general', 'key' => $key, 'value' => $value, 'type' => is_numeric($value) ? 'integer' : 'string', 'is_public' => true]);
        }

        $soldSims = Sim::query()->with('category:id,name')->limit(6)->get();
        foreach ($soldSims as $index => $sim) {
            $customer = $customers[$index % $customers->count()];
            $paid = $index < 4;
            $order = Order::create([
                'uuid' => Str::uuid(), 'order_code' => 'VT'.now()->subDays($index)->format('ymd').'00'.($index + 1),
                'user_id' => $customer->id, 'customer_name' => $customer->name, 'customer_email' => $customer->email,
                'customer_phone' => $customer->phone, 'province' => 'TP. Hồ Chí Minh', 'district' => 'Quận 1',
                'ward' => 'Phường Bến Nghé', 'address_line' => '123 Nguyễn Huệ', 'subtotal' => $sim->price,
                'discount' => 0, 'shipping_fee' => 0, 'total' => $sim->price,
                'status' => $paid ? OrderStatus::Completed : OrderStatus::Pending,
                'payment_method' => $index % 2 === 0 ? PaymentMethod::Vnpay : PaymentMethod::Cod,
                'payment_status' => $paid ? PaymentStatus::Paid : PaymentStatus::Pending,
                'confirmed_at' => $paid ? now()->subDays($index) : null, 'paid_at' => $paid ? now()->subDays($index) : null,
                'completed_at' => $paid ? now()->subDays(max(0, $index - 1)) : null,
            ]);
            $order->items()->create(['sim_id' => $sim->id, 'sku' => $sim->sku, 'phone_number' => $sim->phone_number, 'category_name' => $sim->category->name, 'package_name' => $sim->package_name, 'unit_price' => $sim->price, 'quantity' => 1, 'total' => $sim->price]);
            $sim->update(['status' => $paid ? SimStatus::Sold : SimStatus::Reserved, 'reserved_until' => $paid ? null : now()->addDay()]);
            if ($order->payment_method === PaymentMethod::Vnpay) {
                Payment::create(['order_id' => $order->id, 'provider' => 'vnpay', 'request_id' => $order->order_code.'-SEED', 'transaction_id' => $paid ? 'VNP'.str_pad((string) $index, 8, '0', STR_PAD_LEFT) : null, 'amount' => $order->total, 'status' => $paid ? PaymentStatus::Paid : PaymentStatus::Pending, 'response_code' => $paid ? '00' : null, 'paid_at' => $paid ? $order->paid_at : null]);
            }
        }
    }
}
