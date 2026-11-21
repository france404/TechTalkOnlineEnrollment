<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /**
     * Determine whether the user can view the payment record.
     */
    public function view(User $user, Payment $payment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $payment->enrollment->user_id === $user->id;
    }

    /**
     * Determine whether the user can verify/reject the payment.
     */
    public function manage(User $user, Payment $payment): bool
    {
        return $user->isAdmin();
    }
}
