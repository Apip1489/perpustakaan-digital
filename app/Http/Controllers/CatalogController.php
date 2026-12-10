<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['publisher', 'authors', 'categories', 'ebooks']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', fn($q) => $q->where('categories.id', $request->category_id));
        }

        if ($request->filled('author_id')) {
            $query->whereHas('authors', fn($q) => $q->where('authors.id', $request->author_id));
        }

        if ($request->filled('publisher_id')) {
            $query->where('publisher_id', $request->publisher_id);
        }

        if ($request->filled('tahun_terbit')) {
            $query->where('tahun_terbit', $request->tahun_terbit);
        }

        $books      = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('nama_kategori')->get();
        $authors    = Author::orderBy('nama_penulis')->get();
        $publishers = Publisher::orderBy('nama_penerbit')->get();

        return view('catalog.index', compact('books', 'categories', 'authors', 'publishers'));
    }

    public function show(Book $book)
    {
        $book->load(['publisher', 'authors', 'categories', 'copies.shelf', 'ebooks']);
        return view('catalog.show', compact('book'));
    }
}