@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="mb-4 fw-semibold">Dashboard Perpustakaan</h2>

    <!-- Statistics Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:1.5rem; margin-bottom:1.5rem;">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="border-radius:0.5rem;">
            <div class="p-6" style="padding:1.5rem;">
                <div class="flex items-center" style="display:flex; align-items:center;">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3" style="background:#3b82f6; border-radius:0.375rem; padding:0.75rem;">
                        <svg style="height:1.5rem;width:1.5rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="ml-4" style="margin-left:1rem;">
                        <p class="text-sm font-medium text-gray-600 mb-0" style="font-size:0.875rem;color:#4b5563;">Total Buku</p>
                        <p class="text-2xl font-semibold text-gray-900 mb-0" style="font-size:1.5rem;font-weight:600;">{{ \App\Models\Buku::count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="border-radius:0.5rem;">
            <div class="p-6" style="padding:1.5rem;">
                <div class="flex items-center" style="display:flex; align-items:center;">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3" style="background:#22c55e; border-radius:0.375rem; padding:0.75rem;">
                        <svg style="height:1.5rem;width:1.5rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-4" style="margin-left:1rem;">
                        <p class="text-sm font-medium text-gray-600 mb-0" style="font-size:0.875rem;color:#4b5563;">Total Anggota</p>
                        <p class="text-2xl font-semibold text-gray-900 mb-0" style="font-size:1.5rem;font-weight:600;">{{ \App\Models\Anggota::count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="border-radius:0.5rem;">
            <div class="p-6" style="padding:1.5rem;">
                <div class="flex items-center" style="display:flex; align-items:center;">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3" style="background:#eab308; border-radius:0.375rem; padding:0.75rem;">
                        <svg style="height:1.5rem;width:1.5rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <div class="ml-4" style="margin-left:1rem;">
                        <p class="text-sm font-medium text-gray-600 mb-0" style="font-size:0.875rem;color:#4b5563;">Dipinjam</p>
                        <p class="text-2xl font-semibold text-gray-900 mb-0" style="font-size:1.5rem;font-weight:600;">{{ \App\Models\Transaksi::where('status', 'Dipinjam')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="border-radius:0.5rem;">
            <div class="p-6" style="padding:1.5rem;">
                <div class="flex items-center" style="display:flex; align-items:center;">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3" style="background:#a855f7; border-radius:0.375rem; padding:0.75rem;">
                        <svg style="height:1.5rem;width:1.5rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="ml-4" style="margin-left:1rem;">
                        <p class="text-sm font-medium text-gray-600 mb-0" style="font-size:0.875rem;color:#4b5563;">Transaksi Hari Ini</p>
                        <p class="text-2xl font-semibold text-gray-900 mb-0" style="font-size:1.5rem;font-weight:600;">{{ \App\Models\Transaksi::whereDate('created_at', today())->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6" style="border-radius:0.5rem;">
            <div class="p-6" style="padding:1.5rem;">
                <div class="flex items-center" style="display:flex; align-items:center;">
                    <div class="flex-shrink-0 bg-red-500 rounded-md p-3" style="background:#ef4444; border-radius:0.375rem; padding:0.75rem;">
                        <svg style="height:1.5rem;width:1.5rem;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-4" style="margin-left:1rem;">
                        <p class="text-sm font-medium text-gray-600 mb-0" style="font-size:0.875rem;color:#4b5563;">Buku Terlambat</p>
                        <p class="text-2xl font-semibold text-gray-900 mb-0" style="font-size:1.5rem;font-weight:600;">
                            {{ \App\Models\Transaksi::where('status', 'Dipinjam')->where('tanggal_kembali', '<', now())->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6" style="border-radius:0.5rem;">
        <div class="p-6" style="padding:1.5rem;">
            <h3 class="fw-semibold mb-4">Aksi Cepat</h3>
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1rem;">
                <a href="{{ route('buku.create') }}" class="d-flex align-items-center p-3 rounded text-decoration-none" style="background:#eff6ff;">
                    <i class="bi bi-plus-circle-fill" style="font-size:1.5rem; color:#2563eb; margin-right:0.75rem;"></i>
                    <span class="fw-medium" style="color:#1e3a8a;">Tambah Buku</span>
                </a>

                <a href="{{ route('anggota.create') }}" class="d-flex align-items-center p-3 rounded text-decoration-none" style="background:#f0fdf4;">
                    <i class="bi bi-person-plus-fill" style="font-size:1.5rem; color:#16a34a; margin-right:0.75rem;"></i>
                    <span class="fw-medium" style="color:#14532d;">Tambah Anggota</span>
                </a>

                <a href="{{ route('transaksi.create') }}" class="d-flex align-items-center p-3 rounded text-decoration-none" style="background:#fefce8;">
                    <i class="bi bi-arrow-left-right" style="font-size:1.5rem; color:#ca8a04; margin-right:0.75rem;"></i>
                    <span class="fw-medium" style="color:#713f12;">Pinjam Buku</span>
                </a>

                <a href="{{ route('transaksi.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none" style="background:#faf5ff;">
                    <i class="bi bi-list-ul" style="font-size:1.5rem; color:#9333ea; margin-right:0.75rem;"></i>
                    <span class="fw-medium" style="color:#581c87;">Lihat Transaksi</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6" style="border-radius:0.5rem;">
        <div class="p-6" style="padding:1.5rem;">
            <h3 class="fw-semibold mb-4">Transaksi Terbaru</h3>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Transaksi::with(['anggota', 'buku'])->latest()->take(5)->get() as $transaksi)
                        <tr>
                            <td><code>{{ $transaksi->kode_transaksi }}</code></td>
                            <td>{{ $transaksi->anggota->nama }}</td>
                            <td>{{ $transaksi->buku->judul }}</td>
                            <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                            <td>
                                @if($transaksi->status == 'Dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Anggota Terlambat -->
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="border-radius:0.5rem;">
        <div class="p-6" style="padding:1.5rem;">
            <h3 class="fw-semibold mb-4 text-danger">Anggota dengan Buku Terlambat</h3>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Kembali</th>
                            <th>Terlambat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Transaksi::with(['anggota', 'buku'])->where('status', 'Dipinjam')->where('tanggal_kembali', '<', now())->get() as $terlambat)
                        <tr>
                            <td>{{ $terlambat->anggota->nama }}</td>
                            <td>{{ $terlambat->buku->judul }}</td>
                            <td>{{ $terlambat->tanggal_kembali->format('d M Y') }}</td>
                            <td><span class="badge bg-danger">{{ $terlambat->terlambat }} hari</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada buku yang terlambat</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection