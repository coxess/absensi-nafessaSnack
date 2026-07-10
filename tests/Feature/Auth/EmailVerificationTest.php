<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_screen_can_not_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertNotFound();
    }

    public function test_email_can_not_be_verified(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/verify-email/'.$user->id.'/hash')
            ->assertNotFound();
    }

    public function test_email_verification_notification_can_not_be_sent(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/email/verification-notification')
            ->assertNotFound();
    }
}
