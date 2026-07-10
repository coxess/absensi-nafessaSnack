<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_employee(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/employees', [
                'employee_code' => 'EMP-0001',
                'full_name' => 'Nafessa Staff',
                'position' => 'Production Staff',
                'phone' => '081234567890',
                'address' => 'Kitchen',
                'username' => 'staff0001',
                'password' => 'password',
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'EMP-0001',
            'full_name' => 'Nafessa Staff',
            'status' => 'active',
        ]);

        $this->assertTrue(Hash::check('password', User::where('username', 'staff0001')->first()->password));
    }

    public function test_employee_creation_validates_unique_code_and_username(): void
    {
        $admin = User::factory()->admin()->create();
        $existingUser = User::factory()->employee()->create(['username' => 'staff0001']);
        Employee::factory()->create([
            'user_id' => $existingUser->id,
            'employee_code' => 'EMP-0001',
        ]);

        $this->actingAs($admin)
            ->post('/employees', [
                'employee_code' => 'EMP-0001',
                'full_name' => 'Duplicate Staff',
                'position' => 'Production Staff',
                'username' => 'staff0001',
                'password' => 'password',
                'status' => 'active',
            ])
            ->assertSessionHasErrors(['employee_code', 'username']);
    }

    public function test_admin_can_update_employee_status_and_profile_fields(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = Employee::factory()->create(['status' => 'active']);

        $this->actingAs($admin)
            ->put("/employees/{$employee->id}", [
                'full_name' => 'Updated Staff',
                'position' => 'Packaging Staff',
                'phone' => '089999999999',
                'address' => 'New Address',
                'status' => 'inactive',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'full_name' => 'Updated Staff',
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_delete_employee_without_related_records(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = Employee::factory()->create();
        $userId = $employee->user_id;

        $this->actingAs($admin)
            ->delete("/employees/{$employee->id}")
            ->assertRedirect('/employees');

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }

    public function test_admin_can_not_delete_employee_with_attendance_records(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = Employee::factory()->create();
        $schedule = WorkSchedule::factory()->create();

        AttendanceRecord::factory()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $schedule->id,
        ]);

        $this->actingAs($admin)
            ->delete("/employees/{$employee->id}")
            ->assertRedirect('/employees')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_admin_can_filter_employees_by_keyword_and_status(): void
    {
        $admin = User::factory()->admin()->create();
        Employee::factory()->create([
            'full_name' => 'Visible Staff',
            'status' => 'active',
        ]);
        Employee::factory()->create([
            'full_name' => 'Hidden Staff',
            'status' => 'inactive',
        ]);

        $this->actingAs($admin)
            ->get('/employees?keyword=Visible&status=active')
            ->assertOk()
            ->assertSee('Visible Staff')
            ->assertDontSee('Hidden Staff');
    }
}
