<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeviceTokenRequest;
use Illuminate\Http\JsonResponse;

class DeviceTokenController extends Controller
{
    public function store(StoreDeviceTokenRequest $request): JsonResponse
    {
        $deviceToken = $request->user()->deviceTokens()->updateOrCreate([
            'token' => $request->validated('token'),
        ], [
            'provider' => $request->validated('provider', 'expo'),
            'platform' => $request->validated('platform'),
            'device_name' => $request->validated('device_name'),
            'last_used_at' => now(),
        ]);

        return response()->json([
            'message' => 'Device token registered.',
            'device_token_id' => $deviceToken->id,
        ], 201);
    }
}
