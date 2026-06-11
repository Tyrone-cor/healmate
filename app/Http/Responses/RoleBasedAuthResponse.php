<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;

class RoleBasedAuthResponse implements LoginResponse, RegisterResponse
{
    public function toResponse($request)
    {
        if ($request instanceof Request && $request->wantsJson()) {
            return response()->json([
                'redirect' => $request->user()->dashboardPath(),
            ]);
        }

        return redirect()->intended($request->user()->dashboardPath());
    }
}
