@extends('layouts.app')
@section('title', 'Login - Perpustakaan Digital')
@section('header', '') {{-- Dikosongkan agar fokus ke card login yang bersih --}}

@section('content')
<style>
    .login-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    .login-header-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.75rem;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        border-color: #0d6efd;
    }
    .btn-login {
        border-radius: 0.5rem;
        padding: 0.65rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.2s ease-in-out;
    }
    .btn-login:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
    }
</style>

<div class="container login-wrapper">
    <div class="col-12 col-sm-9 col-md-6 col-lg-4">
        <div class="card login-card">
            <div class="card-body p-4 p-md-5">
                
                <!-- Header / Logo -->
                <div class="text-center mb-4">
                    <div class="login-header-icon">
                        <i class="bi bi-book-half"></i> <!-- Butuh Bootstrap Icons -->
                    </div>
                    <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
                    <p class="text-muted small">Silakan masuk ke Perpustakaan Digital</p>
                </div>

                <!-- Alert Error jika login gagal -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Form Login -->
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <!-- Input Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                                   class="form-control bg-light border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                   placeholder="nama@email.com" required autofocus>
                        </div>
                    </div>

                    <!-- Input Password dengan Toggle Eye -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label small fw-semibold text-secondary mb-1">Password</label>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" id="password" name="password" 
                                   class="form-control bg-light border-start-0 border-end-0 ps-0" 
                                   placeholder="••••••••" required>
                            <button class="btn btn-light border border-start-0 text-muted" type="button" id="togglePassword">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                        Masuk ke Sistem
                    </button>
                </form>

                <!-- Footer Card -->
                <div class="text-center mt-3">
                    <small class="text-muted">&copy; {{ date('Y') }} Perpustakaan Digital</small>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Script untuk Show/Hide Password -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Ganti ikon mata
            eyeIcon.classList.toggle('bi-eye');
            eyeIcon.classList.toggle('bi-eye-slash');
        });
    });
</script>
@endsection