<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_create_leave_request_with_pending_status(): void
    {
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post('/leave-requests', [
                'type' => 'leave',
                'leave_date' => now()->addDay()->toDateString(),
                'reason' => 'Family event',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/leave-requests/my');

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $employee->id,
            'type' => 'leave',
            'status' => 'pending',
        ]);
    }

    public function test_employee_can_not_create_duplicate_pending_leave_request_for_same_date(): void
    {
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);
        $leaveDate = now()->addDay()->toDateString();

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_date' => $leaveDate,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->from('/leave-requests/create')
            ->post('/leave-requests', [
                'type' => 'permission',
                'leave_date' => $leaveDate,
                'reason' => 'Duplicate request',
            ])
            ->assertSessionHasErrors('leave_date');
    }

    public function test_leave_request_validation_requires_date_type_and_reason(): void
    {
        $user = User::factory()->employee()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post('/leave-requests', [
                'type' => 'invalid',
                'leave_date' => '',
                'reason' => '',
            ])
            ->assertSessionHasErrors(['type', 'leave_date', 'reason']);
    }

    public function test_admin_can_approve_leave_request_and_create_attendance_record(): void
    {
        WorkSchedule::factory()->create();
        $admin = User::factory()->admin()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'type' => 'permission',
            'leave_date' => '2026-07-20',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->from('/leave-requests')
            ->put("/leave-requests/{$leaveRequest->id}/approve", [
                'admin_note' => 'Approved',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/leave-requests');

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'approved',
            'admin_note' => 'Approved',
        ]);
        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $leaveRequest->employee_id,
            'status' => 'permission',
        ]);
    }

    public function test_admin_can_reject_leave_request(): void
    {
        $admin = User::factory()->admin()->create();
        $leaveRequest = LeaveRequest::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
            ->from('/leave-requests')
            ->put("/leave-requests/{$leaveRequest->id}/reject", [
                'admin_note' => 'Rejected',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/leave-requests');

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'rejected',
            'admin_note' => 'Rejected',
        ]);
        $this->assertDatabaseMissing('attendance_records', [
            'employee_id' => $leaveRequest->employee_id,
            'status' => 'leave',
        ]);
    }

    public function test_employee_can_not_view_other_employee_leave_detail(): void
    {
        $user = User::factory()->employee()->create();
        Employee::factory()->create(['user_id' => $user->id]);
        $otherLeaveRequest = LeaveRequest::factory()->create();

        $this->actingAs($user)
            ->get("/leave-requests/{$otherLeaveRequest->id}")
            ->assertForbidden();
    }

    public function test_employee_can_cancel_only_pending_own_leave_request(): void
    {
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);
        $leaveRequest = LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->delete("/leave-requests/{$leaveRequest->id}")
            ->assertRedirect('/leave-requests/my');

        $this->assertDatabaseMissing('leave_requests', ['id' => $leaveRequest->id]);
    }
}
