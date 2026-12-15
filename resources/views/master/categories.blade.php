@extends('layouts.app')
@section('title', 'Data Kategori')
@section('header', 'Kategori Buku')

@section('content')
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
                <td>
                    <form id="update-cat-{{ $category->id }}" action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama_kategori" value="{{ $category->nama_kategori }}" class="form-control" style="height:32px;" required>
                    </form>
                </td>
                <td>
                    <div class="d-flex justify-content-end gap-1">
                        <button type="submit" form="update-cat-{{ $category->id }}" class="btn btn-action btn-ghost-warn" title="Simpan perubahan">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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

<div class="modal fade" id="modalCreateCategory" tabindex="-1" aria-labelledby="modalCreateCategoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="modalCreateCategoryLabel">Tambah Kategori</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <label class="form-label small text-muted">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Masukkan nama kategori..." required>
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