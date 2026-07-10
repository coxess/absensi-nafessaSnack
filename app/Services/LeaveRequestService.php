<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LeaveRequestService
{
    /**
     * Get all leave requests for admin monitoring with filter, search, and pagination.
     */
    public function getMonitoringList(Request $request): LengthAwarePaginator
    {
        return LeaveRequest::query()
            ->with('employee')
            ->when($request->filled('keyword'), function ($query) use ($request): void {
                $keyword = $request->string('keyword')->toString();
                $query->whereHas('employee', function ($q) use ($keyword): void {
                    $q->where('employee_code', 'like', "%{$keyword}%")
                        ->orWhere('full_name', 'like', "%{$keyword}%");
                })->orWhere('reason', 'like', "%{$keyword}%");
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('start_date'), function ($query) use ($request): void {
                $query->whereDate('leave_date', '>=', $request->string('start_date')->toString());
            })
            ->when($request->filled('end_date'), function ($query) use ($request): void {
                $query->whereDate('leave_date', '<=', $request->string('end_date')->toString());
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Get history of leave requests for specific employee.
     */
    public function getEmployeeHistory(User $user, Request $request): LengthAwarePaginator
    {
        $employee = $user->employee;

        if ($employee === null) {
            abort(403, 'User is not an employee.');
        }

        return LeaveRequest::query()
            ->where('employee_id', $employee->id)
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('start_date'), function ($query) use ($request): void {
                $query->whereDate('leave_date', '>=', $request->string('start_date')->toString());
            })
            ->when($request->filled('end_date'), function ($query) use ($request): void {
                $query->whereDate('leave_date', '<=', $request->string('end_date')->toString());
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Get detail of a specific leave request with authorization check.
     */
    public function getDetail(int $id, User $user): LeaveRequest
    {
        $leaveRequest = LeaveRequest::query()->with('employee.user')->findOrFail($id);

        if ($user->role === 'employee') {
            $employee = $user->employee;
            if ($employee === null || $leaveRequest->employee_id !== $employee->id) {
                abort(403, 'Unauthorized access to leave request.');
            }
        }

        return $leaveRequest;
    }

    /**
     * Create a new leave request.
     *
     * @param  array<string, mixed>  $data
     * @throws ValidationException
     */
    public function create(User $user, array $data): LeaveRequest
    {
        $employee = $user->employee;

        if ($employee === null) {
            throw ValidationException::withMessages([
                'leave_date' => 'Authentication required.',
            ]);
        }

        if ($employee->status !== 'active') {
            throw ValidationException::withMessages([
                'leave_date' => 'Your account is inactive.',
            ]);
        }

        $exists = LeaveRequest::query()
            ->where('employee_id', $employee->id)
            ->whereDate('leave_date', $data['leave_date'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'leave_date' => 'Leave request already exists for selected date.',
            ]);
        }

        $leaveRequest = LeaveRequest::query()->create([
            'employee_id' => $employee->id,
            'type' => $data['type'],
            'leave_date' => $data['leave_date'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        Log::info('Leave request created.', [
            'leave_request_id' => $leaveRequest->id,
            'employee_id' => $employee->id,
        ]);

        return $leaveRequest;
    }

    /**
     * Cancel a pending leave request.
     *
     * @throws ValidationException
     */
    public function cancel(int $id, User $user): void
    {
        $leaveRequest = LeaveRequest::query()->findOrFail($id);
        $employee = $user->employee;

        if ($employee === null || $leaveRequest->employee_id !== $employee->id) {
            abort(403, 'Unauthorized access to leave request.');
        }

        if ($leaveRequest->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Only pending leave requests can be cancelled.',
            ]);
        }

        $leaveRequest->delete();

        Log::info('Leave request cancelled.', [
            'leave_request_id' => $id,
            'employee_id' => $employee->id,
        ]);
    }

    /**
     * Approve a pending leave request and synchronize with attendance record.
     *
     * @param  array<string, mixed>  $data
     * @throws ValidationException
     */
    public function approve(int $id, array $data): LeaveRequest
    {
        $leaveRequest = LeaveRequest::query()->findOrFail($id);

        if ($leaveRequest->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'This request has already been processed.',
            ]);
        }

        DB::transaction(function () use ($leaveRequest, $data): void {
            $leaveRequest->update([
                'status' => 'approved',
                'admin_note' => $data['admin_note'] ?? null,
            ]);

            $workSchedule = WorkSchedule::query()->firstOrFail();

            AttendanceRecord::query()->updateOrCreate(
                [
                    'employee_id' => $leaveRequest->employee_id,
                    'attendance_date' => $leaveRequest->leave_date->toDateString(),
                ],
                [
                    'work_schedule_id' => $workSchedule->id,
                    'check_in' => null,
                    'check_out' => null,
                    'status' => $leaveRequest->type === 'leave' ? 'leave' : 'permission',
                    'work_duration' => null,
                ]
            );

            Log::info('Leave request approved.', [
                'leave_request_id' => $leaveRequest->id,
                'employee_id' => $leaveRequest->employee_id,
            ]);
        });

        return $leaveRequest;
    }

    /**
     * Reject a pending leave request.
     *
     * @param  array<string, mixed>  $data
     * @throws ValidationException
     */
    public function reject(int $id, array $data): LeaveRequest
    {
        $leaveRequest = LeaveRequest::query()->findOrFail($id);

        if ($leaveRequest->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'This request has already been processed.',
            ]);
        }

        $leaveRequest->update([
            'status' => 'rejected',
            'admin_note' => $data['admin_note'] ?? null,
        ]);

        Log::info('Leave request rejected.', [
            'leave_request_id' => $leaveRequest->id,
            'employee_id' => $leaveRequest->employee_id,
        ]);

        return $leaveRequest;
    }
}
