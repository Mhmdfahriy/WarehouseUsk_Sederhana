@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Input Stock Opname</h3>
    <hr>

    <div class="col-md-6">
        <form action="{{ route('stock-opname.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Pilih Barang</label>
                <select name="barang_id" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}">{{ $b->name }} (Stok: {{ $b->stok_saat_ini }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Stok Fisik (Hitung Manual)</label>
                <input type="number" name="stok_fisik" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Barang rusak atau hilang"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="/stock-opname" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection