<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'role' => ['nullable', Rule::in([UserRole::Patient->value, UserRole::Doctor->value])],
            'specialty' => ['required_if:role,'.UserRole::Doctor->value, 'nullable', 'string', 'max:255'],
            'prc_license_number' => ['required_if:role,'.UserRole::Doctor->value, 'nullable', 'string', 'max:255', 'unique:doctor_profiles,prc_license_number'],
        ])->validate();

        return DB::transaction(function () use ($input): User {
            $role = UserRole::fromValue($input['role'] ?? UserRole::Patient->value);

            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'role' => $role,
                'password' => $input['password'],
            ]);

            if ($role === UserRole::Doctor) {
                $user->doctorProfile()->create([
                    'professional_title' => 'Dr.',
                    'specialty' => $input['specialty'],
                    'prc_license_number' => $input['prc_license_number'],
                    'verification_status' => DoctorVerificationStatus::Pending,
                ]);
            } else {
                $user->patientProfile()->create([
                    'full_name' => $input['name'],
                ]);
            }

            return $user;
        });
    }
}
