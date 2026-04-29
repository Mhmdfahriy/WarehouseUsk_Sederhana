@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="mb-3">
        <h4 class="mb-1">Inventory Out (Barang Keluar)</h4>
        <a href="/inventory-out/create" class="btn btn-danger btn-sm">+ Barang Keluar</a>
    </div>


    @if(session('success'))
        <div class="alert alert-success p-2 small">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-sm">
        <thead class="table-danger text-center">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Stok Saat Ini</th>
                <th>Jumlah Keluar</th>
                <th>Stok Akhir</th> 
                <th>Tujuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            @php
                // Logika sederhana: Karena stok_saat_ini di tabel barang sudah terupdate, 
                // kita bisa menampilkan kondisi stok saat ini dari relasi barang.
                $stok_sebelum = $d->barang->stok_saat_ini + $d->jumlah_keluar;
                $stok_sesudah = $d->barang->stok_saat_ini;
            @endphp
            <tr class="text-center">
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($d->tanggal_keluar)->format('d/m/Y') }}</td>
                <td class="text-start">{{ $d->barang->name ?? '-' }}</td>
                <td class="table-secondary">{{ $stok_sebelum }}</td>
                <td class="text-danger fw-bold">- {{ $d->jumlah_keluar }}</td>
                <td class="table-success fw-bold">{{ $stok_sesudah }}</td>
                <td class="text-start small">{{ $d->tujuan }}</td>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection