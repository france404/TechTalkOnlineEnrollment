<?php

namespace App\Models;

use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    public const STATUS_PENDING_VERIFICATION = 'pending_verification';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_REJECTED = 'rejected';

    public const METHOD_GCASH = 'GCash';

    public const GCASH_REFERENCE_LENGTH = 13;

    public const AMOUNT_DOWN_PAYMENT = 5000;

    public const AMOUNT_EARLY_BIRD = 15000;

    public const AMOUNT_REGULAR = 20000;

    public const MINIMUM_DOWN_PAYMENT = self::AMOUNT_DOWN_PAYMENT;

    public const STATUSES = [
        self::STATUS_PENDING_VERIFICATION => 'Pending Verification',
        self::STATUS_VERIFIED => 'Verified',
        self::STATUS_REJECTED => 'Rejected',
    ];

    /**
     * Fixed amount choices for applicant payment forms.
     *
     * @return array<int, string>
     */
    public static function amountOptionsForEnrollmentType(?string $enrollmentType): array
    {
        $options = [
            self::AMOUNT_DOWN_PAYMENT => 'PHP 5,000 — Down Payment',
        ];

        if ($enrollmentType === Enrollment::TYPE_EARLY_BIRD) {
            $options[self::AMOUNT_EARLY_BIRD] = 'PHP 15,000 — Early Bird (Full Payment)';

            return $options;
        }

        $options[self::AMOUNT_REGULAR] = 'PHP 20,000 — Regular (Full Payment)';

        return $options;
    }

    /**
     * @return list<int>
     */
    public static function allowedAmountsForEnrollmentType(?string $enrollmentType): array
    {
        return array_keys(self::amountOptionsForEnrollmentType($enrollmentType));
    }

    /**
     * Amount choices for an enrollment, limited to what is still payable.
     *
     * @return array<int, string>
     */
    public static function amountOptionsForEnrollment(Enrollment $enrollment): array
    {
        $remaining = (int) round($enrollment->remainingPayableAmount());

        if ($remaining <= 0) {
            return [];
        }

        $hasActivePayment = $enrollment->payments()
            ->whereIn('status', [self::STATUS_PENDING_VERIFICATION, self::STATUS_VERIFIED])
            ->exists();

        if ($hasActivePayment) {
            return [
                $remaining => 'PHP '.number_format($remaining).' — Remaining Balance (Full Payment)',
            ];
        }

        $options = [];

        foreach (self::amountOptionsForEnrollmentType($enrollment->enrollment_type) as $amount => $label) {
            if ($amount <= $remaining) {
                $options[$amount] = $label;
            }
        }

        if (! array_key_exists($remaining, $options)) {
            $options[$remaining] = 'PHP '.number_format($remaining).' — Full Payment';
        }

        ksort($options);

        return $options;
    }

    /**
     * @return list<int>
     */
    public static function allowedAmountsForEnrollment(Enrollment $enrollment): array
    {
        return array_keys(self::amountOptionsForEnrollment($enrollment));
    }

    /**
     * Normalize a GCash reference so spaced/dashed variants collide as one value.
     */
    public static function normalizePayerReference(?string $reference): ?string
    {
        if ($reference === null) {
            return null;
        }

        $normalized = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $reference) ?? '');

        return $normalized === '' ? null : $normalized;
    }

    /**
     * Whether a normalized GCash reference already exists on a payment row.
     */
    public static function payerReferenceExists(string $reference, ?int $ignorePaymentId = null): bool
    {
        $normalized = self::normalizePayerReference($reference);

        if ($normalized === null) {
            return false;
        }

        $query = self::query()->where('payer_reference', $normalized);

        if ($ignorePaymentId !== null) {
            $query->whereKeyNot($ignorePaymentId);
        }

        return $query->exists();
    }

    protected $fillable = [
        'enrollment_id',
        'reference_number',
        'payment_method',
        'payment_channel_id',
        'payer_name',
        'payer_reference',
        'amount',
        'status',
        'uploaded_file_id',
        'verified_by',
        'verified_at',
        'remarks',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function uploadedFile(): BelongsTo
    {
        return $this->belongsTo(UploadedFile::class);
    }

    public function paymentChannel(): BelongsTo
    {
        return $this->belongsTo(PaymentChannel::class);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function proofPath(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->uploadedFile?->path);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function proofOriginalName(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->uploadedFile?->original_filename);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function proofMimeType(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->uploadedFile?->mime_type);
    }

    /**
     * @return Attribute<int|null, never>
     */
    protected function proofSize(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->uploadedFile?->size);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING_VERIFICATION);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }
}
