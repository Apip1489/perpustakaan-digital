@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('header', 'Edit Data Anggota - ' . $member->nomor_kartu_anggota)

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('members.update', $member) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $member->user->nama) }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status Akun <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="active" @selected(old('status', $member->user->status) === 'active')>active</option>
                        <option value="inactive" @selected(old('status', $member->user->status) === 'inactive')>inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Limit Pinjam Buku <span class="text-danger">*</span></label>
                    <input type="number" name="limit_pinjam_buku" min="0" value="{{ old('limit_pinjam_buku', $member->limit_pinjam_buku) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" @selected(old('jenis_kelamin', $member->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                        <option value="P" @selected(old('jenis_kelamin', $member->jenis_kelamin) === 'P')>Perempuan (P)</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $member->no_telepon) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="alamt" rows="3" class="form-control" required>{{ old('alamt', $member->alamt) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui Anggota</button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection