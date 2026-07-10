<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;

class ReportService
{
    /**
     * Build a base query for attendance records applying all active filters.
     *
     * @return \Illuminate\Database\Eloquent\Builder<AttendanceRecord>
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        return AttendanceRecord::query()
            ->with('employee')
            ->when($request->filled('keyword'), function ($query) use ($request): void {
                $keyword = $request->string('keyword')->toString();
                $query->whereHas('employee', function ($q) use ($keyword): void {
                    $q->where('employee_code', 'like', "%{$keyword}%")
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
                $query->whereDate('attendance_date', '>=', $request->string('start_date')->toString());
            })
            ->when($request->filled('end_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '<=', $request->string('end_date')->toString());
            })
            ->orderByDesc('attendance_date');
    }

    /**
     * Get paginated attendance records for the report, applying all active filters.
     */
    public function getAttendanceReport(Request $request): LengthAwarePaginator
    {
        return $this->buildFilteredQuery($request)
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Get summary counts that follow the same active filters.
     *
     * @return array<string, int>
     */
    public function getSummary(Request $request): array
    {
        $query = $this->buildFilteredQuery($request);

        $records = $query->get(['employee_id', 'status']);

        return [
            'total_attendance' => $records->count(),
            'total_employees'  => $records->pluck('employee_id')->unique()->count(),
            'total_present'    => $records->where('status', 'present')->count(),
            'total_late'       => $records->where('status', 'late')->count(),
            'total_leave'      => $records->where('status', 'leave')->count(),
            'total_permission' => $records->where('status', 'permission')->count(),
            'total_absent'     => $records->where('status', 'absent')->count(),
        ];
    }

    /**
     * Get daily report counts for a specific date.
     *
     * @return array<string, int>
     */
    public function getDailyReport(string $date): array
    {
        $records = AttendanceRecord::query()
            ->whereDate('attendance_date', $date)
            ->get(['employee_id', 'status']);

        $totalEmployees = Employee::query()->where('status', 'active')->count();

        return [
            'date'             => $date,
            'total_employees'  => $totalEmployees,
            'total_present'    => $records->where('status', 'present')->count(),
            'total_late'       => $records->where('status', 'late')->count(),
            'total_leave'      => $records->where('status', 'leave')->count(),
            'total_permission' => $records->where('status', 'permission')->count(),
            'total_absent'     => $records->where('status', 'absent')->count(),
        ];
    }

    /**
     * Get monthly report per employee for a given year/month.
     *
     * @return SupportCollection<int, array<string, mixed>>
     */
    public function getMonthlyReport(int $year, int $month): SupportCollection
    {
        $records = AttendanceRecord::query()
            ->with('employee')
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->get(['id', 'employee_id', 'status']);

        return $records
            ->groupBy('employee_id')
            ->map(function ($employeeRecords) {
                $first = $employeeRecords->first();

                return [
                    'employee'         => $first->employee,
                    'total_present'    => $employeeRecords->where('status', 'present')->count(),
                    'total_late'       => $employeeRecords->where('status', 'late')->count(),
                    'total_leave'      => $employeeRecords->where('status', 'leave')->count(),
                    'total_permission' => $employeeRecords->where('status', 'permission')->count(),
                    'total_absent'     => $employeeRecords->where('status', 'absent')->count(),
                    'total'            => $employeeRecords->count(),
                ];
            })
            ->values();
    }

    /**
     * Get attendance history for a specific employee with optional date filter.
     */
    public function getEmployeeReport(Employee $employee, Request $request): LengthAwarePaginator
    {
        return $employee->attendanceRecords()
            ->when($request->filled('start_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '>=', $request->string('start_date')->toString());
            })
            ->when($request->filled('end_date'), function ($query) use ($request): void {
                $query->whereDate('attendance_date', '<=', $request->string('end_date')->toString());
            })
            ->orderByDesc('attendance_date')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Get all employees for the filter dropdown.
     *
     * @return Collection<int, Employee>
     */
    public function getEmployeesForFilter(): Collection
    {
        return Employee::query()
            ->orderBy('full_name')
            ->get(['id', 'employee_code', 'full_name']);
    }

    /**
     * Get all matching attendance records (unpaginated) for export.
     * Applies the same filters as the report page.
     *
     * @return Collection<int, AttendanceRecord>
     */
    public function getExportData(Request $request): Collection
    {
        return $this->buildFilteredQuery($request)->get();
    }
}
