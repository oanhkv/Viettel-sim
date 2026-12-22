<!DOCTYPE html>
<html lang="vi">
<body style="margin:0;padding:24px;background:#f4f4f5;font-family:Arial,sans-serif;color:#334155">
    <div style="max-width:520px;margin:0 auto;padding:32px;background:#ffffff;border-radius:16px">
        <h1 style="margin:0 0 16px;font-size:22px;color:#0f172a">Đặt lại mật khẩu</h1>
        <p style="line-height:1.6">Chào {{ $name }},</p>
        <p style="line-height:1.6">Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn tại {{ config('app.name') }}.</p>
        <p style="margin:24px 0"><a href="{{ $url }}" style="display:inline-block;padding:14px 24px;background:#d71920;color:#ffffff;text-decoration:none;font-weight:bold;border-radius:999px">Đặt lại mật khẩu</a></p>
        <p style="line-height:1.6">Liên kết có hiệu lực trong {{ $minutes }} phút và chỉ dùng được một lần.</p>
        <p style="line-height:1.6">Nếu bạn không yêu cầu, hãy bỏ qua email này. Mật khẩu của bạn vẫn giữ nguyên.</p>
        <p style="margin-top:24px;font-size:12px;line-height:1.6;color:#64748b;word-break:break-all">Nếu nút không bấm được, hãy mở liên kết: {{ $url }}</p>
    </div>
</body>
</html>
