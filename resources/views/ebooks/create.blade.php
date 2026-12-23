@extends('layouts.app')
@section('title', 'Unggah E-Book')
@section('header', 'Unggah File E-Book Baru')

@section('content')
@php
    $modeAwal = old('sumber_ebook', old('format_file') === 'link' ? 'link' : 'upload');
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <form id="formCreateEbook" action="{{ route('ebooks.store') }}" method="POST" enctype="multipart/form-data" novalidate data-inline-validate="true">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Buku Terkait <span class="text-danger">*</span></label>
                    <select name="id_buku"
                            id="ebookBookId"
                            data-label="Buku Terkait"
                            class="form-select @error('id_buku') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" @selected(old('id_buku') == $book->id)>
                                {{ $book->judul }} ({{ $book->isbn }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_buku')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Format File <span class="text-danger">*</span></label>
                    <select name="format_file"
                            id="ebookFormatFile"
                            data-label="Format File"
                            class="form-select @error('format_file') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Format --</option>
                        <option value="pdf" @selected(old('format_file') === 'pdf')>PDF (.pdf)</option>
                        <option value="epub" @selected(old('format_file') === 'epub')>EPUB (.epub)</option>
                        <option value="mobi" @selected(old('format_file') === 'mobi')>MOBI (.mobi)</option>
                        <option value="link" @selected(old('format_file') === 'link')>LINK (&gt; 50 MB)</option>
                    </select>
                    @error('format_file')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label d-block">Metode Penyimpanan E-Book <span class="text-danger">*</span></label>
                    <div class="btn-group" role="group" aria-label="Metode penyimpanan e-book">
                        <input type="radio" class="btn-check" name="sumber_ebook" id="sumberUpload" value="upload" @checked($modeAwal === 'upload')>
                        <label class="btn btn-outline-primary" for="sumberUpload">Unggah File (&le; 50 MB)</label>

                        <input type="radio" class="btn-check" name="sumber_ebook" id="sumberLink" value="link" @checked($modeAwal === 'link')>
                        <label class="btn btn-outline-primary" for="sumberLink">Paste Link (&gt; 50 MB)</label>
                    </div>
                </div>

                {{-- Input Unggah Langsung (Maks. 50 MB) --}}
                <div class="col-12" id="panelUploadFile">
                    <label class="form-label">Pilih File E-Book (Maks. 50MB) <span class="text-danger">*</span></label>
                    <input type="file"
                           name="file_ebook"
                           id="inputFileEbook"
                           data-label="File E-Book"
                           accept=".pdf,.epub,.mobi,application/pdf,application/epub+zip"
                           class="form-control @error('file_ebook') is-invalid @enderror">
                    <small class="text-muted d-block mt-1">
                        File di bawah 50 MB dapat diunggah langsung. Jika ukuran file lebih dari 50 MB, kolom otomatis beralih ke Paste Link.
                    </small>
                    @error('file_ebook')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input Paste Link (> 50 MB) --}}
                <div class="col-12 d-none" id="panelPasteLink">
                    <label class="form-label">Link E-Book (Untuk File &gt; 50MB) <span class="text-danger">*</span></label>
                    <input type="url"
                           name="link_ebook"
                           id="inputLinkEbook"
                           data-label="Link E-Book"
                           value="{{ old('link_ebook') }}"
                           placeholder="https://drive.google.com/... atau tautan file e-book (> 50 MB)"
                           class="form-control @error('link_ebook') is-invalid @enderror">
                    <small class="text-muted d-block mt-1">
                        Tempelkan tautan e-book yang berukuran lebih dari 50 MB.
                    </small>
                    @error('link_ebook')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan E-Book</button>
                <a href="{{ route('ebooks.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const MAX_BYTES = 50 * 1024 * 1024; // 50 MB

    const form = document.getElementById('formCreateEbook');
    const bookSelect = document.getElementById('ebookBookId');
    const formatSelect = document.getElementById('ebookFormatFile');
    const radioUpload = document.getElementById('sumberUpload');
    const radioLink = document.getElementById('sumberLink');
    const panelUpload = document.getElementById('panelUploadFile');
    const panelLink = document.getElementById('panelPasteLink');
    const fileInput = document.getElementById('inputFileEbook');
    const linkInput = document.getElementById('inputLinkEbook');

    if (!form || !radioUpload || !radioLink || !panelUpload || !panelLink || !fileInput || !linkInput) return;

    function setInlineError(el, message) {
        el.classList.add('is-invalid');
        const container = el.parentElement;
        let err = container.querySelector('.ebook-form-error');
        if (!err) {
            err = document.createElement('div');
            err.className = 'invalid-feedback d-block ebook-form-error small mt-1';
            el.insertAdjacentElement('afterend', err);
        }
        err.textContent = message;
    }

    function clearInlineError(el) {
        el.classList.remove('is-invalid');
        const container = el.parentElement;
        const err = container.querySelector('.ebook-form-error');
        if (err) err.remove();
    }

    function resetSubmitGuard() {
        delete form.dataset.submitting;
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
            btn.disabled = false;
            btn.classList.remove('disabled');
        });
    }

    function setMode(mode) {
        if (mode === 'link') {
            radioLink.checked = true;
            panelLink.classList.remove('d-none');
            panelUpload.classList.add('d-none');
            clearInlineError(fileInput);
            if (formatSelect && (!formatSelect.value || ['pdf', 'epub', 'mobi'].includes(formatSelect.value))) {
                formatSelect.value = 'link';
                clearInlineError(formatSelect);
            }
        } else {
            radioUpload.checked = true;
            panelUpload.classList.remove('d-none');
            panelLink.classList.add('d-none');
            clearInlineError(linkInput);
            if (formatSelect && formatSelect.value === 'link') {
                formatSelect.value = '';
            }
        }
    }

    radioUpload.addEventListener('change', function () {
        if (this.checked) setMode('upload');
    });

    radioLink.addEventListener('change', function () {
        if (this.checked) setMode('link');
    });

    if (bookSelect) {
        bookSelect.addEventListener('change', function () {
            if (this.value.trim() !== '') {
                clearInlineError(this);
            }
        });
    }

    if (formatSelect) {
        formatSelect.addEventListener('change', function () {
            if (this.value.trim() !== '') {
                clearInlineError(this);
            }
            if (this.value === 'link') {
                setMode('link');
            } else if (['pdf', 'epub', 'mobi'].includes(this.value) && radioLink.checked) {
                radioUpload.checked = true;
                panelUpload.classList.remove('d-none');
                panelLink.classList.add('d-none');
                clearInlineError(linkInput);
            }
        });
    }

    fileInput.addEventListener('change', function () {
        clearInlineError(fileInput);
        const file = fileInput.files && fileInput.files[0];
        if (!file) return;

        if (file.size > MAX_BYTES) {
            fileInput.value = '';
            setMode('link');
            setInlineError(linkInput, 'Ukuran file melebihi 50 MB. Silakan paste link file e-book di kolom ini.');
            linkInput.focus();
            return;
        }

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (formatSelect && !formatSelect.value && ['pdf', 'epub', 'mobi'].includes(ext)) {
            formatSelect.value = ext;
            clearInlineError(formatSelect);
        }
    });

    linkInput.addEventListener('input', function () {
        if (this.value.trim() !== '') {
            clearInlineError(this);
        }
    });

    form.addEventListener('submit', function (e) {
        let firstInvalid = null;

        if (bookSelect && bookSelect.value.trim() === '') {
            setInlineError(bookSelect, 'Buku Terkait wajib dipilih.');
            if (!firstInvalid) firstInvalid = bookSelect;
        } else if (bookSelect) {
            clearInlineError(bookSelect);
        }

        if (formatSelect && formatSelect.value.trim() === '') {
            setInlineError(formatSelect, 'Format File wajib dipilih.');
            if (!firstInvalid) firstInvalid = formatSelect;
        } else if (formatSelect) {
            clearInlineError(formatSelect);
        }

        if (radioLink.checked) {
            const urlVal = linkInput.value.trim();
            if (!urlVal) {
                setInlineError(linkInput, 'Link E-Book wajib diisi untuk file di atas 50 MB.');
                if (!firstInvalid) firstInvalid = linkInput;
            } else {
                clearInlineError(linkInput);
            }
        } else {
            const file = fileInput.files && fileInput.files[0];
            if (!file) {
                setInlineError(fileInput, 'File E-Book wajib dipilih untuk ukuran di bawah 50 MB.');
                if (!firstInvalid) firstInvalid = fileInput;
            } else if (file.size > MAX_BYTES) {
                fileInput.value = '';
                setMode('link');
                setInlineError(linkInput, 'Ukuran file melebihi 50 MB. Silakan paste link file e-book di kolom ini.');
                if (!firstInvalid) firstInvalid = linkInput;
            } else {
                clearInlineError(fileInput);
            }
        }

        if (firstInvalid) {
            e.preventDefault();
            e.stopImmediatePropagation();
            resetSubmitGuard();
            if (typeof firstInvalid.focus === 'function') {
                firstInvalid.focus();
            }
        }
    }, true);

    setMode(radioLink.checked ? 'link' : 'upload');
});
</script>
@endpush
