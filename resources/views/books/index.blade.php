@extends('layouts.app')
@section('title', 'Data Buku')
@section('header', 'Koleksi Buku')

@section('content')
<div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mb-3">
    <a href="{{ route('books.create') }}" class="btn btn-std btn-brand">
        <i class="bi bi-plus-lg"></i><span>Buku Baru</span>
    </a>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 datatable">
            <thead>
                <tr>
                    <th width="64">Cover</th>
                    <th>Judul & ISBN</th>
                    <th>Penulis & Kategori</th>
                    <th>Penerbit</th>
                    <th width="110">Stok</th>
                    <th width="116" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>
                        @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded border" style="width:42px;height:56px;object-fit:cover;" alt="Cover {{ $book->judul }}">
                        @else
                        <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="width:42px;height:56px;">
                            <i class="bi bi-book"></i>
                        </div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $book->judul }}</div>
                        <small class="text-muted font-monospace">{{ $book->isbn ?: '-' }}</small>
                    </td>
                    <td>
                        <div class="small">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</div>
                        <div class="small text-muted">{{ $book->categories->pluck('nama_kategori')->join(', ') ?: '-' }}</div>
                    </td>
                    <td>
                        <div>{{ $book->publisher->nama_penerbit ?? '-' }}</div>
                        <small class="text-muted">{{ $book->tahun_terbit ?? '-' }} · {{ $book->bahasa ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="status-pill">
                            <span class="status-dot {{ $book->stok_tersedia > 0 ? 'bg-success' : 'bg-secondary' }}"></span>
                            {{ $book->stok_tersedia }}/{{ $book->total_stok }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <a href="{{ route('books.copies', $book) }}"
                               class="btn btn-action btn-ghost"
                               title="Lihat eksemplar buku">
                                <i class="bi bi-upc-scan"></i>
                            </a>
                            <a href="{{ route('books.edit', $book) }}"
                               class="btn btn-action btn-ghost-warn"
                               title="Edit buku">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('books.destroy', $book) }}"
                                  method="POST"
                                  class="form-delete"
                                  data-label="Buku"
                                  data-name="{{ $book->judul }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus buku">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $books->withQueryString()->links() }}</div>
@endsection
