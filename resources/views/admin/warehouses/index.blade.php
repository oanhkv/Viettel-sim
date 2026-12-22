@extends('layouts.admin')
@section('title', 'Quản lý kho và điểm nhận SIM')
@section('page-title', 'Quản lý kho')
@section('content')
<div>
    <h1 class="text-2xl font-black text-slate-950">Hệ thống kho và điểm nhận SIM</h1>
    <p class="mt-1 text-sm text-slate-500">Theo dõi tồn kho, nhân sự phụ trách và cấu hình cửa hàng để khách đến nhận SIM.</p>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_400px]">
    <div class="grid gap-4">
        @foreach($warehouses as $warehouse)
            <article class="admin-card">
                <div class="flex flex-col justify-between gap-5 sm:flex-row">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="grid size-11 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="warehouse" class="size-5" /></span>
                            <div><strong class="text-lg text-slate-950">{{ $warehouse->name }}</strong><p class="text-xs text-slate-400">{{ $warehouse->code }}</p></div>
                        </div>
                        <p class="mt-4 text-sm text-slate-500">{{ $warehouse->address }}</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @if($warehouse->is_pickup_point)<span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-black text-emerald-700">ĐIỂM NHẬN SIM</span>@endif
                            @if($warehouse->opening_hours)<span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">{{ $warehouse->opening_hours }}</span>@endif
                        </div>
                        <p class="mt-2 text-xs text-slate-400">Quản lý: {{ $warehouse->manager?->name ?? 'Chưa phân công' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-xl bg-slate-50 p-4"><strong class="block text-2xl text-slate-950">{{ $warehouse->sims_count }}</strong><small class="text-slate-500">Tổng SIM</small></div>
                        <div class="rounded-xl bg-emerald-50 p-4"><strong class="block text-2xl text-emerald-700">{{ $warehouse->available_sims_count }}</strong><small class="text-emerald-600">Sẵn sàng</small></div>
                    </div>
                </div>

                <details class="mt-4 border-t border-slate-100 pt-4">
                    <summary class="cursor-pointer text-xs font-bold text-brand-600">Chỉnh sửa kho và điểm nhận</summary>
                    <form class="mt-4 grid gap-3 sm:grid-cols-2" method="POST" action="{{ route('admin.warehouses.update', $warehouse) }}">
                        @csrf @method('PUT')
                        <input class="form-input" name="code" value="{{ $warehouse->code }}" placeholder="Mã kho">
                        <input class="form-input" name="name" value="{{ $warehouse->name }}" placeholder="Tên cửa hàng/kho">
                        <input class="form-input" name="phone" value="{{ $warehouse->phone }}" placeholder="Điện thoại">
                        <select class="form-input" name="manager_id"><option value="">Chưa phân công</option>@foreach($managers as $manager)<option value="{{ $manager->id }}" @selected($warehouse->manager_id === $manager->id)>{{ $manager->name }}</option>@endforeach</select>
                        <input class="form-input sm:col-span-2" name="address" value="{{ $warehouse->address }}" placeholder="Địa chỉ đầy đủ">
                        <input class="form-input" name="province" value="{{ $warehouse->province }}" placeholder="Tỉnh/Thành phố">
                        <input class="form-input" name="district" value="{{ $warehouse->district }}" placeholder="Quận/Huyện">
                        <input class="form-input" type="number" step="0.0000001" name="latitude" value="{{ $warehouse->latitude }}" placeholder="Vĩ độ">
                        <input class="form-input" type="number" step="0.0000001" name="longitude" value="{{ $warehouse->longitude }}" placeholder="Kinh độ">
                        <input class="form-input sm:col-span-2" name="opening_hours" value="{{ $warehouse->opening_hours }}" placeholder="Giờ mở cửa">
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_pickup_point" value="1" class="accent-brand-600" @checked($warehouse->is_pickup_point)> Cho phép khách nhận SIM</label>
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="accent-brand-600" @checked($warehouse->is_active)> Đang hoạt động</label>
                        <button class="btn-primary sm:col-span-2">Lưu thay đổi</button>
                    </form>
                </details>
            </article>
        @endforeach
    </div>

    <aside class="admin-card h-fit xl:sticky xl:top-24">
        <h2 class="font-black text-slate-950">Tạo kho hoặc điểm nhận mới</h2>
        <form class="mt-5 grid gap-4" method="POST" action="{{ route('admin.warehouses.store') }}">
            @csrf
            <div><label class="form-label">Mã kho</label><input class="form-input" name="code" placeholder="KHO-HCM02" required></div>
            <div><label class="form-label">Tên kho / cửa hàng</label><input class="form-input" name="name" required></div>
            <div><label class="form-label">Điện thoại</label><input class="form-input" name="phone"></div>
            <div><label class="form-label">Người phụ trách</label><select class="form-input" name="manager_id"><option value="">Chưa phân công</option>@foreach($managers as $manager)<option value="{{ $manager->id }}">{{ $manager->name }}</option>@endforeach</select></div>
            <div><label class="form-label">Địa chỉ đầy đủ</label><textarea class="form-input" rows="2" name="address" required></textarea></div>
            <div class="grid grid-cols-2 gap-3"><div><label class="form-label">Tỉnh/Thành</label><input class="form-input" name="province"></div><div><label class="form-label">Quận/Huyện</label><input class="form-input" name="district"></div></div>
            <div class="grid grid-cols-2 gap-3"><div><label class="form-label">Vĩ độ</label><input class="form-input" type="number" step="0.0000001" name="latitude"></div><div><label class="form-label">Kinh độ</label><input class="form-input" type="number" step="0.0000001" name="longitude"></div></div>
            <div><label class="form-label">Giờ mở cửa</label><input class="form-input" name="opening_hours" placeholder="08:00–20:00, Thứ Hai–Chủ nhật"></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_pickup_point" value="1" class="accent-brand-600" checked> Cho phép khách nhận SIM tại đây</label>
            <button class="btn-primary">+ Tạo kho / điểm nhận</button>
        </form>
    </aside>
</div>
@endsection
