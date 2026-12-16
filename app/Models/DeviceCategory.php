<?php

namespace App\Models;

use Database\Factories\DeviceCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'is_other'])]
class DeviceCategory extends Model
{
    /** @use HasFactory<DeviceCategoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_other' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<ProblemCategory, $this>
     */
    public function problemCategories(): BelongsToMany
    {
        return $this->belongsToMany(ProblemCategory::class, 'device_category_problem_category');
    }

    /**
     * @return HasMany<ItFeedback, $this>
     */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(ItFeedback::class, 'device_type', 'name');
    }
}
