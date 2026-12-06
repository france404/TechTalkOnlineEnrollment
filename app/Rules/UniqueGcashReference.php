<?php

namespace App\Rules;

use App\Models\Payment;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class UniqueGcashReference implements ValidationRule
{
    public function __construct(private readonly ?int $ignorePaymentId = null) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return;
        }

        $normalized = Payment::normalizePayerReference((string) $value);

        if ($normalized === null) {
            return;
        }

        if (Payment::payerReferenceExists($normalized, $this->ignorePaymentId)) {
            $fail('This GCash reference number has already been used. Please enter a different reference.');
        }
    }
}
