@extends('layouts.app')

@section('content')
<div class="p-3">
    <h3>Input Barang Masuk</h3>
    <hr>

    <form action="/inventory-in" method="POST">
        @csrf
        <div class="mb-3">
            <label class="d-block fw-bold">Tanggal</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Barang</label>
            <select name="barang_id" class="form-control" required>
                @foreach($barangs as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Supplier</label>
            <select name="supplier_id" class="form-control" required>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Jumlah Masuk</label>
            <input type="number" name="jumlah_masuk" class="form-control" placeholder="0" required>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/inventory-in" class="btn btn-light border">Batal</a>
        </div>
    </form>
</div>
@endsection