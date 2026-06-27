@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard Admin</h2>

<div class="row">

    <div class="col-md-4">
        <div class="card text-center p-4 shadow">
            <h5>Total Furniture</h5>
            <h1>{{ $jumlahFurniture }}</h1>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center p-4 shadow">
            <h5>Total Kategori</h5>
            <h1>{{ $jumlahKategori }}</h1>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center p-4 shadow">
            <h5>Total Admin</h5>
            <h1>{{ $jumlahAdmin }}</h1>
        </div>
    </div>

</div>

<div class="mt-5">

    <a href="{{ route('furniture.index') }}"
       class="btn btn-warning">

        Kelola Furniture

    </a>

    <a href="{{ route('home') }}"
       class="btn btn-primary">

        Lihat Website

    </a>

</div>

@endsection