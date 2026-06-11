# Medtrack AI Agent Build Prompt

Build a full-stack healthcare appointment and medication adherence system using **Laravel, React, Inertia, PostgreSQL, and Sanctum**.

## Project Title

**Medtrack: A Doctor-Patient Appointment and Medication Adherence Tracking System**

## Main Goal

Create a web-based healthcare platform where patients can book checkup appointments with doctors or clinics, doctors can manage appointment requests, create digital medication instructions after consultations, and patients can receive automatically generated medicine reminders with intake logs.

The system must also be **API-ready** so a future **React Native/Expo mobile app** can use the same Laravel backend.

Use **one Laravel backend** for both the web application and the future mobile application.

---

## Technology Stack

- Laravel latest stable version
- Laravel React starter kit
- React with Inertia.js
- TypeScript if available
- Tailwind CSS
- PostgreSQL
- Laravel Sanctum for authentication and future mobile API token authentication
- Laravel Notifications
- Laravel Queues
- Laravel Policies and Gates
- REST API endpoints for mobile app readiness
- Pest or PHPUnit for testing

---

## Architecture Requirement

Use a single Laravel application with two access patterns:

### 1. Web App

- Uses React + Inertia
- Uses session/cookie authentication
- Routes are placed in `routes/web.php`

### 2. Mobile API

- Uses REST API responses
- Uses Laravel Sanctum personal access tokens
- Routes are placed in `routes/api.php`

### Important

Do not duplicate business logic between web controllers and API controllers. Put the core business logic inside **Actions** or **Services**, then call those same Actions/Services from both web and API controllers.

---

## Recommended Folder Structure

```text
app/Actions/Appointments
app/Actions/Prescriptions
app/Actions/MedicineSchedules
app/Actions/MedicineLogs
app/Actions/Notifications
app/Services
app/Http/Controllers/Web
app/Http/Controllers/Api
app/Http/Requests
app/Http/Resources
app/Models
app/Policies
app/Enums
routes/web.php
routes/api.php
resources/js/Pages
resources/js/Components
resources/js/Layouts
```

---

## Core Users and Roles

Create role-based access control for the following roles:

### 1. Admin

- Can manage users
- Can verify doctors
- Can manage clinics
- Can view system reports
- Can disable suspicious accounts
- Can view audit logs

### 2. Doctor

- Can create and manage doctor profile
- Can create or join a clinic
- Can manage appointment requests
- Can approve, reject, or reschedule appointments
- Can create digital medication instructions after checkups
- Can view patient medicine intake logs
- Can view follow-up information

### 3. Patient

- Can create a patient profile
- Can search doctors and clinics
- Can request appointments
- Can view appointment status
- Can view digital medication instructions
- Can view generated medicine schedules
- Can mark medicine schedules as Taken, Missed, Skipped, or Snoozed
- Can view medicine intake history

### 4. Clinic Staff

- Can help manage clinic appointments
- Can view clinic schedules
- Can assist with patient appointment records
- Should not be able to create prescriptions unless explicitly allowed by a doctor or admin

---

# System Modules

## 1. Authentication and Role-Based Dashboard

Implement login, registration, email verification if supported, forgot password, and profile settings.

After login, redirect users based on role:

- Admin: `/admin/dashboard`
- Doctor: `/doctor/dashboard`
- Patient: `/patient/dashboard`
- Clinic Staff: `/clinic/dashboard`

Use policies and middleware to protect role-specific routes.

---

## 2. User Profiles

Create separate profile data for doctors and patients.

### Patient Profile Fields

- User ID
- Full name
- Date of birth
- Gender
- Contact number
- Address
- Emergency contact name
- Emergency contact number
- Known allergies
- Existing medical conditions
- Current medications
- Notes

### Doctor Profile Fields

- User ID
- Professional title
- Specialty
- PRC license number
- Years of experience
- Biography
- Consultation fee
- Contact number
- Profile photo
- Verification status: pending, verified, rejected
- Verification remarks

---

## 3. Doctor Verification

Since the app is public and any doctor can register, create a verification process.

### Doctor Verification Flow

1. Doctor registers.
2. Doctor submits PRC license number and supporting document/photo.
3. Verification status becomes pending.
4. Admin reviews the doctor profile.
5. Admin can approve or reject.
6. Only verified doctors can accept appointments and issue digital medication instructions.

### Admin Verification Page

Create an admin verification page with:

- Pending doctor list
- Doctor details
- Uploaded verification document
- Approve button
- Reject button
- Remarks field

---

## 4. Clinic Management

Doctors can create clinic profiles.

### Clinic Fields

- Clinic name
- Clinic description
- Clinic address
- Contact number
- Email
- Opening hours
- Available days
- Location/map coordinates if possible
- Clinic logo/photo
- Created by doctor ID
- Status: active, inactive

A doctor can have one or more clinics. A clinic can have one or more doctors. Use a pivot table if needed.

---

## 5. Appointment Management

Patients can search for doctors or clinics and request checkup appointments.

### Appointment Fields

- Patient ID
- Doctor ID
- Clinic ID nullable
- Appointment date requested
- Appointment time requested
- Final scheduled date
- Final scheduled time
- Reason for visit
- Appointment type: face_to_face, online
- Status: pending, approved, rejected, rescheduled, completed, cancelled, no_show
- Doctor notes
- Patient notes
- Reschedule reason
- Cancellation reason

### Appointment Workflow

1. Patient requests an appointment with a doctor or clinic.
2. Doctor receives a notification.
3. Doctor can approve, reject, or reschedule.
4. Patient receives notification about the update.
5. After checkup, doctor marks appointment as completed.
6. Once completed, doctor can create medication instructions/prescription for that appointment.

### Doctor Appointment Features

- View pending requests
- Approve appointment
- Reject appointment
- Reschedule appointment
- Mark as completed
- Mark as no-show
- View appointment history

### Patient Appointment Features

- Search doctor/clinic
- Request appointment
- Cancel appointment
- View appointment status
- View appointment history

---

## 6. Digital Medication Instructions / Prescription Module

This is the core feature of the system.

After an appointment is marked completed, the doctor can create digital medication instructions.

### Prescription Fields

- Appointment ID
- Doctor ID
- Patient ID
- Diagnosis or clinical note
- General instructions
- Follow-up date
- Status: active, completed, cancelled
- Created at
- Updated at

### Prescription Item Fields

- Prescription ID
- Medicine name
- Medicine strength, for example 500mg
- Dosage amount, for example 1 tablet or 1 capsule
- Frequency type: once_daily, twice_daily, three_times_daily, custom
- Times per day
- Specific times, for example 08:00, 13:00, 20:00
- Start date
- End date
- Duration in days
- Meal instruction: before_meal, after_meal, with_meal, no_instruction
- Route: oral, topical, injection, inhalation, other
- Special instructions
- Possible side effects note
- Status: active, completed, stopped

When the doctor saves medication instructions, automatically generate medicine schedules for the patient based on the medicine items.

### Example

```text
Medicine: Amoxicillin 500mg
Dosage: 1 capsule
Frequency: 3 times daily
Times: 8:00 AM, 1:00 PM, 8:00 PM
Duration: 7 days
```

The system should generate **21 medicine schedule records**.

---

## 7. Medicine Schedule Module

### Medicine Schedule Fields

- Prescription item ID
- Patient ID
- Scheduled date
- Scheduled time
- Medicine name snapshot
- Dosage snapshot
- Instruction snapshot
- Status: pending, taken, missed, skipped, snoozed
- Reminder sent at nullable
- Completed at nullable

The schedule must be generated by a reusable Action class:

```text
GenerateMedicineSchedulesAction
```

This action should:

- Accept a prescription item
- Read start date, end date, and specific times
- Generate schedule records for each date and time
- Avoid duplicate schedule records
- Store medicine details as snapshots so historical logs remain accurate even if prescription information is later edited

---

## 8. Medicine Intake Logs

Patients can mark each scheduled medicine reminder as:

- Taken
- Missed
- Skipped
- Snoozed

### Medicine Intake Log Fields

- Medicine schedule ID
- Patient ID
- Status: taken, missed, skipped, snoozed
- Scheduled date
- Scheduled time
- Actual action time
- Patient note
- Reason if skipped or missed
- Created at

### Patient Actions

- Mark as Taken
- Mark as Missed
- Skip with reason
- Snooze

### Doctor Visibility

Doctors should be able to view:

- Patient medication plan
- Taken doses
- Missed doses
- Skipped doses
- Adherence percentage
- Medicine intake timeline
- Patient notes

Important: The system should not claim that logs are absolute proof that the patient really took the medicine. Treat them as patient-reported adherence logs.

---

## 9. Medication Adherence Report

For each prescription, calculate:

- Total scheduled doses
- Total taken
- Total missed
- Total skipped
- Adherence percentage
- Most missed time
- Recent missed doses
- Timeline of intake logs

Formula:

```text
Adherence percentage = taken doses / total scheduled doses × 100
```

Display this in the doctor dashboard and patient prescription detail page.

---

## 10. Notifications

Implement Laravel Notifications for important events.

### Notification Events

- Patient requested appointment
- Doctor approved appointment
- Doctor rejected appointment
- Doctor rescheduled appointment
- Appointment reminder
- Doctor created prescription
- Medicine reminder
- Missed medicine alert
- Follow-up checkup reminder
- Doctor verification approved
- Doctor verification rejected

### Web Version

- Show notification bell
- Show unread notification count
- Mark notification as read

### Future Mobile Version

- Save device tokens using API
- Prepare `device_tokens` table
- Create API endpoint for registering device token
- Prepare notification structure for Firebase Cloud Messaging or Expo Notifications later

---

## 11. Mobile API Readiness

Create REST API endpoints for the future mobile app.

Use Laravel Sanctum personal access tokens for mobile authentication.

### API Authentication Endpoints

- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/user`

### Patient API Endpoints

- `GET /api/doctors`
- `GET /api/doctors/{doctor}`
- `GET /api/clinics`
- `GET /api/clinics/{clinic}`
- `POST /api/appointments`
- `GET /api/appointments`
- `GET /api/appointments/{appointment}`
- `PATCH /api/appointments/{appointment}/cancel`
- `GET /api/prescriptions`
- `GET /api/prescriptions/{prescription}`
- `GET /api/medicine-schedules/today`
- `GET /api/medicine-schedules/upcoming`
- `POST /api/medicine-schedules/{schedule}/taken`
- `POST /api/medicine-schedules/{schedule}/missed`
- `POST /api/medicine-schedules/{schedule}/skip`
- `POST /api/medicine-schedules/{schedule}/snooze`
- `GET /api/medicine-logs`
- `POST /api/device-tokens`

### Doctor API Endpoints

- `GET /api/doctor/appointments`
- `PATCH /api/doctor/appointments/{appointment}/approve`
- `PATCH /api/doctor/appointments/{appointment}/reject`
- `PATCH /api/doctor/appointments/{appointment}/reschedule`
- `PATCH /api/doctor/appointments/{appointment}/complete`
- `POST /api/doctor/appointments/{appointment}/prescriptions`
- `GET /api/doctor/patients/{patient}/medicine-logs`
- `GET /api/doctor/prescriptions/{prescription}/adherence-report`

### API Resources

Use API Resources for JSON responses:

- UserResource
- DoctorResource
- ClinicResource
- AppointmentResource
- PrescriptionResource
- PrescriptionItemResource
- MedicineScheduleResource
- MedicineLogResource
- NotificationResource

---

## 12. Admin Dashboard

Admin dashboard should include:

- Total users
- Total patients
- Total doctors
- Pending doctor verifications
- Total appointments
- Appointments today
- Active prescriptions
- Recent system activity

### Admin Pages

- Manage users
- Manage doctors
- Doctor verification requests
- Manage clinics
- Manage appointments
- View audit logs
- View reports

---

## 13. Doctor Dashboard

Doctor dashboard should include:

- Today’s appointments
- Pending appointment requests
- Upcoming appointments
- Recently completed appointments
- Recent patient medicine logs
- Missed medication alerts
- Patient adherence summaries

### Doctor Pages

- Doctor profile
- Clinic profile
- Appointment requests
- Appointment calendar/list
- Completed appointments
- Create prescription
- Patient records
- Medication adherence reports
- Notifications

---

## 14. Patient Dashboard

Patient dashboard should include:

- Upcoming appointment
- Today’s medicine schedule
- Pending medicine reminders
- Recent prescriptions
- Follow-up reminders
- Medicine adherence summary

### Patient Pages

- Search doctors
- Search clinics
- Book appointment
- My appointments
- My prescriptions
- Today’s medicines
- Medicine logs
- Profile
- Notifications

---

## 15. UI/UX Requirements

Use a clean, modern, healthcare-oriented design.

### Design Style

- Professional
- Clean
- Minimal
- Mobile-responsive
- Accessible
- Easy to read
- Suitable for patients and doctors

### Suggested UI Theme

- Primary color: blue or teal
- Accent color: green
- Use white backgrounds, soft shadows, rounded cards, and readable typography
- Use status badges for appointment and medication statuses
- Use dashboard cards and tables
- Use modals for confirmation actions
- Use clear action buttons

### Important UI Rules

- Use consistent layouts
- Use reusable React components
- Add loading states
- Add empty states
- Add form validation messages
- Add confirmation dialogs for destructive actions
- Use readable tables for admin and doctor pages
- Use card-based design for patient medicine schedules

---

## 16. Security and Privacy Requirements

This is a healthcare-related system, so data privacy and security must be prioritized.

Implement:

- Role-based access control
- Policies for sensitive records
- Patients can only view their own records
- Doctors can only view records connected to their appointments/patients
- Clinic staff should only view clinic-related records
- Admin has controlled access
- Audit logs for sensitive actions
- Secure password handling
- CSRF protection for web routes
- Token authentication for mobile API
- Validation for all requests
- Rate limiting for login and API endpoints

### Sensitive Actions to Audit

- Doctor verification approval/rejection
- Appointment status changes
- Prescription creation
- Prescription updates
- Medicine log changes
- User role changes
- Account deactivation

Add a privacy notice page and a disclaimer.

### Disclaimer

The system supports appointment management, digital medication instructions, reminders, and patient-reported intake logs. It should not replace professional medical judgment, emergency care, or official medical consultation.

---

## 17. Database Tables to Create

Create migrations for:

- users
- roles or role column/enum
- patient_profiles
- doctor_profiles
- doctor_verifications
- clinics
- clinic_doctor pivot table
- appointments
- appointment_status_logs
- prescriptions
- prescription_items
- medicine_schedules
- medicine_intake_logs
- device_tokens
- audit_logs
- notifications

Use PostgreSQL-compatible migrations.

Use UUIDs if appropriate, but regular big integer IDs are acceptable for faster development.

---

## 18. Suggested Enums

Create enums for statuses where possible.

### UserRole

- admin
- doctor
- patient
- clinic_staff

### DoctorVerificationStatus

- pending
- verified
- rejected

### AppointmentStatus

- pending
- approved
- rejected
- rescheduled
- completed
- cancelled
- no_show

### AppointmentType

- face_to_face
- online

### PrescriptionStatus

- active
- completed
- cancelled

### MedicineScheduleStatus

- pending
- taken
- missed
- skipped
- snoozed

### MealInstruction

- before_meal
- after_meal
- with_meal
- no_instruction

---

## 19. Business Logic Actions to Create

Create reusable Action classes.

### Appointments

- CreateAppointmentAction
- ApproveAppointmentAction
- RejectAppointmentAction
- RescheduleAppointmentAction
- CancelAppointmentAction
- CompleteAppointmentAction

### Prescriptions

- CreatePrescriptionAction
- UpdatePrescriptionAction
- CancelPrescriptionAction

### Medicine Schedules

- GenerateMedicineSchedulesAction
- UpdateMedicineScheduleStatusAction
- MarkMedicineAsTakenAction
- MarkMedicineAsMissedAction
- SkipMedicineScheduleAction
- SnoozeMedicineScheduleAction

### Reports

- CalculateMedicationAdherenceAction

### Notifications

- SendAppointmentNotificationAction
- SendPrescriptionCreatedNotificationAction
- SendMedicineReminderNotificationAction

---

## 20. Validation Rules

Use Form Request classes.

### StoreAppointmentRequest

- doctor_id required and exists
- clinic_id nullable and exists
- requested_date required date after_or_equal today
- requested_time required
- reason required string max 1000
- appointment_type required enum

### StorePrescriptionRequest

- appointment_id required
- diagnosis nullable string
- general_instructions nullable string
- follow_up_date nullable date
- items required array min 1
- items.*.medicine_name required string
- items.*.dosage_amount required string
- items.*.frequency_type required
- items.*.specific_times required array
- items.*.start_date required date
- items.*.end_date required date after_or_equal start_date
- items.*.meal_instruction nullable enum
- items.*.special_instructions nullable string

---

## 21. Seeders

Create seeders for testing and presentation.

Seed:

- Admin user
- Verified doctors
- Pending doctors
- Patients
- Clinics
- Appointments with different statuses
- Completed appointment with prescription
- Prescription items
- Generated medicine schedules
- Medicine intake logs with taken/missed/skipped examples

Use realistic fake data.

---

## 22. Testing Requirements

Write tests for important workflows:

- Patient can register
- Doctor can register
- Admin can verify doctor
- Patient can request appointment
- Doctor can approve appointment
- Doctor can complete appointment
- Doctor can create prescription after completed appointment
- Medicine schedules are generated correctly
- Patient can mark medicine as taken
- Patient cannot access another patient’s prescriptions
- Doctor cannot access unrelated patient records
- API login returns Sanctum token
- Mobile API endpoints return correct JSON resources

---

## 23. Development Rules

Follow Laravel best practices.

Important coding rules:

- Use 4 spaces for indentation
- Keep controllers thin
- Put business logic in Actions or Services
- Use Form Requests for validation
- Use API Resources for JSON responses
- Use Policies for authorization
- Use Enums for fixed statuses
- Use database transactions for multi-step operations
- Use queues for notifications where appropriate
- Use meaningful names for routes, components, and classes
- Avoid hardcoding repeated status strings
- Avoid duplicate logic between web and API
- Make the UI responsive
- Make all forms validated
- Add proper error handling

---

## 24. Deliverables

The final implementation should include:

- Working Laravel React starter kit project
- PostgreSQL configuration
- Authentication and role-based dashboards
- Admin dashboard
- Doctor dashboard
- Patient dashboard
- Doctor verification module
- Clinic management module
- Appointment booking and scheduling module
- Digital prescription/medication instruction module
- Automatic medicine schedule generation
- Patient medicine intake logging
- Medication adherence reports
- Web notifications
- API routes for future mobile app
- Sanctum token authentication for API
- Seeders for testing
- Basic tests for critical workflows
- Clean responsive UI
- Privacy notice and medical disclaimer page

---

## 25. Main Success Criteria

The system is successful if:

- A patient can register and book an appointment with a verified doctor.
- A doctor can approve, reschedule, complete, or reject appointments.
- After a completed appointment, the doctor can create digital medication instructions.
- The system automatically generates medicine schedules from the doctor’s instructions.
- The patient can mark scheduled medicines as taken, missed, skipped, or snoozed.
- The doctor can view patient medication adherence logs before follow-up.
- The mobile API is ready for a future React Native/Expo mobile app.
- Web and mobile API layers share the same backend logic without duplication.
