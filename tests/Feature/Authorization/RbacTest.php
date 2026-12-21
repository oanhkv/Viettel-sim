<?php

namespace Tests\Feature\Authorization;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_only_accesses_modules_granted_to_their_role(): void
    {
        $permission = Permission::create(['name' => 'Xem tin tức', 'slug' => 'news.view', 'module' => 'news']);
        $role = Role::create(['name' => 'Marketing', 'slug' => 'marketing', 'is_active' => true]);
        $role->permissions()->attach($permission);
        $staff = User::factory()->employee(UserRole::Sales)->create();
        $staff->roles()->attach($role);

        $this->actingAs($staff)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_legacy_admin_has_super_admin_bypass(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk();
    }

    public function test_custom_rbac_role_can_open_admin_without_a_legacy_staff_role(): void
    {
        $permission = Permission::create(['name' => 'Xem tin tức', 'slug' => 'news.view', 'module' => 'news']);
        $role = Role::create(['name' => 'Cộng tác viên nội dung', 'slug' => 'content_collaborator', 'is_active' => true]);
        $role->permissions()->attach($permission);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->actingAs($user)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.orders.index'))->assertForbidden();
    }

    public function test_permissions_from_an_inactive_role_are_rejected(): void
    {
        $permission = Permission::create(['name' => 'Xem tin tức', 'slug' => 'news.view', 'module' => 'news']);
        $role = Role::create(['name' => 'Vai trò tạm khóa', 'slug' => 'disabled_role', 'is_active' => false]);
        $role->permissions()->attach($permission);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $this->actingAs($user)->get(route('admin.posts.index'))->assertForbidden();
    }
}
