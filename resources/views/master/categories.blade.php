@extends('layouts.app')
@section('title', 'Data Kategori')
@section('header', 'Kategori Buku')

@section('content')
<div class="panel p-3 mb-3">
    <form action="{{ route('categories.store') }}" method="POST" class="d-flex gap-2">
        @csrf
        <input type="text" name="nama_kategori" class="form-control" placeholder="Tambah nama kategori baru..." required>
        <button type="submit" class="btn btn-std btn-brand">
            <i class="bi bi-plus-lg"></i><span>Tambah</span>
        </button>
    </form>
</div>

<div class="panel overflow-hidden">
    <table class="table table-hover align-middle mb-0">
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
                        <form action="{{ route('categories.destroy', $category) }}"
                            method="POST"
                            class="form-delete"
                            data-label="Data Kategori"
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
            <tr>
                <td colspan="3" class="text-center text-muted py-4">Belum ada data kategori.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection