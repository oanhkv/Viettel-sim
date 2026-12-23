<div class="chat-widget" data-chat-widget
    data-session-url="{{ route('chat.session') }}"
    data-start-url="{{ route('chat.start') }}"
    data-messages-url="{{ route('chat.messages') }}"
    data-send-url="{{ route('chat.send') }}"
    data-auto-open-recovery="{{ request()->routeIs('password.request') ? '1' : '0' }}"
    data-authenticated="{{ auth()->check() ? '1' : '0' }}">
    <div class="chat-panel" data-chat-panel aria-hidden="true">
        <header class="chat-header">
            <div class="flex items-center gap-3">
                <span class="relative grid size-10 place-items-center rounded-full bg-white/15"><x-icon name="message-circle" class="size-5" /><span class="absolute right-0 bottom-0 size-2.5 rounded-full border-2 border-brand-600 bg-emerald-400"></span></span>
                <div><strong class="block text-sm">Hỗ trợ Viettel SIM</strong><small class="text-white/75">Thường phản hồi trong vài phút</small></div>
            </div>
            <button type="button" class="grid size-9 place-items-center rounded-full hover:bg-white/10" data-chat-close aria-label="Đóng cửa sổ chat"><x-icon name="close" class="size-5" /></button>
        </header>
        <div class="chat-status"><span class="size-2 rounded-full bg-emerald-500"></span> Tư vấn viên và trợ lý tự động đang sẵn sàng</div>
        @if(request()->routeIs('password.request'))
            <div class="border-b border-slate-200 bg-brand-50 px-4 py-3 text-xs font-semibold leading-5 text-brand-800">
                Bạn không cần đăng nhập. Hãy quay lại trang này bằng cùng trình duyệt để xem phản hồi và nhận liên kết khôi phục.
            </div>
        @endif
        <div class="chat-messages" data-chat-messages>
            <div class="chat-loading">Đang kết nối trung tâm hỗ trợ…</div>
        </div>
        <form class="chat-form" data-chat-form>
            @guest
                <div class="chat-contact-fields" data-chat-contact>
                    <input class="form-input" name="customer_name" placeholder="Họ và tên *" autocomplete="name">
                    <div class="grid grid-cols-2 gap-2">
                        <input class="form-input" type="email" name="customer_email" placeholder="Email *" autocomplete="email">
                        <input class="form-input" name="customer_phone" placeholder="Số điện thoại" inputmode="numeric" autocomplete="tel">
                    </div>
                </div>
            @endguest
            <div class="chat-error hidden" data-chat-error></div>
            <div class="flex items-end gap-2">
                <textarea class="form-input min-h-12 resize-none py-3" rows="1" name="message" maxlength="2000" placeholder="Nhập câu hỏi của bạn…" required></textarea>
                <button class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-600 text-white hover:bg-brand-700 disabled:cursor-wait disabled:opacity-60" type="submit" aria-label="Gửi tin nhắn"><x-icon name="send" class="size-5" /></button>
            </div>
            <p class="mt-2 text-center text-[10px] text-slate-400">Không chia sẻ mật khẩu, mã OTP hoặc thông tin thẻ ngân hàng.</p>
        </form>
    </div>
    <div class="chat-actions">
        <a href="https://zalo.me/18008098" target="_blank" rel="noopener" class="chat-zalo" aria-label="Liên hệ qua Zalo" title="Liên hệ qua Zalo"><span>Z</span></a>
        <button type="button" class="chat-launcher relative" data-chat-open aria-label="Mở hỗ trợ trực tuyến" title="Hỗ trợ trực tuyến">
            <x-icon name="message-circle" class="size-6" />
            <span class="chat-pulse"></span>
            <span class="absolute -top-1 -right-1 hidden min-w-5 rounded-full bg-amber-400 px-1.5 py-0.5 text-center text-[10px] font-black text-slate-950" data-chat-unread></span>
        </button>
    </div>
</div>
