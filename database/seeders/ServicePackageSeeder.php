<?php

namespace Database\Seeders;

use App\Enums\SimType;
use App\Models\ServicePackage;
use App\Models\Sim;
use Illuminate\Database\Seeder;

class ServicePackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = collect($this->packages())->mapWithKeys(function (array $data): array {
            $package = ServicePackage::query()->updateOrCreate(
                ['code' => $data['code']],
                $data,
            );

            return [$package->code => $package];
        });

        $packageCodesByType = [
            SimType::Prepaid->value => ['V120B', 'MXH120', '5G150'],
            SimType::Postpaid->value => ['N400', 'V200B', 'V160B'],
            SimType::Data->value => ['SD90', 'DATA90', '5G180'],
            SimType::Esim->value => ['ESIM150', '5G150', 'V120B'],
        ];

        Sim::query()
            ->whereNull('service_package_id')
            ->orderBy('id')
            ->each(function (Sim $sim) use ($packages, $packageCodesByType): void {
                $codes = $packageCodesByType[$sim->sim_type->value] ?? $packageCodesByType[SimType::Prepaid->value];
                $package = $packages[$codes[($sim->id - 1) % count($codes)]];

                $sim->update([
                    'service_package_id' => $package->id,
                    'package_name' => $package->code,
                    'data_allowance' => $package->data_benefit,
                    'voice_minutes' => $this->numericMinutes($package->offnet_benefit),
                    'sms_allowance' => $this->numericMinutes($package->sms_benefit),
                    'commitment_months' => $package->commitment_months,
                    'monthly_fee' => $package->price,
                ]);
            });
    }

    /** @return array<int, array<string, mixed>> */
    private function packages(): array
    {
        return [
            [
                'code' => 'N400',
                'name' => 'Gói ưu tiên N400',
                'eligible_sim_type' => SimType::Postpaid->value,
                'price' => 400000,
                'billing_cycle' => 'month',
                'cycle_label' => 'Tháng',
                'data_benefit' => '17GB/ngày',
                'onnet_benefit' => 'Miễn phí 60 phút đầu tiên của mỗi cuộc gọi nội mạng',
                'offnet_benefit' => '300 phút gọi ngoại mạng/tháng',
                'sms_benefit' => '200 SMS trong nước/tháng',
                'utilities' => ['TV360 Basic', 'MCA'],
                'free_data_apps' => ['Facebook', 'YouTube', 'TikTok', 'Spotify'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 100000,
                'commitment_months' => 12,
                'policy_items' => [
                    'Mỗi chu kỳ có 17GB tốc độ cao/ngày; dung lượng trong ngày không bảo lưu sang ngày kế tiếp.',
                    'Miễn phí 60 phút đầu của từng cuộc gọi nội mạng và cộng 300 phút gọi ngoại mạng trong tháng.',
                    'Tặng 200 SMS trong nước, TV360 Basic, dịch vụ báo cuộc gọi nhỡ MCA và dung lượng truy cập các ứng dụng đi kèm theo hạn mức.',
                    'Khi hết ưu đãi thoại hoặc dữ liệu, cước phát sinh được tính theo quy định hiện hành của nhà mạng.',
                ],
                'usage_instructions' => [
                    'Cam kết cước tối thiểu 100.000 đồng/tháng trong 12 tháng tính từ tháng liền kề tháng hòa mạng.',
                    'Nếu cước phát sinh thấp hơn cước cam kết, khách hàng thanh toán theo mức cam kết; nếu cao hơn, thanh toán theo mức thực tế.',
                    'Thuê bao trả sau cam kết duy trì dịch vụ 12 tháng kể từ ngày hòa mạng.',
                ],
                'priority_privileges' => [
                    'Voucher dịch vụ sân bay theo chương trình Viettel Privilege từng thời kỳ.',
                    'Tổng đài chăm sóc khách hàng ưu tiên 24/7.',
                    'Nhân đôi điểm tích lũy Viettel++ trong thời gian áp dụng.',
                ],
                'renewal_instruction' => 'Hệ thống tự động gia hạn mỗi tháng với mức phí 400.000đ khi thuê bao đủ điều kiện duy trì.',
                'balance_check_instruction' => 'Soạn KTLL gửi 195 để kiểm tra phút gọi; soạn KTTK gửi 191 để kiểm tra dung lượng.',
                'activation_note' => 'Nhân viên xác nhận hồ sơ trả sau và điều kiện ưu đãi trước khi kích hoạt.',
                'is_active' => true,
            ],
            [
                'code' => 'V200B',
                'name' => 'Gói thoại và dữ liệu V200B',
                'eligible_sim_type' => SimType::Postpaid->value,
                'price' => 200000,
                'billing_cycle' => 'month',
                'cycle_label' => 'Tháng',
                'data_benefit' => '8GB/ngày',
                'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 20 phút',
                'offnet_benefit' => '150 phút gọi ngoại mạng/tháng',
                'sms_benefit' => '100 SMS trong nước/tháng',
                'utilities' => ['TV360 Basic', 'MCA'],
                'free_data_apps' => ['TikTok', 'Facebook'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 200000,
                'commitment_months' => 12,
                'policy_items' => [
                    'Cấp 8GB dữ liệu tốc độ cao mỗi ngày trong chu kỳ.',
                    'Ưu đãi nội mạng áp dụng cho từng cuộc gọi có thời lượng dưới 20 phút.',
                    'Dữ liệu miễn phí ứng dụng được áp dụng theo hạn mức và chính sách tại thời điểm kích hoạt.',
                ],
                'usage_instructions' => [
                    'Duy trì mức cước tối thiểu 200.000 đồng/tháng trong thời gian cam kết.',
                    'Bật dữ liệu di động 5G/4G trên thiết bị và khởi động lại máy sau khi nhận thông báo kích hoạt.',
                    'Theo dõi tiêu dùng trên ứng dụng My Viettel để tránh phát sinh ngoài gói.',
                ],
                'priority_privileges' => ['Ưu tiên tiếp nhận yêu cầu hỗ trợ.', 'Tích điểm Viettel++ cho giao dịch hợp lệ.'],
                'renewal_instruction' => 'Gói gia hạn vào ngày bắt đầu chu kỳ mới nếu thuê bao đang hoạt động hai chiều.',
                'balance_check_instruction' => 'Soạn KTTK gửi 191 hoặc kiểm tra trên ứng dụng My Viettel.',
                'activation_note' => 'Phù hợp khách hàng cần dùng dữ liệu và thoại thường xuyên.',
                'is_active' => true,
            ],
            [
                'code' => 'V160B',
                'name' => 'Gói trả sau V160B',
                'eligible_sim_type' => SimType::Postpaid->value,
                'price' => 160000,
                'billing_cycle' => 'month',
                'cycle_label' => 'Tháng',
                'data_benefit' => '6GB/ngày',
                'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 20 phút',
                'offnet_benefit' => '100 phút gọi ngoại mạng/tháng',
                'sms_benefit' => '100 SMS trong nước/tháng',
                'utilities' => ['MCA', 'My Viettel'],
                'free_data_apps' => ['TV360'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 160000,
                'commitment_months' => 12,
                'policy_items' => [
                    'Dung lượng được cộng theo ngày và làm mới lúc bắt đầu ngày mới.',
                    'Ưu đãi thoại chỉ áp dụng cho thuê bao di động trong nước.',
                    'Cước ngoài gói được tính theo bảng giá của thuê bao trả sau.',
                ],
                'usage_instructions' => [
                    'Thanh toán cước đúng hạn để duy trì ưu đãi và trạng thái hai chiều.',
                    'Thời gian cam kết sử dụng là 12 tháng kể từ ngày hòa mạng.',
                ],
                'priority_privileges' => ['Hỗ trợ kiểm tra gói và hóa đơn điện tử.', 'Tích điểm Viettel++ theo cước thanh toán.'],
                'renewal_instruction' => 'Ưu đãi được làm mới tự động theo chu kỳ hóa đơn.',
                'balance_check_instruction' => 'Kiểm tra cước và ưu đãi trong mục Tra cước của My Viettel.',
                'activation_note' => 'Cần xác thực thông tin chủ thuê bao trước khi hòa mạng.',
                'is_active' => true,
            ],
            [
                'code' => 'V120B',
                'name' => 'Gói phổ thông V120B',
                'eligible_sim_type' => SimType::Prepaid->value,
                'price' => 120000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '2GB/ngày',
                'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 20 phút',
                'offnet_benefit' => '50 phút gọi ngoại mạng/chu kỳ',
                'sms_benefit' => 'Không bao gồm SMS',
                'utilities' => ['TV360 Basic'],
                'free_data_apps' => [],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 120000,
                'commitment_months' => 6,
                'policy_items' => [
                    'Mỗi ngày thuê bao nhận 2GB tốc độ cao; hết dung lượng ngày hệ thống tạm dừng truy cập ngoài ưu đãi.',
                    'Cuộc gọi nội mạng dưới 20 phút được miễn phí theo số lượng cuộc gọi cho phép của chương trình.',
                    '50 phút ngoại mạng dùng chung trong một chu kỳ 30 ngày.',
                ],
                'usage_instructions' => [
                    'Duy trì tài khoản chính đủ 120.000 đồng trước thời điểm gia hạn.',
                    'Có thể theo dõi ngày hết hạn và lưu lượng còn lại trên ứng dụng My Viettel.',
                ],
                'priority_privileges' => ['Tích điểm Viettel++.', 'Nhận ưu đãi nội dung TV360 theo chương trình.'],
                'renewal_instruction' => 'Tự động gia hạn mỗi 30 ngày khi tài khoản chính đủ 120.000đ.',
                'balance_check_instruction' => 'Soạn KTTK gửi 191 để kiểm tra dữ liệu còn lại.',
                'activation_note' => 'Gói phù hợp nhu cầu liên lạc và truy cập mạng hằng ngày.',
                'is_active' => true,
            ],
            [
                'code' => 'MXH120',
                'name' => 'Gói mạng xã hội MXH120',
                'eligible_sim_type' => SimType::Prepaid->value,
                'price' => 120000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '1GB/ngày + data ứng dụng',
                'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 10 phút',
                'offnet_benefit' => '30 phút gọi ngoại mạng/chu kỳ',
                'sms_benefit' => 'Không bao gồm SMS',
                'utilities' => ['My Viettel'],
                'free_data_apps' => ['Facebook', 'TikTok', 'YouTube'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 120000,
                'commitment_months' => 6,
                'policy_items' => [
                    'Cộng 1GB tốc độ cao mỗi ngày cho truy cập Internet thông thường.',
                    'Tặng dung lượng riêng cho Facebook, TikTok và YouTube theo hạn mức của từng ứng dụng.',
                    'Các liên kết ngoài ứng dụng hoặc quảng cáo có thể sử dụng dung lượng chung.',
                ],
                'usage_instructions' => [
                    'Cập nhật ứng dụng lên phiên bản mới để nhận diện lưu lượng ưu đãi chính xác.',
                    'Không chia sẻ điểm truy cập nếu muốn tối ưu dung lượng ứng dụng.',
                ],
                'priority_privileges' => ['Ưu đãi nội dung số theo chiến dịch.', 'Tích điểm Viettel++ khi gia hạn thành công.'],
                'renewal_instruction' => 'Gia hạn tự động sau 30 ngày nếu tài khoản đủ phí.',
                'balance_check_instruction' => 'Kiểm tra chi tiết từng nhóm dung lượng trên My Viettel.',
                'activation_note' => 'Phù hợp người dùng thường xuyên xem video và sử dụng mạng xã hội.',
                'is_active' => true,
            ],
            [
                'code' => 'SD90',
                'name' => 'Gói dữ liệu SD90',
                'eligible_sim_type' => SimType::Data->value,
                'price' => 90000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '1,5GB/ngày',
                'onnet_benefit' => 'Không bao gồm phút gọi',
                'offnet_benefit' => 'Không bao gồm phút gọi',
                'sms_benefit' => 'Không bao gồm SMS',
                'utilities' => ['My Viettel'],
                'free_data_apps' => [],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 90000,
                'commitment_months' => 0,
                'policy_items' => [
                    'Mỗi ngày cấp 1,5GB dữ liệu tốc độ cao, tương đương tối đa 45GB cho chu kỳ 30 ngày.',
                    'Hết dung lượng trong ngày, truy cập được khôi phục khi sang ngày mới.',
                    'Không áp dụng đồng thời với một số gói dữ liệu nền khác.',
                ],
                'usage_instructions' => [
                    'Phù hợp máy tính bảng, bộ phát Wi-Fi và thiết bị dùng dữ liệu.',
                    'Kiểm tra băng tần và khả năng hỗ trợ 4G/5G của thiết bị trước khi lắp SIM.',
                ],
                'priority_privileges' => ['Quản lý dung lượng tập trung trên My Viettel.'],
                'renewal_instruction' => 'Tự động gia hạn khi tài khoản chính đủ 90.000đ.',
                'balance_check_instruction' => 'Soạn KTTK gửi 191 để xem dung lượng và hạn dùng.',
                'activation_note' => 'Gói thiên về dữ liệu, không tối ưu cho nhu cầu thoại.',
                'is_active' => true,
            ],
            [
                'code' => 'DATA90',
                'name' => 'Gói dữ liệu tháng DATA90',
                'eligible_sim_type' => SimType::Data->value,
                'price' => 90000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '30GB/chu kỳ',
                'onnet_benefit' => 'Không bao gồm phút gọi',
                'offnet_benefit' => 'Không bao gồm phút gọi',
                'sms_benefit' => 'Không bao gồm SMS',
                'utilities' => ['My Viettel'],
                'free_data_apps' => [],
                'promotion_duration_months' => 6,
                'minimum_commitment_fee' => 90000,
                'commitment_months' => 0,
                'policy_items' => [
                    'Toàn bộ 30GB được cấp ngay khi đăng ký thành công và dùng đến hết chu kỳ.',
                    'Dung lượng chưa sử dụng không được chuyển sang chu kỳ tiếp theo.',
                    'Sau khi hết lưu lượng, khách hàng cần mua thêm hoặc chờ gia hạn.',
                ],
                'usage_instructions' => [
                    'Phù hợp người dùng có mức tiêu thụ dữ liệu không đều giữa các ngày.',
                    'Bật cảnh báo dung lượng trên thiết bị để chủ động kiểm soát.',
                ],
                'priority_privileges' => ['Có thể mua thêm gói bổ sung dung lượng khi cần.'],
                'renewal_instruction' => 'Gia hạn mỗi 30 ngày khi tài khoản đủ tiền.',
                'balance_check_instruction' => 'Kiểm tra dung lượng trên My Viettel hoặc soạn KTTK gửi 191.',
                'activation_note' => 'Có thể sử dụng trên điện thoại, máy tính bảng hoặc thiết bị phát Wi-Fi tương thích.',
                'is_active' => true,
            ],
            [
                'code' => '5G150',
                'name' => 'Gói tốc độ cao 5G150',
                'eligible_sim_type' => null,
                'price' => 150000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '6GB/ngày',
                'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 20 phút',
                'offnet_benefit' => '80 phút gọi ngoại mạng/chu kỳ',
                'sms_benefit' => '50 SMS trong nước',
                'utilities' => ['TV360 Basic', 'My Viettel'],
                'free_data_apps' => ['TV360'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 150000,
                'commitment_months' => 6,
                'policy_items' => [
                    'Cấp 6GB tốc độ cao mỗi ngày trên vùng phủ sóng 4G/5G Viettel.',
                    'Tốc độ thực tế phụ thuộc thiết bị, vị trí, vùng phủ sóng và tải mạng.',
                    'Ưu đãi thoại và SMS được làm mới khi sang chu kỳ tiếp theo.',
                ],
                'usage_instructions' => [
                    'Thiết bị cần hỗ trợ 5G và bật chế độ mạng 5G tự động.',
                    'SIM vật lý hoặc eSIM phải được cập nhật cấu hình dịch vụ dữ liệu.',
                ],
                'priority_privileges' => ['Trải nghiệm nội dung TV360.', 'Tích điểm Viettel++ theo giao dịch.'],
                'renewal_instruction' => 'Gói gia hạn tự động sau 30 ngày khi đủ 150.000đ.',
                'balance_check_instruction' => 'Xem lưu lượng theo ngày trong My Viettel hoặc soạn KTTK gửi 191.',
                'activation_note' => 'Tương thích cả SIM vật lý và eSIM trên thiết bị hỗ trợ.',
                'is_active' => true,
            ],
            [
                'code' => '5G180',
                'name' => 'Gói dữ liệu nâng cao 5G180',
                'eligible_sim_type' => SimType::Data->value,
                'price' => 180000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '8GB/ngày',
                'onnet_benefit' => 'Không bao gồm phút gọi',
                'offnet_benefit' => 'Không bao gồm phút gọi',
                'sms_benefit' => 'Không bao gồm SMS',
                'utilities' => ['TV360 Basic'],
                'free_data_apps' => ['YouTube', 'TV360'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 180000,
                'commitment_months' => 6,
                'policy_items' => [
                    'Mỗi ngày cấp 8GB tốc độ cao cho nhu cầu làm việc, hội họp và giải trí.',
                    'Dung lượng ưu đãi ứng dụng có giới hạn sử dụng hợp lý theo chu kỳ.',
                    'Không bảo lưu phần dung lượng ngày chưa dùng hết.',
                ],
                'usage_instructions' => [
                    'Nên dùng thiết bị hỗ trợ Wi-Fi 6 hoặc 5G để đạt trải nghiệm tốt.',
                    'Theo dõi nhiệt độ và nguồn điện nếu dùng trên bộ phát di động liên tục.',
                ],
                'priority_privileges' => ['Hỗ trợ tư vấn cấu hình thiết bị dữ liệu.', 'Ưu đãi nội dung số theo chương trình.'],
                'renewal_instruction' => 'Tự động gia hạn sau mỗi 30 ngày nếu thuê bao đủ điều kiện.',
                'balance_check_instruction' => 'Soạn KTTK gửi 191 hoặc mở My Viettel.',
                'activation_note' => 'Tối ưu cho SIM dữ liệu và thiết bị phát mạng cá nhân.',
                'is_active' => true,
            ],
            [
                'code' => 'ESIM150',
                'name' => 'Gói eSIM linh hoạt ESIM150',
                'eligible_sim_type' => SimType::Esim->value,
                'price' => 150000,
                'billing_cycle' => 'month',
                'cycle_label' => '30 ngày',
                'data_benefit' => '4GB/ngày',
                'onnet_benefit' => 'Miễn phí cuộc gọi nội mạng dưới 20 phút',
                'offnet_benefit' => '80 phút gọi ngoại mạng/chu kỳ',
                'sms_benefit' => '50 SMS trong nước',
                'utilities' => ['TV360 Basic', 'MCA'],
                'free_data_apps' => ['Facebook', 'TikTok'],
                'promotion_duration_months' => 12,
                'minimum_commitment_fee' => 150000,
                'commitment_months' => 6,
                'policy_items' => [
                    'Quyền lợi được kích hoạt sau khi hoàn tất thanh toán và xác minh thông tin thuê bao.',
                    'Mã QR eSIM chỉ nên được quét trên thiết bị dự kiến sử dụng.',
                    'Việc chuyển eSIM sang thiết bị khác cần thực hiện theo hướng dẫn để tránh mất cấu hình.',
                ],
                'usage_instructions' => [
                    'Kiểm tra thiết bị có hỗ trợ eSIM và không bị khóa mạng trước khi thanh toán.',
                    'Kết nối Wi-Fi ổn định, mở phần Thêm eSIM/Thêm gói cước di động và quét mã QR.',
                    'Không xóa hồ sơ eSIM khi chưa nhận hướng dẫn cấp lại hoặc chuyển đổi.',
                ],
                'priority_privileges' => ['Nhận hướng dẫn kích hoạt trực tuyến.', 'Ưu tiên hỗ trợ lỗi quét QR trong thời gian kích hoạt.'],
                'renewal_instruction' => 'Gói gia hạn sau 30 ngày khi tài khoản đủ số dư.',
                'balance_check_instruction' => 'Kiểm tra dung lượng và chu kỳ trong ứng dụng My Viettel.',
                'activation_note' => 'Mã QR được gửi tới email đã xác nhận sau khi hồ sơ được duyệt.',
                'is_active' => true,
            ],
        ];
    }

    private function numericMinutes(?string $value): int
    {
        preg_match('/\d+/', (string) $value, $matches);

        return isset($matches[0]) ? (int) $matches[0] : 0;
    }
}
