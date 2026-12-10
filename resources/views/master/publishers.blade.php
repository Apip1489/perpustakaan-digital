@extends('layouts.app')
@section('title', 'Data Penerbit')
@section('header', 'Penerbit')

@section('content')
<div class="panel p-3 mb-3">
    <form action="{{ route('publishers.store') }}" method="POST" class="d-flex gap-2">
        @csrf
        <input type="text" name="nama_penerbit" class="form-control" placeholder="Tambah nama penerbit baru..." required>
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
                <th>Nama Penerbit</th>
                <th width="100" class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($publishers as $idx => $publisher)
            <tr>
                <td class="text-muted">{{ $publishers->firstItem() + $idx }}</td>
                <td>
                    <form id="update-pub-{{ $publisher->id }}" action="{{ route('publishers.update', $publisher) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama_penerbit" value="{{ $publisher->nama_penerbit }}" class="form-control" style="height:32px;" required>
                    </form>
                </td>
                <td>
                    <div class="d-flex justify-content-end gap-1">
                        <button type="submit" form="update-pub-{{ $publisher->id }}" class="btn btn-action btn-ghost-warn" title="Simpan perubahan">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <form action="{{ route('publishers.destroy', $publisher) }}"
                            method="POST"
                            class="form-delete"
                            data-label="Data Penerbit"
                            data-name="{{ $publisher->nama_penerbit }}">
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
            <tr>
                <td colspan="3" class="text-center text-muted py-4">Belum ada data penerbit.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $publishers->links() }}</div>
@endsection