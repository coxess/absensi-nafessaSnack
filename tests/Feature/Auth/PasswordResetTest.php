<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertNotFound();
    }

    public function test_reset_password_link_can_not_be_requested(): void
    {
        $this->post('/forgot-password', ['username' => 'admin'])
            ->assertNotFound();
    }

    public function test_reset_password_screen_can_not_be_rendered(): void
    {
        $this->get('/reset-password/token')
            ->assertNotFound();
    }

    public function test_password_can_not_be_reset_with_valid_token(): void
    {
        $this->post('/reset-password', [
            'token' => 'token',
            'username' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();
    }
}
