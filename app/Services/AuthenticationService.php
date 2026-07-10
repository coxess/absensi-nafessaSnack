<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthenticationService
{
    /**
     * @throws ValidationException
     */
    public function login(string $username, string $password, bool $remember = false): void
    {
        $user = User::query()
            ->with('employee')
            ->where('username', $username)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'username' => 'Invalid username or password.',
            ]);
        }

        if ($user->role === 'employee' && $user->employee?->status !== 'active') {
            throw ValidationException::withMessages([
                'username' => 'Your account is inactive.',
            ]);
        }

        Auth::login($user, $remember);
    }
}
