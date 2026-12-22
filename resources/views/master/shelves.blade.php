@extends('layouts.app')
@section('title', 'Data Rak Buku')
@section('header', 'Rak Buku')

@section('content')
@php
    $existingCodes = $shelves->pluck('kode_rak')->filter()->values();
@endphp

<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreateShelf">
        <i class="bi bi-plus-lg"></i><span>Tambah Rak</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 datatable">
            <thead>
                <tr>
                    <th width="160">Kode Rak</th>
                    <th>Nama Rak</th>
                    <th>Deskripsi Lokasi</th>
                    <th width="100">Eksemplar</th>
                    <th width="100" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shelves as $shelf)
                <tr>
                    <td class="font-monospace fw-semibold">{{ $shelf->kode_rak }}</td>
                    <td>{{ $shelf->nama_rak }}</td>
                    <td class="text-muted">{{ $shelf->deskripsi_lokasi ?: '-' }}</td>
                    <td><span class="status-pill">{{ $shelf->copies_count }} eks</span></td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="button"
                                class="btn btn-action btn-ghost-warn btn-edit-shelf"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditShelf"
                                data-url="{{ route('shelves.update', $shelf) }}"
                                data-kode="{{ $shelf->kode_rak }}"
                                data-nama="{{ $shelf->nama_rak }}"
                                data-lokasi="{{ $shelf->deskripsi_lokasi }}"
                                title="Edit rak">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('shelves.destroy', $shelf) }}" method="POST" onsubmit="return confirm('Hapus rak ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus rak">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data rak.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $shelves->links() }}</div>

{{-- Modal Tambah Rak --}}
<div class="modal fade" id="modalCreateShelf" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Rak Buku</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('shelves.store') }}" method="POST" novalidate>
                @csrf
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Kode Rak (Otomatis)</label>
                        <input type="text" name="kode_rak" id="createShelfKode" class="form-control bg-light font-monospace fw-semibold" placeholder="Terisi otomatis dari nama rak..." readonly required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Nama Rak <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rak" id="createShelfNama" data-label="Nama Rak" class="form-control" placeholder="Contoh: Fiksi Sejarah" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Deskripsi Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="deskripsi_lokasi" data-label="Deskripsi Lokasi" class="form-control" placeholder="Lantai / Lorong" required>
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

{{-- Modal Edit Rak --}}
<div class="modal fade" id="modalEditShelf" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Rak Buku</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditShelf" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Kode Rak (Otomatis)</label>
                        <input type="text" name="kode_rak" id="editShelfKode" class="form-control bg-light font-monospace fw-semibold" readonly required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Nama Rak <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rak" id="editShelfNama" data-label="Nama Rak" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Deskripsi Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="deskripsi_lokasi" id="editShelfLokasi" data-label="Deskripsi Lokasi" class="form-control" required>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const existingCodes = {!! json_encode($existingCodes ?? []) !!};

        function buildInitials(name) {
            const clean = String(name || '').replace(/[^a-zA-Z0-9\s]/g, ' ').trim();
            if (!clean) return '';

            const words = clean.split(/\s+/).filter(Boolean);
            let initials = '';

            if (words.length >= 3) {
                initials = words.slice(0, 3).map(function(w) { return w[0]; }).join('');
            } else if (words.length === 2) {
                initials = words[0].slice(0, 2) + words[1].slice(0, 1);
            } else {
                initials = words[0].slice(0, 3);
            }

            return initials.toUpperCase().padEnd(3, 'X').slice(0, 3);
        }

        function getNextNumberForPrefix(prefix, ignoreCode) {
            let maxNum = 0;
            const normalizedIgnore = String(ignoreCode || '').toUpperCase().trim();
            const pattern = new RegExp('^' + prefix + '-([0-9]+)$');

            existingCodes.forEach(function(code) {
                const upper = String(code || '').toUpperCase().trim();
                if (!upper || upper === normalizedIgnore) return;

                const match = upper.match(pattern);
                if (match) {
                    const num = parseInt(match[1], 10);
                    if (num > maxNum) maxNum = num;
                }
            });

            return String(maxNum + 1).padStart(2, '0');
        }

        function generateShelfCode(name, ignoreCode) {
            const initials = buildInitials(name);
            if (!initials) return '';
            const prefix = 'RAK-' + initials;
            const nextNum = getNextNumberForPrefix(prefix, ignoreCode);
            return prefix + '-' + nextNum;
        }

        const createNameInput = document.getElementById('createShelfNama');
        const createCodeInput = document.getElementById('createShelfKode');
        if (createNameInput && createCodeInput) {
            createNameInput.addEventListener('input', function() {
                createCodeInput.value = generateShelfCode(this.value, '');
            });
        }

        const editForm = document.getElementById('formEditShelf');
        const editNameInput = document.getElementById('editShelfNama');
        const editCodeInput = document.getElementById('editShelfKode');
        let currentOriginalCode = '';

        document.querySelectorAll('.btn-edit-shelf').forEach(function(btn) {
            btn.addEventListener('click', function() {
                currentOriginalCode = btn.dataset.kode || '';
                editForm.action = btn.dataset.url;
                editCodeInput.value = currentOriginalCode;
                editNameInput.value = btn.dataset.nama || '';
                document.getElementById('editShelfLokasi').value = btn.dataset.lokasi || '';
            });
        });

        if (editNameInput && editCodeInput) {
            editNameInput.addEventListener('input', function() {
                const generated = generateShelfCode(this.value, currentOriginalCode);
                if (generated) {
                    editCodeInput.value = generated;
                }
            });
        }
    });
</script>
@endpush
@endsection
