@extends('layouts.app')
@section('title', 'Thông báo tài khoản')
@section('content')
<section class="container-site py-10">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account-sidebar active="notifications" />
        <main class="min-w-0">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="eyebrow">TÀI KHOẢN CỦA TÔI</p>
                    <h1 class="section-title">Thông báo cá nhân</h1>
                    <p class="mt-2 text-sm text-slate-500">Theo dõi đơn hàng, quyền lợi thành viên và phản hồi hỗ trợ dành riêng cho bạn.</p>
                </div>
                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('account.notifications.read-all') }}">
                        @csrf @method('PATCH')
                        <button class="btn-secondary">Đánh dấu tất cả đã đọc</button>
                    </form>
                @endif
            </div>

            <div class="mt-7 flex flex-wrap gap-2">
                @foreach(['all' => 'Tất cả', 'unread' => 'Chưa đọc', 'read' => 'Đã đọc'] as $value => $label)
                    <a href="{{ route('account.notifications.index', ['status' => $value]) }}" class="rounded-full px-5 py-2.5 text-sm font-black {{ $status === $value ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/20' : 'border border-slate-200 bg-white text-slate-700 hover:border-brand-200 hover:text-brand-600' }}">
                        {{ $label }} @if($value === 'unread')<span class="ml-1 opacity-75">({{ $unreadCount }})</span>@endif
                    </a>
                @endforeach
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_360px]">
                <section class="card overflow-hidden">
                    <div class="divide-y divide-slate-100">
                        @forelse($notifications as $notification)
                            <form method="POST" action="{{ route('account.notifications.read', $notification) }}">
                                @csrf @method('PATCH')
                                <button class="flex w-full gap-4 p-5 text-left hover:bg-slate-50" type="submit">
                                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-slate-100 text-xl">{{ $notification->data['icon'] ?? '🔔' }}</span>
                                    <span class="min-w-0 grow">
                                        <span class="font-black text-slate-950">{{ $notification->data['title'] ?? 'Thông báo' }}</span>
                                        <span class="mt-1 block text-sm leading-6 text-slate-500">{{ $notification->data['message'] ?? '' }}</span>
                                        <small class="mt-2 block text-slate-400">{{ $notification->created_at->diffForHumans() }}</small>
                                    </span>
                                    @unless($notification->read_at)<span class="mt-2 size-2.5 shrink-0 rounded-full bg-brand-600" title="Chưa đọc"></span>@endunless
                                </button>
                            </form>
                        @empty
                            <div class="p-12 text-center">
                                <span class="mx-auto grid size-16 place-items-center rounded-3xl bg-slate-100 text-2xl">🔔</span>
                                <h2 class="mt-4 font-black text-slate-900">Không có thông báo phù hợp</h2>
                                <p class="mt-1 text-sm text-slate-500">Các cập nhật mới của tài khoản sẽ xuất hiện tại đây.</p>
                            </div>
                        @endforelse
                    </div>
                    @if($notifications->hasPages())<div class="border-t border-slate-100 p-5">{{ $notifications->links() }}</div>@endif
                </section>

                <aside class="card h-fit p-6">
                    <h2 class="font-black text-slate-950">Kênh nhận thông báo</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Chọn kênh và nhóm nội dung bạn muốn nhận.</p>
                    <form class="mt-5 grid gap-4" method="POST" action="{{ route('account.notifications.preferences') }}">
                        @csrf @method('PUT')
                        @foreach([['in_app','Trong ứng dụng'],['email','Email'],['sms','SMS'],['zalo','Zalo OA']] as [$key,$label])
                            <label class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                                <span class="font-semibold">{{ $label }}</span>
                                <input type="hidden" name="{{ $key }}" value="0">
                                <input type="checkbox" name="{{ $key }}" value="1" class="accent-brand-600" @checked($preference->$key)>
                            </label>
                        @endforeach
                        <h3 class="mt-2 text-sm font-bold">Nhóm nội dung</h3>
                        @foreach(['orders'=>'Đơn hàng','promotions'=>'Khuyến mại','support'=>'Hỗ trợ','system'=>'Hệ thống'] as $key=>$label)
                            <label class="text-sm"><input type="checkbox" name="categories[]" value="{{ $key }}" class="mr-2 accent-brand-600" @checked(in_array($key,$preference->categories??[]))>{{ $label }}</label>
                        @endforeach
                        <button class="btn-primary">Lưu tùy chọn</button>
                    </form>
                </aside>
            </div>
        </main>
    </div>
</section>
@endsection
