<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\UploadedFile as HttpUploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadedFile extends Model
{
    protected $fillable = [
        'disk',
        'path',
        'original_filename',
        'mime_type',
        'size',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    public function avatar(): HasOne
    {
        return $this->hasOne(UserAvatar::class);
    }

    public function url(): ?string
    {
        if ($this->disk === 'public') {
            return Storage::disk('public')->url($this->path);
        }

        return null;
    }

    public function deleteFromDisk(): void
    {
        if (Storage::disk($this->disk)->exists($this->path)) {
            Storage::disk($this->disk)->delete($this->path);
        }
    }

    public static function storeUploaded(
        HttpUploadedFile $file,
        string $directory,
        string $disk = 'local'
    ): self {
        $path = $file->store($directory, $disk);

        return self::query()->create([
            'disk' => $disk,
            'path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize() ?: 0,
        ]);
    }

    /**
     * @param  array{temp_path: string, original_filename: string, mime_type: string, file_size: int}  $info
     */
    public static function storeMovedTemp(array $info, string $targetPath, string $disk = 'local'): ?self
    {
        $storage = Storage::disk($disk);

        if (empty($info['temp_path']) || ! $storage->exists($info['temp_path'])) {
            return null;
        }

        if (! $storage->move($info['temp_path'], $targetPath)) {
            return null;
        }

        return self::query()->create([
            'disk' => $disk,
            'path' => $targetPath,
            'original_filename' => $info['original_filename'],
            'mime_type' => $info['mime_type'],
            'size' => $info['file_size'],
        ]);
    }

    public static function recordExisting(
        string $path,
        string $originalFilename,
        ?string $mimeType,
        int $size,
        string $disk = 'local'
    ): self {
        return self::query()->create([
            'disk' => $disk,
            'path' => $path,
            'original_filename' => $originalFilename,
            'mime_type' => $mimeType,
            'size' => $size,
        ]);
    }
}
