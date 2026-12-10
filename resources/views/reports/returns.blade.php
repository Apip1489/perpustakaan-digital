@extends('layouts.app')
@section('title', 'Laporan Pengembalian')
@section('header', 'Laporan Pengembalian Buku')

@section('content')
<div class="card card-body mb-3 shadow-sm">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Waktu Kembali Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Waktu Kembali Sampai</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary">Filter</button>
            <button type="button" onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer me-1"></i>Cetak</button>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode Kembali</th>
                    <th>Kode Pinjam</th>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Waktu Kembali</th>
                    <th>Status Penyelesaian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $i => $ret)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><code>{{ $ret->kode_pengembalian }}</code></td>
                    <td><code>{{ $ret->loan->kode_transaksi ?? '-' }}</code></td>
                    <td>{{ $ret->loan->user->nama ?? '-' }}</td>
                    <td>{{ $ret->officer->nama ?? '-' }}</td>
                    <td>{{ $ret->waktu_pengembalian->format('d/m/Y H:i') }}</td>
                    <td>{{ $ret->details->pluck('status_penyelesaian')->join(', ') ?: '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data pengembalian pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection