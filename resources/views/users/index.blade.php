@extends('layouts.app')
@section('title', 'Data Petugas')
@section('header', 'Manajemen Petugas')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreateUser">
        <i class="bi bi-plus-lg"></i><span>Tambah Petugas</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Nama Petugas</th>
                    <th>Email</th>
                    <th width="130">Status</th>
                    <th width="100" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $idx => $user)
                <tr>
                    <td class="text-muted">{{ $users->firstItem() + $idx }}</td>
                    <td class="fw-medium">{{ $user->nama }}</td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        <span class="status-pill">
                            <span class="status-dot {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }}"></span>
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="button"
                                class="btn btn-action btn-ghost-warn btn-edit-user"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditUser"
                                data-url="{{ route('users.update', $user) }}"
                                data-nama="{{ $user->nama }}"
                                data-email="{{ $user->email }}"
                                data-status="{{ $user->status }}"
                                title="Edit petugas">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun petugas ini?')">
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
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data petugas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>

{{-- Modal Tambah Petugas --}}
<div class="modal fade" id="modalCreateUser" tabindex="-1" aria-hidden="true">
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
                        <input type="text" name="nama" class="form-control" placeholder="Nama petugas..." required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="petugas@perpustakaan.id" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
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

{{-- Modal Edit Petugas --}}
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Petugas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditUser" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body vstack gap-3">
                    <div>
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" id="editUserNama" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" id="editUserEmail" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label small text-muted">Password Baru (opsional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div>
                        <label class="form-label small text-muted">Status</label>
                        <select name="status" id="editUserStatus" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formEditUser');
        document.querySelectorAll('.btn-edit-user').forEach(btn => {
            btn.addEventListener('click', () => {
                form.action = btn.dataset.url;
                document.getElementById('editUserNama').value = btn.dataset.nama || '';
                document.getElementById('editUserEmail').value = btn.dataset.email || '';
                document.getElementById('editUserStatus').value = btn.dataset.status || 'active';
            });
        });
    });
</script>
@endpush