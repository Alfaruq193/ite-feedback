<?php

namespace Database\Factories;

use App\Models\DeviceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeviceCategory>
 */
class DeviceCategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'is_other' => false,
        ];
    }

    public function other(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => 'Lainnya',
            'is_other' => true,
        ]);
    }
}
