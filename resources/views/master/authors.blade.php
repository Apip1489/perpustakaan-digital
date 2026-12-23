@extends('layouts.app')
@section('title', 'Data Penulis')
@section('header', 'Penulis')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreateAuthor">
        <i class="bi bi-plus-lg"></i><span>Tambah Penulis</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <table class="table table-hover align-middle mb-0 datatable">
        <thead>
            <tr>
                <th width="60">#</th>
                <th width="220">Nama Penulis</th>
                <th>Biografi (Pembeda)</th>
                <th width="100" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($authors as $idx => $author)
            <tr>
                <td class="text-muted">{{ $authors->firstItem() + $idx }}</td>
                <td class="fw-medium">{{ $author->nama_penulis }}</td>
                <td class="text-muted small">{{ $author->biografi ?: '-' }}</td>
                <td>
                    <div class="d-flex justify-content-end gap-1">
                        <button type="button"
                            class="btn btn-action btn-ghost-warn btn-edit-author"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditAuthor"
                            data-url="{{ route('authors.update', $author) }}"
                            data-nama="{{ $author->nama_penulis }}"
                            data-biografi="{{ $author->biografi }}"
                            title="Edit penulis">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('authors.destroy', $author) }}"
                            method="POST"
                            class="form-delete"
                            data-label="Penulis"
                            data-name="{{ $author->nama_penulis }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus penulis">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-4">Belum ada data penulis.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $authors->withQueryString()->links() }}</div>

{{-- Modal Tambah Penulis --}}
<div class="modal fade" id="modalCreateAuthor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Penulis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('authors.store') }}" method="POST" novalidate data-inline-validate="true">
                @csrf
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Nama Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="nama_penulis" data-label="Nama Penulis" class="form-control" placeholder="Masukkan nama penulis..." required autofocus>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Biografi (Pembeda) <span class="text-danger">*</span></label>
                        <textarea name="biografi" data-label="Biografi" rows="3" class="form-control" placeholder="Contoh: Dosen Matematika asal Bandung, penulis buku kalkulus." required></textarea>
                        <small class="text-muted">Isi latar belakang, asal daerah, atau bidang karya untuk membedakan jika ada nama yang sama.</small>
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

{{-- Modal Edit Penulis --}}
<div class="modal fade" id="modalEditAuthor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Penulis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditAuthor" method="POST" novalidate data-inline-validate="true">
                @csrf
                @method('PUT')
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Nama Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="nama_penulis" id="editAuthorNama" data-label="Nama Penulis" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Biografi (Pembeda) <span class="text-danger">*</span></label>
                        <textarea name="biografi" id="editAuthorBiografi" data-label="Biografi" rows="3" class="form-control" required></textarea>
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
        const form = document.getElementById('formEditAuthor');
        const namaInput = document.getElementById('editAuthorNama');
        const biografiInput = document.getElementById('editAuthorBiografi');

        document.querySelectorAll('.btn-edit-author').forEach(function(btn) {
            btn.addEventListener('click', function() {
                form.action = btn.dataset.url;
                namaInput.value = btn.dataset.nama || '';
                biografiInput.value = btn.dataset.biografi || '';
            });
        });
    });
</script>
@endpush
@endsection
