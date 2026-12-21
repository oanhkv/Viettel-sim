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
use App\Models\InventoryTransaction;
use App\Models\MembershipTier;
use App\Models\Order;
use App\Models\PageSection;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Promotion;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Sim;
use App\Models\SupportConversation;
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
        $employees = collect([
            ['NV0003', 'Lê Minh Bán Hàng', 'sales@viettel-sim.vn', '0961000003', UserRole::Sales, 'Kinh doanh', 'Nhân viên bán hàng'],
            ['NV0004', 'Phạm Thu Kho Vận', 'warehouse@viettel-sim.vn', '0961000004', UserRole::Warehouse, 'Kho vận', 'Nhân viên kho'],
            ['NV0005', 'Võ Anh Marketing', 'marketing@viettel-sim.vn', '0961000005', UserRole::Sales, 'Marketing', 'Chuyên viên marketing'],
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
            'name' => 'Nguyễn Khánh Hàng',
            'email' => 'customer@viettel-sim.vn',
            'phone' => '0961000010',
            'password' => 'Customer@123',
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);
        $customers = User::factory()->count(11)->create()->prepend($demoCustomer);
        $this->seedRolesAndPermissions($admin, $manager, $employees, $customers);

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

        $this->seedExperienceData($admin, $employees, $customers);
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
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::create(['name' => ($labels[$action] ?? ucfirst($action)).' '.ucfirst($module), 'slug' => $module.'.'.$action, 'module' => $module, 'description' => 'Quyền '.$action.' module '.$module]);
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
            ['Marketing', 'marketing', 'Tin tức, khuyến mại và nội dung trang bán hàng'],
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

        foreach ([
            ['Bí quyết chọn SIM phong thủy hợp mệnh năm 2027', 'phong-thuy', 'Chọn dãy số cân bằng âm dương, ngũ hành và phù hợp mục tiêu công việc.', true],
            ['Viettel mở rộng vùng phủ sóng 5G tốc độ cao', 'cong-nghe', 'Trải nghiệm kết nối thế hệ mới với các gói data linh hoạt.', true],
            ['Hướng dẫn đăng ký SIM chính chủ an toàn', 'huong-dan', 'Các bước chuẩn bị giấy tờ và xác thực thuê bao nhanh chóng.', false],
            ['Ý nghĩa các đuôi số Thần Tài, Lộc Phát, Ông Địa', 'sim-so-dep', 'Giải mã những bộ số được khách hàng yêu thích nhất.', true],
        ] as $index => $post) {
            Post::create(['author_id' => $admin->id, 'title' => $post[0], 'slug' => Str::slug($post[0]), 'category' => $post[1], 'excerpt' => $post[2], 'content' => $post[2]."\n\nViettel SIM Store cung cấp dữ liệu minh bạch, tư vấn theo nhu cầu và hỗ trợ đăng ký chính chủ trên toàn quốc.", 'status' => 'published', 'is_featured' => $post[3], 'views' => 120 + $index * 47, 'seo_title' => $post[0], 'seo_description' => $post[2], 'published_at' => now()->subDays($index * 4 + 1)]);
        }
        foreach ([
            ['Tuần lễ SIM Lộc Phát', 'ƯU ĐÃI 10%', 'Giảm đến 10% cho bộ số đuôi 68, 86 và 6868.', 'percent', 10, 'LOCPhat10', 'pattern', 'Lộc phát', null],
            ['Đặc quyền hội viên Vàng', 'VIP MEMBER', 'Giảm thêm 500.000₫ và miễn phí vận chuyển toàn quốc.', 'fixed', 500000, 'VIP500', 'all', null, 'gold'],
            ['Combo SIM 5G siêu tốc', 'TẶNG DATA', 'Tặng thêm dung lượng tốc độ cao trong 3 tháng đầu.', 'gift', 0, null, 'sim_type', 'data', null],
        ] as $index => $promo) {
            Promotion::create(['title' => $promo[0], 'slug' => Str::slug($promo[0]), 'badge' => $promo[1], 'description' => $promo[2], 'discount_type' => $promo[3], 'discount_value' => $promo[4], 'coupon_code' => $promo[5], 'target_type' => $promo[6], 'target_value' => $promo[7], 'minimum_tier_slug' => $promo[8], 'rules' => ['details' => ['Áp dụng trong thời gian chương trình', 'Không quy đổi thành tiền mặt']], 'starts_at' => now()->subWeek(), 'ends_at' => now()->addMonths(2), 'is_featured' => true, 'is_active' => true, 'sort_order' => $index + 1]);
        }
        foreach ([
            ['announcement', 'Thanh thông báo', 'Mua SIM online - giao tận nơi', 'Miễn phí giao hàng đơn từ 1 triệu', 1],
            ['banner', 'Banner chiến dịch', 'Săn số đẹp - Đón tài lộc', 'Hàng nghìn số phong thủy tuyển chọn, giữ số tức thời.', 2],
            ['features', 'Cam kết dịch vụ', 'An tâm chọn số cùng Viettel SIM Store', 'Chính chủ · Minh bạch · Bảo mật · Hỗ trợ tận tâm', 3],
        ] as $section) {
            PageSection::create(['page' => 'home', 'type' => $section[0], 'name' => $section[1], 'title' => $section[2], 'subtitle' => $section[3], 'content' => ['text' => $section[3]], 'audience' => 'all', 'sort_order' => $section[4], 'is_active' => true]);
        }
        $conversation = SupportConversation::create(['uuid' => Str::uuid(), 'user_id' => $customers->first()->id, 'assigned_to' => $employees->last()->id, 'subject' => 'Tư vấn chọn SIM Lộc Phát', 'customer_name' => $customers->first()->name, 'customer_email' => $customers->first()->email, 'customer_phone' => $customers->first()->phone, 'channel' => 'web', 'status' => 'open', 'priority' => 'high', 'last_message_at' => now()]);
        $conversation->messages()->create(['user_id' => $customers->first()->id, 'sender_type' => 'customer', 'message' => 'Tôi muốn tìm số đuôi 6868 trong ngân sách dưới 5 triệu.']);
        $conversation->messages()->create(['user_id' => $employees->last()->id, 'sender_type' => 'staff', 'message' => 'Chào anh/chị, em đã lọc một số lựa chọn phù hợp và sẽ gửi ngay trong ít phút.']);

        $extraSettings = ['site_tagline' => 'Số đẹp nâng tầm kết nối', 'working_hours' => '08:00 - 22:00, Thứ 2 - Chủ nhật', 'points_per_10000' => '1', 'points_expiry_months' => '24', 'birthday_bonus_points' => '200', 'seo_title' => 'Viettel SIM Store - SIM số đẹp chính chủ', 'seo_description' => 'Kho SIM Viettel số đẹp, 5G, trả trước và trả sau.', 'zalo_oa_url' => 'https://zalo.me/18008098', 'facebook_page_url' => 'https://facebook.com/vietteltelecom', 'messenger_url' => 'https://m.me/vietteltelecom', 'sms_provider' => 'Viettel Brandname', 'login_attempts' => '5', 'session_timeout_minutes' => '120'];
        foreach ($extraSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['group' => 'general', 'value' => $value, 'type' => is_numeric($value) ? 'integer' : 'string', 'is_public' => true]);
        }
    }
}
