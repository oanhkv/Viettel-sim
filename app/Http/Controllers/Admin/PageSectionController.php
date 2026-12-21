<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.page-sections.index', ['sections' => PageSection::when($request->filled('page'), fn ($q) => $q->where('page', $request->string('page')))->orderBy('page')->orderBy('sort_order')->paginate(30)->withQueryString()]);
    }

    public function create(): View
    {
        return view('admin.page-sections.form', ['section' => new PageSection]);
    }

    public function store(Request $request): RedirectResponse
    {
        PageSection::create($this->normalized($request));

        return redirect()->route('admin.page-sections.index')->with('success', 'Khối nội dung đã được thêm.');
    }

    public function edit(PageSection $pageSection): View
    {
        return view('admin.page-sections.form', ['section' => $pageSection]);
    }

    public function update(Request $request, PageSection $pageSection): RedirectResponse
    {
        $pageSection->update($this->normalized($request));

        return redirect()->route('admin.page-sections.index')->with('success', 'Khối nội dung đã được cập nhật.');
    }

    public function destroy(PageSection $pageSection): RedirectResponse
    {
        $pageSection->delete();

        return back()->with('success', 'Đã xóa khối nội dung.');
    }

    private function normalized(Request $request): array
    {
        $data = $request->validate([
            'page' => ['required', 'in:home,catalog,footer'], 'type' => ['required', 'in:announcement,hero,banner,features,testimonial,cta'], 'name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'], 'subtitle' => ['nullable', 'string', 'max:500'], 'content_text' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'url', 'max:500'], 'link_text' => ['nullable', 'string', 'max:100'], 'link_url' => ['nullable', 'string', 'max:500'],
            'audience' => ['required', 'in:all,guest,member,vip'], 'starts_at' => ['nullable', 'date'], 'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'], 'sort_order' => ['required', 'integer', 'min:0', 'max:999'], 'is_active' => ['nullable', 'boolean'],
        ]);
        $content = $data['content_text'] ?? '';
        unset($data['content_text']);

        return [...$data, 'content' => ['text' => $content], 'is_active' => $request->boolean('is_active')];
    }
}
