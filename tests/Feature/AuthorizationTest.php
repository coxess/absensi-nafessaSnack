<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_not_access_admin_modules(): void
    {
        $user = User::factory()->employee()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->get('/employees')->assertForbidden();
        $this->actingAs($user)->get('/attendance')->assertForbidden();
        $this->actingAs($user)->get('/leave-requests')->assertForbidden();
        $this->actingAs($user)->get('/reports/attendance')->assertForbidden();
    }

    public function test_admin_can_not_access_employee_only_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/attendance/history')->assertForbidden();
        $this->actingAs($admin)->post('/attendance/check-in')->assertForbidden();
        $this->actingAs($admin)->get('/leave-requests/my')->assertForbidden();
        $this->actingAs($admin)->get('/leave-requests/create')->assertForbidden();
    }

    public function test_guest_can_not_access_authenticated_modules(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/employees')->assertRedirect('/login');
        $this->get('/reports/attendance')->assertRedirect('/login');
    }
}
