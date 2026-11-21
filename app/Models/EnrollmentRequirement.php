<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnrollmentRequirement extends Model
{
    public const TYPE_PICTURE = 'picture_2x2';

    public const TYPE_VALID_ID = 'valid_id';

    public const TYPE_SUPPORTING = 'supporting_document';

    public const TYPES = [
        self::TYPE_PICTURE => '2x2 Picture',
        self::TYPE_VALID_ID => 'Valid ID',
        self::TYPE_SUPPORTING => 'Supporting Document',
    ];

    protected $fillable = [
        'enrollment_id',
        'requirement_type',
        'uploaded_file_id',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function uploadedFile(): BelongsTo
    {
        return $this->belongsTo(UploadedFile::class);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function filePath(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->uploadedFile?->path);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function originalFilename(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->uploadedFile?->original_filename);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function mimeType(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->uploadedFile?->mime_type);
    }

    /**
     * @return Attribute<int|null, never>
     */
    protected function fileSize(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->uploadedFile?->size);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->requirement_type] ?? ucfirst(str_replace('_', ' ', (string) $this->requirement_type));
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }
}
