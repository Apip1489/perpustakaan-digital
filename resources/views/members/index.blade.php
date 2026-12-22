@extends('layouts.app')
@section('title', 'Data Anggota')
@section('header', 'Manajemen Anggota')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-std btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreateMember">
        <i class="bi bi-plus-lg"></i><span>Tambah Anggota</span>
    </button>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 datatable">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>No. Kartu</th>
                    <th>Nama & Email</th>
                    <th>JK & Limit</th>
                    <th>Kontak & Alamat</th>
                    <th width="120">Status</th>
                    <th width="100" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $idx => $member)
                <tr>
                    <td class="text-muted">{{ $members->firstItem() + $idx }}</td>
                    <td class="font-monospace fw-semibold">{{ $member->nomor_kartu_anggota }}</td>
                    <td>
                        <div class="fw-medium">{{ $member->user->nama ?? '-' }}</div>
                        <small class="text-muted">{{ $member->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="small">{{ $member->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                        <small class="text-muted">Limit: {{ $member->limit_pinjam_buku }} buku</small>
                    </td>
                    <td>
                        <div class="small">{{ $member->no_telepon ?: '-' }}</div>
                        <small class="text-muted">{{ $member->alamt ?: '-' }}</small>
                    </td>
                    <td>
                        @php $status = $member->user->status ?? 'active'; @endphp
                        <span class="status-pill">
                            <span class="status-dot {{ $status === 'active' ? 'bg-success' : 'bg-secondary' }}"></span>
                            {{ ucfirst($status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <button type="button"
                                class="btn btn-action btn-ghost-warn btn-edit-member"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditMember"
                                data-url="{{ route('members.update', $member) }}"
                                data-kartu="{{ $member->nomor_kartu_anggota }}"
                                data-nama="{{ $member->user->nama ?? '' }}"
                                data-email="{{ $member->user->email ?? '' }}"
                                data-jk="{{ $member->jenis_kelamin }}"
                                data-limit="{{ $member->limit_pinjam_buku }}"
                                data-telepon="{{ $member->no_telepon }}"
                                data-alamat="{{ $member->alamt }}"
                                data-status="{{ $member->user->status ?? 'active' }}"
                                title="Edit anggota">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus data anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus anggota">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data anggota.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $members->links() }}</div>

{{-- Modal Pop-up Tambah Anggota --}}
<div class="modal fade" id="modalCreateMember" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Anggota</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('members.store') }}" method="POST">
                @csrf
                <div class="modal-body row g-3" style="max-height: 72vh; overflow-y: auto;">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">No. Kartu Anggota</label>
                        <input type="text" name="nomor_kartu_anggota" class="form-control" placeholder="AGT-001" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama anggota..." required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="anggota@email.com" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">JK</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L">L</option>
                            <option value="P">P</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Limit Pinjam</label>
                        <input type="number" name="limit_pinjam_buku" min="1" value="3" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Status Akun</label>
                        <select name="status" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small text-muted">Alamat</label>
                        <input type="text" name="alamt" class="form-control" placeholder="Alamat lengkap...">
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

{{-- Modal Pop-up Edit Anggota --}}
<div class="modal fade" id="modalEditMember" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Anggota</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditMember" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body row g-3" style="max-height: 72vh; overflow-y: auto;">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">No. Kartu Anggota</label>
                        <input type="text" name="nomor_kartu_anggota" id="editMemberKartu" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" id="editMemberNama" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" id="editMemberEmail" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="editMemberJk" class="form-select" required>
                            <option value="L">L</option>
                            <option value="P">P</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Limit Pinjam</label>
                        <input type="number" name="limit_pinjam_buku" id="editMemberLimit" min="1" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">No. Telepon</label>
                        <input type="text" name="no_telepon" id="editMemberTelepon" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Status Akun</label>
                        <select name="status" id="editMemberStatus" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small text-muted">Alamat</label>
                        <input type="text" name="alamt" id="editMemberAlamat" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted">Password Baru (opsional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tetap">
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
        const form = document.getElementById('formEditMember');
        document.querySelectorAll('.btn-edit-member').forEach(btn => {
            btn.addEventListener('click', () => {
                form.action = btn.dataset.url;
                document.getElementById('editMemberKartu').value = btn.dataset.kartu || '';
                document.getElementById('editMemberNama').value = btn.dataset.nama || '';
                document.getElementById('editMemberEmail').value = btn.dataset.email || '';
                document.getElementById('editMemberJk').value = btn.dataset.jk || 'L';
                document.getElementById('editMemberLimit').value = btn.dataset.limit || 3;
                document.getElementById('editMemberTelepon').value = btn.dataset.telepon || '';
                document.getElementById('editMemberAlamat').value = btn.dataset.alamat || '';
                document.getElementById('editMemberStatus').value = btn.dataset.status || 'active';
            });
        });
    });
</script>
@endpush