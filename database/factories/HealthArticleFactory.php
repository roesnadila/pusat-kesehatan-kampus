<?php

namespace Database\Factories;

use App\Models\HealthArticle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<HealthArticle>
 */
class HealthArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'category' => fake()->randomElement(config('site.article_categories', ['Pencegahan', 'Gizi & Pola Hidup', 'Kesehatan Mental'])),
            'excerpt' => fake()->sentence(18),
            'content' => implode("\n\n", fake()->paragraphs(4)),
            'image' => 'images/artikel-mental.jpg',
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
            'status' => HealthArticle::STATUS_PUBLISHED,
        ];
    }
}
