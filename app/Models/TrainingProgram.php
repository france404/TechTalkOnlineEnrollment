<?php

namespace App\Models;

use Database\Factories\TrainingProgramFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProgram extends Model
{
    /** @use HasFactory<TrainingProgramFactory> */
    use HasFactory;

    public const STATUS_OPEN = true;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'description',
        'duration',
        'fee',
        'early_bird_fee',
        'max_slots',
        'early_bird_slots',
        'enrollment_deadline',
        'early_bird_deadline',
        'is_enrollment_open',
        'is_featured',
        'is_active',
        'image_path',
        'hero_badge',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
            'early_bird_fee' => 'decimal:2',
            'enrollment_deadline' => 'date',
            'early_bird_deadline' => 'date',
            'is_enrollment_open' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function batches(): HasMany
    {
        return $this->hasMany(TrainingBatch::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort_order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function slotConsumingEnrollments(): HasMany
    {
        return $this->enrollments()->whereIn('status', [
            Enrollment::STATUS_PENDING,
            Enrollment::STATUS_UNDER_REVIEW,
            Enrollment::STATUS_APPROVED,
            Enrollment::STATUS_WAITLISTED,
        ]);
    }

    public function earlyBirdConsumingEnrollments(): HasMany
    {
        return $this->slotConsumingEnrollments()
            ->where('enrollment_type', Enrollment::TYPE_EARLY_BIRD);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_enrollment_open', true);
    }

    /**
     * Count enrollments that consume a slot (pending, under review, approved, waitlisted).
     */
    public function slotConsumingCount(): int
    {
        return $this->rememberedCount(
            'slot_consuming_enrollments_count',
            fn (): int => (int) $this->slotConsumingEnrollments()->count(),
        );
    }

    /**
     * Count early bird enrollments consuming the early bird slot pool.
     */
    public function earlyBirdConsumingCount(): int
    {
        return $this->rememberedCount(
            'early_bird_consuming_enrollments_count',
            fn (): int => (int) $this->earlyBirdConsumingEnrollments()->count(),
        );
    }

    public function remainingSlots(): int
    {
        return max(0, $this->max_slots - $this->slotConsumingCount());
    }

    public function remainingEarlyBirdSlots(): int
    {
        return max(0, $this->early_bird_slots - $this->earlyBirdConsumingCount());
    }

    public function isFull(): bool
    {
        return $this->remainingSlots() === 0;
    }

    public function earlyBirdAvailable(): bool
    {
        if ($this->early_bird_deadline !== null && now()->startOfDay()->gt($this->early_bird_deadline)) {
            return false;
        }

        return $this->remainingEarlyBirdSlots() > 0;
    }

    public function isDeadlinePassed(): bool
    {
        return $this->enrollment_deadline !== null && now()->startOfDay()->gt($this->enrollment_deadline);
    }

    /**
     * Reuse a withCount attribute, and keep a fallback query from running twice.
     */
    protected function rememberedCount(string $attribute, callable $resolve): int
    {
        if (array_key_exists($attribute, $this->attributes)) {
            return (int) $this->attributes[$attribute];
        }

        $count = (int) $resolve();

        $this->attributes[$attribute] = $count;
        $this->syncOriginalAttribute($attribute);

        return $count;
    }
}
