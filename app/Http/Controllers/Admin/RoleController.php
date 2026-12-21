<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::withCount(['users', 'permissions'])->orderByDesc('is_system')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.roles.form', ['role' => new Role, 'permissionGroups' => Permission::orderBy('module')->orderBy('name')->get()->groupBy('module')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $role = Role::create([...$data, 'slug' => Str::slug($data['slug'] ?: $data['name'], '_'), 'is_system' => false, 'is_active' => $request->boolean('is_active')]);
        $role->permissions()->sync($request->input('permissions', []));

        return redirect()->route('admin.roles.index')->with('success', 'Vai trò đã được tạo.');
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', ['role' => $role->load('permissions:id'), 'permissionGroups' => Permission::orderBy('module')->orderBy('name')->get()->groupBy('module')]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $this->validated($request, $role);
        $role->update([...$data, 'slug' => $role->is_system ? $role->slug : Str::slug($data['slug'] ?: $data['name'], '_'), 'is_active' => $request->boolean('is_active')]);
        if ($role->slug !== 'super_admin') {
            $role->permissions()->sync($request->input('permissions', []));
        }

        return redirect()->route('admin.roles.index')->with('success', 'Vai trò và ma trận quyền đã được cập nhật.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_if($role->is_system || $role->users()->exists(), 422, 'Không thể xóa vai trò hệ thống hoặc đang được sử dụng.');
        $role->delete();

        return back()->with('success', 'Đã xóa vai trò.');
    }

    private function validated(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:50', Rule::unique('roles', 'slug')->ignore($role)],
            'description' => ['nullable', 'string', 'max:500'], 'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'], 'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);
    }
}
