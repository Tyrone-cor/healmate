<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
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
    public function view(User $user, Appointment $appointment): bool
    {
        return $appointment->patient_id === $user->id
            || $appointment->doctor_id === $user->id
            || $this->clinicStaffCanAccess($user, $appointment);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Patient) && $user->is_active;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Appointment $appointment): bool
    {
        return $appointment->doctor_id === $user->id
            || $this->clinicStaffCanAccess($user, $appointment);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Appointment $appointment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Appointment $appointment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Appointment $appointment): bool
    {
        return false;
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        return $appointment->patient_id === $user->id || $appointment->doctor_id === $user->id;
    }

    private function clinicStaffCanAccess(User $user, Appointment $appointment): bool
    {
        if (! $user->hasRole(UserRole::ClinicStaff) || ! $appointment->clinic_id) {
            return false;
        }

        return $user->clinics()->whereKey($appointment->clinic_id)->exists();
    }
}
