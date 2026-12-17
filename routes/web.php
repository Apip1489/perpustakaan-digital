<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\EksemplarBukuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\RakBukuController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Katalog Publik
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Area Terautentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hak Akses Admin & Petugas
    Route::middleware(['role:Admin,Petugas'])->group(function () {
        Route::resource('books', BookController::class);
        Route::resource('authors', AuthorController::class)->except(['create', 'show', 'edit']);
        Route::resource('publishers', PublisherController::class)->except(['create', 'show', 'edit']);
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('shelves', RakBukuController::class)->except(['create', 'show', 'edit']);
        Route::resource('copies', EksemplarBukuController::class)->except(['show', 'edit']);
        Route::resource('ebooks', EbookController::class)->only(['index', 'create', 'store', 'destroy']);

        Route::resource('members', MemberController::class);
        Route::resource('loans', PeminjamanController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('returns', PengembalianController::class)->only(['index', 'create', 'store']);

        Route::get('/fines', [DendaController::class, 'index'])->name('fines.index');
        Route::post('/fines/{fine}/payments', [DendaController::class, 'pay'])->name('fines.pay');

        // Laporan
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/books', [ReportController::class, 'books'])->name('books');
            Route::get('/loans', [ReportController::class, 'loans'])->name('loans');
            Route::get('/returns', [ReportController::class, 'returns'])->name('returns');
            Route::get('/fines', [ReportController::class, 'fines'])->name('fines');
        });

        // Halaman Eksemplar per Buku (seperti halaman show)
        Route::get('/books/{book}/copies', [EksemplarBukuController::class, 'byBook'])->name('books.copies');

        // Aksi Bulk & CRUD Eksemplar
        Route::post('/copies/bulk-store', [EksemplarBukuController::class, 'bulkStore'])->name('copies.bulk-store');
        Route::put('/copies/bulk-update', [EksemplarBukuController::class, 'bulkUpdate'])->name('copies.bulk-update');
        Route::delete('/copies/bulk-destroy', [EksemplarBukuController::class, 'bulkDestroy'])->name('copies.bulk-destroy');
        Route::resource('copies', EksemplarBukuController::class)->only(['store', 'update', 'destroy']);
    });

    // Hak Akses Khusus Admin
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
    });

    // Hak Akses Anggota
    Route::middleware(['role:Anggota'])->group(function () {
        Route::get('/riwayat-peminjaman', [RiwayatController::class, 'index'])->name('member.loans');
    });
});
