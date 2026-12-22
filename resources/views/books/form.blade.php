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
        <form id="bookForm" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}" method="POST" enctype="multipart/form-data" novalidate data-inline-validate="true">
            @csrf
            @if($book->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" data-label="Judul Buku" value="{{ old('judul', $book->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
                    @error('judul')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">ISBN (Maks. 13 Karakter)</label>
                    <input type="text" name="isbn" maxlength="13" value="{{ old('isbn', $book->isbn) }}" class="form-control @error('isbn') is-invalid @enderror">
                    @error('isbn')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Penerbit</label>
                    <select name="publisher_id" class="form-select @error('publisher_id') is-invalid @enderror">
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->id }}" @selected(old('publisher_id', $book->publisher_id) == $pub->id)>
                                {{ $pub->nama_penerbit }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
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
                    <select name="authors[]" data-label="Penulis" class="form-select @error('authors') is-invalid @enderror" multiple size="4" required>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" @selected(in_array($author->id, $selectedAuthors))>
                                {{ $author->nama_penulis }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">Tahan Ctrl (Windows) / Cmd (Mac) untuk memilih banyak penulis.</small>
                    @error('authors')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori (Bisa pilih lebih dari satu) <span class="text-danger">*</span></label>
                    <select name="categories[]" data-label="Kategori" class="form-select @error('categories') is-invalid @enderror" multiple size="4" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategories))>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block">Tahan Ctrl (Windows) / Cmd (Mac) untuk memilih banyak kategori.</small>
                    @error('categories')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bookForm');
    if (!form) return;

    const requiredFields = Array.from(form.querySelectorAll('[required]'));

    function checkRequiredEmpty(field) {
        if (field.tagName === 'SELECT' && field.multiple) {
            return Array.from(field.selectedOptions).length === 0;
        }
        return String(field.value ?? '').trim() === '';
    }

    function setRequiredError(field, message) {
        field.classList.add('is-invalid');
        const container = field.closest('.col-md-8, .col-md-6, .col-md-4, .col-12') || field.parentElement;
        let err = container.querySelector('.book-required-error');
        if (!err) {
            err = document.createElement('div');
            err.className = 'invalid-feedback d-block book-required-error small mt-1';
            field.insertAdjacentElement('afterend', err);
        }
        err.textContent = message;
    }

    function clearRequiredError(field) {
        field.classList.remove('is-invalid');
        const container = field.closest('.col-md-8, .col-md-6, .col-md-4, .col-12') || field.parentElement;
        const err = container.querySelector('.book-required-error');
        if (err) err.remove();
    }

    form.addEventListener('submit', function (e) {
        let firstInvalid = null;
        let hasEmptyRequired = false;

        requiredFields.forEach(field => {
            if (checkRequiredEmpty(field)) {
                const label = field.dataset.label || 'Kolom ini';
                setRequiredError(field, `${label} wajib diisi.`);
                if (!firstInvalid) firstInvalid = field;
                hasEmptyRequired = true;
            } else {
                clearRequiredError(field);
            }
        });

        if (hasEmptyRequired) {
            e.preventDefault();
            e.stopImmediatePropagation();
            delete form.dataset.submitting;
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                btn.disabled = false;
                btn.classList.remove('disabled');
            });
            if (firstInvalid && typeof firstInvalid.focus === 'function') {
                firstInvalid.focus();
            }
        }
    }, true);

    requiredFields.forEach(field => {
        ['input', 'change'].forEach(evt => {
            field.addEventListener(evt, function () {
                if (!checkRequiredEmpty(field)) {
                    clearRequiredError(field);
                }
            });
        });
    });
});
</script>
@endpush
