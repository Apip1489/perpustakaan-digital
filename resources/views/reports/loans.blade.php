@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('header', 'Laporan Transaksi Peminjaman')

@section('content')
<div class="card card-body mb-3 shadow-sm">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Tanggal Pinjam Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Pinjam Sampai</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary">Filter</button>
            <button type="button" onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer me-1"></i>Cetak</button>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    @if($loans->isEmpty())
        <div class="card-body text-center text-muted py-4">Tidak ada data peminjaman pada rentang tanggal ini.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode Transaksi</th>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $i => $loan)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><code>{{ $loan->kode_transaksi }}</code></td>
                        <td>{{ $loan->user->nama ?? '-' }}</td>
                        <td>{{ $loan->book->judul ?? '-' }}</td>
                        <td>{{ $loan->tgl_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $loan->tgl_batas_kembali->format('d/m/Y') }}</td>
                        <td>{{ strtoupper($loan->status) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
