<?php

namespace App\Http\Controllers\Web;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AuditAction;
use App\Enums\DoctorVerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorVerificationDecisionRequest;
use App\Models\DoctorProfile;
use App\Notifications\DoctorVerificationStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DoctorVerificationController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/doctor-verifications', [
            'doctors' => DoctorProfile::query()
                ->with(['user', 'verifications' => fn ($query) => $query->latest()])
                ->where('verification_status', 'pending')
                ->latest()
                ->get(),
        ]);
    }

    public function update(
        DoctorVerificationDecisionRequest $request,
        DoctorProfile $doctorProfile,
        RecordAuditLogAction $recordAuditLog,
    ): RedirectResponse {
        Gate::authorize('verify', $doctorProfile);

        $status = DoctorVerificationStatus::from($request->validated('status'));
        $oldStatus = $doctorProfile->verification_status;

        $doctorProfile->update([
            'verification_status' => $status,
            'verification_remarks' => $request->validated('remarks'),
            'verified_at' => $status === DoctorVerificationStatus::Verified ? now() : null,
            'rejected_at' => $status === DoctorVerificationStatus::Rejected ? now() : null,
        ]);

        $doctorProfile->verifications()->create([
            'reviewed_by_id' => $request->user()->id,
            'prc_license_number' => $doctorProfile->prc_license_number,
            'document_path' => $doctorProfile->verification_document_path,
            'status' => $status,
            'remarks' => $request->validated('remarks'),
            'reviewed_at' => now(),
        ]);

        $doctorProfile->user->notify(new DoctorVerificationStatusNotification($doctorProfile->refresh()));

        $recordAuditLog->handle(
            actor: $request->user(),
            action: $status === DoctorVerificationStatus::Verified
                ? AuditAction::DoctorVerificationApproved
                : AuditAction::DoctorVerificationRejected,
            auditable: $doctorProfile,
            subject: $doctorProfile->user,
            description: 'Admin reviewed doctor verification.',
            oldValues: ['verification_status' => $oldStatus?->value],
            newValues: ['verification_status' => $status->value],
            request: $request,
        );

        return back()->with('status', 'Doctor verification updated.');
    }
}
