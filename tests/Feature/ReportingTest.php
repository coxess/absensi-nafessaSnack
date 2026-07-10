<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_attendance_report_with_filters(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create(['full_name' => 'Report Staff']);
        $otherEmployee = Employee::factory()->create(['full_name' => 'Other Staff']);

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);
        AttendanceRecord::factory()->create([
            'employee_id' => $otherEmployee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'late',
        ]);

        $response = $this->actingAs($admin)
            ->get("/reports/attendance?employee={$employee->id}&status=present");

        $response
            ->assertOk()
            ->assertViewIs('reports.index')
            ->assertViewHas('summary');

        $this->assertCount(1, $response->viewData('attendanceRecords'));
    }

    public function test_admin_can_view_daily_monthly_and_employee_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
            'status' => 'present',
        ]);

        $this->actingAs($admin)
            ->get('/reports/daily?date=2026-07-10')
            ->assertOk()
            ->assertViewIs('reports.daily');

        $this->actingAs($admin)
            ->get('/reports/monthly?year=2026&month=7')
            ->assertOk()
            ->assertViewIs('reports.monthly');

        $this->actingAs($admin)
            ->get("/reports/employee/{$employee->id}")
            ->assertOk()
            ->assertViewIs('reports.employee');
    }

    public function test_report_filters_are_validated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/reports/attendance?status=invalid&start_date=2026-07-10&end_date=2026-07-01')
            ->assertSessionHasErrors(['status', 'end_date']);
    }

    public function test_admin_can_export_attendance_report_to_pdf(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
        ]);

        $this->actingAs($admin)
            ->get('/reports/attendance/export/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_export_attendance_report_to_excel(): void
    {
        Excel::fake();

        $admin = User::factory()->admin()->create();
        $schedule = WorkSchedule::factory()->create();
        $employee = Employee::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
            'attendance_date' => '2026-07-10',
        ]);

        $this->actingAs($admin)
            ->get('/reports/attendance/export/excel')
            ->assertOk();

        Excel::assertDownloaded('attendance-report-' . now()->format('Y-m-d') . '.xlsx');
    }
}
