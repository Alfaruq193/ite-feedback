<?php

namespace Database\Factories;

use App\Models\ProblemCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProblemCategory>
 */
class ProblemCategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_name' => fake()->randomElement(['Jaringan', 'Akun & Akses', 'Software', 'Printer', 'Hardware']),
            'symptom_label' => fake()->unique()->sentence(3),
            'is_self_solvable' => fake()->boolean(),
            'is_other' => false,
        ];
    }

    public function selfSolvable(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_self_solvable' => true,
        ]);
    }

    public function other(): static
    {
        return $this->state(fn (array $attributes): array => [
            'group_name' => 'Lainnya',
            'symptom_label' => 'Lainnya (Tidak Ada di Daftar)',
            'is_self_solvable' => false,
            'is_other' => true,
        ]);
    }
}
