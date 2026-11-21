<?php

namespace App\Http\Requests;

use App\Services\LoginCaptcha;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class LoginRequest extends FormRequest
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
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'captcha.required' => 'Please solve the "I\'m not a robot" challenge.',
            'captcha.integer' => 'Please enter a valid number for the challenge.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $captcha = app(LoginCaptcha::class);

            if ($validator->errors()->has('captcha')) {
                $captcha->regenerate($this);

                return;
            }

            if (! $captcha->matches($this, $this->input('captcha'))) {
                $validator->errors()->add('captcha', 'Incorrect answer. Please try the new challenge.');
                $captcha->regenerate($this);
            }
        });
    }

    /**
     * Attempt to authenticate the request credentials.
     *
     * @return array{email: string, password: string}
     */
    public function credentials(): array
    {
        return [
            'email' => strtolower(trim((string) $this->input('email'))),
            'password' => (string) $this->input('password'),
        ];
    }
}
