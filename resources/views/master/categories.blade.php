@extends('layouts.app')
@section('title', 'Data Kategori')
@section('header', 'Kategori')

@section('content')
@php
    $existingCategoryNames = $categories->pluck('nama_kategori')->filter()->values();
@endphp

<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreateCategory">
        <i class="bi bi-plus-lg"></i><span>Tambah Kategori</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <table class="table table-hover align-middle mb-0 datatable">
        <thead>
            <tr>
                <th width="60">#</th>
                <th>Nama Kategori</th>
                <th width="100" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $idx => $category)
            <tr>
                <td class="text-muted">{{ $categories->firstItem() + $idx }}</td>
                <td class="fw-medium">{{ $category->nama_kategori }}</td>
                <td>
                    <div class="d-flex justify-content-end gap-1">
                        <button type="button"
                                class="btn btn-action btn-ghost-warn btn-edit-category"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditCategory"
                                data-url="{{ route('categories.update', $category) }}"
                                data-nama="{{ $category->nama_kategori }}"
                                title="Edit kategori">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('categories.destroy', $category) }}"
                              method="POST"
                              class="form-delete"
                              data-label="Kategori"
                              data-name="{{ $category->nama_kategori }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus kategori">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $categories->links() }}</div>

{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="modalCreateCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Kategori</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCreateCategory" action="{{ route('categories.store') }}" method="POST" novalidate data-inline-validate="true">
                @csrf
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_kategori"
                           id="createCategoryNama"
                           data-label="Nama Kategori"
                           class="form-control @error('nama_kategori') is-invalid @enderror"
                           placeholder="Masukkan nama kategori..."
                           required>
                    @error('nama_kategori')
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

{{-- Modal Edit Kategori --}}
<div class="modal fade" id="modalEditCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Kategori</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditCategory" method="POST" novalidate data-inline-validate="true">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_kategori"
                           id="editCategoryNama"
                           data-label="Nama Kategori"
                           class="form-control @error('nama_kategori') is-invalid @enderror"
                           required>
                    @error('nama_kategori')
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
    const existingNames = {!! json_encode($existingCategoryNames) !!};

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
        let feedback = container.querySelector('.category-duplicate-error');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback d-block category-duplicate-error small mt-1';
            input.insertAdjacentElement('afterend', feedback);
        }
        feedback.textContent = message;
    }

    function clearInlineError(input) {
        input.classList.remove('is-invalid');
        const container = input.parentElement;
        const feedback = container.querySelector('.category-duplicate-error');
        if (feedback) feedback.remove();
    }

    function resetSubmitGuard(form) {
        delete form.dataset.submitting;
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
            btn.disabled = false;
            btn.classList.remove('disabled');
        });
    }

    const createForm = document.getElementById('formCreateCategory');
    const createInput = document.getElementById('createCategoryNama');

    if (createForm && createInput) {
        createInput.addEventListener('input', function () {
            const val = this.value.trim();
            if (!val) {
                clearInlineError(this);
                return;
            }
            if (isDuplicateName(val, '')) {
                setInlineError(this, 'Nama kategori sudah terdaftar.');
            } else {
                clearInlineError(this);
            }
        });

        createForm.addEventListener('submit', function (e) {
            const val = createInput.value.trim();
            if (!val) {
                e.preventDefault();
                e.stopImmediatePropagation();
                resetSubmitGuard(createForm);
                setInlineError(createInput, 'Nama Kategori wajib diisi.');
                createInput.focus();
                return;
            }
            if (isDuplicateName(val, '')) {
                e.preventDefault();
                e.stopImmediatePropagation();
                resetSubmitGuard(createForm);
                setInlineError(createInput, 'Nama kategori sudah terdaftar.');
                createInput.focus();
            }
        }, true);
    }

    const editForm = document.getElementById('formEditCategory');
    const editInput = document.getElementById('editCategoryNama');
    let currentOriginalName = '';

    document.querySelectorAll('.btn-edit-category').forEach(function (btn) {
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
                setInlineError(this, 'Nama kategori sudah terdaftar.');
            } else {
                clearInlineError(this);
            }
        });

        editForm.addEventListener('submit', function (e) {
            const val = editInput.value.trim();
            if (!val) {
                e.preventDefault();
                e.stopImmediatePropagation();
                resetSubmitGuard(editForm);
                setInlineError(editInput, 'Nama Kategori wajib diisi.');
                editInput.focus();
                return;
            }
            if (isDuplicateName(val, currentOriginalName)) {
                e.preventDefault();
                e.stopImmediatePropagation();
                resetSubmitGuard(editForm);
                setInlineError(editInput, 'Nama kategori sudah terdaftar.');
                editInput.focus();
            }
        }, true);
    }
});
</script>
@endpush
