<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\SimStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\SimResource;
use App\Models\Sim;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SimController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $sorts = ['price', 'created_at', 'phone_number'];
        $sort = in_array($request->string('sort')->toString(), $sorts, true) ? $request->string('sort')->toString() : 'created_at';
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';

        $sims = Sim::query()
            ->with(['category:id,name,slug', 'warehouse:id,name', 'servicePackage'])
            ->where('status', SimStatus::Available)
            ->where('is_active', true)
            ->when($request->filled('q'), fn ($query) => $query->where('phone_number', 'like', '%'.$request->string('q')->replace(['.', ' '], '')->toString().'%'))
            ->when($request->filled('prefix'), fn ($query) => $query->where('prefix', $request->string('prefix')->toString()))
            ->when($request->filled('category'), fn ($query) => $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')->toString())))
            ->orderBy($sort, $direction)
            ->orderBy('id')
            ->paginate(min($request->integer('per_page', 16), 50));

        return SimResource::collection($sims);
    }

    public function show(Sim $sim): SimResource
    {
        abort_unless($sim->is_active && $sim->status === SimStatus::Available, 404);

        return new SimResource($sim->load(['category:id,name,slug', 'warehouse:id,name', 'servicePackage']));
    }
}
