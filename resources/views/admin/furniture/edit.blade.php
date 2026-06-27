@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Furniture</h2>

<form action="{{ route('furniture.update',$furniture->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Furniture</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ $furniture->name }}"
               required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <input type="text"
               name="category"
               class="form-control"
               value="{{ $furniture->category }}"
               required>
    </div>

    <div class="mb-3">
        <label>Material</label>
        <input type="text"
               name="material"
               class="form-control"
               value="{{ $furniture->material }}"
               required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number"
               name="price"
               class="form-control"
               value="{{ $furniture->price }}"
               required>
    </div>

    <div class="mb-3">
        <label>Dimensi</label>
        <input type="text"
               name="dimensions"
               class="form-control"
               value="{{ $furniture->dimensions }}"
               required>
    </div>

    <div class="mb-3">

        <label>Gambar Saat Ini</label><br>

        <img src="{{ asset('assets/images/'.$furniture->image) }}"
             width="150"
             class="rounded mb-2">

        <input type="file"
               name="image"
               class="form-control">

    </div>

    <button class="btn btn-warning">
        Update
    </button>

    <a href="{{ route('furniture.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection