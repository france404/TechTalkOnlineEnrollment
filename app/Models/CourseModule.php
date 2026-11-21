<?php

namespace App\Models;

use Database\Factories\CourseModuleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseModule extends Model
{
    /** @use HasFactory<CourseModuleFactory> */
    use HasFactory;

    public const CATEGORY_APPLE = 'apple_specialist';

    public const CATEGORY_ANDROID = 'android_specialist';

    public const CATEGORY_TOOLS = 'professional_tools';

    public const CATEGORY_BENEFITS = 'training_benefits';

    public const CATEGORIES = [
        self::CATEGORY_APPLE => 'Apple Specialist',
        self::CATEGORY_ANDROID => 'Android Specialist',
        self::CATEGORY_TOOLS => 'Professional Tools',
        self::CATEGORY_BENEFITS => 'Training Benefits',
    ];

    protected $fillable = [
        'training_program_id',
        'category',
        'title',
        'description',
        'sort_order',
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

    public function program(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }
}
