<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; margin-top: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #4e73df; color: white; padding: 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 20px; text-align: right; font-weight: bold; }
        .badge-pinjam { color: #856404; background: #fff3cd; padding: 2px 6px; border-radius: 4px; }
        .badge-kembali { color: #155724; background: #d4edda; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi Peminjaman</h2>
    <p>Sistem Perpustakaan &mdash; Dicetak: {{ now()->format('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $transaksi)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $transaksi->kode_transaksi }}</td>
                <td>{{ $transaksi->anggota->nama }}</td>
                <td>{{ $transaksi->buku->judul }}</td>
                <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                <td>{{ $transaksi->tanggal_kembali->format('d M Y') }}</td>
                <td>
                    @if($transaksi->status == 'Dipinjam')
                        <span class="badge-pinjam">Dipinjam</span>
                    @else
                        <span class="badge-kembali">Dikembalikan</span>
                    @endif
                </td>
                <td>Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Transaksi: {{ $transaksis->count() }} &nbsp;|&nbsp;
        Total Denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}
    </div>
</body>
</html>