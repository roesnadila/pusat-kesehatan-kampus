<?php

namespace App\Models;

use App\Support\MediaStorage;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'description',
    'location',
    'capacity',
    'image',
    'is_active',
    'sort_order',
])]
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $needle = '%'.Str::lower(trim($term)).'%';

        return $query->where(function (Builder $q) use ($needle) {
            $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(description) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(location) LIKE ?', [$needle]);
        });
    }

    public function getImageUrlAttribute(): string
    {
        return MediaStorage::url($this->image, 'images/fasilitas-poli.jpg');
    }
}
