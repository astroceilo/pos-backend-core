<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_a_token(): void
    {
        Role::create(['name' => 'super-admin', 'guard_name' => 'web']);

        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);
        $user->assignRole('super-admin');

        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['id', 'name', 'email'],
                ],
            ]);
    }

    public function test_authenticated_user_can_fetch_their_profile(): void
    {
        Role::create(['name' => 'super-admin', 'guard_name' => 'web']);

        $user = User::factory()->create([
            'email' => 'admin2@example.com',
            'password' => Hash::make('password123'),
        ]);
        $user->assignRole('super-admin');

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me');

        $response->assertOk()
            ->assertJsonPath('data.email', 'admin2@example.com');
    }

    public function test_authenticated_user_can_logout(): void
    {
        Role::create(['name' => 'super-admin', 'guard_name' => 'web']);

        $user = User::factory()->create([
            'email' => 'admin3@example.com',
            'password' => Hash::make('password123'),
        ]);
        $user->assignRole('super-admin');

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/logout');

        $response->assertOk()
            ->assertJsonPath('success', true);
    }
}
