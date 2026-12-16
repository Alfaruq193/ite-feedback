<?php

namespace Database\Factories;

use App\Enums\DeviceType;
use App\Models\Department;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItFeedback>
 */
class ItFeedbackFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_name' => fake()->name(),
            'department_id' => Department::factory(),
            'location_id' => Location::factory(),
            'device_type' => fake()->randomElement(DeviceType::values()),
            'problem_category_id' => ProblemCategory::factory(),
            'other_problem_desc' => null,
            'verified_category_id' => null,
            'satisfaction_score' => fake()->randomElement([1, 2, 2, 3, 3, 3]),
            'additional_notes' => fake()->optional(0.6)->sentence(),
            'qr_token_id' => QrToken::factory(),
            'created_at' => now()->subDays(fake()->numberBetween(0, 14)),
        ];
    }

    public function unverifiedOther(?string $description = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'other_problem_desc' => $description ?? 'Kendala khusus yang belum ada di daftar kategori.',
            'verified_category_id' => null,
        ]);
    }
}
