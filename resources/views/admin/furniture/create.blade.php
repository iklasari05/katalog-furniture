@extends('layouts.app')

@section('content')

<h2 class="mb-4">Tambah Furniture</h2>

<form action="{{ route('furniture.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Nama Furniture</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <input type="text" name="category" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Material</label>
        <input type="text" name="material" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Dimensi</label>
        <input type="text" name="dimensions" class="form-control" placeholder="Contoh: 200 x 80 x 90 cm" required>
    </div>

    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="image" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('furniture.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection