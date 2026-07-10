<?php

namespace Database\Factories;

use App\Models\WorkSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkSchedule>
 */
class WorkScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'check_in_time' => '08:00:00',
            'check_out_time' => '17:00:00',
            'late_tolerance' => 15,
        ];
    }
}
