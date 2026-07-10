<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmployeeService
{
    public function getPaginatedEmployees(Request $request): LengthAwarePaginator
    {
        return Employee::query()
            ->with('user')
            ->when($request->filled('keyword'), function ($query) use ($request): void {
                $keyword = $request->string('keyword')->toString();

                $query->where(function ($query) use ($keyword): void {
                    $query->where('employee_code', 'like', "%{$keyword}%")
                        ->orWhere('full_name', 'like', "%{$keyword}%")
                        ->orWhere('position', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('position'), function ($query) use ($request): void {
                $query->where('position', $request->string('position')->toString());
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function getPositions(): Collection
    {
        return Employee::query()
            ->select('position')
            ->distinct()
            ->orderBy('position')
            ->pluck('position');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Employee
    {
        return DB::transaction(function () use ($data): Employee {
            $user = User::query()->create([
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => 'employee',
            ]);

            $employee = Employee::query()->create([
                'user_id' => $user->id,
                'employee_code' => $data['employee_code'],
                'full_name' => $data['full_name'],
                'position' => $data['position'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => $data['status'],
            ]);

            Log::info('Employee created.', ['employee_id' => $employee->id]);

            return $employee;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Employee $employee, array $data): Employee
    {
        $oldStatus = $employee->status;

        $employee->update([
            'full_name' => $data['full_name'],
            'position' => $data['position'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => $data['status'],
        ]);

        Log::info('Employee updated.', ['employee_id' => $employee->id]);

        if ($oldStatus !== $employee->status) {
            Log::info('Employee status changed.', [
                'employee_id' => $employee->id,
                'old_status' => $oldStatus,
                'new_status' => $employee->status,
            ]);
        }

        return $employee;
    }

    public function delete(Employee $employee): bool
    {
        if ($employee->attendanceRecords()->exists() || $employee->leaveRequests()->exists()) {
            return false;
        }

        DB::transaction(function () use ($employee): void {
            $user = $employee->user;

            $employee->delete();
            $user?->delete();

            Log::info('Employee deleted.', ['employee_id' => $employee->id]);
        });

        return true;
    }

    public function getDetail(Employee $employee): Employee
    {
        return $employee->loadMissing('user')
            ->loadCount(['attendanceRecords', 'leaveRequests']);
    }
}
