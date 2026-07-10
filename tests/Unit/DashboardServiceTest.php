<?php

namespace Tests\Unit;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_summary_counts_today_attendance(): void
    {
        Carbon::setTestNow('2026-07-10 09:00:00');

        $schedule = WorkSchedule::factory()->create();
        $presentEmployee = Employee::factory()->create();
        $lateEmployee = Employee::factory()->create();
        Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $presentEmployee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);
        AttendanceRecord::factory()->create([
            'employee_id' => $lateEmployee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'late',
        ]);
        LeaveRequest::factory()->create([
            'employee_id' => $presentEmployee->id,
            'status' => 'pending',
        ]);

        $data = app(DashboardService::class)->getAdminDashboardData();

        $this->assertSame(3, $data['summary']['totalEmployees']);
        $this->assertSame(1, $data['summary']['presentToday']);
        $this->assertSame(1, $data['summary']['lateToday']);
        $this->assertSame(1, $data['summary']['absentToday']);
        $this->assertCount(1, $data['pendingLeaveRequests']);
    }

    public function test_employee_dashboard_returns_only_own_records(): void
    {
        Carbon::setTestNow('2026-07-10 09:00:00');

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

        $data = app(DashboardService::class)->getEmployeeDashboardData($user);

        $this->assertSame($employee->id, $data['employee']->id);
        $this->assertSame($employee->id, $data['todayAttendance']->employee_id);
        $this->assertCount(1, $data['recentAttendance']);
    }
}
