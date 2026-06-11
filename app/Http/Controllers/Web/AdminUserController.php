<?php

namespace App\Http\Controllers\Web;

use App\Actions\Audit\RecordAuditLogAction;
use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminToggleUserStatusRequest;
use App\Http\Requests\AdminUpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminUserController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('admin/users', [
            'users' => User::query()
                ->with(['doctorProfile', 'patientProfile'])
                ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                    $search = $request->string('search')->toString();
                    $query->where(fn ($query) => $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
                })
                ->orderBy('name')
                ->get(),
            'filters' => [
                'search' => $request->string('search')->toString(),
            ],
        ]);
    }

    public function update(AdminUpdateUserRequest $request, User $user, RecordAuditLogAction $recordAuditLog): RedirectResponse
    {
        $oldValues = $user->only(['name', 'email', 'role']);

        $user->update($request->validated());

        $recordAuditLog->handle(
            actor: $request->user(),
            action: AuditAction::UserRoleChanged,
            auditable: $user,
            subject: $user,
            description: 'Admin updated user account details.',
            oldValues: $oldValues,
            newValues: $user->fresh()->only(['name', 'email', 'role']),
            request: $request,
        );

        return back()->with('status', 'User updated.');
    }

    public function status(AdminToggleUserStatusRequest $request, User $user, RecordAuditLogAction $recordAuditLog): RedirectResponse
    {
        $validated = $request->validated();
        $isActive = (bool) $validated['is_active'];

        $user->update([
            'is_active' => $isActive,
            'disabled_at' => $isActive ? null : now(),
            'disabled_reason' => $isActive ? null : ($validated['disabled_reason'] ?? 'Disabled by administrator.'),
        ]);

        $recordAuditLog->handle(
            actor: $request->user(),
            action: $isActive ? AuditAction::UserRoleChanged : AuditAction::AccountDisabled,
            auditable: $user,
            subject: $user,
            description: $isActive ? 'Admin reactivated user account.' : 'Admin disabled user account.',
            newValues: $user->fresh()->only(['is_active', 'disabled_at', 'disabled_reason']),
            request: $request,
        );

        return back()->with('status', $isActive ? 'User reactivated.' : 'User disabled.');
    }
}
