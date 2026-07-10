<?php

namespace Database\Seeders;

use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;

class WorkScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $workSchedule = WorkSchedule::query()->first();

        if ($workSchedule !== null) {
            $workSchedule->update([
                'check_in_time' => '08:00:00',
                'check_out_time' => '17:00:00',
                'late_tolerance' => 15,
            ]);

            return;
        }

        WorkSchedule::query()->create([
            'check_in_time' => '08:00:00',
            'check_out_time' => '17:00:00',
            'late_tolerance' => 15,
        ]);
    }
}
