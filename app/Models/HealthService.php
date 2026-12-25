<?php

namespace App\Models;

use Database\Factories\HealthServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'description',
    'staff_name',
    'staff_role',
    'service_day',
    'start_time',
    'end_time',
    'location',
    'extension',
    'status',
    'created_by',
])]
class HealthService extends Model
{
    /** @use HasFactory<HealthServiceFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $needle = '%'.Str::lower(trim($term)).'%';

        return $query->where(function (Builder $q) use ($needle) {
            $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(staff_name) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(location) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(description) LIKE ?', [$needle]);
        });
    }

    public function scopeForDay(Builder $query, ?string $day): Builder
    {
        if (! $day || $day === 'all') {
            return $query;
        }

        $needle = '%'.Str::lower(trim($day)).'%';

        return $query->whereRaw('LOWER(service_day) LIKE ?', [$needle]);
    }

    public function getTimeRangeAttribute(): string
    {
        $start = substr((string) $this->start_time, 0, 5);
        $end = substr((string) $this->end_time, 0, 5);

        return str_replace(':', '.', $start).' – '.str_replace(':', '.', $end).' WITA';
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->isActive() ? 'Aktif' : 'Tidak Aktif';
    }
}
