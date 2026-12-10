@extends('layouts.app')
@section('title', 'Data Rak Buku')
@section('header', 'Rak Buku')

@section('content')
<div class="panel p-3 mb-3">
    <form action="{{ route('shelves.store') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-2">
            <input type="text" name="kode_rak" class="form-control" placeholder="Kode (RAK-A1)" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="nama_rak" class="form-control" placeholder="Nama rak..." required>
        </div>
        <div class="col-md-4">
            <input type="text" name="deskripsi_lokasi" class="form-control" placeholder="Lokasi (Lantai / Lorong)">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-std btn-brand">
                <i class="bi bi-plus-lg"></i><span>Tambah</span>
            </button>
        </div>
    </form>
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
                    <td>
                        <span class="status-pill">{{ $shelf->copies_count }} eks</span>
                    </td>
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
@endsection