<?php

namespace Tests\Unit;

use App\Models\Employee;
use App\Models\User;
use App\Services\AuthenticationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AuthenticationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_with_valid_username_and_password(): void
    {
        $user = User::factory()->admin()->create();

        app(AuthenticationService::class)->login($user->username, 'password');

        $this->assertTrue(Auth::check());
        $this->assertSame($user->id, Auth::id());
    }

    public function test_login_rejects_wrong_password(): void
    {
        $user = User::factory()->admin()->create();

        $this->expectException(ValidationException::class);

        app(AuthenticationService::class)->login($user->username, 'wrong-password');
    }

    public function test_login_rejects_inactive_employee(): void
    {
        $user = User::factory()->employee()->create();
        Employee::factory()->create([
            'user_id' => $user->id,
            'status' => 'inactive',
        ]);

        $this->expectException(ValidationException::class);

        app(AuthenticationService::class)->login($user->username, 'password');
    }
}
