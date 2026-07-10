<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create([
            'user_id' => $user->id,
            'phone' => '081111111111',
            'address' => 'Old Address',
        ]);

        $response = $this
            ->actingAs($user)
            ->put('/profile', [
                'phone' => '082222222222',
                'address' => 'New Address',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $employee->refresh();

        $this->assertSame('082222222222', $employee->phone);
        $this->assertSame('New Address', $employee->address);
    }

    public function test_username_can_not_be_updated_from_profile(): void
    {
        $user = User::factory()->create();
        Employee::factory()->create(['user_id' => $user->id]);

        $response = $this
            ->actingAs($user)
            ->put('/profile', [
                'username' => 'changed',
                'phone' => '082222222222',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertSame($user->username, $user->refresh()->username);
    }

    public function test_user_can_not_delete_their_account_from_profile(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response->assertMethodNotAllowed();

        $this->assertAuthenticated();
        $this->assertNotNull($user->fresh());
    }

    public function test_delete_profile_route_is_not_available(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response->assertMethodNotAllowed();

        $this->assertNotNull($user->fresh());
    }
}
