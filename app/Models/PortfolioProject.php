<?php

namespace App\Models;

use App\Concerns\HasUniqueSlug;
use App\Support\ImagePath;
use Database\Factories\PortfolioProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $category
 * @property string|null $style
 * @property string|null $description
 * @property string|null $stone_type
 * @property string|null $finish
 * @property string|null $location
 * @property string $image
 * @property array<int, string>|null $gallery
 * @property bool $is_inspiration
 * @property bool $is_featured
 * @property bool $is_published
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string|null $image_url
 * @property-read array<int, string> $gallery_urls
 */
#[Fillable([
    'title', 'slug', 'category', 'style', 'description', 'stone_type', 'finish',
    'location', 'image', 'gallery', 'is_inspiration', 'is_featured',
    'is_published', 'sort_order',
])]
class PortfolioProject extends Model
{
    /** @use HasFactory<PortfolioProjectFactory> */
    use HasFactory, HasUniqueSlug;

    protected $appends = ['image_url', 'gallery_urls'];

    public const CATEGORY_KITCHEN = 'kitchen';

    public const CATEGORY_MEMORIAL = 'memorial';

    public const CATEGORY_OTHER = 'other';

    /**
     * Scope to published projects.
     *
     * @param  Builder<PortfolioProject>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Scope to featured projects.
     *
     * @param  Builder<PortfolioProject>  $query
     */
    #[Scope]
    protected function featured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * Public URL for the primary image.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => ImagePath::url($this->image));
    }

    /**
     * Public URLs for gallery images.
     *
     * @return Attribute<list<string>, never>
     */
    protected function galleryUrls(): Attribute
    {
        return Attribute::get(fn () => ImagePath::urls($this->gallery));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'is_inspiration' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }
}
