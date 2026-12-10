@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('header', 'Registrasi Anggota Perpustakaan')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('members.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Password Akun <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor Kartu Anggota <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_kartu_anggota" value="{{ old('nomor_kartu_anggota') }}" class="form-control" placeholder="ANG-2026-0002" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Limit Pinjam Buku <span class="text-danger">*</span></label>
                    <input type="number" name="limit_pinjam_buku" min="0" value="{{ old('limit_pinjam_buku', 3) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                        <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="alamt" rows="3" class="form-control" required>{{ old('alamt') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Anggota</button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection