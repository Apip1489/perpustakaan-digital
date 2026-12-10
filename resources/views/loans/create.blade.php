@extends('layouts.app')
@section('title', 'Transaksi Peminjaman Baru')
@section('header', 'Buat Transaksi Peminjaman')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('loans.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Anggota Peminjam</label>
                    <select name="member_id" class="form-select" required>
                        <option value="">-- Pilih Anggota Aktif --</option>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}">
                                {{ $m->nomor_kartu_anggota }} - {{ $m->user->nama }} (Limit: {{ $m->limit_pinjam_buku }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Judul Buku</label>
                    <select name="book_id" id="bookSelect" class="form-select" required>
                        <option value="">-- Pilih Buku Tersedia --</option>
                        @foreach($books as $b)
                            <option value="{{ $b->id }}" data-copies='@json($b->copies)'>
                                {{ $b->judul }} (Tersedia: {{ $b->stok_tersedia }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Pilih Barcode Eksemplar Tersedia</label>
                    <div id="copiesContainer" class="border rounded p-3 bg-light text-muted">
                        Pilih judul buku terlebih dahulu untuk menampilkan eksemplar yang tersedia.
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Batas Tanggal Kembali</label>
                    <input type="date" name="tgl_batas_kembali" value="{{ date('Y-m-d', strtotime('+7 days')) }}" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Simpan Transaksi Peminjaman</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('bookSelect').addEventListener('change', function() {
    const container = document.getElementById('copiesContainer');
    const selected = this.options[this.selectedIndex];
    const copies = selected.dataset.copies ? JSON.parse(selected.dataset.copies) : [];

    if (!copies.length) {
        container.innerHTML = 'Tidak ada eksemplar tersedia untuk buku ini.';
        return;
    }

    container.innerHTML = copies.map(c => `
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="eksemplar_ids[]" value="${c.id}" id="copy_${c.id}">
            <label class="form-check-label" for="copy_${c.id}">
                Barcode: <strong>${c.kode_barcode}</strong> (Kondisi: ${c.kondisi})
            </label>
        </div>
    `).join('');
});
</script>
@endpush