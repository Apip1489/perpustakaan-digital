@extends('layouts.app')
@section('title', $book->exists ? 'Edit Buku' : 'Tambah Buku')
@section('header', $book->exists ? 'Edit Data Buku' : 'Tambah Buku Baru')

@section('content')
@php
    $selectedAuthors = old('authors', $book->exists ? $book->authors->pluck('id')->toArray() : []);
    $selectedCategories = old('categories', $book->exists ? $book->categories->pluck('id')->toArray() : []);
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($book->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">ISBN (Maks. 13 Karakter) <span class="text-danger">*</span></label>
                    <input type="text" name="isbn" maxlength="13" value="{{ old('isbn', $book->isbn) }}" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <select name="publisher_id" class="form-select" required>
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->id }}" @selected(old('publisher_id', $book->publisher_id) == $pub->id)>
                                {{ $pub->nama_penerbit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Bahasa</label>
                    <input type="text" name="bahasa" value="{{ old('bahasa', $book->bahasa ?? 'Indonesia') }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Penulis (Bisa pilih lebih dari satu) <span class="text-danger">*</span></label>
                    <select name="authors[]" class="form-select" multiple size="4" required>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(in_array($author->id, $selectedAuthors))>
                                {{ $author->nama_penulis }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tahan Ctrl (Windows) / Cmd (Mac) untuk memilih banyak penulis.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori (Bisa pilih lebih dari satu) <span class="text-danger">*</span></label>
                    <select name="categories[]" class="form-select" multiple size="4" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategories))>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tahan Ctrl (Windows) / Cmd (Mac) untuk memilih banyak kategori.</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Edisi</label>
                    <input type="text" name="edisi" value="{{ old('edisi', $book->edisi) }}" class="form-control" placeholder="Contoh: Cetakan ke-1">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jumlah Halaman</label>
                    <input type="number" name="jumlah_halaman" min="1" value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cover Buku (JPG/PNG, Maks. 2MB)</label>
                    <input type="file" name="cover_image" accept="image/*" class="form-control">
                    @if($book->cover_image)
                        <small class="text-muted d-block mt-1">Cover saat ini: <code>{{ $book->cover_image }}</code></small>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label">Sinopsis</label>
                    <textarea name="sinopsis" rows="4" class="form-control">{{ old('sinopsis', $book->sinopsis) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ $book->exists ? 'Simpan Perubahan' : 'Simpan Buku' }}</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection