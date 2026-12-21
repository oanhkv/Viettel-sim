<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Contracts\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        return view('promotions.index', ['promotions' => Promotion::active()->orderBy('sort_order')->latest()->paginate(12)]);
    }

    public function show(Promotion $promotion): View
    {
        abort_unless(Promotion::active()->whereKey($promotion->id)->exists(), 404);

        return view('promotions.show', compact('promotion'));
    }
}
