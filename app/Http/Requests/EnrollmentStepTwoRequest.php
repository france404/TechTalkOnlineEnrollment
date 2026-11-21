<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnrollmentStepTwoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isApplicant() || $user->isAdmin());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'training_program_id' => ['required', 'integer', 'exists:training_programs,id'],
            'training_batch_id' => ['nullable', 'integer', 'exists:training_batches,id'],
            'enrollment_type' => ['required', 'in:early_bird,regular'],
            'previous_repair_experience' => ['required', 'in:none,basic,intermediate,advanced'],
            'occupation' => ['nullable', 'string', 'max:150'],
        ];
    }
}
