<?php

namespace App\Models;

use Database\Factories\TrainingBatchFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingBatch extends Model
{
    /** @use HasFactory<TrainingBatchFactory> */
    use HasFactory;

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_UPCOMING,
        self::STATUS_ONGOING,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'training_program_id',
        'name',
        'code',
        'start_date',
        'end_date',
        'schedule',
        'venue',
        'capacity',
        'status',
        'is_accepting_enrollments',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_accepting_enrollments' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function approvedEnrollments(): HasMany
    {
        return $this->enrollments()->where('status', Enrollment::STATUS_APPROVED);
    }

    public function certificateBatch(): HasOne
    {
        return $this->hasOne(CertificateBatch::class);
    }

    public function enrolledCount(): int
    {
        if (array_key_exists('approved_enrollments_count', $this->attributes)) {
            return (int) $this->attributes['approved_enrollments_count'];
        }

        $count = (int) $this->approvedEnrollments()->count();
        $this->attributes['approved_enrollments_count'] = $count;
        $this->syncOriginalAttribute('approved_enrollments_count');

        return $count;
    }

    public function remainingSlots(): int
    {
        return max(0, $this->capacity - $this->enrolledCount());
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_UPCOMING, self::STATUS_ONGOING]);
    }

    public function getScheduleRangeAttribute(): string
    {
        return $this->start_date->format('M j, Y').' — '.$this->end_date->format('M j, Y');
    }
}
