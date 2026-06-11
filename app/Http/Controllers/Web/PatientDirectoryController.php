<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Models\DoctorProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientDirectoryController extends Controller
{
    public function doctors(Request $request): Response
    {
        $search = $request->string('search')->toString();

        return Inertia::render('patient/doctors', [
            'doctors' => DoctorProfile::query()
                ->with('user')
                ->where('verification_status', 'verified')
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(fn ($query) => $query
                        ->where('specialty', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($query) => $query->where('name', 'like', "%{$search}%")));
                })
                ->orderBy('specialty')
                ->get(),
            'filters' => ['search' => $search],
        ]);
    }

    public function clinics(Request $request): Response
    {
        $search = $request->string('search')->toString();

        return Inertia::render('patient/clinics', [
            'clinics' => Clinic::query()
                ->withCount('doctors')
                ->where('status', 'active')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                ->orderBy('name')
                ->get(),
            'filters' => ['search' => $search],
        ]);
    }
}
