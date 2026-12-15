@extends('layouts.app')
@section('title', 'Data Rak Buku')
@section('header', 'Rak Buku')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreateShelf">
        <i class="bi bi-plus-lg"></i><span>Tambah Rak</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="140">Kode Rak</th>
                    <th>Nama Rak</th>
                    <th>Deskripsi Lokasi</th>
                    <th width="100">Eksemplar</th>
                    <th width="100" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shelves as $shelf)
                <tr>
                    <td>
                        <form id="update-shelf-{{ $shelf->id }}" action="{{ route('shelves.update', $shelf) }}" method="POST">
                            @csrf
                            @method('PUT')
                        </form>
                        <input type="text" form="update-shelf-{{ $shelf->id }}" name="kode_rak" value="{{ $shelf->kode_rak }}" class="form-control" style="height:32px;" required>
                    </td>
                    <td>
                        <input type="text" form="update-shelf-{{ $shelf->id }}" name="nama_rak" value="{{ $shelf->nama_rak }}" class="form-control" style="height:32px;" required>
                    </td>
                    <td>
                        <input type="text" form="update-shelf-{{ $shelf->id }}" name="deskripsi_lokasi" value="{{ $shelf->deskripsi_lokasi }}" class="form-control" style="height:32px;">
                    </td>
                    <td><span class="status-pill">{{ $shelf->copies_count }} eks</span></td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="submit" form="update-shelf-{{ $shelf->id }}" class="btn btn-action btn-ghost-warn" title="Simpan perubahan">
                                <i class="bi bi-check-lg"></i>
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
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data rak.</td></tr>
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
            <form action="{{ route('shelves.store') }}" method="POST">
                @csrf
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Kode Rak</label>
                        <input type="text" name="kode_rak" class="form-control" placeholder="Contoh: RAK-A1" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control" placeholder="Nama rak..." required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Deskripsi Lokasi</label>
                        <input type="text" name="deskripsi_lokasi" class="form-control" placeholder="Lantai / Lorong">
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