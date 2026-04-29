@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="mb-3">
        <h4 class="mb-1">Data Master Barang</h4>
        <a href="/barang/create" class="btn btn-primary btn-sm">+ Tambah Barang</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success p-2">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Supplier</th> {{-- Tambahan Kolom --}}
                <th>Satuan</th>
                <th>Stok Awal</th>
                <th>Stok Saat Ini</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $b)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $b->name }}</td>
                <td>{{ $b->supplier->name ?? 'N/A' }}</td>
                <td>{{ $b->satuan }}</td>
                <td>{{ $b->stok_awal }}</td>
                <td>{{ $b->stok_saat_ini }}</td>
                <td>
                    @if($b->stok_saat_ini <= $b->stok_minimum)
                        <span class="badge bg-danger">Stok Menipis</span>
                    @else
                        <span class="badge bg-success">Aman</span>
                    @endif
                </td>
                <td>
                    <a href="/barang/{{ $b->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/barang/{{ $b->id }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection