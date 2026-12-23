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
        $sumber = $request->input('sumber_ebook', 'upload');

        $rules = [
            'id_buku'     => ['required', 'exists:books,id'],
            'format_file' => ['required', 'in:pdf,epub,mobi,link'],
            'sumber_ebook' => ['required', 'in:upload,link'],
        ];

        $messages = [
            'id_buku.required'      => 'Buku wajib dipilih.',
            'format_file.required'  => 'Format file wajib dipilih.',
            'sumber_ebook.required' => 'Metode input e-book wajib dipilih.',
        ];

        if ($sumber === 'link') {
            $rules['link_ebook'] = ['required', 'url', 'max:2048'];
            $messages['link_ebook.required'] = 'Link e-book wajib diisi untuk ukuran di atas 50 MB.';
            $messages['link_ebook.url'] = 'Format link harus berupa URL yang valid (diawali http:// atau https://).';
        } else {
            $rules['file_ebook'] = ['required', 'file', 'max:51200']; // Maks 50 MB
            $messages['file_ebook.required'] = 'File e-book wajib diunggah untuk ukuran di bawah 50 MB.';
            $messages['file_ebook.max'] = 'Ukuran file melebihi 50 MB. Silakan gunakan opsi paste link.';
        }

        $request->validate($rules, $messages);

        if ($sumber === 'link') {
            Ebook::create([
                'id_buku'     => $request->id_buku,
                'file_path'   => trim($request->link_ebook),
                'format_file' => $request->format_file,
                'ukuran_file' => '> 50 MB (Link)',
            ]);

            return redirect()->route('ebooks.index')->with('success', 'Link E-Book (> 50 MB) berhasil disimpan.');
        }

        $file = $request->file('file_ebook');
        $ext  = strtolower($file->getClientOriginalExtension());

        if ($ext !== $request->format_file) {
            return back()
                ->withInput()
                ->withErrors(['file_ebook' => 'Ekstensi file tidak sesuai dengan format yang dipilih.']);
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
        if ($ebook->file_path && !str_starts_with($ebook->file_path, 'http://') && !str_starts_with($ebook->file_path, 'https://')) {
            Storage::disk('public')->delete($ebook->file_path);
        }

        $ebook->delete();

        return redirect()->route('ebooks.index')->with('success', 'E-Book berhasil dihapus.');
    }
}
