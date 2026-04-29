@extends('layouts.app')

@section('content')
<h3>Edit Supplier</h3>

<form action="/supplier/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="{{ $data->name }}" required>
    </div>
    <div class="mb-2">
        <label>Alamat</label>
        <textarea name="address" class="form-control" required>{{ $data->address }}</textarea>
    </div>
    <div class="mb-2">
        <label>No Telepon</label>
        <input type="text" name="phone" class="form-control" value="{{ $data->phone }}" required>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="/supplier" class="btn btn-secondary">Batal</a>
</form>
@endsection