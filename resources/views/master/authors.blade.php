@extends('layouts.app')
@section('title', 'Data Penulis')
@section('header', 'Penulis')

@section('content')
<div class="panel p-3 mb-3">
    <form action="{{ route('authors.store') }}" method="POST" class="d-flex gap-2">
        @csrf
        <input type="text" name="nama_penulis" class="form-control" placeholder="Tambah nama penulis baru..." required>
        <button type="submit" class="btn btn-std btn-brand">
            <i class="bi bi-plus-lg"></i><span>Tambah</span>
        </button>
    </form>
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
                <td>
                    <form id="update-author-{{ $author->id }}" action="{{ route('authors.update', $author) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama_penulis" value="{{ $author->nama_penulis }}" class="form-control" style="height:32px;" required>
                    </form>
                </td>
                <td>
                    <div class="d-flex justify-content-end gap-1">
                        <button type="submit" form="update-author-{{ $author->id }}" class="btn btn-action btn-ghost-warn" title="Simpan perubahan">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <form action="{{ route('authors.destroy', $author) }}"
                            method="POST"
                            class="form-delete"
                            data-label="Data Penulis"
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
                <td colspan="3" class="text-center text-muted py-4">Belum ada data penulis.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $authors->links() }}</div>
@endsection