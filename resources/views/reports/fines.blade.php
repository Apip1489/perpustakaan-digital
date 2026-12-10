<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #1e293b; color: #cbd5e1; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 10px 16px; display: block; border-radius: 6px; margin-bottom: 4px; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .sidebar-heading { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; padding: 12px 16px 4px; }

        @media print {
            body { background-color: #fff !important; }
            .sidebar,
            .btn,
            form,
            .alert,
            main > div.d-flex > div:last-child {
                display: none !important;
            }
            main {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        @auth
        <nav class="col-md-3 col-lg-2 d-md-block sidebar py-3">
            <h5 class="px-3 text-white mb-3"><i class="bi bi-book-half me-2"></i>PerpusDigital</h5>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                <i class="bi bi-search me-2"></i>Katalog Buku
            </a>

            @if(auth()->user()->hasRole(['Admin', 'Petugas']))
                <div class="sidebar-heading">Master Data</div>
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Buku</a>
                <a href="{{ route('authors.index') }}" class="{{ request()->routeIs('authors.*') ? 'active' : '' }}">Penulis</a>
                <a href="{{ route('publishers.index') }}" class="{{ request()->routeIs('publishers.*') ? 'active' : '' }}">Penerbit</a>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a>
                <a href="{{ route('shelves.index') }}" class="{{ request()->routeIs('shelves.*') ? 'active' : '' }}">Rak Buku</a>
                <a href="{{ route('copies.index') }}" class="{{ request()->routeIs('copies.*') ? 'active' : '' }}">Eksemplar</a>
                <a href="{{ route('ebooks.index') }}" class="{{ request()->routeIs('ebooks.*') ? 'active' : '' }}">E-Book</a>

                <div class="sidebar-heading">Sirkulasi & Anggota</div>
                <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') ? 'active' : '' }}">Data Anggota</a>
                <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">Peminjaman</a>
                <a href="{{ route('returns.index') }}" class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">Pengembalian</a>
                <a href="{{ route('fines.index') }}" class="{{ request()->routeIs('fines.*') ? 'active' : '' }}">Denda</a>

                <div class="sidebar-heading">Laporan</div>
                <a href="{{ route('reports.books') }}">Laporan Buku</a>
                <a href="{{ route('reports.loans') }}">Laporan Pinjam</a>
                <a href="{{ route('reports.returns') }}">Laporan Kembali</a>
                <a href="{{ route('reports.fines') }}">Laporan Denda</a>
            @endif

            @if(auth()->user()->hasRole('Admin'))
                <div class="sidebar-heading">Administrasi</div>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">Data Pengguna</a>
            @endif

            @if(auth()->user()->hasRole('Anggota'))
                <div class="sidebar-heading">Anggota</div>
                <a href="{{ route('member.loans') }}" class="{{ request()->routeIs('member.loans') ? 'active' : '' }}">Riwayat Peminjaman</a>
            @endif
        </nav>
        @endauth

        <main class="@auth col-md-9 ms-sm-auto col-lg-10 px-md-4 @else col-12 container @endauth py-3">
            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                <h4 class="mb-0">@yield('header', 'Perpustakaan Digital')</h4>
                <div>
                    @auth
                        <span class="me-3 text-muted small">
                            {{ auth()->user()->nama }} ({{ auth()->user()->role->role }})
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login Sistem</a>
                    @endauth
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>