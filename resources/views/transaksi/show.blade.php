@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        {{-- Warning jika terlambat --}}
        @if($transaksi->status == 'Dipinjam' && now() > $transaksi->tanggal_kembali)
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terlambat!</strong> Buku ini sudah melewati tanggal pengembalian 
                <strong>{{ $transaksi->terlambat }} hari</strong>.
                Estimasi denda: <strong>Rp {{ number_format($transaksi->terlambat * 5000, 0, ',', '.') }}</strong>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-arrow-left-right"></i>
                    Detail Transaksi: {{ $transaksi->kode_transaksi }}
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Informasi Peminjaman</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td>Kode Transaksi</td>
                                <td>: <code>{{ $transaksi->kode_transaksi }}</code></td>
                            </tr>
                            <tr>
                                <td>Anggota</td>
                                <td>: {{ $transaksi->anggota->nama }}</td>
                            </tr>
                            <tr>
                                <td>Buku</td>
                                <td>: {{ $transaksi->buku->judul }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Pinjam</td>
                                <td>: {{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Kembali</td>
                                <td>: {{ $transaksi->tanggal_kembali->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>: {!! $transaksi->status_badge !!}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Informasi Pengembalian</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td>Tanggal Dikembalikan</td>
                                <td>: {{ $transaksi->tanggal_dikembalikan ? $transaksi->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td>Durasi Peminjaman</td>
                                <td>: {{ $transaksi->durasi_peminjaman }} hari</td>
                            </tr>
                            <tr>
                                <td>Keterlambatan</td>
                                <td>: {{ $transaksi->terlambat > 0 ? $transaksi->terlambat . ' hari' : '-' }}</td>
                            </tr>
                            <tr>
                                <td>Denda</td>
                                <td>: <strong class="text-danger">Rp {{ number_format($transaksi->denda, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td>Keterangan</td>
                                <td>: {{ $transaksi->keterangan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    @if($transaksi->status == 'Dipinjam')
                        <form action="{{ route('transaksi.kembalikan', $transaksi->id) }}" 
                              method="POST"
                              onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Kembalikan Buku
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection