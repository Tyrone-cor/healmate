<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\IssuePersonalAccessTokenAction;
use App\Actions\Fortify\CreateNewUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApiLoginRequest;
use App\Http\Requests\ApiRegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(
        ApiRegisterRequest $request,
        CreateNewUser $createNewUser,
        IssuePersonalAccessTokenAction $issuePersonalAccessToken,
    ): JsonResponse {
        $user = $createNewUser->create($request->validated());
        $token = $issuePersonalAccessToken->handle($user, $request->validated('device_name', 'mobile'));

        return response()->json([
            'user' => UserResource::make($user->load(['patientProfile', 'doctorProfile'])),
            'token' => $token,
        ], 201);
    }

    public function login(ApiLoginRequest $request, IssuePersonalAccessTokenAction $issuePersonalAccessToken): JsonResponse
    {
        $user = User::query()
            ->with(['patientProfile', 'doctorProfile'])
            ->where('email', $request->validated('email'))
            ->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password) || ! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

        return response()->json([
            'user' => UserResource::make($user),
            'token' => $issuePersonalAccessToken->handle($user, $request->validated('device_name', 'mobile')),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $bearerToken = $request->bearerToken();

        if ($bearerToken && str_contains($bearerToken, '|')) {
            [$tokenId] = explode('|', $bearerToken, 2);
            PersonalAccessToken::whereKey($tokenId)->delete();
        }

        return response()->json(['message' => 'Logged out.']);
    }

    public function user(Request $request): UserResource
    {
        return UserResource::make($request->user()->load(['patientProfile', 'doctorProfile']));
    }
}
