<?php

namespace App\Http\Controllers\Admin;

use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

trait DashboardActions
{
    // Menampilkan Dashboard Admin & Log Aktivitas
    public function index()
    {
        $logs = LogAktivitas::with('user')->latest()->take(10)->get();
        $totalPeminjaman = Peminjaman::count();
        $pengembalianMenunggu = Peminjaman::where('status', 'dipinjam')->count();
        $totalRiwayatPengembalian = Pengembalian::count();

        return view('admin.dashboard', compact(
            'logs',
            'totalPeminjaman',
            'pengembalianMenunggu',
            'totalRiwayatPengembalian'
        ));
    }
}
