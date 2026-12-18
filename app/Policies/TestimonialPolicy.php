<?php

namespace App\Policies;

use App\Models\Testimonial;
use App\Models\User;

class TestimonialPolicy
{
    /**
     * Determine whether the user can view the admin testimonial list.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the testimonial.
     */
    public function view(User $user, Testimonial $testimonial): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return (int) $testimonial->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can submit a training rating.
     */
    public function create(User $user): bool
    {
        return $user->isApplicant();
    }

    /**
     * Determine whether the user can update their testimonial.
     */
    public function update(User $user, Testimonial $testimonial): bool
    {
        return $user->isApplicant() && (int) $testimonial->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can publish or hide a testimonial.
     */
    public function manage(User $user, Testimonial $testimonial): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the testimonial.
     */
    public function delete(User $user, Testimonial $testimonial): bool
    {
        return $user->isAdmin();
    }
}
