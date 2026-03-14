<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_can_log_in_via_api(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'super',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'username' => $user->email,
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Login successful.',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->email,
                    'full_name' => $user->name,
                    'role' => 'super',
                ],
            ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_user_can_fetch_authenticated_user_via_api(): void
    {
        $user = User::factory()->create([
            'role' => 'super',
        ]);

        $response = $this->actingAs($user)->getJson('/api/auth/me');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->email,
                    'full_name' => $user->name,
                    'role' => 'super',
                ],
            ]);
    }

    public function test_user_can_not_log_in_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
            'role' => 'super',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'username' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonPath('errors.username.0', 'The provided credentials are incorrect.');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out_via_api(): void
    {
        $user = User::factory()->create([
            'role' => 'super',
        ]);

        $response = $this->actingAs($user)->postJson('/api/auth/logout');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Logged out successfully.',
            ]);

        $this->assertGuest();
    }

    public function test_guest_can_not_fetch_authenticated_user_via_api(): void
    {
        $response = $this->getJson('/api/auth/me');

        $response->assertUnauthorized();
    }
}
