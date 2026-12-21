<?php

namespace App\Http\Controllers;

use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\Sim;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredSims = Sim::query()
            ->with('category:id,name,slug')
            ->where('status', SimStatus::Available)
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest('id')
            ->limit(8)
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['sims' => fn ($query) => $query->where('status', SimStatus::Available)->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('home', [
            'featuredSims' => $featuredSims,
            'categories' => $categories,
            'availableCount' => Sim::where('status', SimStatus::Available)->where('is_active', true)->count(),
        ]);
    }
}
