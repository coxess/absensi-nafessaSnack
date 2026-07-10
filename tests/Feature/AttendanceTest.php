<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_check_in_once(): void
    {
        Carbon::setTestNow('2026-07-10 08:10:00');

        WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->from('/attendance/history')
            ->post('/attendance/check-in')
            ->assertSessionHasNoErrors()
            ->assertRedirect('/attendance/history');

        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'attendance_date' => '2026-07-10 00:00:00',
            'status' => 'present',
        ]);

        $this->actingAs($user)
            ->from('/attendance/history')
            ->post('/attendance/check-in')
            ->assertSessionHasErrors('attendance');
    }

    public function test_employee_can_not_check_out_before_check_in(): void
    {
        Carbon::setTestNow('2026-07-10 17:00:00');

        WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->from('/attendance/history')
            ->post('/attendance/check-out')
            ->assertSessionHasErrors('attendance');
    }

    public function test_employee_can_check_out_after_check_in(): void
    {
        Carbon::setTestNow('2026-07-10 08:00:00');

        $schedule = WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'check_in' => '2026-07-10 08:00:00',
            'check_out' => null,
            'work_duration' => null,
        ]);

        Carbon::setTestNow('2026-07-10 17:30:00');

        $this->actingAs($user)
            ->from('/attendance/history')
            ->post('/attendance/check-out')
            ->assertSessionHasNoErrors()
            ->assertRedirect('/attendance/history');

        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $employee->id,
            'attendance_date' => '2026-07-10 00:00:00',
            'work_duration' => 570,
        ]);
    }

    public function test_employee_history_only_contains_own_records(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);
        $otherEmployee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);
        AttendanceRecord::factory()->create([
            'employee_id' => $otherEmployee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-09',
            'status' => 'late',
        ]);

        $response = $this->actingAs($user)
            ->get('/attendance/history');

        $response->assertOk();
        $this->assertCount(1, $response->viewData('attendanceRecords'));
    }
}
