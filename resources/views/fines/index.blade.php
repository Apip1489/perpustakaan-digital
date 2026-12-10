@extends('layouts.app')
@section('title', 'Manajemen Denda')
@section('header', 'Tagihan & Pembayaran Denda')

@section('content')
<div class="card shadow-sm">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Anggota</th>
                <th>Barcode</th>
                <th>Jenis</th>
                <th>Total Denda</th>
                <th>Dibayar</th>
                <th>Status</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fines as $fine)
            @php $sisa = $fine->jumlah_denda - $fine->jumlah_dibayar; @endphp
            <tr>
                <td>{{ $fine->returnDetail->loanDetail->loan->user->nama }}</td>
                <td><code>{{ $fine->returnDetail->loanDetail->copy->kode_barcode }}</code></td>
                <td><span class="badge bg-secondary">{{ $fine->jenis_denda }}</span></td>
                <td>Rp {{ number_format($fine->jumlah_denda, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($fine->jumlah_dibayar, 0, ',', '.') }}</td>
                <td>
                    <span class="badge bg-{{ $fine->status_pembayaran === 'lunas' ? 'success' : ($fine->status_pembayaran === 'sebagian' ? 'warning' : 'danger') }}">
                        {{ $fine->status_pembayaran }}
                    </span>
                </td>
                <td>
                    @if($sisa > 0)
                    <form action="{{ route('fines.pay', $fine) }}" method="POST" class="d-flex gap-1">
                        @csrf
                        <input type="number" name="nominal_bayar" max="{{ $sisa }}" min="1" value="{{ $sisa }}" class="form-control form-control-sm" style="width:120px" required>
                        <button class="btn btn-sm btn-primary">Bayar</button>
                    </form>
                    @else
                        <small class="text-muted">Lunas ({{ $fine->tgl_pembayaran?->format('d/m/Y') }})</small>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $fines->links() }}</div>
@endsection