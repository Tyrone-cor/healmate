<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Doctor = 'doctor';
    case Patient = 'patient';
    case ClinicStaff = 'clinic_staff';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Doctor => 'Doctor',
            self::Patient => 'Patient',
            self::ClinicStaff => 'Clinic Staff',
        };
    }

    public function dashboardPath(): string
    {
        return match ($this) {
            self::Admin => '/admin/dashboard',
            self::Doctor => '/doctor/dashboard',
            self::Patient => '/patient/dashboard',
            self::ClinicStaff => '/clinic/dashboard',
        };
    }

    public static function fromValue(string $role): self
    {
        return self::tryFrom($role) ?? self::Patient;
    }
}
