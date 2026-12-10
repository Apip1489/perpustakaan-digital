<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function books()
    {
        $books = Book::with(['publisher', 'authors', 'categories'])->withCount('copies')->get();
        return view('reports.books', compact('books'));
    }

    public function loans(Request $request)
    {
        $loans = Peminjaman::with(['user', 'book'])
            ->when($request->start_date, fn($q, $d) => $q->whereDate('tgl_pinjam', '>=', $d))
            ->when($request->end_date, fn($q, $d) => $q->whereDate('tgl_pinjam', '<=', $d))
            ->latest()
            ->get();

        return view('reports.loans', compact('loans'));
    }

    public function returns(Request $request)
    {
        $returns = Pengembalian::with(['loan.user', 'loan.book', 'officer', 'details'])
            ->when($request->start_date, fn($q, $d) => $q->whereDate('waktu_pengembalian', '>=', $d))
            ->when($request->end_date, fn($q, $d) => $q->whereDate('waktu_pengembalian', '<=', $d))
            ->latest()
            ->get();

        return view('reports.returns', compact('returns'));
    }

    public function fines(Request $request)
    {
        $fines = Denda::with(['returnDetail.loanDetail.loan.user'])
            ->when($request->status, fn($q, $s) => $q->where('status_pembayaran', $s))
            ->get();

        return view('reports.fines', compact('fines'));
    }
}