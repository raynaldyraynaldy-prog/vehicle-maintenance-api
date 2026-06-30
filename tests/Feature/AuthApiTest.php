<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ethan User',
            'email' => 'ethan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'ethan@example.com');

        $this->assertDatabaseHas('users', ['email' => 'ethan@example.com']);
    }

    public function test_user_can_login_and_read_profile(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);

        $token = $login
            ->assertOk()
            ->assertJsonPath('success', true)
            ->json('data.token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'user@example.com');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $this->postJson('/api/auth/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();
    }

    public function test_protected_endpoint_requires_token(): void
    {
        $this->getJson('/api/vehicles')->assertUnauthorized();
    }

    public function test_user_can_refresh_and_logout(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $refresh = $this->withToken($token)
            ->postJson('/api/auth/refresh')
            ->assertOk()
            ->assertJsonPath('success', true);

        $newToken = $refresh->json('data.token');

        $this->withToken($newToken)
            ->postJson('/api/auth/logout')
            ->assertOk();
    }
}
