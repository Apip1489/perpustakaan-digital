@extends('layouts.app')
@section('title', 'Data Buku')
@section('header', 'Koleksi Buku')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('books.create') }}" class="btn btn-std btn-brand">
        <i class="bi bi-plus-lg"></i><span>Buku Baru</span>
    </a>
</div>

<div class="panel overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 datatable">
            <thead>
                <tr>
                    <th width="64">Cover</th>
                    <th>Judul & ISBN</th>
                    <th>Penulis & Kategori</th>
                    <th>Penerbit</th>
                    <th width="110">Stok</th>
                    <th width="116" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>
                        @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="rounded border" style="width:42px;height:56px;object-fit:cover;">
                        @else
                        <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="width:42px;height:56px;">
                            <i class="bi bi-book"></i>
                        </div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $book->judul }}</div>
                        <small class="text-muted font-monospace">{{ $book->isbn }}</small>
                    </td>
                    <td>
                        <div class="small">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</div>
                        <div class="small text-muted">{{ $book->categories->pluck('nama_kategori')->join(', ') ?: '-' }}</div>
                    </td>
                    <td>
                        <div>{{ $book->publisher->nama_penerbit ?? '-' }}</div>
                        <small class="text-muted">{{ $book->tahun_terbit ?? '-' }} · {{ $book->bahasa ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="status-pill">
                            <span class="status-dot {{ $book->stok_tersedia > 0 ? 'bg-success' : 'bg-secondary' }}"></span>
                            {{ $book->stok_tersedia }}/{{ $book->total_stok }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <a href="{{ route('books.copies', $book) }}"
                               class="btn btn-action btn-ghost"
                               title="Lihat eksemplar buku">
                                <i class="bi bi-upc-scan"></i>
                            </a>
                            <button type="button"
                                    class="btn btn-action btn-ghost-warn btn-edit-book"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditBook"
                                    data-url="{{ route('books.update', $book) }}"
                                    data-judul="{{ $book->judul }}"
                                    data-isbn="{{ $book->isbn }}"
                                    data-publisher="{{ $book->publisher_id }}"
                                    data-tahun="{{ $book->tahun_terbit }}"
                                    data-bahasa="{{ $book->bahasa }}"
                                    data-deskripsi="{{ $book->deskripsi }}"
                                    data-authors='@json($book->authors->pluck("id"))'
                                    data-categories='@json($book->categories->pluck("id"))'
                                    title="Edit buku">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus data buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus buku">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $books->withQueryString()->links() }}</div>

{{-- Modal Pop-up Edit Buku --}}
<div class="modal fade" id="modalEditBook" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Data Buku</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditBook" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body" style="max-height: 72vh; overflow-y: auto;">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small text-muted">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="editBookJudul" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">ISBN <span class="text-danger">*</span></label>
                            <input type="text" name="isbn" id="editBookIsbn" maxlength="13" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Penerbit <span class="text-danger">*</span></label>
                            <select name="publisher_id" id="editBookPublisher" class="form-select" required>
                                <option value="">-- Pilih Penerbit --</option>
                                @foreach($publishers as $pub)
                                    <option value="{{ $pub->id }}">{{ $pub->nama_penerbit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" id="editBookTahun" min="1900" max="{{ date('Y') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Bahasa</label>
                            <input type="text" name="bahasa" id="editBookBahasa" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Penulis <span class="text-danger">*</span></label>
                            <select name="authors[]" id="editBookAuthors" class="form-select" multiple size="3" required>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->nama_penulis }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Kategori <span class="text-danger">*</span></label>
                            <select name="categories[]" id="editBookCategories" class="form-select" multiple size="3" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Edisi</label>
                            <input type="text" name="edisi" id="editBookEdisi" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Jumlah Halaman</label>
                            <input type="number" name="jumlah_halaman" id="editBookHalaman" min="1" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Cover Baru (opsional)</label>
                            <input type="file" name="cover_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted">Sinopsis</label>
                            <textarea name="sinopsis" id="editBookSinopsis" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-std btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-std btn-brand">
                        <i class="bi bi-check-lg"></i><span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formEditBook');
    const setMulti = (selectEl, ids) => {
        const idSet = new Set((ids || []).map(String));
        Array.from(selectEl.options).forEach(opt => {
            opt.selected = idSet.has(String(opt.value));
        });
    };

    document.querySelectorAll('.btn-edit-book').forEach(btn => {
        btn.addEventListener('click', () => {
            form.action = btn.dataset.url;
            document.getElementById('editBookJudul').value = btn.dataset.judul || '';
            document.getElementById('editBookIsbn').value = btn.dataset.isbn || '';
            document.getElementById('editBookPublisher').value = btn.dataset.publisher || '';
            document.getElementById('editBookTahun').value = btn.dataset.tahun || '';
            document.getElementById('editBookBahasa').value = btn.dataset.bahasa || '';
            document.getElementById('editBookDeskripsi').value = btn.dataset.deskripsi || '';
            setMulti(document.getElementById('editBookAuthors'), JSON.parse(btn.dataset.authors || '[]'));
            setMulti(document.getElementById('editBookCategories'), JSON.parse(btn.dataset.categories || '[]'));
        });
    });
});
</script>
@endpush
