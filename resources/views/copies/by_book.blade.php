@extends('layouts.app')
@section('title', 'Eksemplar - ' . $book->judul)
@section('header', 'Eksemplar Buku')

@section('content')
{{-- Header Info Buku & Tombol Aksi --}}
<div class="panel p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <div class="fw-bold fs-6">{{ $book->judul }}</div>
        <div class="small text-muted">
            ISBN: <span class="font-monospace">{{ $book->isbn }}</span>
            · Penerbit: {{ $book->publisher->nama_penerbit ?? '-' }}
            · Penulis: {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('books.index') }}" class="btn btn-std btn-ghost">
            <i class="bi bi-arrow-left"></i><span>Kembali</span>
        </a>
        <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalAddCopy">
            <i class="bi bi-plus-lg"></i><span>Tambah Eksemplar</span>
        </button>
    </div>
</div>

{{-- Filter Bar --}}
<div class="panel p-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:240px;" placeholder="Cari barcode...">
        <select name="rak_id" class="form-select" style="max-width:160px;">
            <option value="">Semua Rak</option>
            @foreach($shelves as $shelf)
            <option value="{{ $shelf->id }}" @selected(request('rak_id')==$shelf->id)>{{ $shelf->kode_rak }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" style="max-width:160px;">
            <option value="">Semua Status</option>
            @foreach(['tersedia', 'dipinjam', 'perawatan'] as $st)
            <option value="{{ $st }}" @selected(request('status')===$st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-std btn-ghost" title="Filter">
            <i class="bi bi-funnel"></i>
        </button>
    </form>
</div>

{{-- Toolbar Bulk Edit & Bulk Delete --}}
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

{{-- Tabel Eksemplar Buku Ini --}}
<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="40" class="text-center"><input type="checkbox" id="selectAllCopies" class="form-check-input"></th>
                    <th>Barcode</th>
                    <th width="140">Rak</th>
                    <th width="130">Kondisi</th>
                    <th width="140">Status</th>
                    <th width="96" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($copies as $copy)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input copy-checkbox" value="{{ $copy->id }}">
                    </td>
                    <td class="font-monospace fw-semibold">{{ $copy->kode_barcode }}</td>
                    <td>{{ $copy->shelf->kode_rak ?? '-' }}</td>
                    <td>
                        <span class="status-pill">{{ ucfirst($copy->kondisi) }}</span>
                    </td>
                    <td>
                        <span class="status-pill">
                            <span class="status-dot {{ $copy->status === 'tersedia' ? 'bg-success' : ($copy->status === 'dipinjam' ? 'bg-warning' : 'bg-secondary') }}"></span>
                            {{ ucfirst($copy->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="button"
                                class="btn btn-action btn-ghost-warn btn-edit-copy"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditCopy"
                                data-url="{{ route('copies.update', $copy) }}"
                                data-barcode="{{ $copy->kode_barcode }}"
                                data-rak="{{ $copy->rak_id }}"
                                data-kondisi="{{ $copy->kondisi }}"
                                data-status="{{ $copy->status }}"
                                title="Edit eksemplar">
                                <i class="bi bi-pencil"></i>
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
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada eksemplar untuk buku ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $copies->withQueryString()->links() }}</div>

{{-- Modal Pop-up Tambah Eksemplar (Bulk & Satuan) --}}
<div class="modal fade" id="modalAddCopy" tabindex="-1" aria-labelledby="modalAddCopyLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="modalAddCopyLabel">Tambah Eksemplar — {{ $book->judul }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0">
                <ul class="nav nav-tabs px-3 pt-2 bg-light" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#modal-bulk-pane" type="button">
                            <i class="bi bi-layers me-1"></i>Tambah Banyak
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#modal-single-pane" type="button">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Satuan
                        </button>
                    </li>
                </ul>

                <div class="p-3 tab-content">
                    {{-- Tab Bulk Insert --}}
                    <div class="tab-pane fade show active" id="modal-bulk-pane">
                        <form action="{{ route('copies.bulk-store') }}" method="POST" class="row g-3">
                            @csrf
                            <input type="hidden" name="buku_id" value="{{ $book->id }}">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Rak</label>
                                <select name="rak_id" class="form-select" required>
                                    <option value="">-- Pilih Rak --</option>
                                    @foreach($shelves as $shelf)
                                    <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="bagus">Bagus</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="hilang">Hilang</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="tersedia">Tersedia</option>
                                    <option value="perawatan">Perawatan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Metode</label>
                                <select name="mode" id="modalBulkMode" class="form-select" required>
                                    <option value="sequence">Urutan Otomatis</option>
                                    <option value="manual">Daftar Manual</option>
                                </select>
                            </div>
                            <div id="modalSequenceFields" class="col-md-8 row g-2 m-0 p-0">
                                <div class="col-md-5">
                                    <label class="form-label small text-muted">Prefix Barcode</label>
                                    <input type="text" name="prefix" value="BC-" class="form-control" placeholder="BC-2026-">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Awal</label>
                                    <input type="number" name="start_number" min="1" value="1" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">Jumlah</label>
                                    <input type="number" name="quantity" min="1" max="200" value="5" class="form-control">
                                </div>
                            </div>
                            <div id="modalManualFields" class="col-md-8 d-none">
                                <label class="form-label small text-muted">Daftar Barcode (baris baru / koma)</label>
                                <textarea name="barcodes_raw" rows="2" class="form-control" placeholder="BC-00010&#10;BC-00011"></textarea>
                            </div>
                            <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
                                <button type="button" class="btn btn-std btn-ghost" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-std btn-brand">
                                    <i class="bi bi-check-lg"></i><span>Simpan Banyak</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Tab Satuan --}}
                    <div class="tab-pane fade" id="modal-single-pane">
                        <form action="{{ route('copies.store') }}" method="POST" class="row g-3">
                            @csrf
                            <input type="hidden" name="buku_id" value="{{ $book->id }}">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Kode Barcode</label>
                                <input type="text" name="kode_barcode" class="form-control" placeholder="BC-00001" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Rak</label>
                                <select name="rak_id" class="form-select" required>
                                    <option value="">-- Pilih Rak --</option>
                                    @foreach($shelves as $shelf)
                                    <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="bagus">Bagus</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="hilang">Hilang</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="tersedia">Tersedia</option>
                                    <option value="dipinjam">Dipinjam</option>
                                    <option value="perawatan">Perawatan</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
                                <button type="button" class="btn btn-std btn-ghost" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-std btn-brand">
                                    <i class="bi bi-check-lg"></i><span>Simpan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Pop-up Edit Eksemplar --}}
<div class="modal fade" id="modalEditCopy" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Eksemplar</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditCopy" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Barcode</label>
                        <input type="text" id="editCopyBarcode" class="form-control font-monospace bg-light" readonly>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Rak</label>
                        <select name="rak_id" id="editCopyRak" class="form-select" required>
                            @foreach($shelves as $shelf)
                            <option value="{{ $shelf->id }}">{{ $shelf->kode_rak }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Kondisi</label>
                        <select name="kondisi" id="editCopyKondisi" class="form-select" required>
                            <option value="bagus">Bagus</option>
                            <option value="rusak">Rusak</option>
                            <option value="hilang">Hilang</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" id="editCopyStatus" class="form-select" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="dipinjam">Dipinjam</option>
                            <option value="perawatan">Perawatan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-std btn-ghost" data-bs-dismiss="modal">Batal</button>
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
        const modeSelect = document.getElementById('modalBulkMode');
        const seqFields = document.getElementById('modalSequenceFields');
        const manFields = document.getElementById('modalManualFields');

        modeSelect.addEventListener('change', function() {
            seqFields.classList.toggle('d-none', modeSelect.value !== 'sequence');
            manFields.classList.toggle('d-none', modeSelect.value === 'sequence');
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

        // Pop-up Edit Eksemplar
        const formEdit = document.getElementById('formEditCopy');
        document.querySelectorAll('.btn-edit-copy').forEach(btn => {
            btn.addEventListener('click', () => {
                formEdit.action = btn.dataset.url;
                document.getElementById('editCopyBarcode').value = btn.dataset.barcode || '';
                document.getElementById('editCopyRak').value = btn.dataset.rak || '';
                document.getElementById('editCopyKondisi').value = btn.dataset.kondisi || 'bagus';
                document.getElementById('editCopyStatus').value = btn.dataset.status || 'tersedia';
            });
        });
    });
</script>
@endpush