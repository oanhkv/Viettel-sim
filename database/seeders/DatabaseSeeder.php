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
use App\Models\CustomerMembership;
use App\Models\Address;
use App\Models\InventoryTransaction;
use App\Models\MembershipTier;
use App\Models\Order;
use App\Models\PageSection;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Models\Sim;
use App\Models\SupportConversation;
use App\Models\User;
use App\Models\Warehouse;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderStatusChangedNotification;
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
        $employees = collect([
            ['NV0003', 'Lê Minh Bán Hàng', 'sales@viettel-sim.vn', '0961000003', UserRole::Sales, 'Kinh doanh', 'Nhân viên bán hàng'],
            ['NV0004', 'Phạm Thu Kho Vận', 'warehouse@viettel-sim.vn', '0961000004', UserRole::Warehouse, 'Kho vận', 'Nhân viên kho'],
            ['NV0005', 'Võ Anh Tiếp Thị', 'marketing@viettel-sim.vn', '0961000005', UserRole::Sales, 'Tiếp thị', 'Chuyên viên tiếp thị'],
            ['NV0006', 'Đỗ Hà Chăm Sóc', 'support@viettel-sim.vn', '0961000006', UserRole::Sales, 'Chăm sóc khách hàng', 'Chuyên viên CSKH'],
        ])->map(fn (array $employee): User => User::create([
            'code' => $employee[0],
            'name' => $employee[1],
            'email' => $employee[2],
            'phone' => $employee[3],
            'password' => 'Staff@123',
            'role' => $employee[4],
            'status' => UserStatus::Active,
            'department' => $employee[5],
            'position' => $employee[6],
            'hired_at' => now()->subYear(),
        ]));
        $demoCustomer = User::create([
            'code' => 'KH000001',
            'name' => 'Nguyễn Khánh Hằng',
            'email' => 'customer@viettel-sim.vn',
            'phone' => '0961000010',
            'password' => 'Customer@123',
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);
        $customers = User::factory()->count(11)->create()->prepend($demoCustomer);
        Address::create([
            'user_id' => $demoCustomer->id,
            'recipient_name' => $demoCustomer->name,
            'phone' => $demoCustomer->phone,
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 10',
            'ward' => 'Phường 12',
            'address_line' => '285 Cách Mạng Tháng Tám',
            'is_default' => true,
        ]);
        $this->seedRolesAndPermissions($admin, $manager, $employees, $customers);

        $categories = collect([
            ['name' => 'SIM số đẹp', 'slug' => 'sim-so-dep', 'description' => 'SIM phong thủy, số lặp và dãy số dễ nhớ.', 'icon' => 'sparkles', 'sort_order' => 1],
            ['name' => 'SIM trả trước', 'slug' => 'sim-tra-truoc', 'description' => 'Chủ động chi tiêu, nhiều gói dung lượng linh hoạt.', 'icon' => 'wallet', 'sort_order' => 2],
            ['name' => 'SIM trả sau', 'slug' => 'sim-tra-sau', 'description' => 'Ưu đãi thoại và dung lượng dành cho khách hàng thường xuyên.', 'icon' => 'receipt', 'sort_order' => 3],
            ['name' => 'SIM dữ liệu 5G', 'slug' => 'sim-data-5g', 'description' => 'Dung lượng tốc độ cao cho thiết bị kết nối.', 'icon' => 'signal', 'sort_order' => 4],
            ['name' => 'eSIM Viettel', 'slug' => 'esim-viettel', 'description' => 'Kích hoạt nhanh, không cần SIM vật lý.', 'icon' => 'chip', 'sort_order' => 5],
        ])->map(fn (array $data): Category => Category::create([...$data, 'is_active' => true]));

        $warehouses = collect([
            ['code' => 'KHO-HCM01', 'name' => 'Cửa hàng Viettel Quận 10', 'phone' => '02862556688', 'address' => '285 Cách Mạng Tháng Tám, Quận 10, TP. Hồ Chí Minh', 'province' => 'TP. Hồ Chí Minh', 'district' => 'Quận 10', 'latitude' => 10.7769000, 'longitude' => 106.6810000, 'opening_hours' => '08:00–20:00, Thứ Hai–Chủ nhật', 'is_pickup_point' => true, 'manager_id' => $manager->id],
            ['code' => 'KHO-HN01', 'name' => 'Cửa hàng Viettel Ba Đình', 'phone' => '02462556688', 'address' => '1 Giang Văn Minh, Ba Đình, Hà Nội', 'province' => 'Hà Nội', 'district' => 'Ba Đình', 'latitude' => 21.0314000, 'longitude' => 105.8237000, 'opening_hours' => '08:00–20:00, Thứ Hai–Chủ nhật', 'is_pickup_point' => true, 'manager_id' => $admin->id],
            ['code' => 'KHO-DN01', 'name' => 'Cửa hàng Viettel Hải Châu', 'phone' => '02366255668', 'address' => '95 Hùng Vương, Hải Châu, Đà Nẵng', 'province' => 'Đà Nẵng', 'district' => 'Hải Châu', 'latitude' => 16.0678000, 'longitude' => 108.2208000, 'opening_hours' => '08:00–20:00, Thứ Hai–Chủ nhật', 'is_pickup_point' => true, 'manager_id' => $manager->id],
        ])->map(fn (array $data): Warehouse => Warehouse::create([...$data, 'is_active' => true]));

        $this->call(ServicePackageSeeder::class);
        $servicePackages = ServicePackage::query()->get()->keyBy('code');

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
            $packageCodes = match ($simType) {
                SimType::Postpaid => ['N400', 'V200B', 'V160B'],
                SimType::Data => ['SD90', 'DATA90', '5G180'],
                SimType::Esim => ['ESIM150', '5G150', 'V120B'],
                default => ['V120B', 'MXH120', '5G150'],
            };
            $servicePackage = $servicePackages[$packageCodes[$index % count($packageCodes)]];
            $sim = Sim::create([
                'category_id' => $category->id,
                'warehouse_id' => $warehouses[$index % $warehouses->count()]->id,
                'service_package_id' => $servicePackage->id,
                'sku' => 'VT-'.$phone,
                'phone_number' => $phone,
                'prefix' => substr($phone, 0, 3),
                'sim_type' => $simType,
                'number_patterns' => $patterns,
                'package_name' => $servicePackage->code,
                'data_allowance' => $servicePackage->data_benefit,
                'voice_minutes' => [0, 50, 100][$index % 3],
                'sms_allowance' => [0, 50, 100][$index % 3],
                'commitment_months' => $servicePackage->commitment_months,
                'monthly_fee' => $servicePackage->price ?: $monthlyFee,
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

        foreach (['site_name' => 'Viettel SIM Store', 'hotline' => '1800 8098', 'support_email' => 'support@viettel-sim.vn', 'company_address' => '285 Cách Mạng Tháng Tám, Quận 10, TP. Hồ Chí Minh', 'free_shipping_threshold' => '1000000', 'reservation_minutes' => '15', 'maintenance_notice' => ''] as $key => $value) {
            Setting::create(['group' => 'general', 'key' => $key, 'value' => $value, 'type' => is_numeric($value) ? 'integer' : 'string', 'is_public' => true]);
        }

        $locations = [
            ['TP. Hồ Chí Minh', 'Quận 1', 'Phường Bến Nghé', '123 Nguyễn Huệ'],
            ['Hà Nội', 'Ba Đình', 'Phường Điện Biên', '18 Kim Mã'],
            ['Đà Nẵng', 'Hải Châu', 'Phường Hải Châu', '95 Hùng Vương'],
            ['Cần Thơ', 'Ninh Kiều', 'Phường Tân An', '22 Hòa Bình'],
        ];
        // Keep featured SIMs available so the storefront always has products to showcase.
        $soldSims = Sim::query()
            ->with('category:id,name')
            ->where('is_featured', false)
            ->orderBy('id')
            ->limit(14)
            ->get();
        foreach ($soldSims as $index => $sim) {
            $customer = $customers[$index % $customers->count()];
            $paid = $index < 12;
            $orderDate = $paid
                ? now()->subMonths(11 - $index)->subDays($index % 4)
                : now()->subDays($index - 11);
            $location = $locations[$index % count($locations)];
            $order = Order::create([
                'uuid' => Str::uuid(), 'order_code' => 'VT'.$orderDate->format('ymd').str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'user_id' => $customer->id, 'customer_name' => $customer->name, 'customer_email' => $customer->email,
                'customer_phone' => $customer->phone, 'province' => $location[0], 'district' => $location[1],
                'ward' => $location[2], 'address_line' => $location[3], 'subtotal' => $sim->price,
                'discount' => 0, 'shipping_fee' => 0, 'total' => $sim->price,
                'status' => $paid ? OrderStatus::Completed : OrderStatus::Pending,
                'payment_method' => $index % 2 === 0 ? PaymentMethod::Vnpay : PaymentMethod::Cod,
                'payment_status' => $paid ? PaymentStatus::Paid : PaymentStatus::Pending,
                'confirmed_at' => $paid ? $orderDate : null, 'paid_at' => $paid ? $orderDate : null,
                'completed_at' => $paid ? $orderDate->copy()->addDay() : null,
                'created_at' => $orderDate, 'updated_at' => $orderDate,
            ]);
            $order->items()->create([
                'sim_id' => $sim->id,
                'sku' => $sim->sku,
                'phone_number' => $sim->phone_number,
                'category_name' => $sim->category->name,
                'package_name' => $sim->package_name,
                'sim_type' => $sim->sim_type->value,
                'fulfillment_type' => $sim->sim_type->isEsim() ? 'esim' : 'physical',
                'package_snapshot' => $sim->loadMissing('servicePackage')->servicePackage?->snapshot(),
                'unit_price' => $sim->price,
                'quantity' => 1,
                'total' => $sim->price,
            ]);
            $sim->update(['status' => $paid ? SimStatus::Sold : SimStatus::Reserved, 'reserved_until' => $paid ? null : now()->addDay()]);
            if ($order->payment_method === PaymentMethod::Vnpay) {
                Payment::create(['order_id' => $order->id, 'provider' => 'vnpay', 'request_id' => $order->order_code.'-SEED', 'transaction_id' => $paid ? 'VNP'.str_pad((string) $index, 8, '0', STR_PAD_LEFT) : null, 'amount' => $order->total, 'status' => $paid ? PaymentStatus::Paid : PaymentStatus::Pending, 'response_code' => $paid ? '00' : null, 'paid_at' => $paid ? $order->paid_at : null]);
            }
        }

        $this->seedExperienceData($admin, $employees, $customers);

        if ($latestOrder = Order::query()->latest('id')->first()) {
            $admin->notify(new NewOrderNotification($latestOrder));
        }

        if ($customerOrder = $demoCustomer->orders()->latest('id')->first()) {
            $demoCustomer->notify(new OrderStatusChangedNotification($customerOrder));
        }
    }

    private function seedRolesAndPermissions(User $admin, User $manager, $employees, $customers): void
    {
        $modules = [
            'dashboard' => ['view'], 'orders' => ['view', 'update'], 'sims' => ['view', 'create', 'update', 'delete'],
            'warehouses' => ['view', 'manage'], 'users' => ['view', 'update'], 'news' => ['view', 'manage'],
            'promotions' => ['view', 'manage'], 'cms' => ['view', 'manage'], 'memberships' => ['view', 'manage'],
            'support' => ['view', 'reply', 'manage'], 'roles' => ['view', 'manage'], 'settings' => ['view', 'manage'],
            'reports' => ['view'], 'audit' => ['view'],
        ];
        $labels = ['view' => 'Xem', 'create' => 'Thêm', 'update' => 'Cập nhật', 'delete' => 'Xóa', 'manage' => 'Quản lý', 'reply' => 'Phản hồi'];
        $moduleLabels = [
            'dashboard' => 'tổng quan',
            'orders' => 'đơn hàng',
            'sims' => 'SIM',
            'warehouses' => 'kho',
            'users' => 'người dùng',
            'news' => 'tin tức',
            'promotions' => 'khuyến mại',
            'cms' => 'bố cục trang',
            'memberships' => 'thành viên',
            'support' => 'hỗ trợ',
            'roles' => 'vai trò',
            'settings' => 'cấu hình',
            'reports' => 'báo cáo',
            'audit' => 'nhật ký hệ thống',
        ];
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::create([
                    'name' => ($labels[$action] ?? ucfirst($action)).' '.($moduleLabels[$module] ?? $module),
                    'slug' => $module.'.'.$action,
                    'module' => $module,
                    'description' => 'Cho phép '.mb_strtolower($labels[$action] ?? $action).' '.($moduleLabels[$module] ?? $module).'.',
                ]);
            }
        }

        $roles = collect([
            ['Quản trị tối cao', 'super_admin', 'Toàn quyền hệ thống'],
            ['Quản trị hệ thống', 'system_admin', 'Cấu hình, người dùng, phân quyền và nhật ký'],
            ['Quản lý kinh doanh', 'business_manager', 'Điều hành bán hàng và báo cáo'],
            ['Quản lý bán hàng', 'sales_manager', 'Quản lý đơn hàng, SIM và nhân viên bán hàng'],
            ['Nhân viên bán hàng', 'sales_staff', 'Tư vấn và xử lý đơn hàng'],
            ['Quản lý kho', 'warehouse_manager', 'Điều hành kho và sản phẩm'],
            ['Nhân viên kho', 'warehouse_staff', 'Cập nhật kho SIM'],
            ['Tiếp thị', 'marketing', 'Tin tức, khuyến mại và nội dung trang bán hàng'],
            ['Chăm sóc khách hàng', 'customer_service', 'Hỗ trợ, khách hàng và thành viên'],
            ['Kế toán', 'accountant', 'Đơn hàng, thanh toán và báo cáo'],
            ['Khách hàng', 'customer', 'Tài khoản mua hàng'],
        ])->mapWithKeys(function (array $row): array {
            $role = Role::create(['name' => $row[0], 'slug' => $row[1], 'description' => $row[2], 'is_system' => true, 'is_active' => true]);

            return [$role->slug => $role];
        });

        $rolePermissions = [
            'system_admin' => ['dashboard', 'users', 'roles', 'settings', 'audit'],
            'business_manager' => ['dashboard', 'orders', 'sims', 'warehouses', 'users', 'promotions', 'memberships', 'reports'],
            'sales_manager' => ['dashboard', 'orders', 'sims', 'users', 'support', 'memberships'],
            'sales_staff' => ['dashboard.view', 'orders.view', 'orders.update', 'sims.view', 'support.view', 'support.reply'],
            'warehouse_manager' => ['dashboard.view', 'sims', 'warehouses', 'orders.view'],
            'warehouse_staff' => ['dashboard.view', 'sims.view', 'sims.update', 'warehouses.view', 'orders.view'],
            'marketing' => ['dashboard.view', 'news', 'promotions', 'cms', 'sims.view'],
            'customer_service' => ['dashboard.view', 'users.view', 'orders.view', 'support', 'memberships.view', 'memberships.manage'],
            'accountant' => ['dashboard.view', 'orders.view', 'orders.update', 'reports.view'],
        ];
        $allPermissions = Permission::all();
        $roles['super_admin']->permissions()->sync($allPermissions->modelKeys());
        foreach ($rolePermissions as $slug => $rules) {
            $ids = $allPermissions->filter(function (Permission $permission) use ($rules): bool {
                return collect($rules)->contains(fn (string $rule) => str_contains($rule, '.') ? $permission->slug === $rule : $permission->module === $rule);
            })->modelKeys();
            $roles[$slug]->permissions()->sync($ids);
        }
        $admin->roles()->attach($roles['super_admin'], ['assigned_by' => $admin->id]);
        $manager->roles()->attach($roles['business_manager'], ['assigned_by' => $admin->id]);
        $employeeRoles = ['sales_staff', 'warehouse_staff', 'marketing', 'customer_service'];
        foreach ($employees as $index => $employee) {
            $employee->roles()->attach($roles[$employeeRoles[$index]], ['assigned_by' => $admin->id]);
        }
        foreach ($customers as $customer) {
            $customer->roles()->attach($roles['customer'], ['assigned_by' => $admin->id]);
        }
    }

    private function seedExperienceData(User $admin, $employees, $customers): void
    {
        $tiers = collect([
            ['Thành viên', 'member', 1, 0, 0, 1, 0, false, false, ['Tích 1 điểm mỗi 10.000₫', 'Theo dõi đơn hàng trực tuyến'], '#64748b'],
            ['Bạc', 'silver', 2, 5000000, 2, 1.2, 2, false, true, ['Tích điểm x1,2', 'Ưu đãi sinh nhật', 'Hỗ trợ ưu tiên'], '#94a3b8'],
            ['Vàng', 'gold', 3, 15000000, 5, 1.5, 5, true, true, ['Tích điểm x1,5', 'Giảm thêm 5%', 'Miễn phí vận chuyển'], '#ca8a04'],
            ['VIP Kim cương', 'vip', 4, 40000000, 10, 2, 8, true, true, ['Tích điểm x2', 'Giảm thêm 8%', 'Giữ số ưu tiên', 'CSKH riêng'], '#7c3aed'],
        ])->map(fn (array $row) => MembershipTier::create(['name' => $row[0], 'slug' => $row[1], 'rank' => $row[2], 'minimum_spend' => $row[3], 'minimum_orders' => $row[4], 'point_multiplier' => $row[5], 'discount_percent' => $row[6], 'free_shipping' => $row[7], 'priority_support' => $row[8], 'benefits' => $row[9], 'color' => $row[10], 'is_active' => true]));
        foreach ($customers as $index => $customer) {
            $spend = (int) $customer->orders()->where('payment_status', PaymentStatus::Paid)->sum('total');
            $orders = $customer->orders()->where('payment_status', PaymentStatus::Paid)->count();
            $tier = $tiers->filter(fn ($tier) => $tier->minimum_spend <= $spend && $tier->minimum_orders <= $orders)->sortByDesc('rank')->first() ?? $tiers->first();
            CustomerMembership::create(['user_id' => $customer->id, 'membership_tier_id' => $tier->id, 'points' => (int) floor($spend / 10000), 'lifetime_spend' => $spend, 'yearly_spend' => $spend, 'total_orders' => $orders, 'joined_at' => now()->subMonths(rand(1, 18))]);
            $customer->notificationPreference()->create(['in_app' => true, 'email' => true, 'sms' => false, 'zalo' => false, 'categories' => ['orders', 'promotions', 'support', 'system']]);
        }

        $posts = [
            [
                'title' => 'Bí quyết chọn SIM phong thủy hợp mệnh năm 2027',
                'category' => 'phong-thuy',
                'excerpt' => 'Một hướng dẫn thực tế để cân bằng sở thích, ngân sách, nhịp số và các quan niệm phong thủy khi chọn SIM sử dụng lâu dài.',
                'featured' => true,
                'content' => <<<'CONTENT'
Một số điện thoại thường đồng hành với người dùng trong nhiều năm, xuất hiện trên danh thiếp, tài khoản ngân hàng, hồ sơ công việc và các kênh liên lạc cá nhân. Vì vậy, nhu cầu chọn một dãy số dễ nhớ, có ý nghĩa và tạo cảm giác phù hợp là hoàn toàn dễ hiểu. Tuy nhiên, phong thủy SIM nên được xem như một lớp tham khảo văn hóa, không phải công thức bảo đảm tài chính hay thành công.

## Bắt đầu từ nhu cầu sử dụng thay vì chạy theo một công thức

Trước khi xét đến ngũ hành hay âm dương, hãy xác định số điện thoại sẽ phục vụ mục tiêu nào. Người làm kinh doanh thường ưu tiên số dễ đọc, dễ chia sẻ và có nhịp lặp rõ. Người dùng cá nhân có thể quan tâm đến ngày sinh, con số kỷ niệm hoặc một cấu trúc tạo cảm giác cân bằng. Với SIM phụ, SIM dữ liệu hoặc thiết bị thông minh, gói cước và chi phí duy trì lại quan trọng hơn hình thức dãy số.

Một lựa chọn tốt là lựa chọn bạn có thể sử dụng lâu dài mà không tạo áp lực tài chính. Giá trị của số đẹp nằm ở độ nhận diện, tính thuận tiện và cảm giác tự tin khi giao tiếp. Nếu ngân sách bị đẩy lên quá cao chỉ vì một cách diễn giải, bạn nên lùi lại và so sánh thêm các phương án có cấu trúc gần tương đương.

## Hiểu đúng về cân bằng âm dương trong dãy số

Trong cách nhìn phổ biến, số chẵn thường được xem là âm và số lẻ là dương. Một dãy số có tỷ lệ tương đối cân bằng tạo cảm giác hài hòa khi quan sát. Điều này không có nghĩa mọi SIM phải đạt đúng tỷ lệ năm chẵn, năm lẻ. Đầu số nhà mạng, bộ số nhận diện và phần đuôi bạn yêu thích đều có thể làm tỷ lệ thay đổi.

- Đừng loại bỏ một số dễ nhớ chỉ vì lệch một chữ số chẵn hoặc lẻ.
- Ưu tiên nhịp đọc tự nhiên, tránh dãy gây nhầm khi đọc qua điện thoại.
- So sánh toàn bộ mười chữ số thay vì chỉ đánh giá bốn số cuối.
- Kiểm tra cảm nhận khi viết số theo nhóm ba hoặc bốn chữ số.

## Ngũ hành nên được tham khảo như thế nào?

Mỗi trường phái có thể sử dụng bảng quy chiếu khác nhau giữa chữ số và ngũ hành. Vì vậy, hai công cụ trực tuyến đôi khi đưa ra kết luận không giống nhau. Cách thận trọng là xem ngũ hành như một tiêu chí phụ, sau các yếu tố chắc chắn hơn gồm tính chính chủ, nguồn gốc SIM, gói cước, tổng chi phí và độ dễ nhớ.

Nếu bạn vẫn muốn tham khảo theo bản mệnh, hãy yêu cầu người tư vấn giải thích rõ phương pháp đang dùng, dữ liệu đầu vào và lý do đề xuất. Một kết quả chỉ có điểm số nhưng không giải thích được từng tiêu chí sẽ khó hỗ trợ quyết định.

## Cách đọc cấu trúc để tìm một số dễ nhớ

Não bộ ghi nhớ tốt hơn khi thông tin có quy luật. Các nhóm như 68–68, 39–79, số tiến 1234, cặp lặp 12–12 hoặc cấu trúc đối xứng thường dễ đọc hơn một dãy ngẫu nhiên. Bạn có thể chia số thành ba nhịp: đầu số, ba số giữa và ba hoặc bốn số cuối. Hãy đọc thành tiếng vài lần, sau đó thử ghi lại mà không nhìn.

### Danh sách kiểm tra nhanh trong năm phút

- Đọc số cho người khác một lần và hỏi họ có ghi đúng không.
- Kiểm tra tổng giá mua SIM và phí gói cước trong mười hai tháng.
- Xác nhận SIM đang ở trạng thái sẵn sàng và có thể đăng ký chính chủ.
- Tìm ít nhất ba lựa chọn cùng ngân sách để so sánh.
- Chỉ quyết định khi bạn thấy dễ sử dụng, không phải vì bị thúc ép.

## Chọn theo ngành nghề và hình ảnh cá nhân

Người bán hàng, môi giới, chủ cửa hàng hoặc chuyên gia tư vấn thường cần số có độ nhận diện cao. Cấu trúc lặp vừa phải giúp khách hàng nhớ lại sau một lần trao đổi. Trong khi đó, người làm sáng tạo có thể thích một dãy cá tính, còn doanh nghiệp cần cân nhắc khả năng xây dựng bộ số đồng nhất cho nhiều nhân sự.

Số đẹp không thay thế chất lượng dịch vụ. Nó chỉ phát huy giá trị khi đi cùng cách giao tiếp chuyên nghiệp, phản hồi nhanh và trải nghiệm khách hàng nhất quán. Vì vậy, hãy coi SIM là một phần của hệ thống nhận diện thay vì một vật phẩm tách rời.

## Kết luận: ưu tiên sự phù hợp và minh bạch

Một SIM đáng chọn cần đáp ứng bốn điều: nguồn gốc rõ ràng, đăng ký chính chủ, chi phí phù hợp và dãy số khiến bạn tự tin khi sử dụng. Các yếu tố phong thủy có thể giúp thu hẹp lựa chọn, nhưng không nên khiến bạn bỏ qua thông tin kỹ thuật hay điều kiện gói cước.

Viettel SIM Store cho phép lọc theo dạng số, đầu số, ngân sách và loại thuê bao. Nếu cần tư vấn, bạn có thể gửi mục tiêu sử dụng cùng khoảng giá mong muốn để chuyên viên xây dựng danh sách ngắn, giải thích từng lựa chọn và hỗ trợ quy trình đăng ký chính chủ.
CONTENT,
            ],
            [
                'title' => '5G Viettel: cách chọn gói dung lượng đúng nhu cầu và tránh lãng phí',
                'category' => '5g-viettel',
                'excerpt' => 'Phân tích dung lượng, tốc độ, thiết bị và thói quen sử dụng để chọn gói 5G đủ dùng thay vì chỉ nhìn vào con số quảng cáo.',
                'featured' => true,
                'content' => <<<'CONTENT'
5G mang lại tốc độ cao và độ trễ thấp, nhưng trải nghiệm thực tế còn phụ thuộc thiết bị, vị trí, vùng phủ sóng, ứng dụng và chính sách của từng gói cước. Chọn gói dung lượng phù hợp vì thế không đơn giản là mua phương án có dung lượng lớn nhất. Một gói tốt phải đáp ứng thói quen sử dụng với chi phí có thể duy trì ổn định.

## Đo nhu cầu bằng hành vi hằng ngày

Hãy bắt đầu bằng việc xem thống kê dữ liệu trên điện thoại trong hai hoặc ba tháng gần nhất. Người chủ yếu nhắn tin, đọc tin và dùng bản đồ sẽ có nhu cầu khác với người thường xuyên họp video, tải tệp lớn hoặc phát trực tiếp. Nếu điện thoại luôn kết nối Wi-Fi tại nhà và văn phòng, dung lượng di động thực tế có thể thấp hơn bạn nghĩ.

- Nhóm cơ bản: liên lạc, mạng xã hội nhẹ, bản đồ và thanh toán.
- Nhóm linh hoạt: xem video mỗi ngày, họp trực tuyến và làm việc từ xa.
- Nhóm cường độ cao: phát video độ phân giải cao, phát trực tiếp hoặc chia sẻ điểm phát Wi-Fi.
- Nhóm thiết bị phụ: camera, máy tính bảng, bộ phát Wi-Fi hoặc thiết bị IoT.

## Dung lượng theo ngày và theo tháng khác nhau ra sao?

Gói cấp dung lượng theo ngày giúp người dùng kiểm soát nhịp sử dụng đều đặn. Nếu dùng hết hạn mức trong ngày, tốc độ có thể giảm hoặc lưu lượng phát sinh được tính theo chính sách gói. Gói có tổng dung lượng theo tháng lại linh hoạt hơn cho người có ngày dùng nhiều, ngày dùng ít.

Khi so sánh, đừng chỉ nhìn tổng số GB. Hãy kiểm tra thời điểm làm mới dung lượng, ứng dụng được miễn phí dữ liệu, tốc độ sau khi hết ưu đãi và khả năng mua thêm. Đây là những yếu tố quyết định trải nghiệm vào cuối chu kỳ.

## Thiết bị có thực sự hỗ trợ 5G?

Điện thoại cần hỗ trợ băng tần tương thích, phần mềm cập nhật và được bật chế độ 5G. Hai thiết bị cùng xuất hiện biểu tượng 5G vẫn có thể đạt tốc độ khác nhau do modem, ăng-ten, mức pin và nhiệt độ. Ngoài ra, sử dụng hai SIM đồng thời trên một số mẫu máy có thể ảnh hưởng chế độ mạng.

Trước khi đổi SIM hoặc gói, hãy kiểm tra thông số thiết bị, cập nhật hệ điều hành và thử kết nối tại những địa điểm bạn thường xuyên sử dụng. Nếu mục tiêu chính là nghe gọi và nhắn tin, việc chạy theo tốc độ cao nhất có thể không tạo ra khác biệt đáng kể.

## eSIM hay SIM vật lý cho người dùng dữ liệu?

eSIM phù hợp với người cần kích hoạt nhanh, thường xuyên đi công tác hoặc muốn dùng đồng thời hai thuê bao mà không tháo lắp khay SIM. SIM vật lý lại thuận tiện khi cần chuyển sang thiết bị khác ngay lập tức. Cả hai hình thức đều có thể sử dụng gói 5G nếu thuê bao và thiết bị đáp ứng điều kiện.

### Trước khi chọn eSIM, cần kiểm tra

- Thiết bị có nằm trong danh sách hỗ trợ eSIM hay không.
- Máy có bị khóa mạng hoặc giới hạn khu vực không.
- Bạn đã sao lưu mã kích hoạt và thông tin thuê bao an toàn chưa.
- Quy trình chuyển thiết bị mới và cấp lại eSIM được thực hiện thế nào.

## Những cách kiểm soát dung lượng hiệu quả

Tắt tự động phát video, giới hạn cập nhật ứng dụng bằng dữ liệu di động và theo dõi ứng dụng chạy nền có thể giúp tiết kiệm đáng kể. Khi dùng điểm phát Wi-Fi cho máy tính, các tác vụ đồng bộ đám mây hoặc cập nhật hệ điều hành có thể tiêu tốn nhiều dung lượng mà người dùng không nhận ra.

Bạn nên đặt cảnh báo dung lượng ở mức khoảng tám mươi phần trăm chu kỳ. Nếu thường xuyên dư quá nhiều, cân nhắc hạ gói. Nếu liên tục phải mua thêm, chuyển lên gói cao hơn thường có tổng chi phí tốt hơn.

## Chọn gói cùng với SIM số như thế nào?

Với thuê bao dùng cho kinh doanh, số dễ nhớ và gói thoại phù hợp có thể quan trọng ngang dung lượng. Với thiết bị phát mạng, dạng số không phải ưu tiên; chi phí, dung lượng và độ ổn định mới là tiêu chí chính. Một trang sản phẩm tốt cần tách rõ giá sở hữu SIM, phí gói hằng tháng và thời gian cam kết.

## Kết luận

Gói 5G phù hợp là gói đủ dùng trong phần lớn chu kỳ, có điều kiện minh bạch và phù hợp thiết bị. Hãy dựa trên dữ liệu sử dụng thật, không chỉ dựa vào tốc độ tối đa trong quảng cáo. Viettel SIM Store hiển thị riêng dung lượng, phút gọi, SMS, phí tháng và thời gian cam kết để người mua dễ so sánh trước khi quyết định.
CONTENT,
            ],
            [
                'title' => 'Hướng dẫn đăng ký SIM chính chủ an toàn từ A đến Z',
                'category' => 'huong-dan',
                'excerpt' => 'Chuẩn bị giấy tờ, kiểm tra thông tin, bảo vệ dữ liệu cá nhân và theo dõi trạng thái kích hoạt SIM theo một quy trình rõ ràng.',
                'featured' => false,
                'content' => <<<'CONTENT'
Đăng ký thông tin thuê bao chính xác giúp bảo vệ quyền sử dụng số điện thoại và giảm rủi ro khi cần cấp lại SIM, xử lý tranh chấp hoặc sử dụng các dịch vụ xác thực. Khi mua SIM trực tuyến, người dùng càng cần quan tâm đến đơn vị bán, cách gửi giấy tờ và trạng thái kích hoạt.

## Vì sao thông tin chính chủ quan trọng?

Số điện thoại ngày nay liên kết với ngân hàng, ví điện tử, mạng xã hội, email và nhiều dịch vụ thiết yếu. Nếu thông tin thuê bao không trùng khớp, quá trình cấp lại SIM khi mất máy có thể phức tạp. Việc đứng tên đúng cũng giúp người dùng chủ động quản lý gói cước và tiếp nhận hỗ trợ từ nhà mạng.

## Hồ sơ cần chuẩn bị

Tùy quy trình và loại thuê bao, khách hàng thường cần giấy tờ tùy thân còn hiệu lực cùng thông tin liên hệ. Ảnh giấy tờ phải rõ, không bị lóa và không che góc. Ảnh chân dung cần đủ sáng, thể hiện rõ khuôn mặt. Không nên gửi dữ liệu nhạy cảm qua tài khoản mạng xã hội cá nhân không được xác minh.

- Căn cước hoặc giấy tờ nhận diện hợp lệ.
- Ảnh chân dung theo hướng dẫn xác thực.
- Địa chỉ nhận SIM và số liên hệ dự phòng.
- Thông tin gói cước, hình thức trả trước hoặc trả sau.
- Mã đơn hàng để đối soát khi cần hỗ trợ.

## Quy trình mua và đăng ký trực tuyến

Đầu tiên, chọn số và kiểm tra trạng thái còn hàng. Tiếp theo, xác nhận giá SIM, phí gói, thời gian cam kết và phương thức giao. Sau khi đặt hàng, nhân viên có thể liên hệ để xác thực thông tin và hướng dẫn đăng ký. Chỉ hoàn tất thanh toán trên trang có địa chỉ rõ ràng và cổng thanh toán hợp lệ.

Khi nhận SIM vật lý, hãy đối chiếu số thuê bao, bao bì và thông tin đơn hàng trước khi kích hoạt. Với eSIM, mã QR kích hoạt phải được bảo mật tương tự mật khẩu vì có thể chỉ sử dụng một lần hoặc gắn với một thiết bị.

## Cách bảo vệ dữ liệu cá nhân

Không công khai ảnh căn cước trong nhóm chat hoặc gửi cho người không có trách nhiệm xử lý hồ sơ. Nếu phải tải ảnh lên hệ thống, hãy kiểm tra tên miền, chính sách bảo mật và thông tin đơn vị vận hành. Không cung cấp mã OTP, mật khẩu ngân hàng hoặc mã xác thực ví điện tử cho nhân viên tư vấn.

### Dấu hiệu cần dừng giao dịch

- Người bán yêu cầu chuyển tiền vào tài khoản không liên quan nhưng không giải thích.
- Giá thấp bất thường và thúc giục thanh toán ngay.
- Không cung cấp mã đơn hàng, hóa đơn hoặc kênh hỗ trợ.
- Yêu cầu đọc mã OTP của ngân hàng hoặc dịch vụ cá nhân.
- Không cho kiểm tra điều kiện gói cước trước khi xác nhận.

## Kiểm tra sau khi kích hoạt

Sau khi SIM hoạt động, kiểm tra khả năng nghe gọi, nhắn tin, truy cập dữ liệu và thông tin gói. Lưu lại mã đơn hàng, biên nhận thanh toán và kênh hỗ trợ. Đăng nhập ứng dụng quản lý chính thức để theo dõi dung lượng, thời hạn và các dịch vụ đang đăng ký.

Nếu thông tin hiển thị chưa đúng, liên hệ kênh hỗ trợ chính thức sớm nhất có thể. Không tiếp tục sử dụng trong thời gian dài với suy nghĩ rằng thông tin sẽ tự động được cập nhật.

## Trường hợp mua SIM cho doanh nghiệp

Doanh nghiệp cần xác định người quản lý bộ số, quy trình bàn giao khi nhân sự nghỉ việc và quyền truy cập các tài khoản gắn với thuê bao. Nên lập danh sách số, người sử dụng, gói cước, chi phí và ngày đối soát. Bộ số đẹp chỉ thực sự hiệu quả khi được quản trị như một tài sản vận hành.

## Danh sách kiểm tra trước khi hoàn tất đơn

- Đúng số điện thoại và đúng loại SIM đã chọn.
- Giá mua, phí tháng và khuyến mại hiển thị rõ.
- Người nhận và người đứng tên thuê bao đã được xác định.
- Kênh gửi hồ sơ có bảo mật và có thể truy vết.
- Có mã đơn hàng, chính sách hỗ trợ và thời gian dự kiến.

## Kết luận

Đăng ký chính chủ không chỉ là thủ tục mà còn là bước bảo vệ quyền sử dụng số điện thoại. Một quy trình tốt phải minh bạch từ lựa chọn sản phẩm, xác thực, thanh toán đến kích hoạt. Viettel SIM Store lưu trạng thái đơn hàng và hỗ trợ người mua đối soát từng bước, đồng thời khuyến nghị khách hàng không chia sẻ OTP hoặc thông tin đăng nhập cho bất kỳ ai.
CONTENT,
            ],
            [
                'title' => 'Ý nghĩa các đuôi số Thần Tài, Lộc Phát, Ông Địa',
                'category' => 'sim-so-dep',
                'excerpt' => 'Giải mã nguồn gốc cách gọi 39, 79, 68, 86, 38 và 78, đồng thời hướng dẫn đánh giá một dãy số theo tính dễ nhớ và mục tiêu sử dụng.',
                'featured' => true,
                'content' => <<<'CONTENT'
Các tên gọi như Thần Tài, Lộc Phát hay Ông Địa hình thành từ cách đọc Hán Việt, quan niệm dân gian và thói quen của thị trường SIM số đẹp. Đây là lớp ý nghĩa văn hóa tạo cảm xúc cho người sử dụng, không phải bằng chứng về khả năng mang lại kết quả tài chính.

## Đuôi 39 và 79: cách gọi Thần Tài

Trong cộng đồng yêu số đẹp, 39 thường được gọi là Thần Tài nhỏ và 79 là Thần Tài lớn. Hai bộ số có nhịp đọc rõ, ngắn và dễ kết hợp với cấu trúc lặp. Khi xuất hiện ở cuối dãy, chúng tạo điểm nhấn thuận tiện cho việc giới thiệu số qua điện thoại.

Một SIM có 39 hoặc 79 chưa chắc dễ nhớ nếu toàn bộ phần trước quá rời rạc. Hãy đọc cả mười chữ số, tìm nhịp lặp và xem bộ số có đứng ở vị trí dễ nhận biết không.

## Đuôi 68 và 86: Lộc Phát và Phát Lộc

Số 6 thường được liên tưởng đến “lộc”, số 8 liên tưởng đến “phát”. Vì vậy 68 và 86 được nhiều người kinh doanh quan tâm. Các cấu trúc 6868, 8686 hoặc kết hợp với cặp lặp có độ nhận diện cao hơn nhưng giá cũng có thể tăng đáng kể.

- 68: thường được gọi là Lộc Phát.
- 86: thường được gọi là Phát Lộc.
- 6868: nhịp kép, dễ đọc và dễ ghi nhớ.
- 8686: cấu trúc đảo, tạo cảm giác cân đối.

## Đuôi 38 và 78: cách gọi Ông Địa

38 và 78 thường được gắn với tên gọi Ông Địa trong quan niệm dân gian. Nhóm số này được một số khách hàng trong lĩnh vực bất động sản, xây dựng hoặc kinh doanh địa phương yêu thích. Ý nghĩa thực tế nhất vẫn nằm ở khả năng tạo câu chuyện và giúp người khác nhớ số.

## Không nên chỉ nhìn bốn số cuối

Đầu số ảnh hưởng đến độ quen thuộc; phần giữa quyết định nhịp chuyển; phần cuối tạo điểm nhấn. Một dãy cân đối thường có mối liên hệ giữa các nhóm, chẳng hạn lặp cặp, tiến đều hoặc đối xứng. Nếu chỉ mua phần đuôi đẹp nhưng toàn dãy khó đọc, hiệu quả nhận diện có thể không cao.

### Bài kiểm tra ghi nhớ đơn giản

Đọc số cho một người khác với tốc độ bình thường và không nhắc lại. Sau năm phút, hỏi họ còn nhớ được bao nhiêu chữ số. Bài kiểm tra này phản ánh giá trị sử dụng tốt hơn nhiều bảng chấm điểm tự động.

## Chọn dạng số theo mục tiêu

Người xây dựng thương hiệu cá nhân nên ưu tiên nhịp đọc và cấu trúc gắn với tên hoặc lĩnh vực. Doanh nghiệp có thể chọn bộ số có cùng đầu, cùng phần giữa hoặc cùng cách kết thúc để tạo hệ thống. Người dùng cá nhân có thể kết hợp ngày sinh nhưng cần tránh công khai quá nhiều dữ liệu định danh.

## Khoảng giá và tính thanh khoản

Giá SIM số đẹp phụ thuộc độ hiếm, đầu số, cấu trúc, gói cước và nhu cầu thị trường. Không nên mặc định mọi số có cặp 68 đều có giá trị cao. Hãy so sánh các số cùng dạng, cùng đầu số và cùng loại thuê bao. Đặc biệt, cần xác nhận giá đã bao gồm những khoản nào.

## Lưu ý về phong thủy và quảng cáo

Không có dãy số nào bảo đảm mang lại tài lộc. Những tuyên bố tuyệt đối nên được xem xét thận trọng. Đơn vị tư vấn chuyên nghiệp cần phân biệt rõ ý nghĩa dân gian, phân tích cấu trúc và thông tin dịch vụ thực tế.

## Kết luận

Thần Tài, Lộc Phát và Ông Địa là những cách gọi giàu tính văn hóa, giúp người dùng tìm được dãy số có câu chuyện riêng. Hãy chọn bằng cả cảm xúc và tiêu chí thực tế: dễ nhớ, hợp ngân sách, chính chủ, gói cước rõ ràng và phù hợp mục tiêu sử dụng lâu dài.
CONTENT,
            ],
            [
                'title' => 'SIM số đẹp trong kinh doanh: khoản đầu tư nhận diện hay chi phí cảm tính?',
                'category' => 'kinh-doanh',
                'excerpt' => 'Phân tích vai trò của số điện thoại trong thương hiệu, chăm sóc khách hàng và đo lường hiệu quả trước khi doanh nghiệp đầu tư.',
                'featured' => true,
                'content' => <<<'CONTENT'
Số điện thoại xuất hiện ở biển hiệu, website, quảng cáo, hợp đồng và kịch bản chăm sóc khách hàng. Một dãy số dễ nhớ có thể giảm ma sát khi khách hàng muốn liên hệ, nhưng không tự tạo ra doanh thu nếu trải nghiệm phía sau thiếu chuyên nghiệp. Doanh nghiệp nên đánh giá SIM số đẹp như một tài sản nhận diện có mục tiêu và chỉ số cụ thể.

## Khi nào số đẹp tạo ra giá trị?

Giá trị rõ nhất xuất hiện ở ngành có nhiều tương tác qua điện thoại: bán lẻ, tư vấn, vận chuyển, bất động sản, dịch vụ tài chính, sửa chữa và chăm sóc khách hàng. Khách nghe số trên radio, video hoặc từ nhân viên tư vấn chỉ có vài giây để ghi nhớ. Nhịp lặp và phần đuôi rõ ràng giúp giảm sai sót.

Với doanh nghiệp chủ yếu giao tiếp qua ứng dụng hoặc biểu mẫu, số đẹp có thể ít tác động hơn. Khi đó, ngân sách nên ưu tiên hệ thống tổng đài, tốc độ phản hồi và chất lượng dữ liệu khách hàng.

## Đừng mua số trước khi thiết kế luồng liên hệ

Hãy xác định số dùng cho tổng đài chung, bán hàng, hậu mãi hay từng chi nhánh. Một số duy nhất dễ truyền thông nhưng có thể gây quá tải. Bộ số phân vai rõ giúp vận hành tốt hơn nhưng cần quy tắc chuyển tiếp và đo lường thống nhất.

- Số tổng đài thương hiệu dùng trên các kênh quảng cáo.
- Số bán hàng gắn với hệ thống ghi nhận nguồn khách.
- Số chăm sóc sau mua tách khỏi kênh tiếp nhận mới.
- Số nội bộ hoặc thiết bị không cần đầu tư cấu trúc cao cấp.

## Cách tính hiệu quả thay vì chỉ nhìn giá mua

Doanh nghiệp có thể theo dõi tỷ lệ cuộc gọi đúng số, số cuộc gọi nhỡ, tỷ lệ khách nhớ số tổng đài, chi phí trên mỗi khách hàng và doanh thu qua kênh điện thoại. Nếu một số dễ nhớ giúp giảm chi phí truyền thông hoặc tăng tỷ lệ liên hệ, khoản đầu tư có cơ sở.

Giá mua ban đầu chỉ là một phần. Cần cộng phí gói, thiết bị tổng đài, nhân sự tiếp nhận, chi phí thay đổi nhận diện và rủi ro phụ thuộc vào một thuê bao duy nhất.

## Xây dựng bộ số cho đội ngũ

Một bộ số có chung đầu hoặc chung phần đuôi tạo cảm giác thống nhất. Tuy nhiên, doanh nghiệp phải quản lý quyền sở hữu và bàn giao. Không nên để số quan trọng đứng tên cá nhân mà không có quy trình. Khi nhân sự nghỉ việc, quyền truy cập tài khoản gắn với số cần được thu hồi và thay đổi an toàn.

## Kết hợp với CRM và chăm sóc khách hàng

Số điện thoại chỉ tạo ra trải nghiệm tốt khi được kết nối với lịch sử tương tác. CRM giúp nhân viên nhận biết khách hàng, đơn hàng, nhu cầu và lần hỗ trợ trước. Hệ thống thông báo cuộc gọi nhỡ, phân công người xử lý và đo thời gian phản hồi sẽ có tác động lớn hơn việc chỉ sở hữu một dãy số đẹp.

### Tiêu chí chọn giải pháp tích hợp

- Có API hoặc webhook để đồng bộ trạng thái.
- Phân quyền ai được xem và xuất dữ liệu cuộc gọi.
- Lưu nhật ký thao tác và lịch sử chăm sóc.
- Có cơ chế sao lưu, bảo mật và xử lý khi mất thiết bị.
- Đáp ứng quy trình xin phép khi gửi tin nhắn tiếp thị.

## Rủi ro cần kiểm soát

Định giá SIM số đẹp không hoàn toàn đồng nhất. Doanh nghiệp cần hóa đơn, thông tin nguồn gốc và điều kiện chuyển quyền sử dụng. Không nên mua dựa trên lời hứa tăng giá. Ngoài ra, việc công khai số tổng đài có thể dẫn đến cuộc gọi rác; cần chuẩn bị công cụ lọc và chính sách bảo vệ nhân sự.

## Một kế hoạch triển khai hợp lý

Đầu tiên, xác định vai trò của số trong hành trình khách hàng. Tiếp theo, chọn ba đến năm phương án cùng ngân sách và thử nghiệm khả năng ghi nhớ. Sau khi mua, cập nhật đồng bộ trên website, bản đồ, mạng xã hội, chữ ký email và tài liệu bán hàng. Cuối cùng, đo lường trong ít nhất một quý trước khi kết luận hiệu quả.

## Kết luận

SIM số đẹp có thể là khoản đầu tư nhận diện nếu gắn với chiến lược thương hiệu và hệ thống vận hành. Nó trở thành chi phí cảm tính khi doanh nghiệp mua vì xu hướng nhưng không có mục tiêu, quy trình hoặc chỉ số. Hãy bắt đầu bằng nhu cầu thật, chọn số minh bạch và xây dựng trải nghiệm chăm sóc xứng đáng với hình ảnh mà dãy số đại diện.
CONTENT,
            ],
            [
                'title' => 'eSIM là gì? Hướng dẫn chuyển đổi và sử dụng trên nhiều thiết bị',
                'category' => 'cong-nghe',
                'excerpt' => 'Tìm hiểu ưu điểm, giới hạn, tính tương thích và các bước chuẩn bị trước khi chuyển từ SIM vật lý sang eSIM.',
                'featured' => false,
                'content' => <<<'CONTENT'
eSIM là thành phần thuê bao được tích hợp trong thiết bị và kích hoạt bằng hồ sơ điện tử thay vì lắp thẻ nhựa truyền thống. Công nghệ này giúp người dùng quản lý nhiều gói thuê bao thuận tiện hơn, nhưng vẫn cần kiểm tra khả năng tương thích và quy trình bảo mật trước khi chuyển đổi.

## eSIM khác SIM vật lý ở điểm nào?

SIM vật lý có thể tháo và chuyển nhanh giữa các thiết bị. eSIM được tải vào bộ nhớ bảo mật của máy bằng mã kích hoạt hoặc ứng dụng nhà mạng. Việc đổi thiết bị vì thế có thể cần cấp lại hồ sơ eSIM. Chất lượng sóng và tốc độ không mặc định cao hơn chỉ vì sử dụng eSIM; chúng phụ thuộc mạng, thiết bị và gói cước.

## Lợi ích nổi bật

eSIM giải phóng khay SIM, phù hợp điện thoại mỏng, đồng hồ thông minh và người dùng cần hai thuê bao. Khi đi công tác, người dùng có thể giữ số chính và bổ sung gói dung lượng khác nếu thiết bị hỗ trợ. Việc kích hoạt từ xa cũng giảm thời gian chờ giao SIM vật lý.

- Không lo làm mất hoặc gãy thẻ SIM.
- Dễ quản lý nhiều hồ sơ thuê bao trên thiết bị tương thích.
- Thuận tiện cho điện thoại hai SIM và thiết bị đeo.
- Giảm thao tác tháo lắp khi chuyển gói hoặc thêm thuê bao.

## Những giới hạn cần biết

Không phải thiết bị nào cũng hỗ trợ eSIM. Một mẫu máy có thể hỗ trợ ở thị trường này nhưng bị giới hạn ở thị trường khác. Số lượng hồ sơ lưu được và số eSIM hoạt động đồng thời cũng khác nhau. Khi máy hỏng, việc chuyển số sang thiết bị mới có thể cần hỗ trợ từ nhà mạng.

## Kiểm tra tương thích trước khi mua

Xem mã thiết bị, khu vực phân phối và thông tin trong phần cài đặt mạng di động. Đừng chỉ dựa vào tên thương mại của điện thoại. Với đồng hồ hoặc máy tính bảng, cần kiểm tra loại gói cước và khả năng dùng độc lập hay phải ghép với điện thoại.

## Quy trình kích hoạt an toàn

Kết nối Wi-Fi ổn định, mở phần thêm gói di động và quét mã được cung cấp qua kênh bảo mật. Không đăng ảnh mã QR lên mạng hoặc chuyển tiếp cho người khác. Sau khi kích hoạt, thử gọi, nhắn tin và truy cập dữ liệu trước khi xóa hồ sơ cũ.

### Khi đổi điện thoại

- Sao lưu dữ liệu và kiểm tra tài khoản đang gắn với số.
- Liên hệ kênh hỗ trợ để biết có cần cấp lại eSIM không.
- Không xóa hồ sơ trên máy cũ cho đến khi hiểu rõ quy trình chuyển.
- Kiểm tra số mặc định cho cuộc gọi, dữ liệu và iMessage hoặc dịch vụ tương tự.

## Dùng hai SIM sao cho hiệu quả?

Bạn có thể đặt một số cho công việc, một số cho cá nhân; hoặc dùng SIM chính để nghe gọi và eSIM cho dữ liệu. Hãy cấu hình số mặc định cho từng liên hệ và theo dõi biểu tượng mạng trước khi gọi. Khi ở nước ngoài, tắt chuyển vùng trên thuê bao không sử dụng để tránh phát sinh chi phí.

## Bảo mật eSIM

eSIM không loại bỏ hoàn toàn rủi ro chiếm đoạt thuê bao. Người dùng vẫn cần bảo vệ tài khoản nhà mạng, email, mã khóa thiết bị và các bước xác thực. Nếu mất máy, hãy khóa thiết bị từ xa và liên hệ nhà mạng. Không chia sẻ OTP hoặc mã cấp lại eSIM.

## Kết luận

eSIM phù hợp với người thích kích hoạt nhanh, dùng nhiều thuê bao hoặc thiết bị không có khay SIM. Trước khi chuyển đổi, cần kiểm tra đúng mã thiết bị, hiểu quy trình đổi máy và bảo vệ mã kích hoạt. Trên Viettel SIM Store, bạn có thể lọc riêng nhóm eSIM và xem gói dung lượng, phí tháng cùng trạng thái sản phẩm trước khi gửi yêu cầu kích hoạt.
CONTENT,
            ],
        ];

        foreach ($posts as $index => $post) {
            Post::create([
                'author_id' => $admin->id,
                'title' => $post['title'],
                'slug' => Str::slug($post['title']),
                'category' => $post['category'],
                'excerpt' => $post['excerpt'],
                'content' => $post['content'],
                'status' => 'published',
                'is_featured' => $post['featured'],
                'views' => 386 + $index * 137,
                'seo_title' => $post['title'],
                'seo_description' => $post['excerpt'],
                'published_at' => now()->subDays($index * 3 + 1),
            ]);
        }

        $promotions = [
            [
                'title' => 'Tuần lễ SIM Lộc Phát',
                'badge' => 'ƯU ĐÃI 10%',
                'description' => 'Giảm đến 10% cho bộ số có dạng Lộc Phát 68, 86, 6868 và 8686 trong kho tuyển chọn.',
                'discount_type' => 'percent', 'discount_value' => 10, 'coupon_code' => 'LOCPHAT10',
                'target_type' => 'pattern', 'target_value' => 'Lộc phát', 'minimum_tier_slug' => null,
                'rules' => [
                    'details' => ['Áp dụng cho SIM có nhãn Lộc phát và trạng thái sẵn sàng.', 'Giảm tối đa 1.000.000₫ trên một đơn hàng.', 'Mỗi khách hàng sử dụng một lần trong thời gian chương trình.', 'Không cộng dồn với mã giảm giá khác.'],
                    'benefits' => ['Giảm trực tiếp đến 10%', 'Miễn phí giao hàng toàn quốc', 'Tư vấn chọn gói và đăng ký chính chủ'],
                    'faqs' => [['Mã có áp dụng cho mọi đầu số không?', 'Có, miễn sản phẩm được gắn dạng số Lộc phát và đang nằm trong danh sách áp dụng.'], ['Tôi có thể giữ số trước rồi nhập mã sau không?', 'Bạn có thể thêm SIM vào giỏ và nhập mã trong thời gian giữ số trước khi thanh toán.'], ['Ưu đãi có áp dụng cho eSIM không?', 'Có nếu eSIM được gắn đúng dạng số và đáp ứng các điều kiện còn lại.']],
                ],
            ],
            [
                'title' => 'Đặc quyền hội viên Vàng',
                'badge' => 'HỘI VIÊN VÀNG',
                'description' => 'Tặng ưu đãi 500.000₫, miễn phí vận chuyển và hỗ trợ ưu tiên cho thành viên từ hạng Vàng.',
                'discount_type' => 'fixed', 'discount_value' => 500000, 'coupon_code' => 'VIP500',
                'target_type' => 'all', 'target_value' => null, 'minimum_tier_slug' => 'gold',
                'rules' => [
                    'details' => ['Tài khoản cần đăng nhập và đạt hạng Vàng hoặc VIP Kim cương.', 'Đơn hàng tối thiểu 3.000.000₫.', 'Hạng thành viên được xác định tại thời điểm thanh toán.', 'Không chuyển nhượng quyền lợi giữa các tài khoản.'],
                    'benefits' => ['Giảm ngay 500.000₫', 'Miễn phí vận chuyển', 'Ưu tiên giữ số và chăm sóc riêng'],
                    'faqs' => [['Làm sao biết hạng thành viên của tôi?', 'Đăng nhập và mở trang tài khoản để xem hạng, điểm và chi tiêu tích lũy.'], ['Nếu đơn bị hủy, mã có dùng lại được không?', 'Hệ thống sẽ hoàn quyền sử dụng sau khi đơn hủy được xác nhận.'], ['Thành viên Bạc có tham gia được không?', 'Chương trình này dành từ hạng Vàng; thành viên Bạc có thể sử dụng các ưu đãi công khai khác.']],
                ],
            ],
            [
                'title' => 'Combo SIM 5G siêu tốc',
                'badge' => 'TẶNG DUNG LƯỢNG',
                'description' => 'Tặng thêm dung lượng tốc độ cao trong ba tháng đầu cho nhóm SIM dữ liệu 5G đủ điều kiện.',
                'discount_type' => 'gift', 'discount_value' => 0, 'coupon_code' => null,
                'target_type' => 'sim_type', 'target_value' => 'data', 'minimum_tier_slug' => null,
                'rules' => [
                    'details' => ['Áp dụng cho sản phẩm SIM dữ liệu 5G có hiển thị nhãn chương trình.', 'Thuê bao cần kích hoạt thành công trong thời gian quy định.', 'Dung lượng tặng thêm không được chuyển sang thuê bao khác.', 'Chi tiết chu kỳ được xác nhận trước khi hoàn tất đơn.'],
                    'benefits' => ['Dung lượng tốc độ cao trong 3 tháng', 'Hỗ trợ cấu hình thiết bị', 'Theo dõi dung lượng minh bạch'],
                    'faqs' => [['Có cần nhập mã không?', 'Không. Hệ thống nhận diện sản phẩm và áp dụng quyền lợi tự động.'], ['Dung lượng có được cộng dồn sang tháng sau không?', 'Dung lượng ưu đãi tuân theo chu kỳ của gói và không mặc định cộng dồn.'], ['Điện thoại 4G có dùng được không?', 'Thuê bao vẫn có thể hoạt động theo khả năng của thiết bị, nhưng để trải nghiệm 5G cần máy tương thích và vùng phủ phù hợp.']],
                ],
            ],
            [
                'title' => 'eSIM trực tuyến - Kích hoạt không chờ đợi',
                'badge' => 'KÍCH HOẠT NHANH',
                'description' => 'Miễn phí hỗ trợ chuyển đổi eSIM và hướng dẫn kích hoạt từ xa cho thiết bị tương thích.',
                'discount_type' => 'gift', 'discount_value' => 0, 'coupon_code' => 'ESIMNOW',
                'target_type' => 'sim_type', 'target_value' => 'esim', 'minimum_tier_slug' => null,
                'rules' => [
                    'details' => ['Khách hàng tự kiểm tra thiết bị hỗ trợ eSIM trước khi đăng ký.', 'Mã kích hoạt được gửi qua kênh bảo mật sau khi xác thực.', 'Không chia sẻ hoặc đăng công khai mã QR eSIM.', 'Phí gói cước và giá SIM vẫn áp dụng theo sản phẩm đã chọn.'],
                    'benefits' => ['Không cần chờ giao SIM vật lý', 'Hướng dẫn kích hoạt từng bước', 'Hỗ trợ kiểm tra tương thích'],
                    'faqs' => [['Máy xách tay có dùng được không?', 'Khả năng hỗ trợ phụ thuộc mã máy và thị trường phân phối; chuyên viên sẽ hỗ trợ kiểm tra.'], ['Có thể quét lại mã QR nhiều lần không?', 'Tùy hồ sơ eSIM, mã có thể chỉ dùng một lần. Hãy liên hệ hỗ trợ khi đổi máy.'], ['Tôi có giữ SIM vật lý cũ không?', 'Quy trình phụ thuộc hình thức đăng ký mới hay chuyển đổi; thông tin sẽ được xác nhận trước khi xử lý.']],
                ],
            ],
            [
                'title' => 'Săn số Thần Tài - Nhận quà cuối năm',
                'badge' => 'QUÀ TẶNG ĐẶC BIỆT',
                'description' => 'Nhận bộ quà tặng chăm sóc thuê bao khi mua SIM có đuôi 39 hoặc 79 từ danh sách chương trình.',
                'discount_type' => 'gift', 'discount_value' => 0, 'coupon_code' => 'THANTAI79',
                'target_type' => 'pattern', 'target_value' => 'Thần tài', 'minimum_tier_slug' => null,
                'rules' => [
                    'details' => ['Áp dụng cho SIM dạng Thần tài có giá từ 1.500.000₫.', 'Quà tặng được gửi cùng đơn hoặc quy đổi theo danh mục tại thời điểm mua.', 'Số lượng quà có giới hạn.', 'Không quy đổi quà tặng thành tiền mặt.'],
                    'benefits' => ['Quà tặng chăm sóc thuê bao', 'Miễn phí tư vấn ý nghĩa dãy số', 'Giao hàng và đối soát tận nơi'],
                    'faqs' => [['Quà tặng gồm những gì?', 'Danh mục quà được hiển thị và xác nhận tại bước đặt hàng tùy thời điểm.'], ['Có thể chọn quà không?', 'Bạn có thể chọn trong danh mục còn hàng nếu chương trình cho phép.'], ['Mua hai SIM có nhận hai quà không?', 'Quyền lợi được tính theo từng sản phẩm đủ điều kiện, trong giới hạn chương trình.']],
                ],
            ],
            [
                'title' => 'Ưu đãi khách hàng mới - Kết nối đầu tiên',
                'badge' => 'KHÁCH HÀNG MỚI',
                'description' => 'Giảm 150.000₫ cho đơn SIM đầu tiên và tặng điểm thành viên sau khi hoàn tất thanh toán.',
                'discount_type' => 'fixed', 'discount_value' => 150000, 'coupon_code' => 'WELCOME150',
                'target_type' => 'all', 'target_value' => null, 'minimum_tier_slug' => null,
                'rules' => [
                    'details' => ['Dành cho tài khoản chưa có đơn hàng hoàn tất.', 'Đơn hàng tối thiểu 1.000.000₫.', 'Mỗi số điện thoại và tài khoản chỉ nhận ưu đãi một lần.', 'Điểm thưởng được cộng sau khi đơn chuyển sang hoàn tất.'],
                    'benefits' => ['Giảm ngay 150.000₫', 'Nhận điểm thành viên đầu tiên', 'Theo dõi đơn và hỗ trợ sau mua'],
                    'faqs' => [['Khách vãng lai có dùng được không?', 'Bạn cần tạo hoặc đăng nhập tài khoản để hệ thống xác định đơn đầu tiên và cộng điểm.'], ['Tôi đã từng hủy đơn thì có dùng được không?', 'Có thể, nếu tài khoản chưa có đơn hoàn tất và vẫn đáp ứng điều kiện chống lạm dụng.'], ['Mã áp dụng cùng quyền lợi thành viên không?', 'Quyền lợi tích điểm vẫn được ghi nhận; việc cộng dồn giảm giá phụ thuộc chính sách tại bước thanh toán.']],
                ],
            ],
        ];

        foreach ($promotions as $index => $promotion) {
            Promotion::create([
                'title' => $promotion['title'],
                'slug' => Str::slug($promotion['title']),
                'badge' => $promotion['badge'],
                'description' => $promotion['description'],
                'discount_type' => $promotion['discount_type'],
                'discount_value' => $promotion['discount_value'],
                'coupon_code' => $promotion['coupon_code'],
                'target_type' => $promotion['target_type'],
                'target_value' => $promotion['target_value'],
                'minimum_tier_slug' => $promotion['minimum_tier_slug'],
                'rules' => $promotion['rules'],
                'starts_at' => now()->subDays(10 - $index),
                'ends_at' => now()->addDays(30 + $index * 12),
                'is_featured' => $index < 4,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
        foreach ([
            ['announcement', 'Thanh thông báo', 'Mua SIM trực tuyến - giao tận nơi', 'Miễn phí giao hàng với đơn từ 1 triệu đồng', 1],
            ['banner', 'Biểu ngữ chiến dịch', 'Săn số đẹp - Đón tài lộc', 'Hàng nghìn số phong thủy tuyển chọn, giữ số tức thời.', 2],
            ['features', 'Cam kết dịch vụ', 'An tâm chọn số cùng Viettel SIM Store', 'Chính chủ · Minh bạch · Bảo mật · Hỗ trợ tận tâm', 3],
        ] as $section) {
            PageSection::create(['page' => 'home', 'type' => $section[0], 'name' => $section[1], 'title' => $section[2], 'subtitle' => $section[3], 'content' => ['text' => $section[3]], 'audience' => 'all', 'sort_order' => $section[4], 'is_active' => true]);
        }
        $conversation = SupportConversation::create(['uuid' => Str::uuid(), 'user_id' => $customers->first()->id, 'assigned_to' => $employees->last()->id, 'subject' => 'Tư vấn chọn SIM Lộc Phát', 'customer_name' => $customers->first()->name, 'customer_email' => $customers->first()->email, 'customer_phone' => $customers->first()->phone, 'channel' => 'web', 'status' => 'open', 'priority' => 'high', 'last_message_at' => now()]);
        $conversation->messages()->create(['user_id' => $customers->first()->id, 'sender_type' => 'customer', 'message' => 'Tôi muốn tìm số đuôi 6868 trong ngân sách dưới 5 triệu.']);
        $conversation->messages()->create(['user_id' => $employees->last()->id, 'sender_type' => 'staff', 'message' => 'Chào anh/chị, em đã lọc một số lựa chọn phù hợp và sẽ gửi ngay trong ít phút.']);

        $extraSettings = ['site_tagline' => 'Số đẹp nâng tầm kết nối', 'working_hours' => '08:00–22:00, từ thứ Hai đến Chủ nhật', 'points_per_10000' => '1', 'points_expiry_months' => '24', 'birthday_bonus_points' => '200', 'seo_title' => 'Viettel SIM Store - SIM số đẹp chính chủ', 'seo_description' => 'Kho SIM Viettel số đẹp, 5G, trả trước và trả sau.', 'zalo_oa_url' => 'https://zalo.me/18008098', 'facebook_page_url' => 'https://facebook.com/vietteltelecom', 'messenger_url' => 'https://m.me/vietteltelecom', 'sms_provider' => 'Viettel Brandname', 'login_attempts' => '5', 'session_timeout_minutes' => '120'];
        foreach ($extraSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['group' => 'general', 'value' => $value, 'type' => is_numeric($value) ? 'integer' : 'string', 'is_public' => true]);
        }
    }
}
