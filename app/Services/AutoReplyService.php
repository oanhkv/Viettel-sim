<?php

namespace App\Services;

use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Support\Str;

class AutoReplyService
{
    public function reply(SupportConversation $conversation, string $customerMessage, bool $isNew = false): ?SupportMessage
    {
        if (! $isNew && $conversation->messages()->where('sender_type', 'staff')->whereNotNull('user_id')->exists()) {
            return null;
        }

        $message = Str::lower($customerMessage);
        $answer = match (true) {
            Str::contains($message, ['giá', 'bao nhiêu', 'chi phí']) => 'Giá SIM được hiển thị công khai trên từng sản phẩm và đã bao gồm VAT. Anh/chị gửi số SIM quan tâm, tư vấn viên sẽ kiểm tra ưu đãi tốt nhất.',
            Str::contains($message, ['giao hàng', 'vận chuyển', 'bao lâu']) => 'Đơn hàng được giao toàn quốc. Thời gian dự kiến 1–2 ngày tại nội thành và 2–4 ngày ở các khu vực khác. Đơn từ 1.000.000₫ được miễn phí vận chuyển.',
            Str::contains($message, ['esim', 'e-sim']) => 'eSIM có thể kích hoạt trên thiết bị tương thích mà không cần SIM vật lý. Nhân viên sẽ kiểm tra thiết bị và hướng dẫn quét mã QR sau khi xác minh chính chủ.',
            Str::contains($message, ['thanh toán', 'vnpay', 'momo']) => 'Hệ thống hỗ trợ thanh toán khi nhận hàng, VNPAY và MoMo. Giao dịch trực tuyến được đối soát trước khi đơn hàng chuyển sang trạng thái đã thanh toán.',
            Str::contains($message, ['chính chủ', 'đăng ký']) => 'Viettel SIM Store hỗ trợ đăng ký thông tin thuê bao chính chủ. Anh/chị cần chuẩn bị CCCD còn hiệu lực và thực hiện xác thực theo hướng dẫn.',
            default => $isNew
                ? 'Xin chào! Trợ lý Viettel SIM đã tiếp nhận câu hỏi. Tư vấn viên đang trực sẽ phản hồi sớm nhất; anh/chị có thể để lại số SIM hoặc nhu cầu cụ thể để được hỗ trợ nhanh hơn.'
                : null,
        };

        if ($answer === null) {
            return null;
        }

        return $conversation->messages()->create([
            'sender_type' => 'staff',
            'message' => $answer,
        ]);
    }
}
