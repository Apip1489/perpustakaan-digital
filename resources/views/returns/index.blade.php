@extends('layouts.app')
@section('title', 'Data Pengembalian')
@section('header', 'Riwayat Pengembalian Buku')

@section('content')
<div class="mb-3 text-end">
    <a href="{{ route('returns.create') }}" class="btn btn-success">+ Proses Pengembalian</a>
</div>
<div class="card shadow-sm">
    <table class="table mb-0">
        <thead><tr><th>Kode Kembali</th><th>Kode Pinjam</th><th>Anggota</th><th>Petugas</th><th>Waktu Kembali</th><th>Jumlah Item</th></tr></thead>
        <tbody>
            @foreach($returns as $ret)
            <tr>
                <td><code>{{ $ret->kode_pengembalian }}</code></td>
                <td><code>{{ $ret->loan->kode_transaksi }}</code></td>
                <td>{{ $ret->loan->user->nama }}</td>
                <td>{{ $ret->officer->nama }}</td>
                <td>{{ $ret->waktu_pengembalian->format('d/m/Y H:i') }}</td>
                <td>{{ $ret->details->count() }} eksemplar</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $returns->links() }}</div>
@endsection