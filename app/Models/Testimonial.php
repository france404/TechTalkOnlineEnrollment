<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    public const MIN_RATING = 1;

    public const MAX_RATING = 5;

    public const DEFAULT_ROLE = 'TechTalk Graduate';

    protected $fillable = [
        'user_id',
        'enrollment_id',
        'rating',
        'role_title',
        'quote',
        'is_published',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Public homepage name, e.g. "Joshua M."
     */
    public function displayName(): string
    {
        $user = $this->user;

        if ($user === null) {
            return 'TechTalk Graduate';
        }

        $lastInitial = mb_strtoupper(mb_substr((string) $user->last_name, 0, 1));

        return trim($user->first_name.($lastInitial !== '' ? ' '.$lastInitial.'.' : ''));
    }

    public function displayRole(): string
    {
        $role = trim((string) $this->role_title);

        return $role !== '' ? $role : self::DEFAULT_ROLE;
    }

    /**
     * Latest enrollment that qualifies the applicant to rate training.
     */
    public static function eligibleEnrollmentFor(User $user): ?Enrollment
    {
        return Enrollment::query()
            ->with(['program', 'batch'])
            ->where('user_id', $user->id)
            ->where('status', Enrollment::STATUS_APPROVED)
            ->where(function (Builder $query): void {
                $query->whereHas('certificate', function (Builder $certificateQuery): void {
                    $certificateQuery->where('status', Certificate::STATUS_RELEASED);
                })->orWhereHas('batch', function (Builder $batchQuery): void {
                    $batchQuery->where('status', TrainingBatch::STATUS_COMPLETED);
                });
            })
            ->latest('id')
            ->first();
    }

    public static function userCanSubmit(User $user): bool
    {
        return $user->isApplicant() && self::eligibleEnrollmentFor($user) !== null;
    }

    public static function defaultRoleTitle(User $user, ?Enrollment $enrollment = null): string
    {
        $occupation = trim((string) $user->profile?->occupation);

        if ($occupation !== '') {
            return $occupation;
        }

        $programTitle = trim((string) $enrollment?->program?->title);

        return $programTitle !== '' ? $programTitle : self::DEFAULT_ROLE;
    }
}
