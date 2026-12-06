<?php

namespace App\Http\Requests;

use App\Models\Payment;
use App\Rules\UniqueGcashReference;
use App\Services\EnrollmentWizard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnrollmentStepFourRequest extends FormRequest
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
     * Normalize the GCash reference before validation and persistence.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('payer_reference')) {
            return;
        }

        $this->merge([
            'payer_reference' => Payment::normalizePayerReference((string) $this->input('payer_reference')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $hasProof = ! empty(
            $this->session()->get(EnrollmentWizard::SESSION_KEY.'.payment_proof.temp_path')
        );

        $enrollmentType = $this->session()->get(EnrollmentWizard::SESSION_KEY.'.enrollment_type');
        $allowedAmounts = Payment::allowedAmountsForEnrollmentType(
            is_string($enrollmentType) ? $enrollmentType : null
        );

        return [
            'payment_method' => ['required', 'string', 'max:60', Rule::in([Payment::METHOD_GCASH])],
            'payer_name' => ['required', 'string', 'max:150'],
            'payer_reference' => [
                'required',
                'string',
                'size:'.Payment::GCASH_REFERENCE_LENGTH,
                'regex:/^[0-9]{'.Payment::GCASH_REFERENCE_LENGTH.'}$/',
                new UniqueGcashReference,
            ],
            'amount' => ['required', 'numeric', Rule::in($allowedAmounts)],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'payment_proof' => [$hasProof ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payment_method.in' => 'Only GCash payments are accepted.',
            'amount.in' => 'Please select a valid payment amount from the list.',
            'payment_proof.required' => 'Please upload your proof of payment.',
            'payment_proof.mimes' => 'The proof of payment must be a JPG, JPEG, PNG, or PDF file.',
            'payment_proof.max' => 'The proof of payment must not exceed 4MB.',
            'payer_reference.required' => 'Please enter your GCash reference number (e.g. 1048100712000).',
            'payer_reference.size' => 'The GCash reference number must be exactly '.Payment::GCASH_REFERENCE_LENGTH.' digits.',
            'payer_reference.regex' => 'The GCash reference number must be exactly '.Payment::GCASH_REFERENCE_LENGTH.' digits.',
        ];
    }
}
