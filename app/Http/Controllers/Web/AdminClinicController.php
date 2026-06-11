<?php

namespace App\Http\Controllers\Web;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUpdateClinicRequest;
use App\Models\Clinic;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AdminClinicController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/clinics', [
            'clinics' => Clinic::query()
                ->with(['creator', 'doctors'])
                ->withCount('appointments')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(AdminUpdateClinicRequest $request, Clinic $clinic, RecordAuditLogAction $recordAuditLog): RedirectResponse
    {
        $oldValues = $clinic->only(['name', 'address', 'status']);

        $clinic->update($request->validated());

        $recordAuditLog->handle(
            actor: $request->user(),
            action: AuditAction::ClinicUpdated,
            auditable: $clinic,
            subject: $clinic->creator,
            description: 'Admin updated clinic profile.',
            oldValues: $oldValues,
            newValues: $clinic->fresh()->only(['name', 'address', 'status']),
            request: $request,
        );

        return back()->with('status', 'Clinic updated.');
    }
}
