<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->employee(),
            'employee_code' => 'EMP-' . fake()->unique()->numerify('####'),
            'full_name' => fake()->name(),
            'phone' => fake()->optional()->numerify('08##########'),
            'address' => fake()->optional()->address(),
            'position' => fake()->randomElement([
                'Production Staff',
                'Packaging Staff',
                'Sales Staff',
                'Warehouse Staff',
            ]),
            'status' => 'active',
        ];
    }
}
