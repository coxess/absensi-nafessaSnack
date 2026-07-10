<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function checkIn(User $user): AttendanceRecord
    {
        $employee = $this->getActiveEmployee($user);
        $now = now();
        $attendanceDate = $now->toDateString();

        if ($employee->attendanceRecords()->whereDate('attendance_date', $attendanceDate)->exists()) {
            throw ValidationException::withMessages([
                'attendance' => 'You have already checked in today.',
            ]);
        }

        $workSchedule = $this->getActiveWorkSchedule();
        $attendanceRecord = AttendanceRecord::query()->create([
            'employee_id' => $employee->id,
            'work_schedule_id' => $workSchedule->id,
            'attendance_date' => $attendanceDate,
            'check_in' => $now,
            'check_out' => null,
            'status' => $this->determineStatus($now, $workSchedule),
            'work_duration' => null,
        ]);

        Log::info('Employee checked in.', ['attendance_record_id' => $attendanceRecord->id]);

        return $attendanceRecord;
    }

    public function checkOut(User $user): AttendanceRecord
    {
        $employee = $this->getActiveEmployee($user);
        $now = now();
        $attendanceRecord = $employee->attendanceRecords()
            ->whereDate('attendance_date', $now->toDateString())
            ->first();

        if ($attendanceRecord === null) {
            throw ValidationException::withMessages([
                'attendance' => 'You have not checked in today.',
            ]);
        }

        if ($attendanceRecord->check_out !== null) {
            throw ValidationException::withMessages([
                'attendance' => 'You have already checked out today.',
            ]);
        }

        $attendanceRecord->update([
            'check_out' => $now,
            'work_duration' => $this->calculateWorkingDuration($attendanceRecord->check_in, $now),
        ]);

        Log::info('Employee checked out.', ['attendance_record_id' => $attendanceRecord->id]);

        return $attendanceRecord;
    }

    public function getHistory(User $user, Request $request): LengthAwarePaginator
    {
        $employee = $user->employee;

        if ($employee === null) {
            return AttendanceRecord::query()->whereRaw('1 = 0')->paginate(10);
        }

        return $employee->attendanceRecords()
            ->with('workSchedule')
            ->when($request->filled('start_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '>=', $request->date('start_date'));
            })
            ->when($request->filled('end_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '<=', $request->date('end_date'));
            })
            ->orderByDesc('attendance_date')
            ->paginate(10)
            ->withQueryString();
    }

    public function getMonitoring(Request $request): LengthAwarePaginator
    {
        return AttendanceRecord::query()
            ->with(['employee', 'workSchedule'])
            ->when($request->filled('keyword'), function ($query) use ($request): void {
                $keyword = $request->string('keyword')->toString();

                $query->whereHas('employee', function ($query) use ($keyword): void {
                    $query->where('employee_code', 'like', "%{$keyword}%")
                        ->orWhere('full_name', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('employee'), function ($query) use ($request): void {
                $query->where('employee_id', $request->integer('employee'));
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('start_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '>=', $request->date('start_date'));
            })
            ->when($request->filled('end_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '<=', $request->date('end_date'));
            })
            ->orderByDesc('attendance_date')
            ->paginate(10)
            ->withQueryString();
    }

    public function getDetail(AttendanceRecord $attendanceRecord): AttendanceRecord
    {
        return $attendanceRecord->loadMissing(['employee.user', 'workSchedule']);
    }

    public function getTodayAttendance(User $user): ?AttendanceRecord
    {
        return $user->employee?->attendanceRecords()
            ->whereDate('attendance_date', now()->toDateString())
            ->first();
    }

    public function getEmployeesForFilter(): Collection
    {
        return Employee::query()
            ->orderBy('full_name')
            ->get(['id', 'employee_code', 'full_name']);
    }

    private function getActiveEmployee(User $user): Employee
    {
        $employee = $user->employee;

        if ($employee === null) {
            throw ValidationException::withMessages([
                'attendance' => 'Authentication required.',
            ]);
        }

        if ($employee->status !== 'active') {
            throw ValidationException::withMessages([
                'attendance' => 'Your account is inactive.',
            ]);
        }

        return $employee;
    }

    private function getActiveWorkSchedule(): WorkSchedule
    {
        return WorkSchedule::query()->firstOrFail();
    }

    private function determineStatus(Carbon $checkIn, WorkSchedule $workSchedule): string
    {
        $allowedCheckIn = Carbon::parse($checkIn->toDateString().' '.$workSchedule->check_in_time)
            ->addMinutes($workSchedule->late_tolerance);

        return $checkIn->lessThanOrEqualTo($allowedCheckIn) ? 'present' : 'late';
    }

    private function calculateWorkingDuration(Carbon $checkIn, Carbon $checkOut): int
    {
        return (int) $checkIn->diffInMinutes($checkOut);
    }
}
