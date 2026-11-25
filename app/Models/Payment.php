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

    public const STATUSES = [
        self::STATUS_PENDING_VERIFICATION => 'Pending Verification',
        self::STATUS_VERIFIED => 'Verified',
        self::STATUS_REJECTED => 'Rejected',
    ];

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
