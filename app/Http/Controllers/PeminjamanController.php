<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DetailPeminjaman;
use App\Models\EksemplarBuku;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Peminjaman::with(['user.member', 'book', 'details.copy'])
            ->when($request->q, fn($q, $s) => $q->where('kode_transaksi', 'like', "%{$s}%")
                ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::with('user')
            ->whereHas('user', fn($q) => $q->where('status', 'active'))
            ->get();

        $books = Book::with(['copies' => fn($q) => $q->where('status', 'tersedia')->where('kondisi', 'bagus')])
            ->where('stok_tersedia', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id'         => ['required', 'exists:members,id'],
            'book_id'           => ['required', 'exists:books,id'],
            'eksemplar_ids'     => ['required', 'array', 'min:1'],
            'eksemplar_ids.*'   => ['exists:eksemplar_buku,id'],
            'tgl_pinjam'        => ['required', 'date'],
            'tgl_batas_kembali' => ['required', 'date', 'after_or_equal:tgl_pinjam'],
        ]);

        try {
            $kodeTransaksi = DB::transaction(function () use ($data) {
                $member = Member::with('user')->findOrFail($data['member_id']);

                if ($member->user->status !== 'active') {
                    throw new \Exception('Akun anggota dalam status inactive.');
                }

                // Hitung jumlah eksemplar aktif yang sedang dipinjam anggota ini
                $activeBorrowedCount = DetailPeminjaman::where('status', 'dipinjam')
                    ->whereHas('loan', fn($q) => $q->where('user_id', $member->user_id))
                    ->count();

                $requestedCount = count($data['eksemplar_ids']);
                if (($activeBorrowedCount + $requestedCount) > $member->limit_pinjam_buku) {
                    throw new \Exception("Melebihi limit pinjam anggota (Maks: {$member->limit_pinjam_buku}, Sedang dipinjam: {$activeBorrowedCount}).");
                }

                // Kunci baris eksemplar agar tidak terjadi race condition
                $copies = EksemplarBuku::whereIn('id', $data['eksemplar_ids'])
                    ->lockForUpdate()
                    ->get();

                if ($copies->count() !== $requestedCount) {
                    throw new \Exception('Sebagian eksemplar tidak ditemukan.');
                }

                foreach ($copies as $copy) {
                    if ($copy->buku_id != $data['book_id']) {
                        throw new \Exception("Barcode {$copy->kode_barcode} tidak sesuai dengan judul buku yang dipilih.");
                    }
                    if ($copy->status !== 'tersedia' || $copy->kondisi !== 'bagus') {
                        throw new \Exception("Eksemplar {$copy->kode_barcode} sedang tidak tersedia.");
                    }
                }

                $kode = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

                $loan = Peminjaman::create([
                    'kode_transaksi'    => $kode,
                    'user_id'           => $member->user_id,
                    'book_id'           => $data['book_id'],
                    'tgl_pinjam'        => $data['tgl_pinjam'],
                    'tgl_batas_kembali' => $data['tgl_batas_kembali'],
                    'tanggal_kembali'   => null,
                    'status'            => 'pinjam',
                ]);

                foreach ($copies as $copy) {
                    DetailPeminjaman::create([
                        'peminjaman_id' => $loan->id,
                        'eksemplar_id'  => $copy->id,
                        'status'        => 'dipinjam',
                    ]);

                    $copy->update(['status' => 'dipinjam']);
                }

                Book::findOrFail($data['book_id'])->syncStock();

                return $kode;
            });

            return redirect()->route('loans.index')
                ->with('success', "Transaksi peminjaman berhasil dibuat dengan kode: {$kodeTransaksi}");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Peminjaman $loan)
    {
        $loan->load(['user.member', 'book', 'details.copy.shelf', 'returns.details.fines']);
        return view('loans.show', compact('loan'));
    }
}