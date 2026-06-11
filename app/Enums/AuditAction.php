<?php

namespace App\Enums;

enum AuditAction: string
{
    case DoctorVerificationApproved = 'doctor_verification_approved';
    case DoctorVerificationRejected = 'doctor_verification_rejected';
    case AppointmentStatusChanged = 'appointment_status_changed';
    case PrescriptionCreated = 'prescription_created';
    case PrescriptionUpdated = 'prescription_updated';
    case PrescriptionViewed = 'prescription_viewed';
    case MedicineLogChanged = 'medicine_log_changed';
    case UserRoleChanged = 'user_role_changed';
    case AccountDisabled = 'account_disabled';
    case ClinicUpdated = 'clinic_updated';
}
