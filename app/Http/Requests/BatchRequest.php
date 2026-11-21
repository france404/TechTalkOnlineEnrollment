<?php

namespace App\Http\Requests;

use App\Models\TrainingBatch;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BatchRequest extends FormRequest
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
        $batch = $this->route('batch');

        return [
            'training_program_id' => ['required', 'integer', 'exists:training_programs,id'],
            'name' => ['required', 'string', 'max:200'],
            'code' => [
                'required',
                'string',
                'max:40',
                'alpha_dash',
                Rule::unique('training_batches', 'code')->ignore($batch instanceof TrainingBatch ? $batch->getKey() : null),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'venue' => ['nullable', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', 'in:upcoming,ongoing,completed,cancelled'],
            'is_accepting_enrollments' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function batchAttributes(): array
    {
        return [
            'training_program_id' => (int) $this->integer('training_program_id'),
            'name' => $this->string('name'),
            'code' => $this->string('code'),
            'start_date' => $this->date('start_date'),
            'end_date' => $this->date('end_date'),
            'schedule' => $this->string('schedule')->value() ?: null,
            'venue' => $this->string('venue')->value() ?: null,
            'capacity' => (int) $this->integer('capacity'),
            'status' => $this->string('status'),
            'is_accepting_enrollments' => $this->boolean('is_accepting_enrollments'),
        ];
    }
}
