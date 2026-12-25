<?php

namespace App\Models;

use App\Support\MediaStorage;
use Database\Factories\HealthArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'title',
    'slug',
    'category',
    'excerpt',
    'content',
    'image',
    'author_id',
    'published_at',
    'status',
])]
class HealthArticle extends Model
{
    /** @use HasFactory<HealthArticleFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $needle = '%'.Str::lower(trim($term)).'%';

        return $query->where(function (Builder $q) use ($needle) {
            $q->whereRaw('LOWER(title) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(excerpt) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(category) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(content) LIKE ?', [$needle]);
        });
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! $category || $category === 'all') {
            return $query;
        }

        return $query->whereRaw('LOWER(category) = ?', [Str::lower(trim($category))]);
    }

    public function getImageUrlAttribute(): string
    {
        return MediaStorage::url($this->image, 'images/artikel-mental.jpg');
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->isPublished() ? 'Terbit' : 'Draft';
    }
}
