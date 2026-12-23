<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('books')
            ->latest()
            ->paginate(15);

        return view('master.authors', compact('authors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_penulis' => ['required', 'string', 'max:255'],
            'biografi' => ['required', 'string', 'max:1000'],
        ]);

        Author::create($data);

        return back()->with('success', 'Penulis ditambahkan.');
    }

    public function update(Request $request, Author $author)
    {
        $data = $request->validate([
            'nama_penulis' => ['required', 'string', 'max:255'],
            'biografi' => ['required', 'string', 'max:1000'],
        ]);

        $author->update($data);

        return back()->with('success', 'Penulis diperbarui.');
    }

    public function destroy(Author $author)
    {
        $author->delete();

        return back()->with('success', 'Penulis dihapus.');
    }
}
