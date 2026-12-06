<?php

namespace App\Models;

use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_GENERATED = 'generated';

    public const STATUS_RELEASED = 'released';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_GENERATED,
        self::STATUS_RELEASED,
    ];

    protected $fillable = [
        'certificate_batch_id',
        'enrollment_id',
        'user_id',
        'recipient_name',
        'certificate_number',
        'file_path',
        'status',
        'sent_at',
        'released_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }

    public function certificateBatch(): BelongsTo
    {
        return $this->belongsTo(CertificateBatch::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isReleased(): bool
    {
        return $this->status === self::STATUS_RELEASED;
    }

    public function isGenerated(): bool
    {
        return in_array($this->status, [self::STATUS_GENERATED, self::STATUS_RELEASED], true)
            && filled($this->file_path);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_GENERATED => 'Generated',
            self::STATUS_RELEASED => 'Released',
            default => ucfirst($this->status),
        };
    }

    public function downloadFilename(): string
    {
        $safeName = trim((string) preg_replace('/[^A-Za-z0-9]+/', '_', $this->recipient_name));
        $safeName = trim($safeName, '_') ?: 'Certificate';

        return $safeName.'.png';
    }
}
