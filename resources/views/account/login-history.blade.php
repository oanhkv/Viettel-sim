@extends('layouts.app')
@section('title', 'Lịch sử đăng nhập')
@section('content')
<div class="container-site py-10">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account-sidebar active="login-history" />
        <main>
            <p class="eyebrow">BẢO MẬT TÀI KHOẢN</p>
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div><h1 class="section-title">Lịch sử đăng nhập</h1><p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">Theo dõi thiết bị, trình duyệt, địa chỉ IP và kết quả của những lần đăng nhập gần đây.</p></div>
                <a href="{{ route('account.profile.edit') }}#password" class="btn-secondary">Đổi mật khẩu</a>
            </div>

            <div class="mt-7 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white">
                <div class="hidden grid-cols-[1.25fr_1fr_1fr_1fr] gap-4 border-b border-slate-100 bg-slate-50 px-6 py-4 text-[10px] font-black tracking-wider text-slate-400 uppercase md:grid">
                    <span>Thời gian và trạng thái</span><span>Thiết bị</span><span>Trình duyệt</span><span>Địa chỉ IP</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($loginHistories as $history)
                        <article class="grid gap-4 px-5 py-5 md:grid-cols-[1.25fr_1fr_1fr_1fr] md:items-center md:px-6">
                            <div>
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-black {{ $history->status->value === 'success' ? 'bg-emerald-100 text-emerald-700' : ($history->status->value === 'blocked' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">{{ $history->status->label() }}</span>
                                <p class="mt-2 text-sm font-bold text-slate-950">{{ $history->logged_in_at->format('d/m/Y · H:i:s') }}</p>
                            </div>
                            <div><span class="text-[10px] font-bold text-slate-400 uppercase md:hidden">Thiết bị</span><p class="mt-1 text-sm text-slate-700 md:mt-0">{{ $history->device ?: 'Không xác định' }} · {{ $history->platform ?: 'Hệ điều hành khác' }}</p></div>
                            <div><span class="text-[10px] font-bold text-slate-400 uppercase md:hidden">Trình duyệt</span><p class="mt-1 text-sm text-slate-700 md:mt-0">{{ $history->browser ?: 'Không xác định' }}</p></div>
                            <div><span class="text-[10px] font-bold text-slate-400 uppercase md:hidden">Địa chỉ IP</span><p class="mt-1 font-mono text-sm text-slate-600 md:mt-0">{{ $history->ip_address ?: 'Không xác định' }}</p></div>
                        </article>
                    @empty
                        <div class="p-12 text-center"><span class="mx-auto grid size-16 place-items-center rounded-full bg-slate-100"><x-icon name="shield" class="size-7" /></span><h2 class="mt-4 text-xl font-black text-slate-950">Chưa có dữ liệu đăng nhập</h2><p class="mt-2 text-sm text-slate-500">Các lần đăng nhập tiếp theo sẽ được lưu tại đây.</p></div>
                    @endforelse
                </div>
            </div>
            <div class="mt-6">{{ $loginHistories->links() }}</div>
            <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm leading-6 text-amber-900"><strong>Phát hiện hoạt động lạ?</strong> Hãy đổi mật khẩu ngay và dùng cửa sổ chat để báo cho chuyên viên hỗ trợ.</div>
        </main>
    </div>
</div>
@endsection
