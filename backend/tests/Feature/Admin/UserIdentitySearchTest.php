<?php

namespace Tests\Feature\Admin;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserIdentitySearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_distinguish_same_name_users_by_id_and_email(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $firstUser = User::create([
            'name' => 'Nama Sama',
            'email' => 'pertama@example.com',
            'password' => 'password',
            'role' => 'peminjam',
        ]);
        $secondUser = User::create([
            'name' => 'Nama Sama',
            'email' => 'kedua@example.com',
            'password' => 'password',
            'role' => 'peminjam',
        ]);

        $firstActiveLoan = $this->createLoan($firstUser, 'dipinjam');
        $this->createLoan($secondUser, 'dipinjam');
        $firstReturnedLoan = $this->createLoan($firstUser, 'selesai');
        $secondReturnedLoan = $this->createLoan($secondUser, 'selesai');
        $this->createReturn($admin, $firstReturnedLoan);
        $this->createReturn($admin, $secondReturnedLoan);

        $this->actingAs($admin)
            ->get(route('admin.peminjaman.index', ['search' => '#'.$firstUser->id]))
            ->assertOk()
            ->assertSee('ID User: #'.$firstUser->id)
            ->assertSee('pertama@example.com')
            ->assertDontSee('kedua@example.com');

        $this->get(route('admin.pengembalian.menunggu', ['search' => 'pertama@example.com']))
            ->assertOk()
            ->assertSee('ID User: #'.$firstUser->id)
            ->assertSee('pertama@example.com')
            ->assertDontSee('kedua@example.com');

        $this->get(route('admin.pengembalian.riwayat', ['search' => '#'.$firstUser->id]))
            ->assertOk()
            ->assertSee('ID User: #'.$firstUser->id)
            ->assertSee('pertama@example.com')
            ->assertDontSee('kedua@example.com');

        $this->assertSame('dipinjam', $firstActiveLoan->fresh()->status);
    }

    private function createLoan(User $user, string $status): Peminjaman
    {
        return Peminjaman::create([
            'user_id' => $user->id,
            'tgl_pinjam' => '2026-10-01',
            'tgl_kembali_plan' => '2026-10-05',
            'status' => $status,
        ]);
    }

    private function createReturn(User $admin, Peminjaman $loan): Pengembalian
    {
        return Pengembalian::create([
            'peminjaman_id' => $loan->id,
            'tgl_kembali' => '2026-10-05',
            'kondisi_kembali' => 'Baik',
            'denda' => 0,
            'petugas_id' => $admin->id,
        ]);
    }
}
