<?php

namespace App\Http\Requests;

use App\Models\TrainingProgram;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $program = $this->route('program');

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:200',
                'alpha_dash',
                Rule::unique('training_programs', 'slug')->ignore($program instanceof TrainingProgram ? $program->getKey() : null),
            ],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration' => ['required', 'string', 'max:100'],
            'hero_badge' => ['nullable', 'string', 'max:100'],
            'fee' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'early_bird_fee' => ['required', 'numeric', 'min:0', 'max:1000000', 'lte:fee'],
            'max_slots' => ['required', 'integer', 'min:1', 'max:1000'],
            'early_bird_slots' => ['required', 'integer', 'min:0', 'max:1000', 'lte:max_slots'],
            'enrollment_deadline' => ['nullable', 'date'],
            'early_bird_deadline' => ['nullable', 'date'],
            'is_enrollment_open' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'early_bird_fee.lte' => 'The early bird fee must not exceed the regular fee.',
            'early_bird_slots.lte' => 'Early bird slots must not exceed the maximum slots.',
        ];
    }

    /**
     * Program attributes for create and update, excluding the image upload.
     *
     * @return array<string, mixed>
     */
    public function programAttributes(): array
    {
        return [
            'title' => $this->string('title'),
            'slug' => $this->string('slug'),
            'subtitle' => $this->string('subtitle')->value() ?: null,
            'description' => $this->string('description')->value() ?: null,
            'duration' => $this->string('duration'),
            'hero_badge' => $this->string('hero_badge')->value() ?: null,
            'fee' => $this->float('fee'),
            'early_bird_fee' => $this->float('early_bird_fee'),
            'max_slots' => (int) $this->integer('max_slots'),
            'early_bird_slots' => (int) $this->integer('early_bird_slots'),
            'enrollment_deadline' => $this->date('enrollment_deadline'),
            'early_bird_deadline' => $this->date('early_bird_deadline'),
            'is_enrollment_open' => $this->boolean('is_enrollment_open'),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active', true),
        ];
    }
}
