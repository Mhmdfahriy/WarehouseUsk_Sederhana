@extends('layouts.app')

@section('content')
<div class="p-3">
    <h3>Tambah Barang Baru</h3>
    <hr>

    <form action="/barang" method="POST">
        @csrf

        <div class="mb-3">
            <label class="d-block fw-bold">Nama Barang</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama barang..." required>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Supplier</label>
            <select name="supplier_id" class="form-control" required>
                <option value="">-- Pilih Supplier --</option>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="d-block fw-bold">Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="Pcs/Box/Kg" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="d-block fw-bold">Stok Minimum</label>
                <input type="number" name="stok_minimum" class="form-control" value="0" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="d-block fw-bold">Stok Awal</label>
            <input type="number" name="stok_awal" class="form-control" value="0" required>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
            <a href="/barang" class="btn btn-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection