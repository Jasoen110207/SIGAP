<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleLoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_can_login_with_plain_login_token(): void
    {
        /** @var User $petugas */
        $petugas = User::factory()->create([
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'login_token' => 'AIR-001',
            'role' => User::ROLE_PETUGAS,
            'is_active' => true,
        ]);

        $this->post('/petugas/login', [
            'email' => $petugas->email,
            'password' => 'password123',
            'login_token' => 'AIR-001',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($petugas);
    }

    public function test_petugas_cannot_login_with_wrong_plain_login_token(): void
    {
        /** @var User $petugas */
        $petugas = User::factory()->create([
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'login_token' => 'AIR-001',
            'role' => User::ROLE_PETUGAS,
            'is_active' => true,
        ]);

        $this->post('/petugas/login', [
            'email' => $petugas->email,
            'password' => 'password123',
            'login_token' => 'AIR-999',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_petugas_can_login_with_hashed_login_token(): void
    {
        /** @var User $petugas */
        $petugas = User::factory()->create([
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'login_token' => Hash::make('AIR-001'),
            'role' => User::ROLE_PETUGAS,
            'is_active' => true,
        ]);

        $this->post('/petugas/login', [
            'email' => $petugas->email,
            'password' => 'password123',
            'login_token' => 'AIR-001',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($petugas);
    }
}
