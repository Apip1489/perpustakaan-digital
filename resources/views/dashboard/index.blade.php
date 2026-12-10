@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard Ringkasan')

@section('content')
@if(auth()->user()->hasRole('Anggota'))
    <div class="alert alert-info">
        Selamat datang, <strong>{{ auth()->user()->nama }}</strong>.
        Nomor Kartu: <code>{{ auth()->user()->member->nomor_kartu_anggota ?? '-' }}</code> |
        Limit Pinjam: <strong>{{ auth()->user()->member->limit_pinjam_buku ?? 0 }} buku</strong>.
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Peminjaman Terbaru Anda</div>
        <table class="table mb-0">
            <thead><tr><th>Kode Transaksi</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($myLoans as $loan)
                <tr>
                    <td>{{ $loan->kode_transaksi }}</td>
                    <td>{{ $loan->book->judul }}</td>
                    <td>{{ $loan->tgl_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $loan->tgl_batas_kembali->format('d/m/Y') }}</td>
                    <td><span class="badge bg-primary">{{ $loan->status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 shadow-sm"><small class="text-muted">Total Judul Buku</small><h3>{{ $stats['total_books'] }}</h3></div></div>
        <div class="col-md-3"><div class="card p-3 shadow-sm"><small class="text-muted">Eksemplar Tersedia</small><h3 class="text-success">{{ $stats['available_copies'] }} / {{ $stats['total_copies'] }}</h3></div></div>
        <div class="col-md-3"><div class="card p-3 shadow-sm"><small class="text-muted">Total Anggota</small><h3>{{ $stats['total_members'] }}</h3></div></div>
        <div class="col-md-3"><div class="card p-3 shadow-sm"><small class="text-muted">Transaksi Aktif / Telat</small><h3>{{ $stats['active_loans'] }} <small class="text-danger fs-6">({{ $stats['overdue_loans'] }} telat)</small></h3></div></div>
        <div class="col-md-12"><div class="card p-3 shadow-sm"><small class="text-muted">Total Denda Belum Lunas</small><h4 class="text-danger mb-0">Rp {{ number_format($stats['unpaid_fines'], 0, ',', '.') }}</h4></div></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Transaksi Peminjaman Terbaru</div>
        <table class="table mb-0">
            <thead><tr><th>Kode</th><th>Peminjam</th><th>Buku</th><th>Batas Kembali</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($recentLoans as $loan)
                <tr>
                    <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->kode_transaksi }}</a></td>
                    <td>{{ $loan->user->nama }}</td>
                    <td>{{ $loan->book->judul }}</td>
                    <td>{{ $loan->tgl_batas_kembali->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $loan->status === 'telat' ? 'danger' : ($loan->status === 'selesai' ? 'success' : 'warning') }}">{{ $loan->status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection