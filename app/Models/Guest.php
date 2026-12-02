<?php

namespace App\Models;

use Database\Factories\GuestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string|null $organization
 * @property string|null $phone
 * @property string $purpose
 * @property string|null $host_name
 * @property Carbon $check_in_at
 * @property Carbon|null $check_out_at
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name',
    'organization',
    'phone',
    'purpose',
    'host_name',
    'check_in_at',
    'check_out_at',
    'status',
])]
class Guest extends Model
{
    public const STATUS_CHECKED_IN = 'checked_in';

    public const STATUS_CHECKED_OUT = 'checked_out';

    /** @use HasFactory<GuestFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function checkedIn(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CHECKED_IN);
    }

    #[Scope]
    protected function checkedOut(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CHECKED_OUT);
    }

    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $needle = '%'.Str::lower($term).'%';

        return $query->where(function (Builder $query) use ($needle): void {
            $query->whereRaw('LOWER(name) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(COALESCE(organization, \'\')) LIKE ?', [$needle]);
        });
    }

    #[Scope]
    protected function withStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, [self::STATUS_CHECKED_IN, self::STATUS_CHECKED_OUT], true)
            ? $query->where('status', $status)
            : $query;
    }

    #[Scope]
    protected function visitedBetween(Builder $query, ?string $from, ?string $to): Builder
    {
        if (filled($from)) {
            $query->whereDate('check_in_at', '>=', $from);
        }

        if (filled($to)) {
            $query->whereDate('check_in_at', '<=', $to);
        }

        return $query;
    }
}
