@extends('layouts.app')

@section('content')
<h3>Tambah Supplier</h3>

<form action="/supplier" method="POST">
    @csrf
    <div class="mb-2">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-2">
        <label>Alamat</label>
        <textarea name="address" class="form-control" required></textarea>
    </div>
    <div class="mb-2">
        <label>No Telepon</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="/supplier" class="btn btn-secondary">Batal</a>
</form>
@endsection