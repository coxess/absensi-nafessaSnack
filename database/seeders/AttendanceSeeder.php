<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $workSchedule = WorkSchedule::query()->firstOrFail();
        $employees = Employee::query()->orderBy('id')->take(10)->get();

        foreach ($employees as $employeeIndex => $employee) {
            foreach (range(1, 3) as $dayOffset) {
                $attendanceDate = Carbon::today()->subDays(($employeeIndex * 3) + $dayOffset);
                $checkInMinute = ($employeeIndex + $dayOffset) % 4 === 0 ? 25 : 5;
                $checkIn = $attendanceDate->copy()->setTime(8, $checkInMinute);
                $checkOut = $attendanceDate->copy()->setTime(17, 0);

                AttendanceRecord::query()->create([
                    'employee_id' => $employee->id,
                    'work_schedule_id' => $workSchedule->id,
                    'attendance_date' => $attendanceDate->toDateString(),
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'status' => $checkInMinute > $workSchedule->late_tolerance ? 'late' : 'present',
                    'work_duration' => (int) $checkIn->diffInMinutes($checkOut),
                ]);
            }
        }
    }
}
