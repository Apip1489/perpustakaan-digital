@extends('layouts.app')
@section('title', 'Data Petugas')
@section('header', 'Data Petugas')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreatePetugas">
        <i class="bi bi-plus-lg"></i><span>Tambah Petugas</span>
    </button>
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

{{-- Modal Tambah Petugas --}}
<div class="modal fade" id="modalCreatePetugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Petugas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap petugas..." required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Email petugas..." required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter..." required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active">active</option>
                            <option value="inactive">inactive</option>
                        </select>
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