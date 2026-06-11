<?php

use App\Http\Controllers\Web\AdminAppointmentController;
use App\Http\Controllers\Web\AdminAuditLogController;
use App\Http\Controllers\Web\AdminClinicController;
use App\Http\Controllers\Web\AdminReportController;
use App\Http\Controllers\Web\AdminUserController;
use App\Http\Controllers\Web\AppointmentController;
use App\Http\Controllers\Web\AuditLogController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\DoctorAppointmentController;
use App\Http\Controllers\Web\DoctorClinicController;
use App\Http\Controllers\Web\DoctorProfileController;
use App\Http\Controllers\Web\DoctorVerificationController;
use App\Http\Controllers\Web\LegalPageController;
use App\Http\Controllers\Web\MedicineScheduleController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\PatientDirectoryController;
use App\Http\Controllers\Web\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');
Route::get('privacy', [LegalPageController::class, 'privacy'])->name('privacy');
Route::get('disclaimer', [LegalPageController::class, 'disclaimer'])->name('disclaimer');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('users/{user}/status', [AdminUserController::class, 'status'])->name('users.status');
        Route::get('doctor-verifications', [DoctorVerificationController::class, 'index'])->name('doctor-verifications.index');
        Route::patch('doctor-verifications/{doctorProfile}', [DoctorVerificationController::class, 'update'])->name('doctor-verifications.update');
        Route::get('clinics', [AdminClinicController::class, 'index'])->name('clinics.index');
        Route::patch('clinics/{clinic}', [AdminClinicController::class, 'update'])->name('clinics.update');
        Route::get('appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
        Route::get('audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    });

    Route::middleware('role:doctor')->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'doctor'])->name('dashboard');
        Route::get('profile', [DoctorProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [DoctorProfileController::class, 'update'])->name('profile.update');
        Route::get('clinics', [DoctorClinicController::class, 'index'])->name('clinics.index');
        Route::post('clinics', [DoctorClinicController::class, 'store'])->name('clinics.store');
        Route::get('appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
        Route::patch('appointments/{appointment}/approve', [DoctorAppointmentController::class, 'approve'])->name('appointments.approve');
        Route::patch('appointments/{appointment}/reject', [DoctorAppointmentController::class, 'reject'])->name('appointments.reject');
        Route::patch('appointments/{appointment}/reschedule', [DoctorAppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::patch('appointments/{appointment}/complete', [DoctorAppointmentController::class, 'complete'])->name('appointments.complete');
        Route::post('appointments/{appointment}/prescriptions', [PrescriptionController::class, 'store'])->name('appointments.prescriptions.store');
        Route::patch('prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::get('prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('audit-logs', [AuditLogController::class, 'doctor'])->name('audit-logs.index');
    });

    Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'patient'])->name('dashboard');
        Route::get('doctors', [PatientDirectoryController::class, 'doctors'])->name('doctors.index');
        Route::get('clinics', [PatientDirectoryController::class, 'clinics'])->name('clinics.index');
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::patch('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::get('prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::get('audit-logs', [AuditLogController::class, 'patient'])->name('audit-logs.index');
        Route::get('medicines/today', [MedicineScheduleController::class, 'today'])->name('medicines.today');
        Route::post('medicine-schedules/{medicineSchedule}/taken', [MedicineScheduleController::class, 'taken'])->name('medicine-schedules.taken');
        Route::post('medicine-schedules/{medicineSchedule}/missed', [MedicineScheduleController::class, 'missed'])->name('medicine-schedules.missed');
        Route::post('medicine-schedules/{medicineSchedule}/skip', [MedicineScheduleController::class, 'skip'])->name('medicine-schedules.skip');
        Route::post('medicine-schedules/{medicineSchedule}/snooze', [MedicineScheduleController::class, 'snooze'])->name('medicine-schedules.snooze');
    });

    Route::middleware('role:clinic_staff')->prefix('clinic')->name('clinic.')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'clinic'])->name('dashboard');
    });
});

require __DIR__.'/settings.php';
