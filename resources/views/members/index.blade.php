@extends('layouts.app')
@section('title', 'Data Anggota')
@section('header', 'Anggota Perpustakaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:260px;" placeholder="Cari no. kartu atau nama...">
        <button type="submit" class="btn btn-std btn-ghost" title="Cari anggota">
            <i class="bi bi-search"></i>
        </button>
    </form>
    <a href="{{ route('members.create') }}" class="btn btn-std btn-brand">
        <i class="bi bi-person-plus"></i><span>Anggota Baru</span>
    </a>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Kartu</th>
                    <th>Nama & Email</th>
                    <th width="60">JK</th>
                    <th width="110">Limit</th>
                    <th>Kontak & Alamat</th>
                    <th width="110">Status</th>
                    <th width="96" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td class="font-monospace fw-semibold">{{ $member->nomor_kartu_anggota }}</td>
                    <td>
                        <div class="fw-semibold">{{ $member->user->nama ?? '-' }}</div>
                        <small class="text-muted">{{ $member->user->email ?? '-' }}</small>
                    </td>
                    <td>{{ $member->jenis_kelamin }}</td>
                    <td><span class="status-pill">{{ $member->limit_pinjam_buku }} buku</span></td>
                    <td>
                        <div>{{ $member->no_telepon }}</div>
                        <small class="text-muted">{{ $member->alamt }}</small>
                    </td>
                    <td>
                        @php $isActive = ($member->user->status ?? '') === 'active'; @endphp
                        <span class="status-pill">
                            <span class="status-dot {{ $isActive ? 'bg-success' : 'bg-danger' }}"></span>
                            {{ $member->user->status ?? '-' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-action btn-ghost-warn" title="Edit anggota">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">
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
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data anggota.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $members->withQueryString()->links() }}</div>
@endsection