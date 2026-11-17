<?php

namespace Tests\Feature\Admin;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_loan_and_return_totals(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $loans = collect(['dipinjam', 'dipinjam', 'diajukan', 'selesai'])
            ->map(fn (string $status) => Peminjaman::create([
                'user_id' => $admin->id,
                'tgl_pinjam' => '2026-10-01',
                'tgl_kembali_plan' => '2026-10-05',
                'status' => $status,
            ]));

        foreach ([$loans[1], $loans[3]] as $loan) {
            Pengembalian::create([
                'peminjaman_id' => $loan->id,
                'tgl_kembali' => '2026-10-05',
                'kondisi_kembali' => 'Baik',
                'denda' => 0,
                'petugas_id' => $admin->id,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Peminjaman')
            ->assertSee('Pengembalian Menunggu Diproses')
            ->assertSee('Riwayat Pengembalian')
            ->assertSeeInOrder(['Total Peminjaman', '4'])
            ->assertSeeInOrder(['Pengembalian Menunggu Diproses', '2'])
            ->assertSeeInOrder(['Riwayat Pengembalian', '2']);
    }
}
