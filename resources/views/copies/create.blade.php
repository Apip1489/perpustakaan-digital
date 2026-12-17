@extends('layouts.app')
@section('title', 'Tambah Eksemplar')
@section('header', 'Tambah Eksemplar Buku')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('copies.index') }}" class="btn btn-std btn-ghost">
        <i class="bi bi-arrow-left"></i><span>Kembali</span>
    </a>
</div>

<div class="panel overflow-hidden">
    <div class="px-3 pt-2 border-bottom bg-light">
        <ul class="nav nav-tabs border-0" role="tablist">
            <li class="nav-item">
                <button class="nav-link active fw-semibold border-0 bg-transparent text-dark" data-bs-toggle="tab" data-bs-target="#bulk-pane" type="button">
                    <i class="bi bi-layers me-1"></i>Tambah Banyak
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold border-0 bg-transparent text-muted" data-bs-toggle="tab" data-bs-target="#single-pane" type="button">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Satuan
                </button>
            </li>
        </ul>
    </div>

    <div class="p-4 tab-content">
        {{-- Bulk Insert --}}
        <div class="tab-pane fade show active" id="bulk-pane">
            <form action="{{ route('copies.bulk-store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <label class="form-label small text-muted">Buku</label>
                    <select name="buku_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                        <option value="{{ $book->id }}" @selected(request('buku_id', old('buku_id'))==$book->id)>{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Rak</label>
                    <select name="rak_id" class="form-select" required>
                        <option value="">-- Pilih Rak --</option>
                        @foreach($shelves as $shelf)
                        <option value="{{ $shelf->id }}" @selected(old('rak_id')==$shelf->id)>{{ $shelf->kode_rak }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Kondisi</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="bagus">Bagus</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Metode</label>
                    <select name="mode" id="bulkModeSelect" class="form-select" required>
                        <option value="sequence" @selected(old('mode', 'sequence' )==='sequence' )>Urutan Otomatis</option>
                        <option value="manual" @selected(old('mode')==='manual' )>Daftar Manual</option>
                    </select>
                </div>

                <div id="sequenceFields" class="col-md-9 row g-3 m-0 p-0">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Prefix Barcode</label>
                        <input type="text" name="prefix" value="{{ old('prefix', 'BC-') }}" class="form-control" placeholder="Contoh: BC-2026-">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Nomor Awal</label>
                        <input type="number" name="start_number" min="1" value="{{ old('start_number', 1) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Jumlah</label>
                        <input type="number" name="quantity" min="1" max="200" value="{{ old('quantity', 5) }}" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">Digit</label>
                        <select name="pad_length" class="form-select">
                            <option value="3">3 (001)</option>
                            <option value="4" selected>4 (0001)</option>
                            <option value="5">5 (00001)</option>
                        </select>
                    </div>
                </div>

                <div id="manualFields" class="col-md-9 d-none">
                    <label class="form-label small text-muted">Daftar Barcode (pisah baris baru atau koma)</label>
                    <textarea name="barcodes_raw" rows="3" class="form-control" placeholder="BC-00010&#10;BC-00011&#10;BC-00012">{{ old('barcodes_raw') }}</textarea>
                </div>

                <div class="col-12 d-flex justify-content-end pt-2">
                    <button type="submit" class="btn btn-std btn-brand">
                        <i class="bi bi-check-lg"></i><span>Simpan Eksemplar</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Satuan --}}
        <div class="tab-pane fade" id="single-pane">
            <form action="{{ route('copies.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label small text-muted">Buku</label>
                    <select name="buku_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                        <option value="{{ $book->id }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Rak</label>
                    <select name="rak_id" class="form-select" required>
                        <option value="">-- Pilih Rak --</option>
                        @foreach($shelves as $shelf)
                        <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Kode Barcode</label>
                    <input type="text" name="kode_barcode" class="form-control" placeholder="BC-00001" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Kondisi</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="bagus">Bagus</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end pt-2">
                    <button type="submit" class="btn btn-std btn-brand">
                        <i class="bi bi-check-lg"></i><span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modeSelect = document.getElementById('bulkModeSelect');
        const sequenceFields = document.getElementById('sequenceFields');
        const manualFields = document.getElementById('manualFields');

        function syncMode() {
            sequenceFields.classList.toggle('d-none', modeSelect.value !== 'sequence');
            manualFields.classList.toggle('d-none', modeSelect.value === 'sequence');
        }

        modeSelect.addEventListener('change', syncMode);
        syncMode();
    });
</script>
@endpush