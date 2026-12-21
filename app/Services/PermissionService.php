<?php

namespace App\Services;

use App\Models\User;

class PermissionService
{
    /**
     * @return array<int, array{route: string, icon: string, label: string, permission: string}>
     */
    public function adminMenu(User $user): array
    {
        return collect([
            ['route' => 'admin.dashboard', 'icon' => '▦', 'label' => 'Tổng quan', 'permission' => 'dashboard.view'],
            ['route' => 'admin.orders.index', 'icon' => '◫', 'label' => 'Đơn hàng', 'permission' => 'orders.view'],
            ['route' => 'admin.sims.index', 'icon' => '◉', 'label' => 'Kho SIM', 'permission' => 'sims.view'],
            ['route' => 'admin.warehouses.index', 'icon' => '⌂', 'label' => 'Quản lý kho', 'permission' => 'warehouses.view'],
            ['route' => 'admin.users.index', 'icon' => '♟', 'label' => 'Khách hàng & nhân sự', 'permission' => 'users.view'],
            ['route' => 'admin.posts.index', 'icon' => '✎', 'label' => 'Tin tức', 'permission' => 'news.view'],
            ['route' => 'admin.promotions.index', 'icon' => '％', 'label' => 'Khuyến mại', 'permission' => 'promotions.view'],
            ['route' => 'admin.page-sections.index', 'icon' => '▤', 'label' => 'Bố cục bán hàng', 'permission' => 'cms.view'],
            ['route' => 'admin.memberships.index', 'icon' => '★', 'label' => 'Thành viên VIP', 'permission' => 'memberships.view'],
            ['route' => 'admin.support.index', 'icon' => '☏', 'label' => 'Chăm sóc khách hàng', 'permission' => 'support.view'],
            ['route' => 'admin.roles.index', 'icon' => '⚿', 'label' => 'Vai trò & quyền', 'permission' => 'roles.view'],
            ['route' => 'admin.settings.index', 'icon' => '⚙', 'label' => 'Cấu hình hệ thống', 'permission' => 'settings.view'],
        ])->filter(fn (array $item): bool => $user->hasPermission($item['permission']))->values()->all();
    }
}
