<?php

namespace Tests\Unit;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AttendanceServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_in_sets_present_or_late_status_from_work_schedule(): void
    {
        WorkSchedule::factory()->create([
            'check_in_time' => '08:00:00',
            'late_tolerance' => 15,
        ]);
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        Carbon::setTestNow('2026-07-10 08:16:00');

        $record = app(AttendanceService::class)->checkIn($user);

        $this->assertSame($employee->id, $record->employee_id);
        $this->assertSame('late', $record->status);
    }

    public function test_check_in_rejects_duplicate_attendance_for_same_day(): void
    {
        WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        Carbon::setTestNow('2026-07-10 08:00:00');
        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'attendance_date' => '2026-07-10',
        ]);

        $this->expectException(ValidationException::class);

        app(AttendanceService::class)->checkIn($user);
    }

    public function test_check_out_calculates_work_duration(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        Carbon::setTestNow('2026-07-10 17:00:00');
        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'check_in' => '2026-07-10 08:00:00',
            'check_out' => null,
            'work_duration' => null,
        ]);

        $record = app(AttendanceService::class)->checkOut($user);

        $this->assertSame(540, $record->work_duration);
    }

    public function test_history_filters_only_authenticated_employee_records(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);
        $otherEmployee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
        ]);
        AttendanceRecord::factory()->create([
            'employee_id' => $otherEmployee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
        ]);

        $history = app(AttendanceService::class)->getHistory($user, Request::create('/attendance/history'));

        $this->assertSame(1, $history->total());
        $this->assertSame($employee->id, $history->first()->employee_id);
    }
}
