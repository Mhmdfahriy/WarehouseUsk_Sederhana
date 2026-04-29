@extends('layouts.app')

@section('content')
<div class="p-3">
    <h3>Tambah Barang Keluar</h3>
    <hr>

    {{-- Notifikasi jika stok kurang (dikirim dari Controller) --}}
    @if(session('error'))
        <div class="alert alert-danger p-2 small">{{ session('error') }}</div>
    @endif

    <form action="/inventory-out" method="POST">
        @csrf
        <div class="mb-3">
            <label class="d-block fw-bold">Tanggal Keluar</label>
            <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Pilih Barang</label>
            <select name="barang_id" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $b)
                    {{-- Sesuaikan 'name' atau 'nama_barang' dengan kolom di DB kamu --}}
                    <option value="{{ $b->id }}">{{ $b->name ?? $b->nama_barang }} (Sisa Stok: {{ $b->stok_saat_ini }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Jumlah Keluar</label>
            <input type="number" name="jumlah_keluar" class="form-control" placeholder="0" min="1" required>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Tujuan</label>
            <textarea name="tujuan" class="form-control" rows="3" placeholder="Contoh: Kirim ke Client X" required></textarea>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-danger px-4">Simpan Transaksi</button>
            <a href="/inventory-out" class="btn btn-light border px-4">Batal</a>
        </div>
    </form>
</div>
@endsection