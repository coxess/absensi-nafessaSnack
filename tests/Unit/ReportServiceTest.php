<?php

namespace Tests\Unit;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\WorkSchedule;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendance_report_filters_by_employee_status_and_date_range(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();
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
            'attendance_date' => '2026-07-11',
            'status' => 'late',
        ]);

        $request = Request::create('/reports/attendance', 'GET', [
            'employee' => $employee->id,
            'status' => 'present',
            'start_date' => '2026-07-01',
            'end_date' => '2026-07-31',
        ]);

        $report = app(ReportService::class)->getAttendanceReport($request);

        $this->assertSame(1, $report->total());
        $this->assertSame($employee->id, $report->first()->employee_id);
    }

    public function test_summary_counts_follow_active_filters(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);
        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-11',
            'status' => 'late',
        ]);

        $summary = app(ReportService::class)->getSummary(
            Request::create('/reports/attendance', 'GET', ['employee' => $employee->id])
        );

        $this->assertSame(2, $summary['total_attendance']);
        $this->assertSame(1, $summary['total_employees']);
        $this->assertSame(1, $summary['total_present']);
        $this->assertSame(1, $summary['total_late']);
    }

    public function test_daily_report_counts_active_employees_and_statuses(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create(['status' => 'active']);
        Employee::factory()->create(['status' => 'active']);
        Employee::factory()->create(['status' => 'inactive']);

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);

        $report = app(ReportService::class)->getDailyReport('2026-07-10');

        $this->assertSame(2, $report['total_employees']);
        $this->assertSame(1, $report['total_present']);
    }

    public function test_monthly_report_groups_records_per_employee(): void
    {
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);
        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-11',
            'status' => 'late',
        ]);

        $report = app(ReportService::class)->getMonthlyReport(2026, 7);

        $this->assertCount(1, $report);
        $this->assertSame(1, $report->first()['total_present']);
        $this->assertSame(1, $report->first()['total_late']);
        $this->assertSame(2, $report->first()['total']);
    }
}
