<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Models\DoctorProfile;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DoctorDirectoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return DoctorResource::collection(
            DoctorProfile::query()
                ->with(['user.clinics'])
                ->where('verification_status', 'verified')
                ->orderBy('specialty')
                ->get()
        );
    }

    public function show(DoctorProfile $doctor): DoctorResource
    {
        abort_unless($doctor->verification_status->value === 'verified', 404);

        return DoctorResource::make($doctor->load(['user.clinics']));
    }
}
