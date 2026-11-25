<?php

namespace App\Models;

use Database\Factories\ApplicantProfileFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantProfile extends Model
{
    /** @use HasFactory<ApplicantProfileFactory> */
    use HasFactory;

    public const REGION_LUZON = 'luzon';

    public const REGION_VISAYAS = 'visayas';

    public const REGION_MINDANAO = 'mindanao';

    /**
     * @var array<string, string>
     */
    public const REGIONS = [
        self::REGION_LUZON => 'Luzon',
        self::REGION_VISAYAS => 'Visayas',
        self::REGION_MINDANAO => 'Mindanao',
    ];

    public const TECHNICIAN_KNOWLEDGE_BEGINNER = 'beginner';

    public const TECHNICIAN_KNOWLEDGE_MODERATE = 'moderate';

    public const TECHNICIAN_KNOWLEDGE_INTERMEDIATE = 'intermediate';

    public const TECHNICIAN_KNOWLEDGE_ADVANCED = 'advanced';

    /**
     * @var array<string, string>
     */
    public const TECHNICIAN_KNOWLEDGE_LEVELS = [
        self::TECHNICIAN_KNOWLEDGE_BEGINNER => 'Beginner — zero knowledge',
        self::TECHNICIAN_KNOWLEDGE_MODERATE => 'Moderate — has some knowledge',
        self::TECHNICIAN_KNOWLEDGE_INTERMEDIATE => 'Intermediate — fairly advanced',
        self::TECHNICIAN_KNOWLEDGE_ADVANCED => 'Advanced — has full knowledge',
    ];

    protected $fillable = [
        'user_id',
        'date_of_birth',
        'gender',
        'civil_status',
        'complete_address',
        'region',
        'emergency_contact_person',
        'emergency_contact_number',
        'occupation',
        'previous_repair_experience',
        'technician_knowledge',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    /**
     * @return Attribute<int|null, never>
     */
    protected function age(): Attribute
    {
        return Attribute::get(function (): ?int {
            if ($this->date_of_birth === null) {
                return null;
            }

            return $this->date_of_birth->age;
        });
    }

    /**
     * Human-readable region label for display.
     *
     * @return Attribute<string|null, never>
     */
    protected function regionLabel(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->region === null) {
                return null;
            }

            return self::REGIONS[$this->region] ?? $this->region;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
