<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SimStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    public function index(): View
    {
        $warehouses = Warehouse::with('manager:id,name')
            ->withCount([
                'sims',
                'sims as available_sims_count' => fn ($query) => $query->where('status', SimStatus::Available),
            ])
            ->orderBy('name')
            ->get();

        return view('admin.warehouses.index', [
            'warehouses' => $warehouses,
            'managers' => User::whereIn('role', [UserRole::Admin, UserRole::Manager, UserRole::Warehouse])->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:warehouses,code'],
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:15'],
            'address' => ['required', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'is_pickup_point' => ['nullable', 'boolean'],
            'manager_id' => ['nullable', 'exists:users,id'],
        ]);
        Warehouse::create([
            ...$validated,
            'is_active' => true,
            'is_pickup_point' => $request->boolean('is_pickup_point'),
        ]);

        return back()->with('success', 'Đã tạo kho mới.');
    }

    public function update(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('warehouses', 'code')->ignore($warehouse)],
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:15'],
            'address' => ['required', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'opening_hours' => ['nullable', 'string', 'max:100'],
            'is_pickup_point' => ['nullable', 'boolean'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $warehouse->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
            'is_pickup_point' => $request->boolean('is_pickup_point'),
        ]);

        return back()->with('success', 'Thông tin kho đã được cập nhật.');
    }
}
