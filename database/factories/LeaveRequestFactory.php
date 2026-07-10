<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveRequest>
 */
class LeaveRequestFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'approved', 'rejected']);

        return [
            'employee_id' => Employee::factory(),
            'type' => fake()->randomElement(['leave', 'permission']),
            'leave_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'reason' => fake()->sentence(),
            'status' => $status,
            'admin_note' => $status === 'pending' ? null : fake()->optional()->sentence(),
        ];
    }
}
