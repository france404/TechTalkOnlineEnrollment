<?php

namespace App\Http\Requests;

use App\Models\ApplicantProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnrollmentStepOneRequest extends FormRequest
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
        $maxAge = now()->subYears(15)->year;

        return [
            'first_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'middle_name' => ['nullable', 'string', 'max:100', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'last_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['required', 'date', 'before:today', "before_or_equal:{$maxAge}-12-31"],
            'gender' => ['required', 'in:male,female,other,prefer_not_to_say'],
            'civil_status' => ['required', 'in:single,married,annulled,separated,widowed'],
            'complete_address' => ['required', 'string', 'max:500'],
            'region' => ['required', 'string', Rule::in(array_keys(ApplicantProfile::REGIONS))],
            'contact_number' => ['required', 'string', 'regex:/^09\d{9}$/'],
            'email' => ['required', 'email'],
            'emergency_contact_person' => ['nullable', 'string', 'max:150', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'emergency_contact_number' => ['nullable', 'string', 'regex:/^09\d{9}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'Applicants must be at least 15 years old.',
            'first_name.regex' => 'First name may only contain letters — numbers are not allowed.',
            'middle_name.regex' => 'Middle name may only contain letters — numbers are not allowed.',
            'last_name.regex' => 'Last name may only contain letters — numbers are not allowed.',
            'contact_number.regex' => 'Contact number must contain numbers only (11 digits starting with 09).',
            'emergency_contact_person.regex' => 'Emergency contact person may only contain letters — numbers are not allowed.',
            'emergency_contact_number.regex' => 'Emergency contact number must contain numbers only (11 digits starting with 09).',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'first_name' => trim((string) $this->input('first_name')),
            'middle_name' => trim((string) $this->input('middle_name')) ?: null,
            'last_name' => trim((string) $this->input('last_name')),
            'contact_number' => preg_replace('/\D+/', '', (string) $this->input('contact_number')),
            'emergency_contact_number' => preg_replace('/\D+/', '', (string) $this->input('emergency_contact_number')) ?: null,
            'emergency_contact_person' => trim((string) $this->input('emergency_contact_person')) ?: null,
        ]);
    }
}
