<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    public function index(Request $request)
    {
        $fines = Denda::with(['returnDetail.loanDetail.loan.user', 'returnDetail.loanDetail.copy.book'])
            ->when($request->status, fn($q, $s) => $q->where('status_pembayaran', $s))
            ->orderByDesc('id')
            ->paginate(15);

        return view('fines.index', compact('fines'));
    }

    public function pay(Request $request, Denda $fine)
    {
        $sisaTagihan = $fine->jumlah_denda - $fine->jumlah_dibayar;

        $data = $request->validate([
            'nominal_bayar' => ['required', 'numeric', 'min:1', "max:{$sisaTagihan}"],
        ]);

        $totalDibayar = $fine->jumlah_dibayar + $data['nominal_bayar'];

        if ($totalDibayar <= 0) {
            $status = 'belum lunas';
        } elseif ($totalDibayar < $fine->jumlah_denda) {
            $status = 'sebagian';
        } else {
            $status = 'lunas';
        }

        $fine->update([
            'jumlah_dibayar'    => $totalDibayar,
            'status_pembayaran' => $status,
            'tgl_pembayaran'    => now(),
        ]);

        return back()->with('success', 'Pembayaran denda berhasil dicatat.');
    }
}