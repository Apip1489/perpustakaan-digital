<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #f8f7f4;
            --surface: #ffffff;
            --ink: #18181b;
            --muted: #71717a;
            --border-subtle: #e4e4e7;
            --accent: #14532d;
            --accent-hover: #166534;
            --accent-soft: #dcfce7;
            --accent-teal: #0f766e;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--ink);
            font-size: 0.925rem;
        }

        /* Sidebar Konsisten & Sticky */
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            max-height: 100vh;
            overflow-y: auto;
            background: #18181b;
            color: #a1a1aa;
            border-right: 1px solid #27272a;
            scrollbar-width: thin;
            scrollbar-color: #3f3f46 transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #3f3f46;
            border-radius: 999px;
        }

        .sidebar-brand {
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #fafafa;
            padding: 0.5rem 0.85rem 1.25rem;
            border-bottom: 1px solid #27272a;
            margin-bottom: 0.75rem;
            position: sticky;
            top: 0;
            background: #18181b;
            z-index: 2;
        }

        .sidebar a {
            color: #a1a1aa;
            text-decoration: none;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 6px;
            margin-bottom: 2px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar a i {
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar a:hover {
            background: #27272a;
            color: #fafafa;
        }

        .sidebar a.active {
            background: var(--accent);
            color: #ffffff;
        }

        .sidebar-heading {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #71717a;
            padding: 14px 12px 4px;
        }

        /* Topbar Brand & Role Indicator */
        .brand-trigger {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: var(--ink);
            padding: 0.25rem 0.55rem 0.25rem 0.25rem;
            border-radius: 8px;
            transition: background-color 0.15s ease;
        }

        .brand-trigger:hover {
            background-color: #eef6f0;
            color: var(--ink);
        }

        .brand-logo-box {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: var(--accent);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            box-shadow: 0 2px 0 #0d381e;
        }

        .brand-text-wrap {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-name {
            font-size: 0.92rem;
            font-weight: 700;
        }

        .page-sub-header {
            font-size: 0.76rem;
            color: var(--muted);
        }

        .role-badge-active {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            background-color: #f0fdf4;
            color: var(--accent);
            border: 1px solid #bbf7d0;
        }

        .role-chip {
            padding: 0.12rem 0.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            background-color: var(--accent-teal);
            color: #ffffff;
        }

        /* Surface & Table */
        .panel {
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
        }

        .table> :not(caption)>*>* {
            padding: 0.7rem 0.85rem;
            border-bottom-color: var(--border-subtle);
        }

        .table thead th {
            background-color: #fafaf9;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            border-bottom: 1px solid var(--border-subtle);
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-color: var(--border-subtle);
            border-radius: 6px;
            font-size: 0.875rem;
            height: 38px;
        }

        textarea.form-control,
        select[multiple].form-select {
            height: auto;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(20, 83, 45, 0.12);
        }

        /* Tombol Konsisten */
        .btn-std {
            height: 38px;
            padding: 0 14px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            flex-shrink: 0;
        }

        .btn-brand {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn-brand:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #fff;
        }

        .btn-ghost {
            background: #fff;
            border: 1px solid var(--border-subtle);
            color: var(--ink);
        }

        .btn-ghost:hover {
            background: #f4f4f5;
            border-color: #d4d4d8;
            color: var(--ink);
        }

        .btn-ghost-danger {
            background: #fff;
            border: 1px solid var(--border-subtle);
            color: #dc2626;
        }

        .btn-ghost-danger:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .btn-ghost-warn {
            background: #fff;
            border: 1px solid var(--border-subtle);
            color: #b45309;
        }

        .btn-ghost-warn:hover {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        /* Status Pill Minimalis */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid var(--border-subtle);
            background: #fafaf9;
            color: var(--ink);
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        @media print {
            body {
                background-color: #fff !important;
            }

            .sidebar,
            .btn,
            .btn-std,
            .btn-action,
            form,
            .alert,
            .topbar-actions,
            .dataTables_length,
            .dataTables_filter,
            .dataTables_info,
            .dataTables_paginate {
                display: none !important;
            }

            main {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .panel {
                border: none !important;
            }
        }

        /* Wrapper & Toolbar DataTables */
        div.dataTables_wrapper .row:first-child,
        div.dataTables_wrapper .row:last-child {
            align-items: center;
            padding: 0.75rem 1rem;
            margin: 0;
            gap: 0.5rem 0;
        }

        div.dataTables_wrapper div.dataTables_length label,
        div.dataTables_wrapper div.dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0;
            font-size: 0.85rem;
            color: var(--muted);
            font-weight: 500;
        }

        div.dataTables_wrapper div.dataTables_length select {
            width: auto;
            height: 34px;
            padding: 0 1.75rem 0 0.65rem;
            border-color: var(--border-subtle);
            border-radius: 6px;
            color: var(--ink);
            background-color: var(--surface);
            font-size: 0.85rem;
        }

        div.dataTables_wrapper div.dataTables_filter {
            text-align: right;
        }

        div.dataTables_wrapper div.dataTables_filter input {
            width: 220px;
            max-width: 100%;
            height: 34px;
            padding: 0 10px;
            margin-left: 0 !important;
            border: 1px solid var(--border-subtle);
            border-radius: 6px;
            color: var(--ink);
            background-color: var(--surface);
            font-size: 0.85rem;
        }

        div.dataTables_wrapper div.dataTables_filter input:focus,
        div.dataTables_wrapper div.dataTables_length select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(20, 83, 45, 0.12);
        }

        div.dataTables_wrapper div.dataTables_info {
            padding: 0 !important;
            font-size: 0.825rem;
            color: var(--muted);
        }

        div.dataTables_wrapper div.dataTables_paginate {
            padding: 0 !important;
        }

        div.dataTables_wrapper ul.pagination {
            gap: 4px;
            margin: 0;
        }

        div.dataTables_wrapper .page-item .page-link {
            border-radius: 6px;
            color: var(--ink);
            border-color: var(--border-subtle);
            font-size: 0.825rem;
            padding: 0.35rem 0.65rem;
        }

        div.dataTables_wrapper .page-item.active .page-link {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        div.dataTables_wrapper .page-item:not(.active) .page-link:hover {
            color: var(--accent);
            background-color: #f4f4f5;
        }

        /* Rapikan header & isi tabel */
        .table thead th {
            white-space: nowrap;
            vertical-align: middle;
        }

        .table tbody td {
            vertical-align: middle;
        }

        @media (max-width: 767.98px) {

            div.dataTables_wrapper div.dataTables_filter,
            div.dataTables_wrapper div.dataTables_paginate {
                text-align: left !important;
                justify-content: flex-start !important;
            }

            div.dataTables_wrapper div.dataTables_filter input {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row align-items-start">
            @auth
            <nav id="mainSidebar" class="col-md-3 col-lg-2 d-md-block sidebar py-3 px-2">
                <div class="sidebar-brand d-flex align-items-center gap-2">
                    <i class="bi bi-journal-bookmark-fill text-success"></i>
                    <span>PerpusDigital</span>
                </div>

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                    <i class="bi bi-compass"></i><span>Katalog Buku</span>
                </a>

                @if(auth()->user()->hasRole(['Admin', 'Petugas']))
                <div class="sidebar-heading">Koleksi & Master</div>
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}"><i class="bi bi-book"></i><span>Data Buku</span></a>
                <a href="{{ route('authors.index') }}" class="{{ request()->routeIs('authors.*') ? 'active' : '' }}"><i class="bi bi-pen"></i><span>Penulis</span></a>
                <a href="{{ route('publishers.index') }}" class="{{ request()->routeIs('publishers.*') ? 'active' : '' }}"><i class="bi bi-building"></i><span>Penerbit</span></a>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}"><i class="bi bi-tag"></i><span>Kategori</span></a>
                <a href="{{ route('shelves.index') }}" class="{{ request()->routeIs('shelves.*') ? 'active' : '' }}"><i class="bi bi-bookshelf"></i><span>Rak Buku</span></a>
                <a href="{{ route('ebooks.index') }}" class="{{ request()->routeIs('ebooks.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-pdf"></i><span>E-Book</span></a>

                <div class="sidebar-heading">Sirkulasi</div>

                @if(auth()->user()->hasRole('Admin'))
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i><span>Data Petugas</span></a>
                @endif
                <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Anggota</span></a>
                <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'active' : '' }}"><i class="bi bi-arrow-up-right-square"></i><span>Peminjaman</span></a>
                <a href="{{ route('returns.index') }}" class="{{ request()->routeIs('returns.*') ? 'active' : '' }}"><i class="bi bi-arrow-down-left-square"></i><span>Pengembalian</span></a>
                <a href="{{ route('fines.index') }}" class="{{ request()->routeIs('fines.*') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i><span>Denda</span></a>

                <div class="sidebar-heading">Laporan</div>
                <a href="{{ route('reports.books') }}" class="{{ request()->routeIs('reports.books') ? 'active' : '' }}"><i class="bi bi-file-text"></i><span>Laporan Buku</span></a>
                <a href="{{ route('reports.loans') }}" class="{{ request()->routeIs('reports.loans') ? 'active' : '' }}"><i class="bi bi-file-text"></i><span>Laporan Pinjam</span></a>
                <a href="{{ route('reports.returns') }}" class="{{ request()->routeIs('reports.returns') ? 'active' : '' }}"><i class="bi bi-file-text"></i><span>Laporan Kembali</span></a>
                <a href="{{ route('reports.fines') }}" class="{{ request()->routeIs('reports.fines') ? 'active' : '' }}"><i class="bi bi-file-text"></i><span>Laporan Denda</span></a>
                @endif


                @if(auth()->user()->hasRole('Anggota'))
                <div class="sidebar-heading">Aktivitas Saya</div>
                <a href="{{ route('member.loans') }}" class="{{ request()->routeIs('member.loans') ? 'active' : '' }}"><i class="bi bi-clock-history"></i><span>Riwayat Pinjam</span></a>
                @endif
            </nav>
            @endauth

            <main class="@auth col-md-9 ms-sm-auto col-lg-10 px-md-4 @else col-12 container @endauth py-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 mb-4 border-bottom">
                    <div>
                        <a href="{{ route('dashboard') }}" class="brand-trigger" title="Kembali ke Dashboard">
                            <span class="brand-logo-box">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </span>
                            <span class="brand-text-wrap">
                                <span class="brand-name">Perpustakaan Digital</span>
                                <span class="page-sub-header">@yield('header', 'Perpustakaan Digital')</span>
                            </span>
                        </a>
                    </div>
                    <div class="topbar-actions d-flex align-items-center gap-2">
                        @auth
                        @php
                        $activeRole = auth()->user()->role->role ?? 'Anggota';
                        @endphp
                        <span class="role-badge-active" title="Role yang sedang digunakan">
                            <span class="status-dot bg-success"></span>
                            <span>{{ auth()->user()->nama }}</span>
                            <span class="role-chip">
                                <i class="bi bi-shield-check me-1"></i>{{ $activeRole }}
                            </span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-action btn-ghost-danger" title="Keluar dari sistem">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                        @else
                        <span class="status-pill text-secondary">Tamu</span>
                        <a href="{{ route('login') }}" class="btn btn-std btn-brand">Masuk</a>
                        @endauth
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success border-0 py-2 px-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</span>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger border-0 py-2 px-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}</span>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('warning'))
                <div class="alert alert-warning border-0 py-2 px-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}</span>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger border-0 py-2 px-3">
                    <ul class="mb-0 ps-3">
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

    <!-- jQuery, DataTables, Bootstrap & SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function setFormSubmittingState(form, isSubmitting) {
            if (!form) return;

            if (isSubmitting) {
                form.dataset.submitting = 'true';
            } else {
                delete form.dataset.submitting;
                delete form.dataset.swalPending;
            }

            const buttons = new Set(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
            if (form.id) {
                document.querySelectorAll(`button[type="submit"][form="${form.id}"], input[type="submit"][form="${form.id}"]`)
                    .forEach(btn => buttons.add(btn));
            }

            buttons.forEach(btn => {
                if (isSubmitting) {
                    if (btn.dataset.originalHtml === undefined && btn.tagName === 'BUTTON') {
                        btn.dataset.originalHtml = btn.innerHTML;
                    }
                    btn.disabled = true;
                    btn.classList.add('disabled');
                } else {
                    btn.disabled = false;
                    btn.classList.remove('disabled');
                    if (btn.dataset.originalHtml !== undefined && btn.tagName === 'BUTTON') {
                        btn.innerHTML = btn.dataset.originalHtml;
                    }
                }
            });
        }

        function getFieldLabel(field) {
            if (field.dataset && field.dataset.label) {
                return field.dataset.label.trim();
            }

            const container = field.closest('.mb-3, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-8, .col-md-12, .col-12, div');
            const label = container ? container.querySelector('label.form-label, label') : null;
            if (label) {
                return label.textContent.replace('*', '').trim();
            }

            return field.getAttribute('name') || 'Kolom';
        }

        function isFieldEmpty(field) {
            if (field.disabled) return false;

            if (field.tagName === 'SELECT' && field.multiple) {
                return Array.from(field.selectedOptions).length === 0;
            }

            if (field.type === 'checkbox' || field.type === 'radio') {
                const form = field.form || document;
                const group = form.querySelectorAll(`[name="${CSS.escape(field.name)}"]`);
                if (group.length > 1) {
                    return !Array.from(group).some(el => el.checked);
                }
                return !field.checked;
            }

            if (field.type === 'file') {
                return !field.files || field.files.length === 0;
            }

            return String(field.value ?? '').trim() === '';
        }

        function shouldUseInlineValidation(form) {
            return Boolean(
                form.closest('.modal') ||
                form.hasAttribute('novalidate') ||
                form.matches('[data-inline-validate="true"]')
            );
        }

        function showInlineError(field, message) {
            field.classList.add('is-invalid');
            const parent = field.parentElement;
            if (!parent) return;

            let errorEl = parent.querySelector('.inline-error-msg');
            if (!errorEl) {
                errorEl = document.createElement('div');
                errorEl.className = 'invalid-feedback d-block inline-error-msg small mt-1';
                field.insertAdjacentElement('afterend', errorEl);
            }
            errorEl.textContent = message;
        }

        function removeInlineError(field) {
            field.classList.remove('is-invalid');
            const parent = field.parentElement;
            if (!parent) return;

            const errorEl = parent.querySelector('.inline-error-msg');
            if (errorEl) errorEl.remove();
        }

        function clearInlineValidation(form) {
            if (!form) return;
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.inline-error-msg').forEach(el => el.remove());
        }

        function validateFormInline(form) {
            const fields = Array.from(form.querySelectorAll('[required], [data-required="true"]'));
            let firstInvalid = null;
            let isValid = true;

            fields.forEach(field => {
                if (field.offsetParent === null && field.type !== 'hidden') {
                    removeInlineError(field);
                    return;
                }

                if (isFieldEmpty(field)) {
                    const labelText = getFieldLabel(field);
                    showInlineError(field, `${labelText} wajib diisi.`);
                    if (!firstInvalid) {
                        firstInvalid = field;
                    }
                    isValid = false;
                } else {
                    removeInlineError(field);
                }
            });

            if (!isValid && firstInvalid && typeof firstInvalid.focus === 'function') {
                firstInvalid.focus();
            }

            return isValid;
        }

        $(function() {
            $('.datatable').each(function() {
                if (!$.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable({
                        responsive: true,
                        pageLength: 10,
                        lengthMenu: [
                            [10, 25, 50, 100, -1],
                            [10, 25, 50, 100, 'Semua']
                        ],
                        dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                            "<'row'<'col-sm-12 table-responsive'tr>>" +
                            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-md-end'p>>",
                        columnDefs: [{
                            orderable: false,
                            targets: -1
                        }],
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json',
                            searchPlaceholder: 'Cari data...'
                        }
                    });
                }
            });

            // Nonaktifkan tooltip bawaan browser pada form modal agar error tampil inline di bawah input
            $('.modal form').each(function() {
                this.setAttribute('novalidate', 'novalidate');
            });

            // Bersihkan onsubmit="return confirm(...)" lama agar tidak memunculkan pop-up Chrome
            $('form').each(function() {
                const hasDeleteMethod = $(this).find('input[name="_method"][value="DELETE"]').length > 0;
                const isDeleteForm = $(this).hasClass('form-delete') || $(this).is('[data-confirm-delete]') || hasDeleteMethod;

                if (isDeleteForm) {
                    this.removeAttribute('onsubmit');
                    $(this).addClass('form-delete');
                }
            });

            // Cegah double-submit & tampilkan pesan error inline di bawah setiap input wajib yang kosong
            $(document).on('submit', 'form:not(.form-delete):not([data-confirm-delete])', function(e) {
                const form = this;

                if (form.dataset.submitting === 'true') {
                    e.preventDefault();
                    return false;
                }

                if (shouldUseInlineValidation(form)) {
                    if (!validateFormInline(form)) {
                        e.preventDefault();
                        return false;
                    }
                } else if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return true;
                }

                setFormSubmittingState(form, true);
            });

            // Hapus error inline begitu pengguna mulai mengisi/mengubah field
            $(document).on('input change', '.is-invalid', function() {
                if (!isFieldEmpty(this)) {
                    removeInlineError(this);
                }
            });

            // Bersihkan error inline saat modal ditutup
            $(document).on('hidden.bs.modal', '.modal', function() {
                this.querySelectorAll('form').forEach(form => clearInlineValidation(form));
            });

            // Konfirmasi hapus global menggunakan SweetAlert2 dengan jenis & nama data
            $(document).on('submit', 'form.form-delete, form[data-confirm-delete]', function(e) {
                if (this.dataset.submitting === 'true') {
                    e.preventDefault();
                    return false;
                }

                if (this.dataset.swalConfirmed === 'true') {
                    this.dataset.swalConfirmed = 'false';
                    setFormSubmittingState(this, true);
                    return true;
                }

                e.preventDefault();
                e.stopImmediatePropagation();

                const form = this;
                form.dataset.swalPending = 'true';
                const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');

                const rawName =
                    form.getAttribute('data-name') ||
                    (submitBtn ? submitBtn.getAttribute('data-name') : '') ||
                    form.getAttribute('data-confirm-delete') ||
                    '';

                const rawLabel =
                    form.getAttribute('data-label') ||
                    (submitBtn ? submitBtn.getAttribute('data-label') : '') ||
                    'Data';

                const rawTitle =
                    form.getAttribute('data-title') ||
                    (submitBtn ? submitBtn.getAttribute('data-title') : '') ||
                    (rawLabel !== 'Data' ? `Hapus ${rawLabel}?` : 'Yakin ingin menghapus?');

                const cleanName = String(rawName).trim();
                const cleanLabel = String(rawLabel).trim() || 'Data';
                const cleanTitle = String(rawTitle).trim();

                const escapeHtml = (str) => str
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');

                const messageHtml = cleanName ?
                    `${escapeHtml(cleanLabel)} <strong>${escapeHtml(cleanName)}</strong> akan dihapus permanen.` :
                    `${escapeHtml(cleanLabel)} yang dipilih akan dihapus permanen.`;

                Swal.fire({
                    title: cleanTitle,
                    html: messageHtml,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#71717a',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.swalConfirmed = 'true';
                        setFormSubmittingState(form, true);
                        form.submit();
                    } else {
                        setFormSubmittingState(form, false);
                    }
                });
            });
        });

        // Pulihkan tombol jika pengguna kembali lewat tombol Back browser
        window.addEventListener('pageshow', function() {
            document.querySelectorAll('form[data-submitting="true"], form[data-swal-pending="true"]').forEach(form => {
                setFormSubmittingState(form, false);
            });
        });
    </script>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('mainSidebar');
            if (!sidebar) return;

            const storageKey = 'perpus_sidebar_scroll';
            const savedScroll = sessionStorage.getItem(storageKey);

            if (savedScroll !== null) {
                requestAnimationFrame(() => {
                    sidebar.scrollTop = parseInt(savedScroll, 10) || 0;
                });
            }

            const saveScrollPosition = () => {
                sessionStorage.setItem(storageKey, String(sidebar.scrollTop));
            };

            sidebar.addEventListener('scroll', saveScrollPosition, {
                passive: true
            });

            sidebar.querySelectorAll('a[href]').forEach(link => {
                link.addEventListener('click', saveScrollPosition);
            });
        });
    </script>
</body>

</html>
