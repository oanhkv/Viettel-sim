<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::with('author:id,name')->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%'))->latest()->paginate(20)->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Post::create([...$data, 'author_id' => $request->user()->id, 'slug' => Str::slug($data['slug'] ?: $data['title']), 'is_featured' => $request->boolean('is_featured')]);

        return redirect()->route('admin.posts.index')->with('success', 'Tin tức đã được tạo.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post);
        $post->update([...$data, 'slug' => Str::slug($data['slug'] ?: $data['title']), 'is_featured' => $request->boolean('is_featured')]);

        return redirect()->route('admin.posts.index')->with('success', 'Tin tức đã được cập nhật.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Đã xóa bài viết.');
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'], 'slug' => ['nullable', 'string', 'max:255', Rule::unique('posts')->ignore($post)],
            'category' => ['required', 'string', 'max:80'], 'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'], 'cover_image' => ['nullable', 'url', 'max:500'],
            'status' => ['required', 'in:draft,published'], 'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:255'], 'seo_description' => ['nullable', 'string', 'max:500'], 'is_featured' => ['nullable', 'boolean'],
        ]);
    }
}
