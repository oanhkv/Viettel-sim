<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::published()
            ->with('author:id,name')
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = '%'.$request->string('q')->trim()->toString().'%';
                $query->where(fn ($inner) => $inner->where('title', 'like', $keyword)->orWhere('excerpt', 'like', $keyword));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('news.index', [
            'posts' => $posts,
            'featuredPosts' => Post::published()->with('author:id,name')->where('is_featured', true)->latest('published_at')->limit(3)->get(),
            'categories' => Post::published()
                ->selectRaw('category, COUNT(*) as total')
                ->groupBy('category')
                ->orderByDesc('total')
                ->get(),
            'totalPosts' => Post::published()->count(),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && $post->published_at?->isPast(), 404);
        $post->increment('views');

        return view('news.show', [
            'post' => $post->load('author:id,name'),
            'relatedPosts' => Post::published()
                ->whereKeyNot($post->id)
                ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$post->category])
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
