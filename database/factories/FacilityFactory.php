<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Ruang '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'description' => fake()->paragraph(2),
            'location' => 'Gedung Layanan Kesehatan Kampus Lt. 1',
            'capacity' => fake()->numberBetween(4, 15).' orang',
            'image' => 'images/fasilitas-poli.jpg',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
