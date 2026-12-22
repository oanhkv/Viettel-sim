<?php

namespace App\Http\Controllers;

use App\Enums\SimStatus;
use App\Enums\SimType;
use App\Models\Category;
use App\Models\Sim;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $sorts = [
            'newest' => ['created_at', 'desc'],
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            'number_asc' => ['phone_number', 'asc'],
        ];
        $sort = $sorts[$request->string('sort')->toString()] ?? $sorts['newest'];

        $sims = Sim::query()
            ->with(['category:id,name,slug', 'warehouse:id,name', 'servicePackage'])
            ->where('status', SimStatus::Available)
            ->where('is_active', true)
            ->when($request->filled('q'), fn ($query) => $query->where('phone_number', 'like', '%'.$request->string('q')->replace(['.', ' '], '')->toString().'%'))
            ->when($request->filled('prefix'), fn ($query) => $query->where('prefix', $request->string('prefix')->toString()))
            ->when($request->filled('category'), fn ($query) => $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')->toString())))
            ->when($request->string('format')->toString() === 'physical', fn ($query) => $query->where('sim_type', '!=', SimType::Esim->value))
            ->when($request->string('format')->toString() === 'esim', fn ($query) => $query->where('sim_type', SimType::Esim->value))
            ->when($request->filled('type'), fn ($query) => $query->where('sim_type', $request->string('type')->toString()))
            ->when($request->filled('pattern'), fn ($query) => $query->whereJsonContains('number_patterns', $request->string('pattern')->toString()))
            ->when($request->integer('min_price') > 0, fn ($query) => $query->where('price', '>=', $request->integer('min_price')))
            ->when($request->integer('max_price') > 0, fn ($query) => $query->where('price', '<=', $request->integer('max_price')))
            ->orderBy($sort[0], $sort[1])
            ->orderBy('id')
            ->paginate(16)
            ->withQueryString();

        return view('catalog.index', [
            'sims' => $sims,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'slug']),
            'prefixes' => ['032', '033', '034', '035', '036', '037', '038', '039', '086', '096', '097', '098'],
            'patterns' => ['Tam hoa', 'Tứ quý', 'Ngũ quý', 'Lộc phát', 'Thần tài', 'Tiến lên', 'Gánh đảo', 'Dễ nhớ'],
            'simTypes' => SimType::cases(),
        ]);
    }

    public function show(Sim $sim): View
    {
        abort_unless($sim->is_active, 404);
        $sim->load(['category:id,name,slug', 'warehouse:id,name', 'servicePackage']);

        $relatedSims = Sim::query()
            ->with(['category:id,name', 'servicePackage'])
            ->where('status', SimStatus::Available)
            ->where('is_active', true)
            ->where('category_id', $sim->category_id)
            ->whereKeyNot($sim->id)
            ->limit(4)
            ->get();

        return view('catalog.show', compact('sim', 'relatedSims'));
    }
}
