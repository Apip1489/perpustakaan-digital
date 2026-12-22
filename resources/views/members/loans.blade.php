@extends('layouts.app')
@section('title', 'Riwayat Peminjaman Saya')
@section('header', 'Riwayat Peminjaman Saya')

@section('content')
<div class="card shadow-sm">
    <table class="table mb-0 datatable">
        <thead><tr><th>Kode Transaksi</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($loans as $loan)
            <tr>
                <td><code>{{ $loan->kode_transaksi }}</code></td>
                <td>{{ $loan->book->judul }}</td>
                <td>{{ $loan->tgl_pinjam->format('d/m/Y') }}</td>
                <td>{{ $loan->tgl_batas_kembali->format('d/m/Y') }}</td>
                <td>{{ $loan->tanggal_kembali ? $loan->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                <td><span class="badge bg-primary">{{ $loan->status }}</span></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $loans->links() }}</div>
@endsection