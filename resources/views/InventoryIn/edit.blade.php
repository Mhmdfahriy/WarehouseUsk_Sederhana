@extends('layouts.app')

@section('content')
<div class="p-3">
    <h3>Edit Data Barang Masuk</h3>
    <hr>

    <form action="/inventory-in/{{ $inventoryIn->id }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label class="d-block fw-bold">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="{{ $inventoryIn->tanggal_masuk }}" required>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Barang</label>
            <input type="hidden" name="barang_id" value="{{ $inventoryIn->barang_id }}">
            <input type="text" class="form-control bg-light" value="{{ $inventoryIn->barang->name }}" readonly>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Supplier</label>
            <select name="supplier_id" class="form-control" required>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" {{ $inventoryIn->supplier_id == $s->id ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Jumlah Masuk</label>
            {{-- Atribut name diganti kembali menjadi jumlah_masuk --}}
            <input type="number" name="jumlah_masuk" class="form-control" value="{{ $inventoryIn->jumlah_masuk }}" min="1" required>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-4">Update Data</button>
            <a href="/inventory-in" class="btn btn-light border px-4">Batal</a>
        </div>
    </form>
</div>
@endsection