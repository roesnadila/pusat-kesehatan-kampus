<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'subtitle' => fake()->sentence(16),
            'image' => 'images/hero-klinik.jpg',
            'cta_label' => 'Lihat Jadwal Layanan',
            'cta_url' => '/layanan',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
