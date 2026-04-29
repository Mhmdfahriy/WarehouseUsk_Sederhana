@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="mb-3">
        <h4 class="mb-1">Stock Opname (Penyesuaian)</h4>
        <a href="{{ route('stock-opname.create') }}" class="btn btn-primary btn-sm">+ Tambah Opname</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success p-2 small">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-sm">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Sistem</th>
                <th>Fisik</th>
                <th>Selisih</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr class="text-center">
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($d->tanggal_opname)->format('d/m/Y') }}</td>
                <td class="text-start">{{ $d->barang->name ?? '-' }}</td>
                <td class="table-secondary">{{ $d->stok_sistem }}</td>
                <td class="fw-bold">{{ $d->stok_fisik }}</td>
                <td class="{{ $d->selisih < 0 ? 'text-danger' : 'text-success' }} fw-bold">
                    {{ $d->selisih > 0 ? '+' : '' }}{{ $d->selisih }}
                </td>
                <td class="text-start small">{{ $d->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection