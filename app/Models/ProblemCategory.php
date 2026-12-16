<?php

namespace App\Models;

use Database\Factories\ProblemCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['group_name', 'symptom_label', 'is_self_solvable', 'is_other'])]
class ProblemCategory extends Model
{
    /** @use HasFactory<ProblemCategoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_self_solvable' => 'boolean',
            'is_other' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<DeviceCategory, $this>
     */
    public function deviceCategories(): BelongsToMany
    {
        return $this->belongsToMany(DeviceCategory::class, 'device_category_problem_category');
    }

    /**
     * @return HasMany<ItFeedback, $this>
     */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(ItFeedback::class, 'problem_category_id');
    }

    /**
     * @return HasMany<ItFeedback, $this>
     */
    public function verifiedFeedbacks(): HasMany
    {
        return $this->hasMany(ItFeedback::class, 'verified_category_id');
    }

    public function appliesToDevice(string $deviceName): bool
    {
        if ($this->is_other) {
            return true;
        }

        $linkedDevices = $this->relationLoaded('deviceCategories')
            ? $this->deviceCategories
            : $this->deviceCategories()->get(['device_categories.id', 'device_categories.name']);

        if ($linkedDevices->isEmpty()) {
            return true;
        }

        return $linkedDevices->contains('name', $deviceName);
    }
}
