@extends('layouts.app')
@section('title', 'Laporan Buku')
@section('header', 'Laporan Data Buku & Stok')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <span class="text-muted small">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</span>
    <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 datatable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>ISBN</th>
                    <th>Judul Buku</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Eksemplar</th>
                    <th>Tersedia</th>
                    <th>Total Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $i => $book)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><code>{{ $book->isbn }}</code></td>
                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->publisher->nama_penerbit ?? '-' }}</td>
                    <td>{{ $book->tahun_terbit ?? '-' }}</td>
                    <td>{{ $book->copies_count }}</td>
                    <td>{{ $book->stok_tersedia }}</td>
                    <td>{{ $book->total_stok }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection