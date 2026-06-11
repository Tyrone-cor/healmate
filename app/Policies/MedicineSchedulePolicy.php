<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\MedicineSchedule;
use App\Models\User;

class MedicineSchedulePolicy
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
    public function view(User $user, MedicineSchedule $medicineSchedule): bool
    {
        return $medicineSchedule->patient_id === $user->id
            || $medicineSchedule->prescriptionItem->prescription->doctor_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isVerifiedDoctor();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MedicineSchedule $medicineSchedule): bool
    {
        return $medicineSchedule->patient_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MedicineSchedule $medicineSchedule): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MedicineSchedule $medicineSchedule): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MedicineSchedule $medicineSchedule): bool
    {
        return false;
    }
}
