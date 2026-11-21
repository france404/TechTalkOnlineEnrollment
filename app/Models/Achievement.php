<?php

namespace App\Models;

use Database\Factories\AchievementFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Achievement extends Model
{
    /** @use HasFactory<AchievementFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'caption',
        'image_path',
        'content_hash',
        'sort_order',
        'is_active',
    ];

    /**
     * SHA-256 hash of an uploaded image's binary contents.
     */
    public static function hashUploadedFile(string $absolutePath): string
    {
        return hash_file('sha256', $absolutePath);
    }

    /**
     * Resolve the absolute filesystem path for this achievement's image, if readable.
     */
    public function absoluteImagePath(): ?string
    {
        if (str_starts_with($this->image_path, 'images/')) {
            $path = public_path($this->image_path);

            return is_readable($path) ? $path : null;
        }

        if (! Storage::disk('public')->exists($this->image_path)) {
            return null;
        }

        return Storage::disk('public')->path($this->image_path);
    }

    /**
     * Compute and persist a content hash for legacy rows that are missing one.
     */
    public function refreshContentHash(): ?string
    {
        $path = $this->absoluteImagePath();

        if ($path === null) {
            return null;
        }

        $hash = self::hashUploadedFile($path);
        $this->forceFill(['content_hash' => $hash])->save();

        return $hash;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return Attribute<string, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (str_starts_with($this->image_path, 'images/')) {
                return asset($this->image_path);
            }

            return Storage::disk('public')->url($this->image_path);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
