<?php

namespace App\Http\Requests;

use App\Models\Enrollment;
use App\Models\TrainingProgram;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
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
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['training_program_id', 'enrollment_type'])) {
                    return;
                }

                if ($this->input('enrollment_type') !== Enrollment::TYPE_EARLY_BIRD) {
                    return;
                }

                $program = TrainingProgram::query()->find($this->integer('training_program_id'));

                if ($program === null) {
                    return;
                }

                if ($program->early_bird_deadline !== null && now()->startOfDay()->gt($program->early_bird_deadline)) {
                    $validator->errors()->add(
                        'enrollment_type',
                        'Early bird enrollment ended on '.$program->early_bird_deadline->format('M j, Y').'. Please select Regular.'
                    );

                    return;
                }

                if ($program->remainingEarlyBirdSlots() <= 0) {
                    $validator->errors()->add(
                        'enrollment_type',
                        'No early bird slots remain for this program. Please select Regular.'
                    );
                }
            },
        ];
    }
}
