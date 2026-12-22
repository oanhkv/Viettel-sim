<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $promotions = Promotion::active()
            ->when($request->filled('type'), fn ($query) => $query->where('discount_type', $request->string('type')->toString()))
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('promotions.index', [
            'promotions' => $promotions,
            'featuredPromotion' => Promotion::active()->where('is_featured', true)->orderBy('sort_order')->first(),
            'activeCount' => Promotion::active()->count(),
            'couponCount' => Promotion::active()->whereNotNull('coupon_code')->count(),
        ]);
    }

    public function show(Promotion $promotion): View
    {
        abort_unless(Promotion::active()->whereKey($promotion->id)->exists(), 404);

        return view('promotions.show', [
            'promotion' => $promotion,
            'relatedPromotions' => Promotion::active()->whereKeyNot($promotion->id)->orderBy('sort_order')->limit(3)->get(),
        ]);
    }
}
