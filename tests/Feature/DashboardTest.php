<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_admin_can_view_dashboard_summary(): void
    {
        Carbon::setTestNow('2026-07-10 09:00:00');

        $admin = User::factory()->admin()->create();
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboard.admin')
            ->assertViewHas('summary');
    }

    public function test_employee_can_view_own_dashboard(): void
    {
        WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboard.employee')
            ->assertViewHas('employee');
    }
}
