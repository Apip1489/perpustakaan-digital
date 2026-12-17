<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\RakBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with(['publisher', 'authors', 'categories', 'copies.shelf'])
            ->withCount([
                'copies as total_stok',
                'copies as stok_tersedia' => fn($q) => $q->where('status', 'tersedia'),
            ])
            ->when($request->q, function ($query, $search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();
        $shelves = RakBuku::orderBy('kode_rak')->get();

        return view('books.index', compact(
            'books',
            'publishers',
            'authors',
            'categories',
            'shelves'
        ));
    }
    public function create()
    {
        return view('books.form', [
            'book'       => new Book(),
            'publishers' => Publisher::orderBy('nama_penerbit')->get(),
            'authors'    => Author::orderBy('nama_penulis')->get(),
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'          => ['required', 'string', 'max:255'],
            'isbn'           => ['required', 'string', 'max:13', 'unique:books,isbn'],
            'tahun_terbit'   => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'sinopsis'       => ['nullable', 'string'],
            'cover_image'    => ['nullable', 'image', 'max:2048'],
            'publisher_id'   => ['required', 'exists:publishers,id'],
            'edisi'          => ['nullable', 'string', 'max:50'],
            'jumlah_halaman' => ['nullable', 'integer', 'min:1'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'authors'        => ['required', 'array', 'min:1'],
            'authors.*'      => ['exists:authors,id'],
            'categories'     => ['required', 'array', 'min:1'],
            'categories.*'   => ['exists:categories,id'],
        ]);

        DB::transaction(function () use ($request, $data) {
            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
            }
            $data['stok_tersedia'] = 0;
            $data['total_stok']    = 0;

            $book = Book::create($data);
            $book->authors()->sync($data['authors']);
            $book->categories()->sync($data['categories']);
        });

        return redirect()->route('books.index')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $book->load(['authors', 'categories']);
        return view('books.form', [
            'book'       => $book,
            'publishers' => Publisher::orderBy('nama_penerbit')->get(),
            'authors'    => Author::orderBy('nama_penulis')->get(),
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'judul'          => ['required', 'string', 'max:255'],
            'isbn'           => ['required', 'string', 'max:13', "unique:books,isbn,{$book->id}"],
            'tahun_terbit'   => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'sinopsis'       => ['nullable', 'string'],
            'cover_image'    => ['nullable', 'image', 'max:2048'],
            'publisher_id'   => ['required', 'exists:publishers,id'],
            'edisi'          => ['nullable', 'string', 'max:50'],
            'jumlah_halaman' => ['nullable', 'integer', 'min:1'],
            'bahasa'         => ['nullable', 'string', 'max:50'],
            'authors'        => ['required', 'array', 'min:1'],
            'categories'     => ['required', 'array', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $data, $book) {
            if ($request->hasFile('cover_image')) {
                if ($book->cover_image) {
                    Storage::disk('public')->delete($book->cover_image);
                }
                $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
            }

            $book->update($data);
            $book->authors()->sync($data['authors']);
            $book->categories()->sync($data['categories']);
        });

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus (soft delete).');
    }
}
