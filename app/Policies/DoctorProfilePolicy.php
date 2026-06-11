<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\DoctorProfile;
use App\Models\User;

class DoctorProfilePolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(UserRole::Admin) ? true : null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DoctorProfile $doctorProfile): bool
    {
        return $doctorProfile->user_id === $user->id
            || $user->hasRole(UserRole::Patient)
            || $user->hasRole(UserRole::Doctor);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Doctor) && $user->doctorProfile === null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DoctorProfile $doctorProfile): bool
    {
        return $doctorProfile->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DoctorProfile $doctorProfile): bool
    {
        return false;
    }

    public function verify(User $user, DoctorProfile $doctorProfile): bool
    {
        return $user->hasRole(UserRole::Admin);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DoctorProfile $doctorProfile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DoctorProfile $doctorProfile): bool
    {
        return false;
    }
}
