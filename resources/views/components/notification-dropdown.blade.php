@props([
    'area' => 'customer',
    'center' => ['unread' => collect(), 'read' => collect(), 'unread_count' => 0],
])

@php
    $isAdmin = $area === 'admin';
    $indexRoute = $isAdmin ? 'admin.notifications.index' : 'account.notifications.index';
    $readRoute = $isAdmin ? 'admin.notifications.read' : 'account.notifications.read';
    $readAllRoute = $isAdmin ? 'admin.notifications.read-all' : 'account.notifications.read-all';
    $unread = $center['unread'] ?? collect();
    $read = $center['read'] ?? collect();
    $unreadCount = (int) ($center['unread_count'] ?? 0);
@endphp

<div class="notification-dropdown" data-notification-dropdown>
    <button
        type="button"
        class="notification-trigger"
        aria-label="{{ $isAdmin ? 'Thông báo quản trị' : 'Thông báo tài khoản' }}"
        aria-expanded="false"
        data-notification-trigger
    >
        <x-icon name="bell" class="size-5" />
        @if($unreadCount > 0)
            <span class="notification-badge">{{ min(99, $unreadCount) }}</span>
        @endif
    </button>

    <section class="notification-panel" aria-hidden="true" data-notification-panel>
        <header class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
            <div>
                <p class="text-[10px] font-black tracking-[.16em] text-brand-600 uppercase">{{ $isAdmin ? 'Khu vực quản trị' : 'Tài khoản của tôi' }}</p>
                <h2 class="mt-1 text-lg font-black text-slate-950">Thông báo</h2>
            </div>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route($readAllRoute) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs font-bold text-brand-600 hover:text-brand-800" type="submit">Đọc tất cả</button>
                </form>
            @endif
        </header>

        <div class="notification-tabs" role="tablist" aria-label="Trạng thái thông báo">
            <button type="button" class="is-active" role="tab" aria-selected="true" data-notification-tab="unread">
                Chưa đọc <span>{{ $unreadCount }}</span>
            </button>
            <button type="button" role="tab" aria-selected="false" data-notification-tab="read">
                Đã đọc <span>{{ $read->count() }}</span>
            </button>
        </div>

        @foreach(['unread' => $unread, 'read' => $read] as $tab => $items)
            <div class="notification-pane {{ $tab === 'read' ? 'hidden' : '' }}" role="tabpanel" data-notification-pane="{{ $tab }}">
                @forelse($items as $notification)
                    <form method="POST" action="{{ route($readRoute, $notification) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="notification-item {{ $notification->read_at ? 'is-read' : 'is-unread' }}">
                            <span class="notification-item-icon">{{ $notification->data['icon'] ?? '🔔' }}</span>
                            <span class="min-w-0 grow">
                                <strong>{{ $notification->data['title'] ?? 'Thông báo mới' }}</strong>
                                <span>{{ $notification->data['message'] ?? 'Bạn có một cập nhật mới.' }}</span>
                                <small>{{ $notification->created_at->diffForHumans() }}</small>
                            </span>
                            @unless($notification->read_at)<i aria-label="Chưa đọc"></i>@endunless
                        </button>
                    </form>
                @empty
                    <div class="px-6 py-10 text-center">
                        <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-xl">✓</span>
                        <p class="mt-3 text-sm font-bold text-slate-700">{{ $tab === 'unread' ? 'Bạn đã đọc hết thông báo.' : 'Chưa có thông báo đã đọc.' }}</p>
                    </div>
                @endforelse
            </div>
        @endforeach

        <a href="{{ route($indexRoute) }}" class="flex items-center justify-center border-t border-slate-100 px-5 py-3.5 text-sm font-black text-brand-600 hover:bg-brand-50">
            Xem toàn bộ thông báo →
        </a>
    </section>
</div>
