@php $editing = isset($sim); @endphp
<div class="grid gap-6 xl:grid-cols-[1fr_340px]"><div class="grid gap-6"><section class="admin-card"><h2 class="font-black text-slate-950">Thông tin nhận diện</h2><div class="mt-5 grid gap-5 sm:grid-cols-2"><div><label class="form-label">Số thuê bao *</label><input class="form-input" name="phone_number" value="{{ old('phone_number',$sim->phone_number??'') }}" placeholder="0988886868"><x-input-error field="phone_number" :messages="$errors->get('phone_number')" /></div><div><label class="form-label">Mã SKU *</label><input class="form-input" name="sku" value="{{ old('sku',$sim->sku??'') }}" placeholder="VT-0988886868"><x-input-error field="sku" :messages="$errors->get('sku')" /></div><div><label class="form-label">Danh mục *</label><select class="form-input" name="category_id">@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id',$sim->category_id??'')===(string)$category->id)>{{ $category->name }}</option>@endforeach</select></div><div><label class="form-label">Kho lưu trữ *</label><select class="form-input" name="warehouse_id">@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}" @selected((string)old('warehouse_id',$sim->warehouse_id??'')===(string)$warehouse->id)>{{ $warehouse->name }}</option>@endforeach</select></div><div><label class="form-label">Loại SIM *</label><select class="form-input" name="sim_type">@foreach($simTypes as $type)<option value="{{ $type->value }}" @selected(old('sim_type',isset($sim)?$sim->sim_type->value:'prepaid')===$type->value)>{{ $type->label() }}</option>@endforeach</select></div><div><label class="form-label">ICCID</label><input class="form-input" name="iccid" value="{{ old('iccid',$sim->iccid??'') }}"></div></div><div class="mt-5"><label class="form-label">Dạng số</label><div class="flex flex-wrap gap-2">@foreach($patterns as $pattern)<label class="cursor-pointer rounded-xl border border-slate-200 px-3 py-2 text-sm"><input class="mr-1 accent-brand-600" type="checkbox" name="number_patterns[]" value="{{ $pattern }}" @checked(in_array($pattern,old('number_patterns',$sim->number_patterns??[])))>{{ $pattern }}</label>@endforeach</div></div></section>
<section class="admin-card">
    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
        <div><h2 class="font-black text-slate-950">Gói cước và quyền lợi</h2><p class="mt-1 text-sm text-slate-500">Chọn gói đã cấu hình để đồng bộ giá tháng, dung lượng và nội dung chi tiết trên trang bán hàng.</p></div>
    </div>
    <div class="mt-5">
        <label class="form-label" for="service_package_id">Gói cước áp dụng</label>
        <select id="service_package_id" class="form-input" name="service_package_id">
            <option value="">Chưa gắn gói cước</option>
            @foreach($servicePackages as $package)
                <option
                    value="{{ $package->id }}"
                    @selected((string) old('service_package_id', $sim->service_package_id ?? '') === (string) $package->id)
                >
                    {{ $package->code }} — {{ $package->data_benefit }} — {{ number_format($package->price) }}₫/{{ $package->cycle_label }}
                </option>
            @endforeach
        </select>
        <x-input-error field="service_package_id" :messages="$errors->get('service_package_id')" />
    </div>
    <div class="mt-5 grid gap-5 sm:grid-cols-3">
        <div><label class="form-label">Phút thoại quy đổi</label><input class="form-input" type="number" name="voice_minutes" value="{{ old('voice_minutes',$sim->voice_minutes??0) }}"></div>
        <div><label class="form-label">SMS quy đổi</label><input class="form-input" type="number" name="sms_allowance" value="{{ old('sms_allowance',$sim->sms_allowance??0) }}"></div>
        <div><label class="form-label">Tên gói dự phòng</label><input class="form-input" name="package_name" value="{{ old('package_name',$sim->package_name??'') }}" placeholder="Chỉ dùng khi chưa chọn gói"></div>
        <input type="hidden" name="data_allowance" value="{{ old('data_allowance',$sim->data_allowance??'') }}">
        <input type="hidden" name="monthly_fee" value="{{ old('monthly_fee',$sim->monthly_fee??0) }}">
        <input type="hidden" name="commitment_months" value="{{ old('commitment_months',$sim->commitment_months??0) }}">
    </div>
    <div class="mt-5"><label class="form-label">Mô tả SIM</label><textarea class="form-input" rows="4" name="description">{{ old('description',$sim->description??'') }}</textarea></div>
</section></div>
<aside class="grid h-fit gap-6"><section class="admin-card"><h2 class="font-black text-slate-950">Giá và trạng thái</h2><div class="mt-5 grid gap-4"><div><label class="form-label">Giá vốn *</label><input class="form-input" type="number" name="cost_price" value="{{ old('cost_price',$sim->cost_price??0) }}"></div><div><label class="form-label">Giá bán *</label><input class="form-input" type="number" name="price" value="{{ old('price',$sim->price??0) }}"></div><div><label class="form-label">Giá niêm yết</label><input class="form-input" type="number" name="original_price" value="{{ old('original_price',$sim->original_price??'') }}"></div><div><label class="form-label">Trạng thái kho</label><select class="form-input" name="status">@foreach($statuses as $status)<option value="{{ $status->value }}" @selected(old('status',isset($sim)?$sim->status->value:'available')===$status->value)>{{ $status->label() }}</option>@endforeach</select></div><label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_featured" value="1" class="accent-brand-600" @checked(old('is_featured',$sim->is_featured??false))> Sản phẩm nổi bật</label><label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" class="accent-brand-600" @checked(old('is_active',$sim->is_active??true))> Hiển thị bán hàng</label></div></section><button class="btn-primary w-full py-4">{{ $editing ? 'Lưu thay đổi' : 'Tạo SIM mới' }}</button><a class="btn-secondary w-full" href="{{ route('admin.sims.index') }}">Hủy</a></aside></div>
