<?php

namespace App\Models;

use App\Concerns\HasUniqueSlug;
use App\Support\ImagePath;
use Database\Factories\StoneFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $colour
 * @property string|null $finish
 * @property string|null $pattern
 * @property string|null $description
 * @property array<int, string>|null $applications
 * @property string $image
 * @property bool $is_featured
 * @property bool $is_published
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string|null $image_url
 */
#[Fillable([
    'name', 'slug', 'colour', 'finish', 'pattern', 'description',
    'applications', 'image', 'is_featured', 'is_published', 'sort_order',
])]
class Stone extends Model
{
    /** @use HasFactory<StoneFactory> */
    use HasFactory, HasUniqueSlug;

    protected $appends = ['image_url'];

    /**
     * Scope to published stones.
     *
     * @param  Builder<Stone>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Scope to featured stones.
     *
     * @param  Builder<Stone>  $query
     */
    #[Scope]
    protected function featured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * Public URL for the stone image.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => ImagePath::url($this->image));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'applications' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
