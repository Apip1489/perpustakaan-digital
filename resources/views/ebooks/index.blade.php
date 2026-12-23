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
                        <th width="130">Ukuran</th>
                        <th>Path / Link</th>
                        <th width="96" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ebooks as $idx => $ebook)
                    @php
                        $isExternalUrl = $ebook->file_path && preg_match('/^https?:\/\//i', $ebook->file_path);
                        $ebookUrl = $isExternalUrl ? $ebook->file_path : asset('storage/' . $ebook->file_path);
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $ebooks->firstItem() + $idx }}</td>
                        <td class="fw-semibold">{{ $ebook->book->judul ?? '-' }}</td>
                        <td><span class="status-pill">{{ strtoupper($ebook->format_file) }}</span></td>
                        <td class="text-muted">{{ $ebook->ukuran_file ?? '-' }}</td>
                        <td class="font-monospace small text-muted text-truncate" style="max-width: 280px;" title="{{ $ebook->file_path }}">
                            {{ $ebook->file_path }}
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                @if($ebook->file_path)
                                    <a href="{{ $ebookUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-action btn-ghost"
                                       title="{{ $isExternalUrl ? 'Buka link e-book' : 'Buka file e-book' }}">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                @endif
                                <form action="{{ route('ebooks.destroy', $ebook) }}"
                                      method="POST"
                                      class="form-delete"
                                      data-label="E-Book"
                                      data-name="{{ $ebook->book->judul ?? 'E-Book' }}">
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
