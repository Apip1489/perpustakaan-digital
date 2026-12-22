<?php

namespace App\Http\Controllers;

use App\Models\RakBuku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class RakBukuController extends Controller
{
    public function index()
    {
        $shelves = RakBuku::withCount('copies')->orderBy('kode_rak')->paginate(15);
        return view('master.shelves', compact('shelves'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_rak'         => ['required', 'string', 'max:50', 'unique:rak_buku,kode_rak'],
            'nama_rak'         => ['required', 'string', 'max:150'],
            'deskripsi_lokasi' => ['nullable', 'string'],
        ]);

        RakBuku::create($data);

        return back()->with('success', 'Rak buku ditambahkan.');
    }

    public function update(Request $request, RakBuku $shelf)
    {
        $data = $request->validate([
            'kode_rak'         => ['required', 'string', 'max:50', "unique:rak_buku,kode_rak,{$shelf->id}"],
            'nama_rak'         => ['required', 'string', 'max:150'],
            'deskripsi_lokasi' => ['nullable', 'string'],
        ]);

        $shelf->update($data);

        return back()->with('success', 'Rak buku diperbarui.');
    }

    public function destroy(RakBuku $shelf)
    {
        if ($shelf->copies()->exists()) {
            return back()->withErrors([
                'rak' => "Rak \"{$shelf->kode_rak}\" tidak dapat dihapus karena masih memiliki eksemplar buku. Pindahkan eksemplar terlebih dahulu.",
            ]);
        }

        try {
            $shelf->delete();

            return back()->with('success', 'Rak buku dihapus.');
        } catch (QueryException) {
            return back()->withErrors([
                'rak' => 'Rak buku tidak dapat dihapus karena masih terhubung dengan data lain.',
            ]);
        }
    }
}
