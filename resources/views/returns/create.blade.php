@extends('layouts.app')
@section('title', 'Proses Pengembalian')
@section('header', 'Proses Pengembalian Buku')

@section('content')
<form method="GET" class="card card-body mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label">Pilih Transaksi Aktif</label>
            <select name="kode_transaksi" class="form-select" required>
                <option value="">-- Pilih Kode Transaksi --</option>
                @foreach($activeLoans as $l)
                    <option value="{{ $l->kode_transaksi }}" @selected(request('kode_transaksi') == $l->kode_transaksi)>
                        {{ $l->kode_transaksi }} - {{ $l->user->nama }} ({{ $l->book->judul }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-secondary w-100">Tampilkan Eksemplar</button>
        </div>
    </div>
</form>

@if($selectedLoan)
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">
        Transaksi: {{ $selectedLoan->kode_transaksi }} | Peminjam: {{ $selectedLoan->user->nama }} |
        Batas Kembali: {{ $selectedLoan->tgl_batas_kembali->format('d/m/Y') }}
    </div>
    <div class="card-body">
        <form action="{{ route('returns.store') }}" method="POST">
            @csrf
            <input type="hidden" name="peminjaman_id" value="{{ $selectedLoan->id }}">

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Pilih</th>
                        <th>Barcode</th>
                        <th>Status Pinjam</th>
                        <th>Kondisi Pengembalian</th>
                        <th>Denda Rusak/Hilang (Rp)</th>
                        <th>Catatan Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($selectedLoan->details as $idx => $detail)
                    <tr>
                        <td>
                            @if($detail->status === 'dipinjam')
                                <input type="hidden" name="items[{{ $idx }}][detail_peminjaman_id]" value="{{ $detail->id }}">
                                <input type="checkbox" name="items[{{ $idx }}][selected]" value="1" checked>
                            @else
                                <span class="badge bg-success">Sudah Kembali</span>
                            @endif
                        </td>
                        <td><code>{{ $detail->copy->kode_barcode }}</code></td>
                        <td>{{ $detail->status }}</td>
                        <td>
                            <select name="items[{{ $idx }}][status_penyelesaian]" class="form-select form-select-sm" @disabled($detail->status !== 'dipinjam')>
                                <option value="dikembalikan bagus">Dikembalikan Bagus</option>
                                <option value="dikembalikan rusak">Dikembalikan Rusak</option>
                                <option value="dinyatakan hilang">Dinyatakan Hilang</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="items[{{ $idx }}][denda_tambahan]" value="0" min="0" class="form-control form-control-sm" @disabled($detail->status !== 'dipinjam')>
                        </td>
                        <td>
                            <input type="text" name="items[{{ $idx }}][catatan_kondisi]" class="form-control form-control-sm" placeholder="Opsional..." @disabled($detail->status !== 'dipinjam')>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-success">Proses Pengembalian</button>
        </form>
    </div>
</div>
@endif
@endsection