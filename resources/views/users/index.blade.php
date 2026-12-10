@extends('layouts.app')
@section('title', 'Data Petugas')
@section('header', 'Data Petugas')

@section('content')
<div class="panel p-3 mb-3">
    <form action="{{ route('users.store') }}" method="POST" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-4">
            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap petugas..." required>
        </div>
        <div class="col-md-3">
            <input type="email" name="email" class="form-control" placeholder="Email petugas..." required>
        </div>
        <div class="col-md-3">
            <input type="password" name="password" class="form-control" placeholder="Password..." required>
        </div>
        <div class="col-md-1">
            <select name="status" class="form-select" required>
                <option value="active">active</option>
                <option value="inactive">inactive</option>
            </select>
        </div>
        <div class="col-md-1 d-grid">
            <button type="submit" class="btn btn-std btn-brand" title="Tambah petugas">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>
    </form>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Petugas</th>
                    <th>Email</th>
                    <th width="130">Status</th>
                    <th width="160">Password Baru</th>
                    <th width="150">Login Terakhir</th>
                    <th width="96" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <form id="update-user-{{ $u->id }}" action="{{ route('users.update', $u) }}" method="POST">
                            @csrf
                            @method('PUT')
                        </form>
                        <input type="text" form="update-user-{{ $u->id }}" name="nama" value="{{ $u->nama }}" class="form-control" style="height:32px;" required>
                    </td>
                    <td>
                        <input type="email" form="update-user-{{ $u->id }}" name="email" value="{{ $u->email }}" class="form-control" style="height:32px;" required>
                    </td>
                    <td>
                        <select form="update-user-{{ $u->id }}" name="status" class="form-select" style="height:32px;">
                            <option value="active" @selected($u->status === 'active')>active</option>
                            <option value="inactive" @selected($u->status === 'inactive')>inactive</option>
                        </select>
                    </td>
                    <td>
                        <input type="password" form="update-user-{{ $u->id }}" name="password" class="form-control" style="height:32px;" placeholder="Kosongkan...">
                    </td>
                    <td class="small text-muted">
                        {{ $u->last_login ? $u->last_login->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="submit" form="update-user-{{ $u->id }}" class="btn btn-action btn-ghost-warn" title="Simpan perubahan">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus akun petugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus petugas">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data petugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection