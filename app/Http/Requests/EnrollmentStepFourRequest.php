<?php

namespace App\Http\Requests;

use App\Services\EnrollmentWizard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $hasProof = ! empty(
            $this->session()->get(EnrollmentWizard::SESSION_KEY.'.payment_proof.temp_path')
        );

        return [
            'payment_method' => ['required', 'string', 'max:60'],
            'payer_name' => ['required', 'string', 'max:150'],
            'payer_reference' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'numeric', 'min:100', 'max:100000'],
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
            'payment_proof.required' => 'Please upload your proof of payment.',
            'payment_proof.mimes' => 'The proof of payment must be a JPG, JPEG, PNG, or PDF file.',
            'payment_proof.max' => 'The proof of payment must not exceed 4MB.',
            'payer_reference.required' => 'Please enter the payment reference or transaction number.',
        ];
    }
}
