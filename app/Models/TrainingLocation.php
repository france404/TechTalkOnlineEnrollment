<?php

namespace App\Models;

use Database\Factories\TrainingLocationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingLocation extends Model
{
    /** @use HasFactory<TrainingLocationFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'region',
        'address',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Human-readable region label for display.
     *
     * @return Attribute<string, never>
     */
    protected function regionLabel(): Attribute
    {
        return Attribute::get(fn (): string => ApplicantProfile::REGIONS[$this->region] ?? $this->region);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('name');
    }

    /**
     * Options for applicant enrollment dropdowns.
     *
     * @return array<int, string>
     */
    public static function activeOptions(): array
    {
        return static::query()
            ->active()
            ->ordered()
            ->get()
            ->mapWithKeys(function (self $location): array {
                $label = $location->name;

                if ($location->region_label !== '') {
                    $label .= ' — '.$location->region_label;
                }

                return [$location->id => $label];
            })
            ->all();
    }
}
