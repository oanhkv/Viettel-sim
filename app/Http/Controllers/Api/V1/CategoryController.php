<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\SimStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['sims' => fn ($query) => $query->where('status', SimStatus::Available)->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return CategoryResource::collection($categories);
    }
}
