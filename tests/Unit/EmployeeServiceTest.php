<?php

namespace Tests\Unit;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\WorkSchedule;
use App\Services\EmployeeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmployeeServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_employee_creates_user_with_hashed_password(): void
    {
        $employee = app(EmployeeService::class)->create([
            'employee_code' => 'EMP-0001',
            'full_name' => 'Service Staff',
            'position' => 'Production Staff',
            'phone' => null,
            'address' => null,
            'username' => 'serviceuser',
            'password' => 'password',
            'status' => 'active',
        ]);

        $this->assertSame('Service Staff', $employee->full_name);
        $this->assertSame('employee', $employee->user->role);
        $this->assertTrue(Hash::check('password', $employee->user->password));
    }

    public function test_delete_employee_is_rejected_when_attendance_exists(): void
    {
        $employee = Employee::factory()->create();
        $schedule = WorkSchedule::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
        ]);

        $this->assertFalse(app(EmployeeService::class)->delete($employee));
        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_get_paginated_employees_filters_keyword_status_and_position(): void
    {
        Employee::factory()->create([
            'full_name' => 'Visible Staff',
            'position' => 'Kitchen',
            'status' => 'active',
        ]);
        Employee::factory()->create([
            'full_name' => 'Hidden Staff',
            'position' => 'Sales',
            'status' => 'inactive',
        ]);

        $request = Request::create('/employees', 'GET', [
            'keyword' => 'Visible',
            'position' => 'Kitchen',
            'status' => 'active',
        ]);

        $employees = app(EmployeeService::class)->getPaginatedEmployees($request);

        $this->assertSame(1, $employees->total());
        $this->assertSame('Visible Staff', $employees->first()->full_name);
    }
}
