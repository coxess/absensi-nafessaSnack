<?php

namespace Tests\Unit;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\LeaveRequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LeaveRequestServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_leave_request_defaults_to_pending(): void
    {
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $leaveRequest = app(LeaveRequestService::class)->create($user, [
            'type' => 'leave',
            'leave_date' => now()->addDay()->toDateString(),
            'reason' => 'Family event',
        ]);

        $this->assertSame($employee->id, $leaveRequest->employee_id);
        $this->assertSame('pending', $leaveRequest->status);
    }

    public function test_duplicate_pending_or_approved_leave_request_is_rejected(): void
    {
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);
        $leaveDate = now()->addDay()->toDateString();

        LeaveRequest::factory()->create([
            'employee_id' => $employee->id,
            'leave_date' => $leaveDate,
            'status' => 'approved',
        ]);

        $this->expectException(ValidationException::class);

        app(LeaveRequestService::class)->create($user, [
            'type' => 'permission',
            'leave_date' => $leaveDate,
            'reason' => 'Duplicate request',
        ]);
    }

    public function test_approve_updates_request_and_synchronizes_attendance(): void
    {
        WorkSchedule::factory()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'type' => 'leave',
            'leave_date' => '2026-07-20',
            'status' => 'pending',
        ]);

        app(LeaveRequestService::class)->approve($leaveRequest->id, [
            'admin_note' => 'Approved',
        ]);

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'approved',
            'admin_note' => 'Approved',
        ]);
        $this->assertDatabaseHas('attendance_records', [
            'employee_id' => $leaveRequest->employee_id,
            'status' => 'leave',
        ]);
    }

    public function test_reject_does_not_create_attendance_record(): void
    {
        $leaveRequest = LeaveRequest::factory()->create(['status' => 'pending']);

        app(LeaveRequestService::class)->reject($leaveRequest->id, [
            'admin_note' => 'Rejected',
        ]);

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
            'status' => 'rejected',
        ]);
        $this->assertSame(0, AttendanceRecord::query()->count());
    }

    public function test_employee_history_contains_only_own_leave_requests(): void
    {
        $user = User::factory()->employee()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);
        LeaveRequest::factory()->create(['employee_id' => $employee->id]);
        LeaveRequest::factory()->create();

        $history = app(LeaveRequestService::class)->getEmployeeHistory(
            $user,
            Request::create('/leave-requests/my')
        );

        $this->assertSame(1, $history->total());
        $this->assertSame($employee->id, $history->first()->employee_id);
    }
}
