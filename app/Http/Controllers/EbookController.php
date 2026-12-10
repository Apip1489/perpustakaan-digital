<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EbookController extends Controller
{
    public function index()
    {
        $ebooks = Ebook::with('book')->latest()->paginate(15);
        return view('ebooks.index', compact('ebooks'));
    }

    public function create()
    {
        $books = Book::orderBy('judul')->get();
        return view('ebooks.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku'     => ['required', 'exists:books,id'],
            'format_file' => ['required', 'in:pdf,epub,mobi'],
            'file_ebook'  => ['required', 'file', 'max:51200'], // Maks 50 MB
        ]);

        $file = $request->file('file_ebook');
        $ext  = strtolower($file->getClientOriginalExtension());

        if ($ext !== $request->format_file) {
            return back()->withErrors(['file_ebook' => 'Ekstensi file tidak sesuai dengan format yang dipilih.']);
        }

        $path   = $file->store('ebooks', 'public');
        $sizeKb = round($file->getSize() / 1024, 2) . ' KB';

        Ebook::create([
            'id_buku'     => $request->id_buku,
            'file_path'   => $path,
            'format_file' => $request->format_file,
            'ukuran_file' => $sizeKb,
        ]);

        return redirect()->route('ebooks.index')->with('success', 'File E-Book berhasil diunggah.');
    }

    public function destroy(Ebook $ebook)
    {
        Storage::disk('public')->delete($ebook->file_path);
        $ebook->delete();
        return redirect()->route('ebooks.index')->with('success', 'E-Book berhasil dihapus.');
    }
}