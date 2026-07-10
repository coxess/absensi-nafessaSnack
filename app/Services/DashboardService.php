<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSchedule;

class DashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function getAdminDashboardData(): array
    {
        $today = now()->toDateString();
        $attendanceToday = AttendanceRecord::query()
            ->whereDate('attendance_date', $today);

        return [
            'summary' => [
                'totalEmployees' => Employee::query()->count(),
                'presentToday' => (clone $attendanceToday)->where('status', 'present')->count(),
                'lateToday' => (clone $attendanceToday)->where('status', 'late')->count(),
                'leaveToday' => (clone $attendanceToday)->where('status', 'leave')->count(),
                'permissionToday' => (clone $attendanceToday)->where('status', 'permission')->count(),
                'absentToday' => Employee::query()
                    ->whereDoesntHave('attendanceRecords', function ($query) use ($today): void {
                        $query->whereDate('attendance_date', $today);
                    })
                    ->count(),
            ],
            'recentAttendance' => AttendanceRecord::query()
                ->with('employee')
                ->latest('attendance_date')
                ->latest()
                ->limit(10)
                ->get(),
            'pendingLeaveRequests' => LeaveRequest::query()
                ->with('employee')
                ->where('status', 'pending')
                ->latest()
                ->limit(10)
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getEmployeeDashboardData(User $user): array
    {
        $employee = $user->employee;
        $today = now()->toDateString();

        return [
            'employee' => $employee,
            'todayAttendance' => $employee?->attendanceRecords()
                ->whereDate('attendance_date', $today)
                ->first(),
            'workSchedule' => WorkSchedule::query()->first(),
            'recentAttendance' => $employee?->attendanceRecords()
                ->latest('attendance_date')
                ->latest()
                ->limit(10)
                ->get() ?? collect(),
            'myLeaveRequests' => $employee?->leaveRequests()
                ->latest()
                ->limit(10)
                ->get() ?? collect(),
        ];
    }
}
