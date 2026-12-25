<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'summary' => fake()->sentence(14),
            'content' => implode("\n\n", fake()->paragraphs(3)),
            'image' => null,
            'is_pinned' => false,
            'published_at' => now()->subDays(fake()->numberBetween(0, 15)),
            'status' => Announcement::STATUS_PUBLISHED,
        ];
    }
}
