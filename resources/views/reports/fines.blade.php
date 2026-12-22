@extends('layouts.app')
@section('title', 'Manajemen Denda')
@section('header', 'Daftar Denda Keterlambatan')

@section('content')
<div class="card shadow-sm">
    @if($fines->isEmpty())
        <div class="card-body text-center text-muted py-4">
            Belum ada data denda.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Kode Transaksi</th>
                        <th>Anggota</th>
                        <th>Judul Buku</th>
                        <th>Nominal Denda</th>
                        <th>Status</th>
                        <th width="140" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fines as $idx => $fine)
                    @php
                        $nominal = (int) ($fine->jumlah_denda ?? $fine->nominal ?? 0);
                        $status = strtolower((string) ($fine->status ?? 'belum_lunas'));
                        $isPaid = in_array($status, ['lunas', 'paid', 'dibayar']);
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $idx + 1 }}</td>
                        <td><code>{{ $fine->loan->kode_transaksi ?? ($fine->kode_denda ?? '-') }}</code></td>
                        <td>{{ $fine->loan->user->nama ?? ($fine->user->nama ?? '-') }}</td>
                        <td>{{ $fine->loan->book->judul ?? '-' }}</td>
                        <td class="fw-semibold">Rp {{ number_format($nominal, 0, ',', '.') }}</td>
                        <td>
                            @if($isPaid)
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(!$isPaid)
                                <form action="{{ route('fines.pay', $fine) }}" method="POST" class="d-inline" onsubmit="return confirm('Konfirmasi pembayaran denda ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-cash-coin me-1"></i>Bayar
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">{{ $fine->tanggal_bayar ?? 'Selesai' }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if(method_exists($fines, 'links'))
    <div class="mt-3">{{ $fines->withQueryString()->links() }}</div>
@endif
@endsection
