<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /**
     * Register the slug generation hook.
     */
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            if (empty($model->slug)) {
                $model->slug = static::uniqueSlugFor($model->title ?? $model->name, $model->id);
            }
        });
    }

    /**
     * Generate a unique slug for the model.
     */
    protected static function uniqueSlugFor(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $count = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$count++;
        }

        return $slug;
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
