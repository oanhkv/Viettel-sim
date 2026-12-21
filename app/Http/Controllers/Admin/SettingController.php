<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const ALLOWED_KEYS = [
        'site_name', 'hotline', 'support_email', 'company_address',
        'free_shipping_threshold', 'reservation_minutes', 'maintenance_notice',
    ];

    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => Setting::whereIn('key', self::ALLOWED_KEYS)->get()->keyBy('key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.site_name' => ['required', 'string', 'max:100'],
            'settings.hotline' => ['required', 'string', 'max:20'],
            'settings.support_email' => ['required', 'email', 'max:255'],
            'settings.company_address' => ['required', 'string', 'max:255'],
            'settings.free_shipping_threshold' => ['required', 'integer', 'min:0'],
            'settings.reservation_minutes' => ['required', 'integer', 'min:5', 'max:120'],
            'settings.maintenance_notice' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            if (! in_array($key, self::ALLOWED_KEYS, true)) {
                continue;
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'general', 'value' => (string) $value, 'type' => is_numeric($value) ? 'integer' : 'string', 'is_public' => true],
            );
        }

        return back()->with('success', 'Cấu hình hệ thống đã được lưu.');
    }
}
