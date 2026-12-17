<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\EksemplarBuku;
use App\Models\RakBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EksemplarBukuController extends Controller
{
    public function index(Request $request)
    {
        $copies = EksemplarBuku::with(['book', 'shelf'])
            ->when($request->q, function ($query, $search) {
                $query->where('kode_barcode', 'like', "%{$search}%")
                    ->orWhereHas('book', fn($q) => $q->where('judul', 'like', "%{$search}%"));
            })
            ->when($request->buku_id, fn($q, $bukuId) => $q->where('buku_id', $bukuId))
            ->when($request->rak_id, fn($q, $rakId) => $q->where('rak_id', $rakId))
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $books = Book::orderBy('judul')->get();
        $shelves = RakBuku::orderBy('kode_rak')->get();

        return view('copies.index', compact('copies', 'books', 'shelves'));
    }

    public function create()
    {
        $books = Book::orderBy('judul')->get();
        $shelves = RakBuku::orderBy('kode_rak')->get();

        return view('copies.create', compact('books', 'shelves'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'buku_id'      => ['required', 'exists:books,id'],
            'rak_id'       => ['required', 'exists:rak_buku,id'],
            'kode_barcode' => ['required', 'string', 'max:100', 'unique:eksemplar_buku,kode_barcode'],
            'kondisi'      => ['required', 'in:bagus,rusak,hilang'],
            'status'       => ['required', 'in:tersedia,dipinjam,perawatan'],
        ]);

        EksemplarBuku::create($data);

        return back()->with('success', 'Eksemplar berhasil ditambahkan.');
    }

    public function bulkStore(Request $request)
    {
        $data = $request->validate([
            'buku_id'      => ['required', 'exists:books,id'],
            'rak_id'       => ['required', 'exists:rak_buku,id'],
            'kondisi'      => ['required', 'in:bagus,rusak,hilang'],
            'status'       => ['required', 'in:tersedia,dipinjam,perawatan'],
            'mode'         => ['required', 'in:sequence,manual'],
            'prefix'       => ['required_if:mode,sequence', 'nullable', 'string', 'max:50'],
            'start_number' => ['required_if:mode,sequence', 'nullable', 'integer', 'min:1'],
            'quantity'     => ['required_if:mode,sequence', 'nullable', 'integer', 'min:1', 'max:200'],
            'pad_length'   => ['nullable', 'integer', 'min:1', 'max:8'],
            'barcodes_raw' => ['required_if:mode,manual', 'nullable', 'string'],
        ]);

        $barcodes = [];

        if ($data['mode'] === 'sequence') {
            $pad = $data['pad_length'] ?? 4;
            $start = (int) $data['start_number'];
            $qty = (int) $data['quantity'];

            for ($i = 0; $i < $qty; $i++) {
                $barcodes[] = $data['prefix'] . str_pad((string) ($start + $i), $pad, '0', STR_PAD_LEFT);
            }
        } else {
            $lines = preg_split('/[\r\n,;]+/', (string) $data['barcodes_raw']);
            $barcodes = collect($lines)
                ->map(fn($item) => trim($item))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        if (empty($barcodes)) {
            return back()->withErrors(['error' => 'Daftar barcode tidak boleh kosong.'])->withInput();
        }

        $existing = EksemplarBuku::whereIn('kode_barcode', $barcodes)
            ->pluck('kode_barcode')
            ->all();

        if (! empty($existing)) {
            return back()->withErrors([
                'error' => 'Barcode berikut sudah terdaftar di database: ' . implode(', ', array_slice($existing, 0, 10))
            ])->withInput();
        }

        DB::transaction(function () use ($barcodes, $data) {
            foreach ($barcodes as $code) {
                EksemplarBuku::create([
                    'buku_id'      => $data['buku_id'],
                    'rak_id'       => $data['rak_id'],
                    'kode_barcode' => $code,
                    'kondisi'      => $data['kondisi'],
                    'status'       => $data['status'],
                ]);
            }
        });

        return back()->with('success', count($barcodes) . ' eksemplar berhasil ditambahkan secara massal.');
    }

    public function update(Request $request, EksemplarBuku $copy)
    {
        $data = $request->validate([
            'rak_id'  => ['required', 'exists:rak_buku,id'],
            'kondisi' => ['required', 'in:bagus,rusak,hilang'],
            'status'  => ['required', 'in:tersedia,dipinjam,perawatan'],
        ]);

        $copy->update($data);

        return back()->with('success', "Eksemplar {$copy->kode_barcode} diperbarui.");
    }

    public function bulkUpdate(Request $request)
    {
        $data = $request->validate([
            'ids'     => ['required', 'array', 'min:1'],
            'ids.*'   => ['integer', 'exists:eksemplar_buku,id'],
            'rak_id'  => ['nullable', 'exists:rak_buku,id'],
            'kondisi' => ['nullable', 'in:bagus,rusak,hilang'],
            'status'  => ['nullable', 'in:tersedia,dipinjam,perawatan'],
        ]);

        $payload = array_filter([
            'rak_id'  => $data['rak_id'] ?? null,
            'kondisi' => $data['kondisi'] ?? null,
            'status'  => $data['status'] ?? null,
        ], fn($val) => ! is_null($val) && $val !== '');

        if (empty($payload)) {
            return back()->withErrors(['error' => 'Pilih minimal satu perubahan (Rak, Kondisi, atau Status) untuk bulk edit.']);
        }

        $updated = EksemplarBuku::whereIn('id', $data['ids'])->update($payload);

        return back()->with('success', "{$updated} eksemplar berhasil diperbarui secara massal.");
    }

    public function destroy(EksemplarBuku $copy)
    {
        if ($copy->status === 'dipinjam') {
            return back()->withErrors(['error' => "Eksemplar {$copy->kode_barcode} sedang dipinjam dan tidak dapat dihapus."]);
        }

        $copy->delete();

        return back()->with('success', 'Eksemplar dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:eksemplar_buku,id'],
        ]);

        $borrowedCount = EksemplarBuku::whereIn('id', $data['ids'])
            ->where('status', 'dipinjam')
            ->count();

        if ($borrowedCount > 0) {
            return back()->withErrors([
                'error' => "Terdapat {$borrowedCount} eksemplar yang berstatus 'dipinjam'. Batalkan centang pada eksemplar tersebut sebelum menghapus massal."
            ]);
        }

        $deleted = EksemplarBuku::whereIn('id', $data['ids'])->delete();

        return back()->with('success', "{$deleted} eksemplar berhasil dihapus secara massal.");
    }

    public function byBook(Request $request, Book $book)
    {
        $book->load(['publisher', 'authors', 'categories']);

        $copies = EksemplarBuku::with('shelf')
            ->where('buku_id', $book->id)
            ->when($request->q, fn($q, $search) => $q->where('kode_barcode', 'like', "%{$search}%"))
            ->when($request->rak_id, fn($q, $rakId) => $q->where('rak_id', $rakId))
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $shelves = RakBuku::orderBy('kode_rak')->get();

        return view('copies.by_book', compact('book', 'copies', 'shelves'));
    }
}
