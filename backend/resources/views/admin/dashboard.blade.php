@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Peminjaman')
@section('header-title', 'Ringkasan Aktivitas Sistem')

@section('content')
    @if (session('welcome'))
        <div id="login-welcome-toast"
            class="fixed right-5 top-5 z-50 flex max-w-sm items-start gap-3 rounded-lg border border-emerald-200 bg-white p-4 text-emerald-900 shadow-xl transition duration-300"
            role="status" aria-live="polite">
            <div class="min-w-0">
                <p class="font-semibold">Selamat datang, {{ auth()->user()->name }}!</p>
                <p class="mt-1 text-sm">Anda login sebagai hak akses <span class="font-bold uppercase">{{ auth()->user()->role }}</span>.</p>
            </div>
            <button type="button" data-dismiss aria-label="Tutup sambutan"
                class="ml-auto rounded px-1 text-xl leading-none text-gray-500 hover:text-gray-800">&times;</button>
        </div>
        <script>
            const welcomeToast = document.getElementById('login-welcome-toast');
            if (welcomeToast) {
                const dismissWelcomeToast = () => {
                    welcomeToast.classList.add('opacity-0', '-translate-y-2');
                    window.setTimeout(() => welcomeToast.remove(), 300);
                };
                welcomeToast.querySelector('[data-dismiss]').addEventListener('click', dismissWelcomeToast);
                window.setTimeout(dismissWelcomeToast, 5000);
            }
        </script>
    @endif

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <a href="{{ route('admin.peminjaman.index') }}"
            class="rounded-lg border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-gray-500">Total Peminjaman</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">{{ $totalPeminjaman }}</p>
            <p class="mt-2 text-sm text-gray-500">Lihat seluruh data peminjaman &rarr;</p>
        </a>

        <a href="{{ route('admin.pengembalian.menunggu') }}"
            class="rounded-lg border border-amber-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-gray-500">Pengembalian Menunggu Diproses</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $pengembalianMenunggu }}</p>
            <p class="mt-2 text-sm text-gray-500">Lihat peminjaman yang belum dikembalikan &rarr;</p>
        </a>

        <a href="{{ route('admin.pengembalian.riwayat') }}"
            class="rounded-lg border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-gray-500">Riwayat Pengembalian</p>
            <p class="mt-2 text-3xl font-bold text-emerald-700">{{ $totalRiwayatPengembalian }}</p>
            <p class="mt-2 text-sm text-gray-500">Lihat seluruh pengembalian yang diproses &rarr;</p>
        </a>
    </div>

    <!-- Tabel Log Aktivitas -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
        <div class="p-5 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-bold text-gray-800">Log Aktivitas Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="py-3 px-4 border-b">Waktu</th>
                        <th class="py-3 px-4 border-b">User</th>
                        <th class="py-3 px-4 border-b">Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-4 border-b">{{ $log->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') }} WIB</td>
                            <td class="py-3 px-4 border-b font-medium text-gray-900">{{ $log->user->name ?? 'Sistem' }}</td>
                            <td class="py-3 px-4 border-b">{{ $log->aktivitas }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-gray-500">Belum ada log aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection