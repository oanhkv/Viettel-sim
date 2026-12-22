@extends('layouts.admin')
@section('title', 'Thông báo quản trị')
@section('page-title', 'Thông báo quản trị')
@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-black tracking-[.16em] text-brand-600 uppercase">TRUNG TÂM VẬN HÀNH</p>
        <h1 class="mt-2 text-2xl font-black text-slate-950">Thông báo quản trị</h1>
        <p class="mt-1 text-sm text-slate-500">Đơn hàng mới, yêu cầu hỗ trợ và các sự kiện cần nhân viên xử lý.</p>
    </div>
    @if($unreadCount > 0)
        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
            @csrf @method('PATCH')
            <button class="btn-secondary">Đánh dấu tất cả đã đọc</button>
        </form>
    @endif
</div>

<div class="mt-6 flex flex-wrap gap-2">
    @foreach(['all' => 'Tất cả', 'unread' => 'Chưa đọc', 'read' => 'Đã đọc'] as $value => $label)
        <a href="{{ route('admin.notifications.index', ['status' => $value]) }}" class="rounded-full px-5 py-2.5 text-sm font-black {{ $status === $value ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/20' : 'border border-slate-200 bg-white text-slate-700 hover:border-brand-200 hover:text-brand-600' }}">
            {{ $label }} @if($value === 'unread')<span class="ml-1 opacity-75">({{ $unreadCount }})</span>@endif
        </a>
    @endforeach
</div>

<section class="admin-card mt-6 overflow-hidden p-0">
    <div class="divide-y divide-slate-100">
        @forelse($notifications as $notification)
            <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                @csrf @method('PATCH')
                <button class="flex w-full gap-4 p-5 text-left hover:bg-slate-50" type="submit">
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-slate-100 text-xl">{{ $notification->data['icon'] ?? '🔔' }}</span>
                    <span class="min-w-0 grow">
                        <span class="font-black text-slate-950">{{ $notification->data['title'] ?? 'Thông báo quản trị' }}</span>
                        <span class="mt-1 block text-sm leading-6 text-slate-500">{{ $notification->data['message'] ?? '' }}</span>
                        <small class="mt-2 block text-slate-400">{{ $notification->created_at->diffForHumans() }}</small>
                    </span>
                    @unless($notification->read_at)<span class="mt-2 size-2.5 shrink-0 rounded-full bg-brand-600" title="Chưa đọc"></span>@endunless
                </button>
            </form>
        @empty
            <div class="p-14 text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-3xl bg-slate-100 text-2xl">✓</span>
                <h2 class="mt-4 font-black text-slate-900">Không có thông báo phù hợp</h2>
                <p class="mt-1 text-sm text-slate-500">Các sự kiện vận hành mới sẽ xuất hiện tại đây.</p>
            </div>
        @endforelse
    </div>
</section>
@if($notifications->hasPages())<div class="mt-6">{{ $notifications->links() }}</div>@endif
@endsection
