@extends('layouts.app')
@section('title', $book->judul)
@section('header', 'Detail Koleksi Buku')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-body row">
        <div class="col-md-3">
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded" alt="Cover {{ $book->judul }}">
            @else
                <div class="bg-light border rounded p-5 text-center text-muted">Tidak Ada Cover</div>
            @endif
        </div>
        <div class="col-md-9">
            <h3>{{ $book->judul }}</h3>
            <table class="table table-sm table-borderless">
                <tr><th width="160">ISBN</th><td>: {{ $book->isbn }}</td></tr>
                <tr><th>Penulis</th><td>: {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</td></tr>
                <tr><th>Penerbit</th><td>: {{ $book->publisher->nama_penerbit ?? '-' }} ({{ $book->tahun_terbit }})</td></tr>
                <tr><th>Kategori</th><td>: {{ $book->categories->pluck('nama_kategori')->join(', ') ?: '-' }}</td></tr>
                <tr><th>Edisi / Halaman</th><td>: {{ $book->edisi ?? '-' }} / {{ $book->jumlah_halaman ?? '-' }} hlm ({{ $book->bahasa }})</td></tr>
                <tr><th>Stok Fisik</th><td>: {{ $book->stok_tersedia }} tersedia dari {{ $book->total_stok }} eksemplar</td></tr>
            </table>
            <p class="mt-3">{{ $book->sinopsis }}</p>
        </div>
    </div>
</div>

@if($book->authors->isNotEmpty())
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Biografi Penulis (Pembeda Identitas)</div>
    <div class="card-body">
        <div class="vstack gap-2">
            @foreach($book->authors as $author)
                <div class="p-3 rounded border bg-light-subtle">
                    <div class="fw-semibold">{{ $author->nama_penulis }}</div>
                    <div class="small text-muted mt-1">
                        {{ $author->biografi ?: 'Belum ada catatan biografi pembeda untuk penulis ini.' }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($book->ebooks->isNotEmpty())
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">File E-Book Tersedia</div>
    <div class="card-body">
        <ul class="list-group">
            @foreach($book->ebooks as $ebook)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Format: <strong>{{ strtoupper($ebook->format_file) }}</strong> ({{ $ebook->ukuran_file }})</span>
                    @auth
                        <a href="{{ asset('storage/' . $ebook->file_path) }}" target="_blank" class="btn btn-sm btn-success">Buka / Unduh</a>
                    @else
                        <span class="text-muted small">Login untuk mengunduh e-book</span>
                    @endauth
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Daftar Eksemplar & Lokasi Rak</div>
    <table class="table mb-0">
        <thead><tr><th>Barcode</th><th>Rak</th><th>Lokasi</th><th>Kondisi</th><th>Status</th></tr></thead>
        <tbody>
            @foreach($book->copies as $copy)
            <tr>
                <td><code>{{ $copy->kode_barcode }}</code></td>
                <td>{{ $copy->shelf->kode_rak }} - {{ $copy->shelf->nama_rak }}</td>
                <td>{{ $copy->shelf->deskripsi_lokasi }}</td>
                <td>{{ ucfirst($copy->kondisi) }}</td>
                <td><span class="badge bg-{{ $copy->status === 'tersedia' ? 'success' : 'warning' }}">{{ $copy->status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
