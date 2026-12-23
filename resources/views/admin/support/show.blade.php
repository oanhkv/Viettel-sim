@extends('layouts.admin')

@section('title', $conversation->subject)
@section('page-title', 'Chi tiết hỗ trợ')

@section('content')
@php
    $statusLabels = ['open' => 'Đang mở', 'pending' => 'Đang chờ', 'resolved' => 'Đã xử lý', 'closed' => 'Đã đóng'];
    $priorityLabels = ['low' => 'Thấp', 'normal' => 'Bình thường', 'high' => 'Cao', 'urgent' => 'Khẩn cấp'];
    $senderLabels = ['staff' => 'Nhân viên', 'customer' => 'Khách hàng'];
@endphp

<a class="text-sm font-bold text-brand-600" href="{{ route('admin.support.index') }}">← Hộp thư hỗ trợ</a>
<div class="mt-4">
    <h1 class="text-2xl font-black text-slate-950">{{ $conversation->subject }}</h1>
    <p class="text-xs text-slate-400">{{ $conversation->customer_name }} · {{ $conversation->customer_phone }} · {{ $conversation->customer_email }}</p>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
    <section class="admin-card">
        <div
            class="grid max-h-[58vh] gap-4 overflow-y-auto pr-1"
            data-admin-chat
            data-messages-url="{{ route('admin.support.messages', $conversation) }}"
            data-last-id="{{ $conversation->messages->max('id') ?? 0 }}"
        >
            @foreach($conversation->messages as $message)
                <div
                    data-message-id="{{ $message->id }}"
                    class="max-w-[85%] rounded-2xl p-4 {{ $message->is_internal ? 'border border-amber-300 bg-amber-50' : ($message->sender_type === 'staff' ? 'ml-auto bg-brand-600 text-white' : 'bg-slate-100') }}"
                >
                    <p class="text-xs font-bold opacity-70">
                        {{ $message->is_internal ? 'Ghi chú nội bộ' : ($message->user?->name ?? ($senderLabels[$message->sender_type] ?? $message->sender_type)) }}
                    </p>
                    <p class="mt-1 whitespace-pre-line text-sm">{{ $message->message }}</p>
                    <small class="mt-2 block opacity-60">{{ $message->created_at->format('d/m H:i') }}</small>
                </div>
            @endforeach
        </div>

        <form class="mt-6 border-t pt-5" method="POST" action="{{ route('admin.support.reply', $conversation) }}">
            @csrf
            <textarea
                class="form-input"
                rows="5"
                name="message"
                placeholder="Nhập phản hồi hoặc ghi chú..."
                required
                aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
            >{{ old('message') }}</textarea>
            <x-input-error field="message" :messages="$errors->get('message')" />
            <label class="mt-3 flex gap-2 text-sm"><input type="checkbox" name="is_internal" value="1"> Chỉ lưu ghi chú nội bộ</label>
            <button class="btn-primary mt-4"><x-icon name="send" class="size-4" /> Gửi phản hồi</button>
        </form>
    </section>

    <aside class="admin-card h-fit">
        <h2 class="font-black">Phân công và trạng thái</h2>
        <form class="mt-5 grid gap-4" method="POST" action="{{ route('admin.support.update', $conversation) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label">Nhân viên phụ trách</label>
                <select class="form-input" name="assigned_to">
                    <option value="">Chưa phân công</option>
                    @foreach($staff as $user)
                        <option value="{{ $user->id }}" @selected($conversation->assigned_to === $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Trạng thái</label>
                <select class="form-input" name="status">
                    @foreach($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($conversation->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Ưu tiên</label>
                <select class="form-input" name="priority">
                    @foreach($priorityLabels as $value => $label)
                        <option value="{{ $value }}" @selected($conversation->priority === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn-secondary justify-center">Cập nhật phiếu</button>
        </form>

        @if($matchedUser && auth()->user()->hasPermission('users.update'))
            <div class="mt-6 border-t border-slate-200 pt-5">
                <p class="text-xs font-black tracking-widest text-brand-600 uppercase">Tài khoản trùng khớp</p>
                <h3 class="mt-2 font-black text-slate-950">{{ $matchedUser->name }}</h3>
                <p class="mt-1 break-all text-xs text-slate-500">{{ $matchedUser->email }} · {{ $matchedUser->phone }}</p>
                <p class="mt-3 text-xs leading-5 text-slate-500">
                    Sau khi xác minh đúng chủ tài khoản, hệ thống sẽ gửi liên kết dùng một lần ngay vào cửa sổ chat này. Khách hàng không cần đăng nhập để đọc.
                </p>
                <form class="mt-4" action="{{ route('admin.support.password-reset', $conversation) }}" method="POST">
                    @csrf
                    <button
                        class="btn-primary w-full justify-center"
                        @disabled($matchedUser->status !== \App\Enums\UserStatus::Active)
                        onclick="return confirm('Bạn đã xác minh đúng chủ tài khoản và muốn gửi liên kết đặt lại mật khẩu vào cuộc trò chuyện này?')"
                    >
                        <x-icon name="send" class="size-4" /> Gửi liên kết qua chat
                    </button>
                </form>
            </div>
        @endif
    </aside>
</div>
@endsection
