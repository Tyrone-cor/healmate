<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClinicDirectoryController;
use App\Http\Controllers\Api\DeviceTokenController;
use App\Http\Controllers\Api\DoctorAppointmentController;
use App\Http\Controllers\Api\DoctorDirectoryController;
use App\Http\Controllers\Api\DoctorReportController;
use App\Http\Controllers\Api\MedicineLogController;
use App\Http\Controllers\Api\MedicineScheduleController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])->middleware('throttle:6,1');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware('api.token')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markRead']);

    Route::get('doctors', [DoctorDirectoryController::class, 'index']);
    Route::get('doctors/{doctor}', [DoctorDirectoryController::class, 'show']);
    Route::get('clinics', [ClinicDirectoryController::class, 'index']);
    Route::get('clinics/{clinic}', [ClinicDirectoryController::class, 'show']);

    Route::middleware('role:patient')->group(function () {
        Route::get('appointments', [AppointmentController::class, 'index']);
        Route::post('appointments', [AppointmentController::class, 'store']);
        Route::get('appointments/{appointment}', [AppointmentController::class, 'show']);
        Route::patch('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel']);
        Route::get('prescriptions', [PrescriptionController::class, 'index']);
        Route::get('prescriptions/{prescription}', [PrescriptionController::class, 'show']);
        Route::get('medicine-schedules/today', [MedicineScheduleController::class, 'today']);
        Route::get('medicine-schedules/upcoming', [MedicineScheduleController::class, 'upcoming']);
        Route::post('medicine-schedules/{schedule}/taken', [MedicineScheduleController::class, 'taken']);
        Route::post('medicine-schedules/{schedule}/missed', [MedicineScheduleController::class, 'missed']);
        Route::post('medicine-schedules/{schedule}/skip', [MedicineScheduleController::class, 'skip']);
        Route::post('medicine-schedules/{schedule}/snooze', [MedicineScheduleController::class, 'snooze']);
        Route::get('medicine-logs', [MedicineLogController::class, 'index']);
        Route::post('device-tokens', [DeviceTokenController::class, 'store']);
    });

    Route::middleware('role:doctor')->prefix('doctor')->group(function () {
        Route::get('appointments', [DoctorAppointmentController::class, 'index']);
        Route::patch('appointments/{appointment}/approve', [DoctorAppointmentController::class, 'approve']);
        Route::patch('appointments/{appointment}/reject', [DoctorAppointmentController::class, 'reject']);
        Route::patch('appointments/{appointment}/reschedule', [DoctorAppointmentController::class, 'reschedule']);
        Route::patch('appointments/{appointment}/complete', [DoctorAppointmentController::class, 'complete']);
        Route::post('appointments/{appointment}/prescriptions', [PrescriptionController::class, 'store']);
        Route::get('patients/{patient}/medicine-logs', [MedicineLogController::class, 'patient']);
        Route::get('prescriptions/{prescription}/adherence-report', [DoctorReportController::class, 'adherence']);
    });
});
