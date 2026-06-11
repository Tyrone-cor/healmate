<?php

namespace Tests\Feature\Feature\Feature\HealMate;

use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApiNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_api_user_can_list_and_mark_notifications_read(): void
    {
        $user = User::factory()->patient()->create();
        $plainTextToken = 'notification-token';
        $accessToken = PersonalAccessToken::create([
            'tokenable_type' => User::class,
            'tokenable_id' => $user->id,
            'name' => 'mobile',
            'token' => hash('sha256', $plainTextToken),
            'abilities' => ['*'],
        ]);
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'healmate.test',
            'data' => ['title' => 'Prescription updated'],
        ]);

        $this->withHeader('Authorization', "Bearer {$accessToken->id}|{$plainTextToken}")
            ->getJson('/api/notifications')
            ->assertOk()
            ->assertJsonPath('data.0.id', $notification->id)
            ->assertJsonPath('data.0.data.title', 'Prescription updated');

        $this->withHeader('Authorization', "Bearer {$accessToken->id}|{$plainTextToken}")
            ->patchJson("/api/notifications/{$notification->id}/read")
            ->assertOk()
            ->assertJsonPath('message', 'Notification marked as read.');

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
