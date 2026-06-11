<?php

namespace App\Http\Controllers\Web;

use App\Enums\DoctorVerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDoctorProfileRequest;
use App\Models\DoctorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DoctorProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        return Inertia::render('doctor/profile', [
            'profile' => $request->user()->doctorProfile,
        ]);
    }

    public function update(UpdateDoctorProfileRequest $request): RedirectResponse
    {
        $profile = $request->user()->doctorProfile;
        $validated = $request->validated();
        $isNewProfile = ! $profile;
        $licenseChanged = $profile && $profile->prc_license_number !== $validated['prc_license_number'];

        $profile = DoctorProfile::updateOrCreate([
            'user_id' => $request->user()->id,
        ], [
            ...$validated,
            'verification_status' => $licenseChanged || $isNewProfile
                ? DoctorVerificationStatus::Pending
                : $profile->verification_status,
            'verified_at' => $licenseChanged ? null : $profile?->verified_at,
            'rejected_at' => $licenseChanged ? null : $profile?->rejected_at,
        ]);

        if ($licenseChanged || $isNewProfile) {
            $profile->verifications()->create([
                'prc_license_number' => $profile->prc_license_number,
                'document_path' => $profile->verification_document_path,
                'status' => DoctorVerificationStatus::Pending,
            ]);
        }

        return back()->with('status', 'Doctor profile updated.');
    }
}
