<?php

namespace App\Models;

use App\Enums\SatisfactionScore;
use Database\Factories\ItFeedbackFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable([
    'employee_name',
    'department_id',
    'location_id',
    'device_type',
    'problem_category_id',
    'other_problem_desc',
    'verified_category_id',
    'satisfaction_score',
    'additional_notes',
    'qr_token_id',
    'created_at',
])]
class ItFeedback extends Model
{
    /** @use HasFactory<ItFeedbackFactory> */
    use HasFactory;

    protected $table = 'it_feedbacks';

    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'satisfaction_score' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return BelongsTo<ProblemCategory, $this>
     */
    public function problemCategory(): BelongsTo
    {
        return $this->belongsTo(ProblemCategory::class, 'problem_category_id');
    }

    /**
     * @return BelongsTo<ProblemCategory, $this>
     */
    public function verifiedCategory(): BelongsTo
    {
        return $this->belongsTo(ProblemCategory::class, 'verified_category_id');
    }

    /**
     * @return BelongsTo<QrToken, $this>
     */
    public function qrToken(): BelongsTo
    {
        return $this->belongsTo(QrToken::class, 'qr_token_id');
    }

    public function effectiveCategory(): ?ProblemCategory
    {
        return $this->verifiedCategory ?? $this->problemCategory;
    }

    public function needsVerification(): bool
    {
        return ($this->problemCategory?->is_other ?? false) && $this->verified_category_id === null;
    }

    public function satisfactionLabel(): string
    {
        return SatisfactionScore::tryFrom($this->satisfaction_score)?->label() ?? '-';
    }

    public function ticketCode(): string
    {
        return '#IT-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @param  Builder<self>  $query
     * @param  array<string, mixed>  $filters
     * @return Builder<self>
     */
    #[Scope]
    protected function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['date_from'])) {
            $query->where('it_feedbacks.created_at', '>=', Carbon::parse((string) $filters['date_from'])->startOfDay());
        }

        if (! empty($filters['date_to'])) {
            $query->where('it_feedbacks.created_at', '<=', Carbon::parse((string) $filters['date_to'])->endOfDay());
        }

        if (! empty($filters['department_id'])) {
            $query->where('it_feedbacks.department_id', (int) $filters['department_id']);
        }

        if (! empty($filters['location_id'])) {
            $query->where('it_feedbacks.location_id', (int) $filters['location_id']);
        }

        if (! empty($filters['device_type'])) {
            $query->where('it_feedbacks.device_type', (string) $filters['device_type']);
        }

        if (! empty($filters['category_id'])) {
            $query->whereRaw(
                'COALESCE(it_feedbacks.verified_category_id, it_feedbacks.problem_category_id) = ?',
                [(int) $filters['category_id']],
            );
        }

        if (! empty($filters['satisfaction_score'])) {
            $query->where('it_feedbacks.satisfaction_score', (int) $filters['satisfaction_score']);
        }

        if (! empty($filters['verification_status'])) {
            if ($filters['verification_status'] === 'needs_review') {
                $query->whereNull('it_feedbacks.verified_category_id')
                    ->whereHas('problemCategory', function (Builder $categoryQuery): void {
                        $categoryQuery->where('is_other', true);
                    });
            } elseif ($filters['verification_status'] === 'verified') {
                $query->where(function (Builder $verificationQuery): void {
                    $verificationQuery->whereNotNull('it_feedbacks.verified_category_id')
                        ->orWhereHas('problemCategory', function (Builder $categoryQuery): void {
                            $categoryQuery->where('is_other', false);
                        });
                });
            }
        }

        if (! empty($filters['search']) && is_string($filters['search'])) {
            $search = trim($filters['search']);

            if ($search !== '') {
                $term = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search).'%';

                $query->where(function (Builder $searchQuery) use ($term): void {
                    $searchQuery->where('it_feedbacks.employee_name', 'ilike', $term)
                        ->orWhere('it_feedbacks.other_problem_desc', 'ilike', $term)
                        ->orWhere('it_feedbacks.additional_notes', 'ilike', $term);
                });
            }
        }

        return $query;
    }
}
