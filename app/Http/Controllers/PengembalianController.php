<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\DetailPeminjaman;
use App\Models\DetailPengembalian;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengembalianController extends Controller
{
    // Tarif default keterlambatan Rp 2.000/hari per eksemplar
    const TARIF_DENDA_HARIAN = 2000;

    public function index()
    {
        $returns = Pengembalian::with(['loan.user', 'loan.book', 'officer', 'details'])
            ->latest()
            ->paginate(15);

        return view('returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $activeLoans = Peminjaman::with(['user', 'book'])
            ->whereIn('status', ['pinjam', 'telat'])
            ->latest()
            ->get();

        $selectedLoan = null;
        if ($request->filled('kode_transaksi')) {
            $selectedLoan = Peminjaman::with(['user.member', 'book', 'details.copy'])
                ->where('kode_transaksi', $request->kode_transaksi)
                ->first();
        }

        return view('returns.create', compact('activeLoans', 'selectedLoan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'peminjaman_id'                    => ['required', 'exists:peminjaman,id'],
            'items'                            => ['required', 'array', 'min:1'],
            'items.*.detail_peminjaman_id'     => ['required', 'exists:detail_peminjaman,id'],
            'items.*.selected'                 => ['nullable', 'boolean'],
            'items.*.status_penyelesaian'      => ['required', 'in:dikembalikan bagus,dikembalikan rusak,dinyatakan hilang'],
            'items.*.catatan_kondisi'          => ['nullable', 'string'],
            'items.*.denda_tambahan'           => ['nullable', 'numeric', 'min:0'],
        ]);

        $selectedItems = collect($data['items'])->filter(fn($item) => !empty($item['selected']));

        if ($selectedItems->isEmpty()) {
            return back()->withErrors(['error' => 'Pilih minimal satu eksemplar untuk diproses pengembaliannya.']);
        }

        try {
            DB::transaction(function () use ($data, $selectedItems) {
                $loan = Peminjaman::with('book')->lockForUpdate()->findOrFail($data['peminjaman_id']);

                if ($loan->status === 'selesai') {
                    throw new \Exception('Transaksi ini sudah berstatus selesai.');
                }

                $now = now();
                $kodePengembalian = 'RET-' . $now->format('Ymd') . '-' . strtoupper(Str::random(5));

                $pengembalian = Pengembalian::create([
                    'kode_pengembalian'  => $kodePengembalian,
                    'id_petugas'         => auth()->id(),
                    'id_peminjaman'      => $loan->id,
                    'waktu_pengembalian' => $now,
                ]);

                // Hitung selisih hari keterlambatan
                $batasKembali = Carbon::parse($loan->tgl_batas_kembali)->startOfDay();
                $hariTelat    = $now->copy()->startOfDay()->gt($batasKembali)
                    ? $batasKembali->diffInDays($now->copy()->startOfDay())
                    : 0;

                foreach ($selectedItems as $item) {
                    $detailPinjam = DetailPeminjaman::with('copy')
                        ->where('peminjaman_id', $loan->id)
                        ->lockForUpdate()
                        ->findOrFail($item['detail_peminjaman_id']);

                    if ($detailPinjam->status === 'dikembalikan') {
                        throw new \Exception("Eksemplar {$detailPinjam->copy->kode_barcode} sudah dikembalikan sebelumnya.");
                    }

                    $detailPengembalian = DetailPengembalian::create([
                        'id_pengembalian'     => $pengembalian->id,
                        'id_detailpeminjaman' => $detailPinjam->id,
                        'status_penyelesaian' => $item['status_penyelesaian'],
                        'catatan_kondisi'     => $item['catatan_kondisi'] ?? null,
                    ]);

                    $detailPinjam->update(['status' => 'dikembalikan']);

                    // Pembaruan status & kondisi eksemplar sesuai aturan bisnis
                    $copy = $detailPinjam->copy;
                    if ($item['status_penyelesaian'] === 'dikembalikan bagus') {
                        $copy->update(['kondisi' => 'bagus', 'status' => 'tersedia']);
                    } elseif ($item['status_penyelesaian'] === 'dikembalikan rusak') {
                        $copy->update(['kondisi' => 'rusak', 'status' => 'perawatan']);
                    } elseif ($item['status_penyelesaian'] === 'dinyatakan hilang') {
                        $copy->update(['kondisi' => 'hilang', 'status' => 'perawatan']);
                    }

                    // 1. Denda keterlambatan jika terlambat
                    if ($hariTelat > 0) {
                        Denda::create([
                            'id_detail_pengembalian' => $detailPengembalian->id,
                            'jenis_denda'            => 'terlambat',
                            'jumlah_denda'           => $hariTelat * self::TARIF_DENDA_HARIAN,
                            'jumlah_dibayar'         => 0,
                            'status_pembayaran'      => 'belum lunas',
                            'keterangan'             => "Terlambat {$hariTelat} hari.",
                        ]);
                    }

                    // 2. Denda rusak / hilang jika diisi petugas
                    $dendaTambahan = (float) ($item['denda_tambahan'] ?? 0);
                    if ($dendaTambahan > 0 && in_array($item['status_penyelesaian'], ['dikembalikan rusak', 'dinyatakan hilang'])) {
                        $jenis = $item['status_penyelesaian'] === 'dikembalikan rusak' ? 'rusak' : 'hilang';
                        Denda::create([
                            'id_detail_pengembalian' => $detailPengembalian->id,
                            'jenis_denda'            => $jenis,
                            'jumlah_denda'           => $dendaTambahan,
                            'jumlah_dibayar'         => 0,
                            'status_pembayaran'      => 'belum lunas',
                            'keterangan'             => $item['catatan_kondisi'] ?? "Denda buku {$jenis}",
                        ]);
                    }
                }

                // Cek apakah masih ada detail peminjaman yang belum dikembalikan
                $sisaPinjam = DetailPeminjaman::where('peminjaman_id', $loan->id)
                    ->where('status', 'dipinjam')
                    ->count();

                if ($sisaPinjam === 0) {
                    $loan->update([
                        'status'          => 'selesai',
                        'tanggal_kembali' => $now->toDateString(),
                    ]);
                }

                $loan->book->syncStock();
            });

            return redirect()->route('returns.index')->with('success', 'Pengembalian buku berhasil diproses.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}