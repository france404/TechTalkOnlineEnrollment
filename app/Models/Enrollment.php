<?php

namespace App\Models;

use App\Models\Concerns\EnsuresBatchBelongsToProgram;
use Database\Factories\EnrollmentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    /** @use HasFactory<EnrollmentFactory> */
    use EnsuresBatchBelongsToProgram;

    use HasFactory;

    public const TYPE_EARLY_BIRD = 'early_bird';

    public const TYPE_REGULAR = 'regular';

    public const ENROLLMENT_TYPES = [
        self::TYPE_EARLY_BIRD => 'Early Bird',
        self::TYPE_REGULAR => 'Regular',
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_WAITLISTED = 'waitlisted';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
        self::STATUS_WAITLISTED,
        self::STATUS_CANCELLED,
    ];

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PENDING_VERIFICATION = 'pending_verification';

    public const PAYMENT_VERIFIED = 'verified';

    public const PAYMENT_REJECTED = 'rejected';

    public const PAYMENT_PARTIALLY_PAID = 'partially_paid';

    public const PAYMENT_STATUSES = [
        self::PAYMENT_UNPAID => 'Unpaid',
        self::PAYMENT_PENDING_VERIFICATION => 'Pending Verification',
        self::PAYMENT_VERIFIED => 'Verified',
        self::PAYMENT_REJECTED => 'Rejected',
        self::PAYMENT_PARTIALLY_PAID => 'Partially Paid',
    ];

    protected $fillable = [
        'user_id',
        'training_program_id',
        'training_batch_id',
        'training_location_id',
        'reference_number',
        'enrollment_type',
        'status',
        'payment_status',
        'fee_amount',
        'remarks',
        'admin_remarks',
        'terms_accepted_at',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'approved_at',
        'rejected_at',
        'cancelled_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fee_amount' => 'decimal:2',
            'terms_accepted_at' => 'datetime',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class, 'training_batch_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(TrainingLocation::class, 'training_location_id');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(EnrollmentRequirement::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment(): HasMany
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function verifiedPaymentsTotal(): float
    {
        return (float) $this->payments()
            ->where('status', Payment::STATUS_VERIFIED)
            ->sum('amount');
    }

    public function pendingPaymentsTotal(): float
    {
        return (float) $this->payments()
            ->where('status', Payment::STATUS_PENDING_VERIFICATION)
            ->sum('amount');
    }

    /**
     * Amount still owed after verified payments only.
     */
    public function remainingBalance(): float
    {
        return max(0, round((float) $this->fee_amount - $this->verifiedPaymentsTotal(), 2));
    }

    /**
     * Amount the applicant may still submit (fee minus verified and pending).
     */
    public function remainingPayableAmount(): float
    {
        return max(
            0,
            round((float) $this->fee_amount - $this->verifiedPaymentsTotal() - $this->pendingPaymentsTotal(), 2)
        );
    }

    public function canSubmitPayment(): bool
    {
        if (in_array($this->status, [self::STATUS_REJECTED, self::STATUS_CANCELLED], true)) {
            return false;
        }

        return $this->remainingPayableAmount() > 0.009;
    }

    public function syncPaymentStatusFromPayments(): void
    {
        $verifiedTotal = $this->verifiedPaymentsTotal();
        $fee = (float) $this->fee_amount;
        $hasPending = $this->payments()
            ->where('status', Payment::STATUS_PENDING_VERIFICATION)
            ->exists();
        $hasRejected = $this->payments()
            ->where('status', Payment::STATUS_REJECTED)
            ->exists();

        if ($verifiedTotal <= 0 && $hasPending) {
            $status = self::PAYMENT_PENDING_VERIFICATION;
        } elseif ($verifiedTotal <= 0 && $hasRejected) {
            $status = self::PAYMENT_REJECTED;
        } elseif ($verifiedTotal <= 0) {
            $status = self::PAYMENT_UNPAID;
        } elseif ($fee > 0 && $verifiedTotal + 0.009 < $fee) {
            $status = self::PAYMENT_PARTIALLY_PAID;
        } else {
            $status = self::PAYMENT_VERIFIED;
        }

        if ($this->payment_status !== $status) {
            $this->update(['payment_status' => $status]);
        }
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', [self::STATUS_CANCELLED, self::STATUS_REJECTED]);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Confirmed once the application is approved and a verified payment
     * has been recorded (full payment or verified down payment).
     */
    public function isConfirmed(): bool
    {
        if ($this->status !== self::STATUS_APPROVED) {
            return false;
        }

        return in_array($this->payment_status, [
            self::PAYMENT_VERIFIED,
            self::PAYMENT_PARTIALLY_PAID,
        ], true)
            || $this->verifiedPaymentsTotal() + 0.009 >= (float) Payment::MINIMUM_DOWN_PAYMENT;
    }

    /**
     * Enrollment tracker progress (1-5 steps).
     *
     * @return array<int, array{label: string, complete: bool, active: bool}>
     */
    public function trackerSteps(): array
    {
        $submitted = $this->submitted_at !== null || $this->status !== self::STATUS_PENDING;
        $underReview = $this->status === self::STATUS_UNDER_REVIEW;
        $paymentStage = in_array($this->payment_status, [
            self::PAYMENT_PENDING_VERIFICATION,
            self::PAYMENT_PARTIALLY_PAID,
            self::PAYMENT_VERIFIED,
        ], true) || $this->payments()->exists();
        $approved = $this->status === self::STATUS_APPROVED;
        $confirmed = $this->isConfirmed();

        $steps = [
            ['label' => 'Application Submitted', 'complete' => $submitted, 'active' => ! $submitted],
            ['label' => 'Under Review', 'complete' => $underReview || $approved, 'active' => $submitted && ! $underReview && ! $approved],
            ['label' => 'Payment Verification', 'complete' => $paymentStage || $confirmed, 'active' => ($underReview || $approved) && ! $paymentStage && ! $confirmed],
            ['label' => 'Approved', 'complete' => $approved, 'active' => $paymentStage && ! $approved],
            ['label' => 'Enrollment Confirmed', 'complete' => $confirmed, 'active' => $approved && ! $confirmed],
        ];

        return $steps;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_UNDER_REVIEW => 'Under Review',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_WAITLISTED => 'Waitlisted',
            self::STATUS_CANCELLED => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? ucfirst(str_replace('_', ' ', (string) $this->payment_status));
    }
}
