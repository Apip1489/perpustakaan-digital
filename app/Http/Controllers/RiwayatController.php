<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class RiwayatController extends Controller
{
    public function index()
    {
        $loans = Peminjaman::with(['book', 'details.copy', 'returns.details.fines'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('member.loans', compact('loans'));
    }
}