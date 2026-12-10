@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('header', 'Detail Transaksi ' . $loan->kode_transaksi)

@section('content')
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <p><strong>Peminjam:</strong> {{ $loan->user->nama }} ({{ $loan->user->member->nomor_kartu_anggota ?? '-' }})</p>
        <p><strong>Buku:</strong> {{ $loan->book->judul }}</p>
        <p><strong>Tanggal Pinjam:</strong> {{ $loan->tgl_pinjam->format('d/m/Y') }} | <strong>Batas Kembali:</strong> {{ $loan->tgl_batas_kembali->format('d/m/Y') }}</p>
        <p><strong>Status:</strong> {{ strtoupper($loan->status) }}</p>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Detail Eksemplar Dipinjam</div>
    <table class="table mb-0">
        <thead><tr><th>Barcode</th><th>Rak</th><th>Status Detail</th></tr></thead>
        <tbody>
            @foreach($loan->details as $d)
            <tr>
                <td><code>{{ $d->copy->kode_barcode }}</code></td>
                <td>{{ $d->copy->shelf->kode_rak }}</td>
                <td>{{ $d->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection