<?php

namespace Tests\Feature\Feature\Medtrack;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_returns_bearer_token_and_user(): void
    {
        User::factory()->patient()->create([
            'email' => 'mobile@example.com',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'mobile@example.com',
            'password' => 'password',
            'device_name' => 'iPhone',
        ]);

        $response->assertOk()
            ->assertJsonPath('token.token_type', 'Bearer')
            ->assertJsonPath('user.role', 'patient');

        $token = $response->json('token.access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('data.email', 'mobile@example.com');
    }
}
