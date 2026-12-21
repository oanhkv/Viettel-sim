<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'posts' => Post::published()->with('author:id,name')->latest('published_at')->paginate(9),
            'featuredPosts' => Post::published()->where('is_featured', true)->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && $post->published_at?->isPast(), 404);
        $post->increment('views');

        return view('news.show', [
            'post' => $post->load('author:id,name'),
            'relatedPosts' => Post::published()->whereKeyNot($post->id)->where('category', $post->category)->latest('published_at')->limit(3)->get(),
        ]);
    }
}
