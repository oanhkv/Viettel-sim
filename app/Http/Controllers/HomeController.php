<?php

namespace App\Http\Controllers;

use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\Promotion;
use App\Models\Sim;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $audience = 'guest';
        if (auth()->check()) {
            auth()->user()->loadMissing('membership.tier');
            $audience = auth()->user()->membership?->tier?->rank >= 4 ? 'vip' : 'member';
        }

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
            'promotions' => Promotion::active()->where('is_featured', true)->orderBy('sort_order')->limit(3)->get(),
            'posts' => Post::published()->where('is_featured', true)->latest('published_at')->limit(3)->get(),
            'sections' => PageSection::visible('home', $audience)->get(),
            'simCollections' => collect(['Lộc phát', 'Thần tài', 'Tứ quý', 'Dễ nhớ'])->mapWithKeys(fn (string $pattern) => [
                $pattern => Sim::with('category:id,name,slug')->where('status', SimStatus::Available)->whereJsonContains('number_patterns', $pattern)->limit(4)->get(),
            ]),
        ]);
    }
}
