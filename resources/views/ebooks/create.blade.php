@extends('layouts.app')
@section('title', 'Unggah E-Book')
@section('header', 'Unggah File E-Book Baru')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('ebooks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Buku Terkait <span class="text-danger">*</span></label>
                    <select name="id_buku" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" @selected(old('id_buku') == $book->id)>
                                {{ $book->judul }} ({{ $book->isbn }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Format File <span class="text-danger">*</span></label>
                    <select name="format_file" class="form-select" required>
                        <option value="">-- Pilih Format --</option>
                        <option value="pdf" @selected(old('format_file') === 'pdf')>PDF (.pdf)</option>
                        <option value="epub" @selected(old('format_file') === 'epub')>EPUB (.epub)</option>
                        <option value="mobi" @selected(old('format_file') === 'mobi')>MOBI (.mobi)</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Pilih File E-Book (Maks. 50MB) <span class="text-danger">*</span></label>
                    <input type="file" name="file_ebook" class="form-control" required>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Unggah E-Book</button>
                <a href="{{ route('ebooks.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection