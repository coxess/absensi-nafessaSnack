<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileService
{
    /**
     * @param  array{phone?: string|null, address?: string|null}  $data
     */
    public function updateProfile(User $user, array $data): void
    {
        $employee = $user->employee;

        if ($employee === null) {
            return;
        }

        $employee->update([
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);
    }

    public function changePassword(User $user, string $password): void
    {
        $user->update([
            'password' => Hash::make($password),
        ]);
    }
}
