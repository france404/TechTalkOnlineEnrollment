<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'middle_name' => ['nullable', 'string', 'max:100', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'last_name' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s.\'\-]+$/u'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'contact_number' => ['required', 'string', 'regex:/^09\d{9}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.regex' => 'First name may only contain letters, spaces, hyphens, apostrophes, and periods.',
            'middle_name.regex' => 'Middle name may only contain letters, spaces, hyphens, apostrophes, and periods.',
            'last_name.regex' => 'Last name may only contain letters, spaces, hyphens, apostrophes, and periods.',
            'contact_number.regex' => 'Contact number must be an 11-digit Philippine mobile number starting with 09.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'contact_number' => preg_replace('/\D+/', '', (string) $this->input('contact_number')),
            'first_name' => trim((string) $this->input('first_name')),
            'middle_name' => trim((string) $this->input('middle_name')) ?: null,
            'last_name' => trim((string) $this->input('last_name')),
        ]);
    }

    /**
     * Create a new applicant account and return the plain temporary password.
     *
     * @return array{0: User, 1: string}
     */
    public function createUserWithTemporaryPassword(): array
    {
        $temporaryPassword = $this->generateTemporaryPassword();

        $user = User::create([
            'first_name' => $this->string('first_name'),
            'middle_name' => $this->input('middle_name') ?: null,
            'last_name' => $this->string('last_name'),
            'suffix' => $this->string('suffix')->value() ?: null,
            'email' => $this->string('email'),
            'contact_number' => $this->string('contact_number'),
            'password' => $temporaryPassword,
            'must_change_password' => true,
            'role' => User::ROLE_APPLICANT,
            'status' => User::STATUS_ACTIVE,
        ]);

        return [$user, $temporaryPassword];
    }

    private function generateTemporaryPassword(): string
    {
        return Str::password(12, symbols: false);
    }
}
