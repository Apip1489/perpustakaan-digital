@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('header', 'Transaksi Peminjaman')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode / nama...">
        <button class="btn btn-outline-secondary">Cari</button>
    </form>
    <a href="{{ route('loans.create') }}" class="btn btn-primary">+ Peminjaman Baru</a>
</div>

<div class="card shadow-sm">
    <table class="table mb-0">
        <thead><tr><th>Kode</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td><code>{{ $loan->kode_transaksi }}</code></td>
                <td>{{ $loan->user->nama }}</td>
                <td>{{ $loan->book->judul }} ({{ $loan->details->count() }} eks)</td>
                <td>{{ $loan->tgl_pinjam->format('d/m/Y') }}</td>
                <td>{{ $loan->tgl_batas_kembali->format('d/m/Y') }}</td>
                <td><span class="badge bg-{{ $loan->status === 'telat' ? 'danger' : ($loan->status === 'selesai' ? 'success' : 'warning') }}">{{ $loan->status }}</span></td>
                <td><a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-info text-white">Detail</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $loans->links() }}</div>
@endsection