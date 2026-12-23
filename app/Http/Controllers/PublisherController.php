<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::latest()->paginate(15);

        return view('master.publishers', compact('publishers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_penerbit' => [
                'required',
                'string',
                'max:255',
                Rule::unique('publishers', 'nama_penerbit')->whereNull('deleted_at'),
            ],
        ], [
            'nama_penerbit.required' => 'Nama Penerbit wajib diisi.',
            'nama_penerbit.unique' => 'Nama penerbit sudah terdaftar.',
        ]);

        Publisher::create($data);

        return back()->with('success', 'Penerbit ditambahkan.');
    }

    public function update(Request $request, Publisher $publisher)
    {
        $data = $request->validate([
            'nama_penerbit' => [
                'required',
                'string',
                'max:255',
                Rule::unique('publishers', 'nama_penerbit')
                    ->ignore($publisher->id)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'nama_penerbit.required' => 'Nama Penerbit wajib diisi.',
            'nama_penerbit.unique' => 'Nama penerbit sudah terdaftar.',
        ]);

        $publisher->update($data);

        return back()->with('success', 'Penerbit diperbarui.');
    }

    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return back()->with('success', 'Penerbit dihapus.');
    }
}
