<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClinicRequest;
use App\Models\Clinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DoctorClinicController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('doctor/clinics', [
            'clinics' => $request->user()
                ->clinics()
                ->withCount('appointments')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreClinicRequest $request): RedirectResponse
    {
        $clinic = Clinic::create([
            ...$request->validated(),
            'created_by_doctor_id' => $request->user()->id,
            'status' => 'active',
        ]);

        $clinic->doctors()->attach($request->user()->id, ['role' => 'owner']);

        return back()->with('status', 'Clinic created.');
    }
}
