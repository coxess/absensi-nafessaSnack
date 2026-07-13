<?php

namespace Tests\Feature\Auth;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    public function test_admin_login_ignores_remember_me_without_remember_token_column(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
            'remember' => 'on',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_active_employee_login_ignores_remember_me_without_remember_token_column(): void
    {
        $user = User::factory()->employee()->create();
        Employee::factory()->create([
            'user_id' => $user->id,
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
            'remember' => 'on',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_inactive_employee_can_not_authenticate(): void
    {
        $user = User::factory()->employee()->create();
        Employee::factory()->create([
            'user_id' => $user->id,
            'status' => 'inactive',
        ]);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_role_middleware_allows_matching_role(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])->get('/test-admin-only', fn () => 'ok');

        $user = User::factory()->admin()->create();

        $this->actingAs($user)
            ->get('/test-admin-only')
            ->assertOk();
    }

    public function test_role_middleware_rejects_different_role(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])->get('/test-admin-only', fn () => 'ok');

        $user = User::factory()->employee()->create();

        $this->actingAs($user)
            ->get('/test-admin-only')
            ->assertForbidden();
    }
}
