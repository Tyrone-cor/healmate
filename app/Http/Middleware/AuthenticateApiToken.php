<?php

namespace App\Http\Middleware;

use App\Models\PersonalAccessToken;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bearerToken = $request->bearerToken();

        if (! $bearerToken || ! str_contains($bearerToken, '|')) {
            return $this->unauthenticated();
        }

        [$tokenId, $plainTextToken] = explode('|', $bearerToken, 2);

        $accessToken = PersonalAccessToken::query()
            ->with('tokenable')
            ->find($tokenId);

        if (! $accessToken || ! hash_equals($accessToken->token, hash('sha256', $plainTextToken))) {
            return $this->unauthenticated();
        }

        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            return $this->unauthenticated();
        }

        $user = $accessToken->tokenable;

        if (! $user?->is_active) {
            return $this->unauthenticated();
        }

        $accessToken->forceFill(['last_used_at' => now()])->save();
        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }

    private function unauthenticated(): JsonResponse
    {
        return response()->json([
            'message' => 'Unauthenticated.',
        ], Response::HTTP_UNAUTHORIZED);
    }
}
