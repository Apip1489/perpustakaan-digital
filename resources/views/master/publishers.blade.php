@extends('layouts.app')
@section('title', 'Data Penerbit')
@section('header', 'Penerbit')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreatePublisher">
        <i class="bi bi-plus-lg"></i><span>Tambah Penerbit</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <table class="table table-hover align-middle mb-0 datatable">
        <thead>
            <tr>
                <th width="60">#</th>
                <th>Nama Penerbit</th>
                <th width="100" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($publishers as $idx => $publisher)
            <tr>
                <td class="text-muted">{{ $publishers->firstItem() + $idx }}</td>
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
                        <form action="{{ route('publishers.destroy', $publisher) }}" method="POST" onsubmit="return confirm('Hapus penerbit ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus penerbit">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data penerbit.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $publishers->links() }}</div>

{{-- Modal Tambah Penerbit --}}
<div class="modal fade" id="modalCreatePublisher" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Penerbit</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('publishers.store') }}" method="POST" novalidate>
                @csrf
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Penerbit <span class="text-danger">*</span></label>
                    <input type="text" name="nama_penerbit" class="form-control" placeholder="Masukkan nama penerbit..." required>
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
            <form id="formEditPublisher" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Penerbit</label>
                    <input type="text" name="nama_penerbit" id="editPublisherNama" class="form-control" required>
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
    const form = document.getElementById('formEditPublisher');
    const namaInput = document.getElementById('editPublisherNama');

    document.querySelectorAll('.btn-edit-publisher').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action = btn.dataset.url;
            namaInput.value = btn.dataset.nama || '';
        });
    });
});
</script>
@endpush
