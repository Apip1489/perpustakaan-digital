@extends('layouts.app')
@section('title', 'Data Penerbit')
@section('header', 'Penerbit')

@section('content')
@php
    $existingPublisherNames = $publishers->pluck('nama_penerbit')->filter()->values();
    $startNumber = method_exists($publishers, 'firstItem') ? ($publishers->firstItem() ?? 1) : 1;
@endphp

<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreatePublisher">
        <i class="bi bi-plus-lg"></i><span>Tambah Penerbit</span>
    </button>
</div>

<div class="panel overflow-hidden">
    @if($publishers->isEmpty())
        <div class="text-center text-muted py-4">Belum ada data penerbit.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Nama Penerbit</th>
                        <th width="100" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($publishers as $idx => $publisher)
                    <tr>
                        <td class="text-muted">{{ $startNumber + $idx }}</td>
                        <td class="fw-medium">{{ $publisher->nama_penerbit }}</td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <button type="button"
                                        class="btn btn-action btn-ghost-warn btn-edit-publisher"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditPublisher"
                                        data-url="{{ route('publishers.update', $publisher) }}"
                                        data-nama="{{ $publisher->nama_penerbit }}"
                                        title="Edit penerbit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('publishers.destroy', $publisher) }}"
                                      method="POST"
                                      class="form-delete d-inline"
                                      data-label="Penerbit"
                                      data-name="{{ $publisher->nama_penerbit }}"
                                      onsubmit="return confirm('Hapus penerbit &quot;{{ e($publisher->nama_penerbit) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus penerbit">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if(method_exists($publishers, 'links'))
    <div class="mt-3">{{ $publishers->withQueryString()->links() }}</div>
@endif

{{-- Modal Tambah Penerbit --}}
<div class="modal fade" id="modalCreatePublisher" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Penerbit</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCreatePublisher" action="{{ route('publishers.store') }}" method="POST" novalidate>
                @csrf
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Penerbit <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_penerbit"
                           id="createPublisherNama"
                           class="form-control @error('nama_penerbit') is-invalid @enderror"
                           value="{{ old('nama_penerbit') }}"
                           placeholder="Masukkan nama penerbit..."
                           required>
                    @error('nama_penerbit')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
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

{{-- Modal Edit Penerbit --}}
<div class="modal fade" id="modalEditPublisher" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Penerbit</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditPublisher" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Penerbit <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_penerbit"
                           id="editPublisherNama"
                           class="form-control @error('nama_penerbit') is-invalid @enderror"
                           required>
                    @error('nama_penerbit')
                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                    @enderror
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
document.addEventListener('DOMContentLoaded', function () {
    const existingNames = @json($existingPublisherNames);

    function normalizeName(val) {
        return String(val || '').trim().replace(/\s+/g, ' ').toLowerCase();
    }

    function isDuplicateName(candidate, ignoreName) {
        const target = normalizeName(candidate);
        if (!target) return false;
        const ignored = normalizeName(ignoreName || '');

        return existingNames.some(function (existing) {
            const normExisting = normalizeName(existing);
            if (!normExisting || normExisting === ignored) return false;
            return normExisting === target;
        });
    }

    function setInlineError(input, message) {
        input.classList.add('is-invalid');
        const container = input.parentElement;
        let feedback = container.querySelector('.publisher-duplicate-error');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback d-block publisher-duplicate-error small mt-1';
            input.insertAdjacentElement('afterend', feedback);
        }
        feedback.textContent = message;
    }

    function clearInlineError(input) {
        input.classList.remove('is-invalid');
        const container = input.parentElement;
        const feedback = container.querySelector('.publisher-duplicate-error');
        if (feedback) feedback.remove();
    }

    const createForm = document.getElementById('formCreatePublisher');
    const createInput = document.getElementById('createPublisherNama');

    if (createForm && createInput) {
        createInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (!val) {
                clearInlineError(this);
                return;
            }
            if (isDuplicateName(val, '')) {
                setInlineError(this, 'Nama penerbit sudah terdaftar.');
            } else {
                clearInlineError(this);
            }
        });

        createForm.addEventListener('submit', function (e) {
            const val = createInput.value.trim();
            if (!val) {
                e.preventDefault();
                setInlineError(createInput, 'Nama Penerbit wajib diisi.');
                createInput.focus();
                return;
            }
            if (isDuplicateName(val, '')) {
                e.preventDefault();
                setInlineError(createInput, 'Nama penerbit sudah terdaftar.');
                createInput.focus();
            }
        });
    }

    const editForm = document.getElementById('formEditPublisher');
    const editInput = document.getElementById('editPublisherNama');
    let currentOriginalName = '';

    document.querySelectorAll('.btn-edit-publisher').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentOriginalName = btn.dataset.nama || '';
            if (editForm && btn.dataset.url) editForm.action = btn.dataset.url;
            if (editInput) {
                editInput.value = currentOriginalName;
                clearInlineError(editInput);
            }
        });
    });

    if (editForm && editInput) {
        editInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (!val) {
                clearInlineError(this);
                return;
            }
            if (isDuplicateName(val, currentOriginalName)) {
                setInlineError(this, 'Nama penerbit sudah terdaftar.');
            } else {
                clearInlineError(this);
            }
        });

        editForm.addEventListener('submit', function (e) {
            const val = editInput.value.trim();
            if (!val) {
                e.preventDefault();
                setInlineError(editInput, 'Nama Penerbit wajib diisi.');
                editInput.focus();
                return;
            }
            if (isDuplicateName(val, currentOriginalName)) {
                e.preventDefault();
                setInlineError(editInput, 'Nama penerbit sudah terdaftar.');
                editInput.focus();
            }
        });
    }
});
</script>
@endpush
