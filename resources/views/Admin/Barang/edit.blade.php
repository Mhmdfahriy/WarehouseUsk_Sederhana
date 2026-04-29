@extends('layouts.app')

@section('content')
<div class="p-3">
    <h3>Edit Barang</h3>
    <hr>

    <form action="/barang/{{ $barang->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="d-block fw-bold">Nama Barang</label>
            <input type="text" name="name" value="{{ $barang->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="d-block fw-bold">Supplier</label>
            <select name="supplier_id" class="form-control" required>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" {{ $barang->supplier_id == $s->id ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="d-block fw-bold">Satuan</label>
                <input type="text" name="satuan" value="{{ $barang->satuan }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="d-block fw-bold">Stok Minimum</label>
                <input type="number" name="stok_minimum" value="{{ $barang->stok_minimum }}" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="d-block fw-bold text-muted">Stok Awal (Kunci)</label>
            <input type="number" value="{{ $barang->stok_awal }}" class="form-control bg-light" readonly>
            <small class="text-muted">Stok awal tidak dapat diubah.</small>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary px-4">Update Data</button>
            <a href="/barang" class="btn btn-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection