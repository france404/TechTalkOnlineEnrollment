<?php

namespace App\Http\Requests;

use App\Models\TrainingBatch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCertificateBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'training_batch_id' => [
                'required',
                'integer',
                Rule::exists('training_batches', 'id'),
                Rule::unique('certificate_batches', 'training_batch_id'),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $batch = TrainingBatch::query()->find($value);

                    if ($batch === null) {
                        return;
                    }

                    if ($batch->approvedEnrollments()->doesntExist()) {
                        $fail('The selected training batch has no approved enrollments.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'training_batch_id.required' => 'Please select a training batch.',
            'training_batch_id.unique' => 'A certificate batch already exists for this training batch.',
        ];
    }
}
