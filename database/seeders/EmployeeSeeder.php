<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'Production Staff',
            'Packaging Staff',
            'Sales Staff',
            'Warehouse Staff',
        ];

        foreach (range(1, 10) as $number) {
            $user = User::query()->updateOrCreate(
                ['username' => 'employee' . $number],
                [
                    'password' => Hash::make('password'),
                    'role' => 'employee',
                ]
            );

            Employee::query()->updateOrCreate(
                ['employee_code' => 'EMP-' . str_pad((string) $number, 4, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'full_name' => 'Sample Employee ' . $number,
                    'phone' => '08123456' . str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                    'address' => 'Sample Address ' . $number,
                    'position' => $positions[($number - 1) % count($positions)],
                    'status' => 'active',
                ]
            );
        }
    }
}
