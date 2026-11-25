<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendTestNotificationRequest extends FormRequest
{
    public const TYPE_LOGIN_OTP = 'login_otp';

    public const TYPE_ENROLLMENT_STATUS = 'enrollment_status';

    public const TYPE_PAYMENT_STATUS = 'payment_status';

    /**
     * @return array<string, string>
     */
    public static function types(): array
    {
        return [
            self::TYPE_LOGIN_OTP => 'Login OTP',
            self::TYPE_ENROLLMENT_STATUS => 'Enrollment status changed',
            self::TYPE_PAYMENT_STATUS => 'Payment status changed',
        ];
    }

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(array_keys(self::types()))],
        ];
    }
}
