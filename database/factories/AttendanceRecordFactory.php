<?php

namespace Database\Factories;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<AttendanceRecord>
 */
class AttendanceRecordFactory extends Factory
{
    public function definition(): array
    {
        $attendanceDate = fake()->dateTimeBetween('-30 days', 'now');
        $checkIn = Carbon::instance($attendanceDate)->setTime(8, fake()->numberBetween(0, 45));
        $checkOut = Carbon::instance($attendanceDate)->setTime(17, fake()->numberBetween(0, 30));

        return [
            'employee_id' => Employee::factory(),
            'work_schedule_id' => WorkSchedule::factory(),
            'attendance_date' => $checkIn->toDateString(),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'status' => $checkIn->format('H:i:s') > '08:15:00' ? 'late' : 'present',
            'work_duration' => (int) $checkIn->diffInMinutes($checkOut),
        ];
    }
}
