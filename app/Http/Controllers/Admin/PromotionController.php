<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index(): View
    {
        return view('admin.promotions.index', ['promotions' => Promotion::orderBy('sort_order')->latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.promotions.form', ['promotion' => new Promotion]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Promotion::create($this->normalize($request, $data));

        return redirect()->route('admin.promotions.index')->with('success', 'Chương trình khuyến mại đã được tạo.');
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $data = $this->validated($request, $promotion);
        $promotion->update($this->normalize($request, $data));

        return redirect()->route('admin.promotions.index')->with('success', 'Khuyến mại đã được cập nhật.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $promotion->delete();

        return back()->with('success', 'Đã xóa khuyến mại.');
    }

    private function validated(Request $request, ?Promotion $promotion = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'], 'slug' => ['nullable', 'string', 'max:255', Rule::unique('promotions')->ignore($promotion)],
            'badge' => ['nullable', 'string', 'max:50'], 'description' => ['nullable', 'string', 'max:3000'], 'banner_image' => ['nullable', 'url', 'max:500'],
            'discount_type' => ['nullable', 'in:fixed,percent,gift'], 'discount_value' => ['nullable', 'numeric', 'min:0'], 'coupon_code' => ['nullable', 'string', 'max:30'],
            'target_type' => ['required', 'in:all,category,pattern,sim_type'], 'target_value' => ['nullable', 'string', 'max:255'], 'minimum_tier_slug' => ['nullable', 'string', 'max:30'],
            'rules_text' => ['nullable', 'string', 'max:2000'], 'starts_at' => ['nullable', 'date'], 'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'], 'is_featured' => ['nullable', 'boolean'], 'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function normalize(Request $request, array $data): array
    {
        $rulesText = $data['rules_text'] ?? null;
        unset($data['rules_text']);

        return [...$data, 'slug' => Str::slug($data['slug'] ?: $data['title']), 'rules' => $rulesText ? ['details' => preg_split('/\r\n|\r|\n/', $rulesText)] : null,
            'is_featured' => $request->boolean('is_featured'), 'is_active' => $request->boolean('is_active')];
    }
}
