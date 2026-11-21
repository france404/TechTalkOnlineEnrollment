<?php

namespace App\Http\Requests;

use App\Services\EnrollmentWizard;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnrollmentStepThreeRequest extends FormRequest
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
            'picture_2x2' => [$this->wizardHasDocument('picture_2x2') ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png', 'max:4096'],
            'valid_id' => [$this->wizardHasDocument('valid_id') ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'supporting_document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    /**
     * Whether the wizard session already holds an upload of the given type.
     */
    private function wizardHasDocument(string $type): bool
    {
        $documents = $this->session()->get(EnrollmentWizard::SESSION_KEY.'.documents', []);

        return ! empty($documents[$type]['temp_path']);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'picture_2x2.required' => 'Please upload your 2x2 picture.',
            'picture_2x2.mimes' => 'The 2x2 picture must be a JPG, JPEG, or PNG file.',
            'valid_id.required' => 'Please upload a valid ID.',
            'valid_id.mimes' => 'The valid ID must be a JPG, JPEG, PNG, or PDF file.',
            'supporting_document.mimes' => 'Supporting documents must be JPG, JPEG, PNG, or PDF files.',
            '*.max' => 'Each file must not exceed 4MB.',
        ];
    }
}
