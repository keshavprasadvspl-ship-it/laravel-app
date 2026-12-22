<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class NavigationItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(NavigationItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    public function activeChildren(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public static function getActiveTree(string $location)
    {
        return Cache::remember("nav_tree.{$location}", 3600, function () use ($location) {
            return static::where('location', $location)
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->with(['activeChildren.activeChildren.activeChildren'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        });
    }

    public static function clearCache(): void
    {
        foreach (['header', 'footer_col_1', 'footer_col_2', 'footer_col_3', 'footer_col_4', 'social_top', 'social_footer'] as $loc) {
            Cache::forget("nav_tree.{$loc}");
        }
    }
}
