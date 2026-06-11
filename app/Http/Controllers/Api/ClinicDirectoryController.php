<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClinicResource;
use App\Models\Clinic;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClinicDirectoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ClinicResource::collection(
            Clinic::query()
                ->with('doctors.doctorProfile')
                ->where('status', 'active')
                ->orderBy('name')
                ->get()
        );
    }

    public function show(Clinic $clinic): ClinicResource
    {
        abort_unless($clinic->status === 'active', 404);

        return ClinicResource::make($clinic->load('doctors.doctorProfile'));
    }
}
