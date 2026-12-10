@extends('layouts.app')
@section('title', 'Katalog Perpustakaan')
@section('header', 'Katalog Koleksi Buku & E-Book')

@section('content')
<form method="GET" class="card card-body mb-4 shadow-sm">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau ISBN...">
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="author_id" class="form-select">
                <option value="">Semua Penulis</option>
                @foreach($authors as $aut)
                    <option value="{{ $aut->id }}" @selected(request('author_id') == $aut->id)>{{ $aut->nama_penulis }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="publisher_id" class="form-select">
                <option value="">Semua Penerbit</option>
                @foreach($publishers as $pub)
                    <option value="{{ $pub->id }}" @selected(request('publisher_id') == $pub->id)>{{ $pub->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Filter</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($books as $book)
    <div class="col-md-3">
        <div class="card h-100 shadow-sm">
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" style="height:200px;object-fit:cover;">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px;">
                    <i class="bi bi-book fs-1"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="card-title">{{ $book->judul }}</h6>
                <p class="small text-muted mb-1">ISBN: {{ $book->isbn }} ({{ $book->tahun_terbit }})</p>
                <p class="small mb-2">Penulis: {{ $book->authors->pluck('nama_penulis')->join(', ') }}</p>
                <span class="badge bg-{{ $book->stok_tersedia > 0 ? 'success' : 'danger' }}">
                    Tersedia: {{ $book->stok_tersedia }} / {{ $book->total_stok }}
                </span>
                @if($book->ebooks->isNotEmpty())
                    <span class="badge bg-info text-dark">E-Book</span>
                @endif
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('catalog.show', $book) }}" class="btn btn-sm btn-outline-primary w-100">Detail Koleksi</a>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada koleksi buku ditemukan.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $books->links() }}</div>
@endsection