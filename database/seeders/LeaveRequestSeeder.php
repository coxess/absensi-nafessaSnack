<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class LeaveRequestSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::query()->orderBy('id')->take(10)->get();
        $statuses = ['pending', 'approved', 'rejected'];
        $types = ['leave', 'permission'];

        foreach ($employees as $index => $employee) {
            $status = $statuses[$index % count($statuses)];

            LeaveRequest::query()->create([
                'employee_id' => $employee->id,
                'type' => $types[$index % count($types)],
                'leave_date' => Carbon::today()->addDays($index + 1)->toDateString(),
                'reason' => fake()->sentence(),
                'status' => $status,
                'admin_note' => $status === 'pending' ? null : fake()->sentence(),
            ]);
        }
    }
}
