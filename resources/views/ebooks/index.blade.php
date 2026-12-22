@extends('layouts.app')
@section('title', 'Manajemen E-Book')
@section('header', 'Koleksi E-Book')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('ebooks.create') }}" class="btn btn-std btn-brand">
        <i class="bi bi-cloud-upload"></i><span>Unggah E-Book</span>
    </a>
</div>

<div class="panel overflow-hidden">
    @if($ebooks->isEmpty())
        <div class="text-center text-muted py-4">Belum ada file e-book.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Judul Buku</th>
                        <th width="100">Format</th>
                        <th width="120">Ukuran</th>
                        <th>Path</th>
                        <th width="96" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ebooks as $idx => $ebook)
                    <tr>
                        <td class="text-muted">{{ $ebooks->firstItem() + $idx }}</td>
                        <td class="fw-semibold">{{ $ebook->book->judul ?? '-' }}</td>
                        <td><span class="status-pill">{{ strtoupper($ebook->format_file) }}</span></td>
                        <td class="text-muted">{{ $ebook->ukuran_file ?? '-' }}</td>
                        <td class="font-monospace small text-muted">{{ $ebook->file_path }}</td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ asset('storage/' . $ebook->file_path) }}" target="_blank" class="btn btn-action btn-ghost" title="Buka file e-book">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <form action="{{ route('ebooks.destroy', $ebook) }}" method="POST" onsubmit="return confirm('Hapus file e-book ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action btn-ghost-danger" title="Hapus e-book">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $ebooks->links() }}</div>
@endsection
