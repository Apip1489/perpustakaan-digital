@extends('layouts.app')
@section('title', 'Login - Perpustakaan Digital')
@section('header', 'Masuk ke Sistem')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <hr>
                <small class="text-muted d-block">
                    Akun Seeder (Password: <code>password123</code>):<br>
                    • Admin: <code>admin@perpus.test</code><br>
                    • Petugas: <code>petugas@perpus.test</code><br>
                    • Anggota: <code>anggota@perpus.test</code>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection