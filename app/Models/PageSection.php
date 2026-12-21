<?php

namespace App\Models;

use Database\Factories\PageSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'page', 'type', 'name', 'title', 'subtitle', 'content', 'image', 'link_text',
    'link_url', 'settings', 'audience', 'starts_at', 'ends_at', 'sort_order', 'is_active',
])]
class PageSection extends Model
{
    /** @use HasFactory<PageSectionFactory> */
    use HasFactory;

    public function scopeVisible(Builder $query, string $page, string $audience = 'all'): Builder
    {
        return $query->where('page', $page)->where('is_active', true)
            ->whereIn('audience', ['all', $audience])
            ->where(fn (Builder $inner) => $inner->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $inner) => $inner->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('sort_order');
    }

    protected function casts(): array
    {
        return [
            'content' => 'array', 'settings' => 'array', 'starts_at' => 'datetime',
            'ends_at' => 'datetime', 'sort_order' => 'integer', 'is_active' => 'boolean',
        ];
    }
}
