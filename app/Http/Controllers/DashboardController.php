<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\EksemplarBuku;
use App\Models\Member;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('Anggota')) {
            $myLoans = Peminjaman::with(['book', 'details.copy'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('dashboard.index', compact('myLoans'));
        }

        // Otomatis tandai peminjaman aktif yang melewati batas kembali menjadi 'telat'
        Peminjaman::where('status', 'pinjam')
            ->whereDate('tgl_batas_kembali', '<', now()->toDateString())
            ->update(['status' => 'telat']);

        $stats = [
            'total_books'      => Book::count(),
            'total_copies'     => EksemplarBuku::where('kondisi', '!=', 'hilang')->count(),
            'available_copies' => EksemplarBuku::where('status', 'tersedia')->where('kondisi', 'bagus')->count(),
            'borrowed_copies'  => EksemplarBuku::where('status', 'dipinjam')->count(),
            'total_members'    => Member::count(),
            'active_loans'     => Peminjaman::whereIn('status', ['pinjam', 'telat'])->count(),
            'overdue_loans'    => Peminjaman::where('status', 'telat')->count(),
            'unpaid_fines'     => Denda::whereIn('status_pembayaran', ['belum lunas', 'sebagian'])
                                    ->selectRaw('COALESCE(SUM(jumlah_denda - jumlah_dibayar), 0) as total')
                                    ->value('total'),
        ];

        $recentLoans = Peminjaman::with(['user', 'book'])
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.index', compact('stats', 'recentLoans'));
    }
}