<?php

namespace Database\Factories;

use App\Models\HealthService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<HealthService>
 */
class HealthServiceFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Layanan '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'description' => fake()->paragraph(3),
            'staff_name' => 'dr. '.fake()->name(),
            'staff_role' => fake()->randomElement(['Dokter Umum', 'Dokter Gigi', 'Perawat', 'Psikolog Klinis']),
            'service_day' => fake()->randomElement(['Senin – Jumat', 'Senin, Rabu, Jumat', 'Selasa & Kamis', 'Senin – Sabtu']),
            'start_time' => '08:00:00',
            'end_time' => '15:00:00',
            'location' => 'Ruang Poli '.fake()->numberBetween(1, 5).' (Lantai 1)',
            'extension' => 'Ext. '.fake()->numberBetween(101, 210),
            'status' => HealthService::STATUS_ACTIVE,
        ];
    }
}
