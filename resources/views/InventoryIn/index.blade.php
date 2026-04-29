@extends('layouts.app')

@section('content')
<div class="p-3">
    <div class="mb-3">
        <h4 class="mb-1">Inventory In (Barang Masuk)</h4>
        <a href="/inventory-in/create" class="btn btn-primary btn-sm">+ Barang Masuk</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success p-2 small">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th>Stok Awal</th>
                <th>Jumlah Masuk</th>
                <th>Stok Akhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->tanggal_masuk }}</td>
                <td>{{ $d->barang->name }}</td>
                <td>{{ $d->supplier->name ?? 'N/A' }}</td>
                {{-- Stok awal saat transaksi: Stok saat ini dikurang jumlah masuk --}}
                <td>{{ $d->barang->stok_saat_ini - $d->jumlah_masuk }}</td>
                <td class="fw-bold text-success">+{{ $d->jumlah_masuk }}</td>
                <td>{{ $d->barang->stok_saat_ini }}</td>
                <td>
                    <a href="/inventory-in/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/inventory-in/{{ $d->id }}" method="POST" class="d-inline">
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