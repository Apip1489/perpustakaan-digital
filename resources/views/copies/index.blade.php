@extends('layouts.app')
@section('title', 'Eksemplar Buku')
@section('header', 'Eksemplar & Barcode')

@section('content')
<div class="panel mb-3 overflow-hidden">
    <div class="px-3 pt-2 border-bottom bg-light d-flex justify-content-between align-items-center">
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

    <div class="p-3 tab-content">
        {{-- Bulk Insert --}}
        <div class="tab-pane fade show active" id="bulk-pane">
            <form action="{{ route('copies.bulk-store') }}" method="POST" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Buku</label>
                    <select name="buku_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Rak</label>
                    <select name="rak_id" class="form-select" required>
                        <option value="">-- Rak --</option>
                        @foreach($shelves as $shelf)
                            <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Kondisi</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="bagus">Bagus</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Metode</label>
                    <select name="mode" id="bulkModeSelect" class="form-select" required>
                        <option value="sequence">Urutan Otomatis</option>
                        <option value="manual">Daftar Manual</option>
                    </select>
                </div>

                <div id="sequenceFields" class="row g-2 mt-1">
                    <div class="col-md-4">
                        <input type="text" name="prefix" value="BC-" class="form-control" placeholder="Prefix (mis. BC-2026-)">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="start_number" min="1" value="1" class="form-control" placeholder="Nomor Awal">
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="quantity" min="1" max="200" value="5" class="form-control" placeholder="Jumlah">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-std btn-brand">
                            <i class="bi bi-check2-all"></i><span>Generate</span>
                        </button>
                    </div>
                </div>

                <div id="manualFields" class="row g-2 mt-1 d-none">
                    <div class="col-md-10">
                        <textarea name="barcodes_raw" rows="2" class="form-control" placeholder="Tempel barcode dipisahkan baris baru atau koma..."></textarea>
                    </div>
                    <div class="col-md-2 d-grid align-self-end">
                        <button type="submit" class="btn btn-std btn-brand">
                            <i class="bi bi-check2-all"></i><span>Simpan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Satuan --}}
        <div class="tab-pane fade" id="single-pane">
            <form action="{{ route('copies.store') }}" method="POST" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-3">
                    <select name="buku_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="rak_id" class="form-select" required>
                        <option value="">-- Rak --</option>
                        @foreach($shelves as $shelf)
                            <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="kode_barcode" class="form-control" placeholder="Kode Barcode..." required>
                </div>
                <div class="col-md-1">
                    <select name="kondisi" class="form-select" required>
                        <option value="bagus">Bagus</option>
                        <option value="rusak">Rusak</option>
                        <option value="hilang">Hilang</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <select name="status" class="form-select" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="perawatan">Perawatan</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-std btn-brand">
                        <i class="bi bi-plus-lg"></i><span>Tambah</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="panel p-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:240px;" placeholder="Cari barcode / judul...">
        <select name="rak_id" class="form-select" style="max-width:160px;">
            <option value="">Semua Rak</option>
            @foreach($shelves as $shelf)
                <option value="{{ $shelf->id }}" @selected(request('rak_id') == $shelf->id)>{{ $shelf->kode_rak }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">Semua Status</option>
            @foreach(['tersedia', 'dipinjam', 'perawatan'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-std btn-ghost" title="Filter">
            <i class="bi bi-funnel"></i>
        </button>
    </form>
</div>

{{-- Bulk Action Toolbar --}}
<div id="bulkActionBar" class="panel p-2 mb-3 border-dark d-none" style="background:#f4f4f5;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-semibold small px-2"><span id="selectedCount">0</span> eksemplar terpilih</span>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form id="bulkUpdateForm" action="{{ route('copies.bulk-update') }}" method="POST" class="d-flex gap-1 align-items-center">
                @csrf
                @method('PUT')
                <div id="bulkUpdateIds"></div>
                <select name="rak_id" class="form-select" style="height:32px;width:130px;">
                    <option value="">Rak...</option>
                    @foreach($shelves as $shelf)
                        <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                    @endforeach
                </select>
                <select name="kondisi" class="form-select" style="height:32px;width:120px;">
                    <option value="">Kondisi...</option>
                    <option value="bagus">Bagus</option>
                    <option value="rusak">Rusak</option>
                    <option value="hilang">Hilang</option>
                </select>
                <select name="status" class="form-select" style="height:32px;width:130px;">
                    <option value="">Status...</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="perawatan">Perawatan</option>
                </select>
                <button type="submit" class="btn btn-action btn-ghost-warn" title="Simpan perubahan massal">
                    <i class="bi bi-check-lg"></i>
                </button>
            </form>

            <form id="bulkDeleteForm" action="{{ route('copies.bulk-destroy') }}" method="POST" onsubmit="return confirm('Hapus semua eksemplar terpilih?')">
                @csrf
                @method('DELETE')
                <div id="bulkDeleteIds"></div>
                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus massal">
                    <i class="bi bi-trash3"></i>
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Tabel Eksemplar --}}
<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="40" class="text-center"><input type="checkbox" id="selectAllCopies" class="form-check-input"></th>
                    <th>Barcode</th>
                    <th>Judul Buku</th>
                    <th width="130">Rak</th>
                    <th width="120">Kondisi</th>
                    <th width="130">Status</th>
                    <th width="96" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($copies as $copy)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input copy-checkbox" value="{{ $copy->id }}">
                        <form id="update-copy-{{ $copy->id }}" action="{{ route('copies.update', $copy) }}" method="POST">
                            @csrf
                            @method('PUT')
                        </form>
                    </td>
                    <td class="font-monospace fw-semibold">{{ $copy->kode_barcode }}</td>
                    <td>{{ $copy->book->judul ?? '-' }}</td>
                    <td>
                        <select form="update-copy-{{ $copy->id }}" name="rak_id" class="form-select" style="height:32px;">
                            @foreach($shelves as $shelf)
                                <option value="{{ $shelf->id }}" @selected($copy->rak_id == $shelf->id)>{{ $shelf->kode_rak }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select form="update-copy-{{ $copy->id }}" name="kondisi" class="form-select" style="height:32px;">
                            @foreach(['bagus', 'rusak', 'hilang'] as $kond)
                                <option value="{{ $kond }}" @selected($copy->kondisi === $kond)>{{ ucfirst($kond) }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select form="update-copy-{{ $copy->id }}" name="status" class="form-select" style="height:32px;">
                            @foreach(['tersedia', 'dipinjam', 'perawatan'] as $st)
                                <option value="{{ $st }}" @selected($copy->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="submit" form="update-copy-{{ $copy->id }}" class="btn btn-action btn-ghost-warn" title="Simpan perubahan">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <form action="{{ route('copies.destroy', $copy) }}" method="POST" onsubmit="return confirm('Hapus eksemplar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus eksemplar">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data eksemplar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $copies->withQueryString()->links() }}</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modeSelect = document.getElementById('bulkModeSelect');
    const sequenceFields = document.getElementById('sequenceFields');
    const manualFields = document.getElementById('manualFields');

    modeSelect.addEventListener('change', function () {
        sequenceFields.classList.toggle('d-none', modeSelect.value !== 'sequence');
        manualFields.classList.toggle('d-none', modeSelect.value === 'sequence');
    });

    const selectAll = document.getElementById('selectAllCopies');
    const checkboxes = document.querySelectorAll('.copy-checkbox');
    const bulkActionBar = document.getElementById('bulkActionBar');
    const selectedCount = document.getElementById('selectedCount');
    const bulkUpdateIds = document.getElementById('bulkUpdateIds');
    const bulkDeleteIds = document.getElementById('bulkDeleteIds');

    function syncBulkSelection() {
        const checked = Array.from(checkboxes).filter(cb => cb.checked);
        selectedCount.textContent = checked.length;
        bulkActionBar.classList.toggle('d-none', checked.length === 0);

        const inputs = checked.map(cb => `<input type="hidden" name="ids[]" value="${cb.value}">`).join('');
        bulkUpdateIds.innerHTML = inputs;
        bulkDeleteIds.innerHTML = inputs;
        selectAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
    }

    selectAll.addEventListener('change', () => {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        syncBulkSelection();
    });
    checkboxes.forEach(cb => cb.addEventListener('change', syncBulkSelection));
});
</script>
@endpush