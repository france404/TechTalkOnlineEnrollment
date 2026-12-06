<?php

namespace App\Models;

use Database\Factories\CertificateBatchFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateBatch extends Model
{
    /** @use HasFactory<CertificateBatchFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_GENERATED = 'generated';

    public const STATUS_PARTIALLY_SENT = 'partially_sent';

    public const STATUS_SENT = 'sent';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_GENERATED,
        self::STATUS_PARTIALLY_SENT,
        self::STATUS_SENT,
    ];

    protected $fillable = [
        'training_batch_id',
        'created_by',
        'status',
    ];

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => self::STATUS_DRAFT,
    ];

    public function trainingBatch(): BelongsTo
    {
        return $this->belongsTo(TrainingBatch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function refreshStatusFromCertificates(): void
    {
        $total = $this->certificates()->count();

        if ($total === 0) {
            $this->update(['status' => self::STATUS_DRAFT]);

            return;
        }

        $released = $this->certificates()->where('status', Certificate::STATUS_RELEASED)->count();
        $generated = $this->certificates()->whereIn('status', [
            Certificate::STATUS_GENERATED,
            Certificate::STATUS_RELEASED,
        ])->count();

        if ($released === 0 && $generated === 0) {
            $status = self::STATUS_DRAFT;
        } elseif ($released === 0) {
            $status = self::STATUS_GENERATED;
        } elseif ($released < $total) {
            $status = self::STATUS_PARTIALLY_SENT;
        } else {
            $status = self::STATUS_SENT;
        }

        if ($this->status !== $status) {
            $this->update(['status' => $status]);
        }
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_GENERATED => 'Generated',
            self::STATUS_PARTIALLY_SENT => 'Partially Sent',
            self::STATUS_SENT => 'Sent',
            default => ucfirst($this->status),
        };
    }
}
