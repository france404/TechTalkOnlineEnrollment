<?php

namespace App\Policies;

use App\Models\EnrollmentRequirement;
use App\Models\User;

class EnrollmentRequirementPolicy
{
    /**
     * Determine whether the user can view or download the requirement document.
     */
    public function view(User $user, EnrollmentRequirement $requirement): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $requirement->enrollment->user_id === $user->id;
    }
}
