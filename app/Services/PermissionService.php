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
            ['route' => 'admin.dashboard', 'icon' => 'home', 'label' => 'Tổng quan', 'permission' => 'dashboard.view'],
            ['route' => 'admin.orders.index', 'icon' => 'orders', 'label' => 'Đơn hàng', 'permission' => 'orders.view'],
            ['route' => 'admin.sims.index', 'icon' => 'sim', 'label' => 'Kho SIM', 'permission' => 'sims.view'],
            ['route' => 'admin.warehouses.index', 'icon' => 'warehouse', 'label' => 'Quản lý kho', 'permission' => 'warehouses.view'],
            ['route' => 'admin.users.index', 'icon' => 'users', 'label' => 'Khách hàng & nhân sự', 'permission' => 'users.view'],
            ['route' => 'admin.posts.index', 'icon' => 'news', 'label' => 'Tin tức', 'permission' => 'news.view'],
            ['route' => 'admin.promotions.index', 'icon' => 'promotion', 'label' => 'Khuyến mại', 'permission' => 'promotions.view'],
            ['route' => 'admin.page-sections.index', 'icon' => 'layout', 'label' => 'Bố cục bán hàng', 'permission' => 'cms.view'],
            ['route' => 'admin.memberships.index', 'icon' => 'star', 'label' => 'Thành viên VIP', 'permission' => 'memberships.view'],
            ['route' => 'admin.support.index', 'icon' => 'message-circle', 'label' => 'Chăm sóc khách hàng', 'permission' => 'support.view'],
            ['route' => 'admin.reports.index', 'icon' => 'chart', 'label' => 'Báo cáo kinh doanh', 'permission' => 'reports.view'],
            ['route' => 'admin.roles.index', 'icon' => 'shield', 'label' => 'Vai trò & quyền', 'permission' => 'roles.view'],
            ['route' => 'admin.settings.index', 'icon' => 'settings', 'label' => 'Cấu hình hệ thống', 'permission' => 'settings.view'],
        ])->filter(fn (array $item): bool => $user->hasPermission($item['permission']))->values()->all();
    }
}
