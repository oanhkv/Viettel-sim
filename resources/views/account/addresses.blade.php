@extends('layouts.app')
@section('title', 'Địa chỉ nhận hàng')
@section('content')
<section class="container-site py-10">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account-sidebar active="addresses" />
        <main class="min-w-0">
            <div>
                <p class="eyebrow">GIAO HÀNG THUẬN TIỆN</p>
                <h1 class="section-title">Sổ địa chỉ</h1>
                <p class="mt-2 text-sm text-slate-500">Lưu nhiều địa chỉ và chọn một địa chỉ mặc định khi thanh toán.</p>
            </div>
            <x-form-errors class="mt-6" />

            <div class="mt-7 grid gap-6 xl:grid-cols-[1fr_390px]">
                <div class="grid gap-4">
                    @forelse($addresses as $address)
                        <article class="card p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex gap-3">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700"><x-icon name="map-pin" class="size-5" /></span>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <strong class="text-slate-950">{{ $address->recipient_name }}</strong>
                                            @if($address->is_default)<span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-black text-emerald-700">MẶC ĐỊNH</span>@endif
                                        </div>
                                        <p class="mt-1 text-sm text-slate-600">{{ $address->phone }}</p>
                                        <p class="mt-2 text-sm leading-6 text-slate-500">{{ $address->address_line }}, {{ $address->ward }}, {{ $address->district }}, {{ $address->province }}</p>
                                    </div>
                                </div>
                                <form action="{{ route('account.addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?')">
                                    @csrf @method('DELETE')
                                    <button class="icon-button text-rose-600" aria-label="Xóa địa chỉ"><x-icon name="trash" class="size-4" /></button>
                                </form>
                            </div>
                            <details class="mt-5 border-t border-slate-100 pt-4">
                                <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-bold text-brand-600"><x-icon name="edit" class="size-4" /> Chỉnh sửa địa chỉ</summary>
                                <form class="mt-5 grid gap-4 sm:grid-cols-2" action="{{ route('account.addresses.update', $address) }}" method="POST">
                                    @csrf @method('PUT')
                                    <input class="form-input" name="recipient_name" value="{{ $address->recipient_name }}" placeholder="Tên người nhận" required>
                                    <input class="form-input" name="phone" value="{{ $address->phone }}" placeholder="Số điện thoại" required>
                                    <input class="form-input" name="province" value="{{ $address->province }}" placeholder="Tỉnh/Thành phố" required>
                                    <input class="form-input" name="district" value="{{ $address->district }}" placeholder="Quận/Huyện" required>
                                    <input class="form-input" name="ward" value="{{ $address->ward }}" placeholder="Phường/Xã" required>
                                    <input class="form-input" name="address_line" value="{{ $address->address_line }}" placeholder="Số nhà, tên đường" required>
                                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_default" value="1" class="accent-brand-600" @checked($address->is_default)> Đặt làm địa chỉ mặc định</label>
                                    <button class="btn-secondary" type="submit">Lưu địa chỉ</button>
                                </form>
                            </details>
                        </article>
                    @empty
                        <div class="card p-10 text-center">
                            <span class="mx-auto grid size-16 place-items-center rounded-full bg-slate-100 text-slate-500"><x-icon name="map-pin" class="size-7" /></span>
                            <h2 class="mt-4 text-xl font-black text-slate-950">Chưa có địa chỉ nào</h2>
                            <p class="mt-2 text-sm text-slate-500">Thêm địa chỉ để điền thông tin thanh toán nhanh hơn.</p>
                        </div>
                    @endforelse
                </div>

                <aside class="card h-fit p-6 xl:sticky xl:top-24">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-brand-600 text-white"><x-icon name="plus" class="size-5" /></span>
                        <div><h2 class="font-black text-slate-950">Thêm địa chỉ mới</h2><p class="text-xs text-slate-500">Các trường có dấu * là bắt buộc.</p></div>
                    </div>
                    <form class="mt-6 grid gap-4" action="{{ route('account.addresses.store') }}" method="POST">
                        @csrf
                        @foreach([
                            ['recipient_name','Tên người nhận *','text'],
                            ['phone','Số điện thoại *','tel'],
                            ['province','Tỉnh / Thành phố *','text'],
                            ['district','Quận / Huyện *','text'],
                            ['ward','Phường / Xã *','text'],
                            ['address_line','Số nhà, tên đường *','text'],
                        ] as [$name,$label,$type])
                            <div>
                                <label class="form-label" for="new_{{ $name }}">{{ $label }}</label>
                                <input id="new_{{ $name }}" class="form-input" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" required aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}">
                                <x-input-error :field="$name" :messages="$errors->get($name)" />
                            </div>
                        @endforeach
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_default" value="1" class="accent-brand-600" @checked(old('is_default'))> Đặt làm địa chỉ mặc định</label>
                        <button class="btn-primary w-full" type="submit"><x-icon name="plus" class="size-4" /> Thêm địa chỉ</button>
                    </form>
                </aside>
            </div>
        </main>
    </div>
</section>
@endsection
