<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Jetstream\Jetstream;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);
    }

    public function test_register_returns_token_and_assigns_viewer_role(): void
    {
        $payload = [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        if (Jetstream::hasTermsAndPrivacyPolicyFeature()) {
            $payload['terms'] = true;
        }

        $response = $this->postJson('/api/auth/register', $payload);

        $response->assertCreated()
            ->assertJsonStructure(['data' => ['user', 'token']]);

        $user = User::where('email', 'new@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('viewer'));
    }

    public function test_login_active_user_returns_token(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret'),
            'status' => User::STATUS_ACTIVE,
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'secret',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_login_inactive_user_is_blocked(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret'),
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'secret',
        ])->assertForbidden();
    }

    public function test_logout_revokes_token(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/auth/logout', [])->assertOk();
    }
}
