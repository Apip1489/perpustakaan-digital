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
                <th>Nama Penulis</th>
                <th width="100" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($authors as $idx => $author)
            <tr>
                <td class="text-muted">{{ $authors->firstItem() + $idx }}</td>
                <td class="fw-medium">{{ $author->nama_penulis }}</td>
                <td>
                    <div class="d-flex justify-content-end gap-1">
                        <button type="button"
                            class="btn btn-action btn-ghost-warn btn-edit-author"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditAuthor"
                            data-url="{{ route('authors.update', $author) }}"
                            data-nama="{{ $author->nama_penulis }}"
                            title="Edit penulis">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Hapus penulis ini?')">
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
                <td colspan="3" class="text-center text-muted py-4">Belum ada data penulis.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Tambah Penulis --}}
<div class="modal fade" id="modalCreateAuthor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Penulis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('authors.store') }}" method="POST" novalidate>
                @csrf
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Penulis <span class="text-danger">*</span></label>
                    <input type="text" name="nama_penulis" class="form-control" placeholder="Masukkan nama penulis..." required autofocus>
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

<div class="modal fade" id="modalEditAuthor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Penulis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditAuthor" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Penulis</label>
                    <input type="text" name="nama_penulis" id="editAuthorNama" class="form-control" required>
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
        document.querySelectorAll('.btn-edit-author').forEach(btn => {
            btn.addEventListener('click', () => {
                form.action = btn.dataset.url;
                namaInput.value = btn.dataset.nama || '';
            });
        });
    });
</script>
@endpush

@endsection