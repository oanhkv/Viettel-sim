<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public const GROUPS = [
        'branding' => ['site_name', 'site_tagline', 'logo_url', 'favicon_url'],
        'general' => ['hotline', 'support_email', 'company_address', 'working_hours', 'maintenance_notice'],
        'commerce' => ['free_shipping_threshold', 'reservation_minutes', 'vat_percent', 'order_prefix'],
        'membership' => ['points_per_10000', 'points_expiry_months', 'birthday_bonus_points'],
        'notifications' => ['admin_order_email', 'notify_new_order', 'notify_support'],
        'seo' => ['seo_title', 'seo_description', 'google_analytics_id', 'google_tag_manager_id'],
        'integrations' => ['zalo_oa_url', 'facebook_page_url', 'messenger_url', 'telegram_url', 'webhook_url', 'sms_provider'],
        'social' => ['youtube_url', 'tiktok_url', 'instagram_url'],
        'security' => ['login_attempts', 'session_timeout_minutes'],
    ];

    public function index(): View
    {
        return view('admin.settings.index', ['settings' => Setting::all()->keyBy('key'), 'groups' => self::GROUPS]);
    }

    public function update(Request $request): RedirectResponse
    {
        $allowed = collect(self::GROUPS)->flatten()->all();
        $validated = $request->validate(['settings' => ['required', 'array'], 'settings.*' => ['nullable', 'string', 'max:2000']]);
        foreach ($validated['settings'] as $key => $value) {
            if (! in_array($key, $allowed, true)) {
                continue;
            }
            $group = collect(self::GROUPS)->search(fn (array $keys) => in_array($key, $keys, true));
            Setting::updateOrCreate(['key' => $key], ['group' => $group ?: 'general', 'value' => (string) ($value ?? ''), 'type' => is_numeric($value) ? 'integer' : 'string', 'is_public' => ! in_array($key, ['webhook_url', 'admin_order_email'], true)]);
        }

        return back()->with('success', 'Toàn bộ cấu hình hệ thống đã được lưu.');
    }
}
