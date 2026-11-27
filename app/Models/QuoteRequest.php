<?php

namespace App\Models;

use Database\Factories\QuoteRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $whatsapp
 * @property string|null $email
 * @property string $country
 * @property string|null $city
 * @property string $service
 * @property string|null $project_location
 * @property string|null $preferred_stone
 * @property string|null $dimensions
 * @property string|null $budget
 * @property string|null $message
 * @property array<string, mixed>|null $details
 * @property array<int, array{path: string, name?: string, mime?: string|null}>|null $attachments
 * @property string $status
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name', 'whatsapp', 'email', 'country', 'city', 'service',
    'project_location', 'preferred_stone', 'dimensions', 'budget',
    'message', 'details', 'attachments', 'status', 'ip_address',
])]
class QuoteRequest extends Model
{
    /** @use HasFactory<QuoteRequestFactory> */
    use HasFactory;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_QUOTED = 'quoted';

    public const STATUS_CLOSED = 'closed';

    /**
     * Scope to new (unhandled) requests.
     *
     * @param  Builder<QuoteRequest>  $query
     */
    #[Scope]
    protected function new(Builder $query): void
    {
        $query->where('status', self::STATUS_NEW);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'details' => 'array',
            'attachments' => 'array',
        ];
    }
}
