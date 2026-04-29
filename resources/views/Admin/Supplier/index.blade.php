@extends('layouts.app')

@section('content')
<h3>Data Supplier</h3>
<a href="/supplier/create" class="btn btn-primary mb-3">+ Tambah Supplier</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-blue">
        <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No Telepon</th>
        <th>Aksi</th>
        </tr>
    </thead>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->name }}</td>
        <td>{{ $d->address }}</td>
        <td>{{ $d->phone }}</td>
        <td>
            <a href="/supplier/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
            <form action="/supplier/{{ $d->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection