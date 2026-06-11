<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\MedicineIntakeLog;
use App\Models\User;

class MedicineIntakeLogPolicy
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
    public function view(User $user, MedicineIntakeLog $medicineIntakeLog): bool
    {
        return $medicineIntakeLog->patient_id === $user->id
            || $medicineIntakeLog->medicineSchedule->prescriptionItem->prescription->doctor_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Patient);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MedicineIntakeLog $medicineIntakeLog): bool
    {
        return $medicineIntakeLog->patient_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MedicineIntakeLog $medicineIntakeLog): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MedicineIntakeLog $medicineIntakeLog): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MedicineIntakeLog $medicineIntakeLog): bool
    {
        return false;
    }
}
