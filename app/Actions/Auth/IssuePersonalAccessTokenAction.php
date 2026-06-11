<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Str;

class IssuePersonalAccessTokenAction
{
    /**
     * @param  array<int, string>  $abilities
     * @return array{access_token: string, token_type: string, plain_text_token: string}
     */
    public function handle(User $user, string $name = 'mobile', array $abilities = ['*']): array
    {
        $plainTextToken = Str::random(40);

        $token = $user->personalAccessTokens()->create([
            'name' => $name,
            'token' => hash('sha256', $plainTextToken),
            'abilities' => $abilities,
        ]);

        $accessToken = $token->id.'|'.$plainTextToken;

        return [
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'plain_text_token' => $accessToken,
        ];
    }
}
