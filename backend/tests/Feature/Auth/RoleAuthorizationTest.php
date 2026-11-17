<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_petugas_can_access_the_petugas_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $petugas = User::create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $this->actingAs($admin)
            ->get(route('petugas.dashboard'))
            ->assertForbidden();

        $this->get(route('petugas.laporan.index'))
            ->assertForbidden();

        $this->get(route('petugas.peminjaman.index'))
            ->assertForbidden();

        $this->get(route('petugas.pengembalian.index'))
            ->assertForbidden();

        $this->get(route('admin.dashboard'))->assertOk();

        $this->actingAs($petugas)
            ->get(route('petugas.dashboard'))
            ->assertOk();

        $this->get(route('petugas.laporan.index'))
            ->assertOk();

        $this->get(route('petugas.peminjaman.index'))
            ->assertOk();

        $this->get(route('petugas.pengembalian.index'))
            ->assertOk();
    }
}
