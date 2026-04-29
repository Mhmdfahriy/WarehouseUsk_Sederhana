@extends('layouts.app')

@section('content')
<div class="container mt-3 small">
    <div class="d-flex justify-content-between mb-2">
        <h5 class="fw-bold">Laporan Transaksi</h5>
        <a href="{{ url('/laporan/transaksi/pdf') }}" class="btn btn-primary btn-sm" target="_blank">Cetak PDF</a>
    </div>

    @foreach(['Masuk' => $barangMasuk, 'Keluar' => $barangKeluar] as $label => $data)
    <h6 class="text-{{ $label == 'Masuk' ? 'success' : 'danger' }} fw-bold">{{ $label }}</h6>
    <table class="table table-bordered table-sm mb-4">
        <thead class="table-light text-center">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>{{ $label == 'Masuk' ? 'Supplier' : 'Tujuan' }}</th>
                <th>Awal</th>
                <th>Qty</th>
                <th>Akhir</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr class="text-center">
                <td>{{ $i + 1 }}</td>
                <td class="fw-bold">{{ date('d/m/y', strtotime($row->tanggal_masuk ?? $row->tanggal_keluar)) }}</td>
                <td class="fw-bold text-start">{{ $row->barang->name }}</td>
                <td class="fw-bold text-start">{{ $row->supplier->name ?? $row->tujuan }}</td>
                <td>{{ $label == 'Masuk' ? $row->barang->stok_saat_ini - $row->jumlah_masuk : $row->barang->stok_saat_ini + $row->jumlah_keluar }}</td>
                <td class="fw-bold text-{{ $label == 'Masuk' ? 'success' : 'danger' }}">{{ $label == 'Masuk' ? '+' : '-' }}{{ $row->jumlah_masuk ?? $row->jumlah_keluar }}</td>
                <td class="fw-bold table-light">{{ $row->barang->stok_saat_ini }}</td>
                <td><span class="badge bg-{{ $row->barang->stok_saat_ini <= $row->barang->stok_minimum ? 'danger' : 'success' }}">
                    {{ $row->barang->stok_saat_ini <= $row->barang->stok_minimum ? 'Menipis' : 'Aman' }}
                </span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach
</div>
@endsection