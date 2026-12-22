<?php

namespace App\Services;

use App\Enums\SimStatus;
use App\Models\Sim;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Session\Store;

class CartService
{
    private const SESSION_KEY = 'cart.sim_ids';

    public function __construct(private readonly Store $session) {}

    /** @return array<int, int> */
    public function ids(): array
    {
        return array_values(array_unique(array_map('intval', $this->session->get(self::SESSION_KEY, []))));
    }

    public function items(): Collection
    {
        $ids = $this->ids();

        if ($ids === []) {
            return new Collection;
        }

        return Sim::query()
            ->with(['category:id,name', 'warehouse:id,name', 'servicePackage'])
            ->whereIn('id', $ids)
            ->orderByRaw('CASE id '.collect($ids)->map(fn (int $id, int $position): string => "WHEN {$id} THEN {$position}")->implode(' ').' END')
            ->get();
    }

    public function add(Sim $sim): bool
    {
        if (! $sim->isAvailable()) {
            return false;
        }

        $ids = $this->ids();

        if (! in_array($sim->id, $ids, true)) {
            $ids[] = $sim->id;
            $this->session->put(self::SESSION_KEY, $ids);
        }

        return true;
    }

    public function remove(Sim $sim): void
    {
        $this->session->put(
            self::SESSION_KEY,
            array_values(array_filter($this->ids(), fn (int $id): bool => $id !== $sim->id)),
        );
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return count($this->ids());
    }

    public function subtotal(): int
    {
        return (int) $this->items()->where('status', SimStatus::Available)->sum('price');
    }
}
