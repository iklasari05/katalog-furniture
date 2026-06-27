@extends('layouts.app')

@section('content')

<div class="card shadow">

    <img src="{{ asset('assets/images/'.$furniture->image) }}"
         class="card-img-top"
         height="500">

    <div class="card-body">

        <h2>{{ $furniture->name }}</h2>

        <p><b>Kategori :</b> {{ $furniture->category }}</p>

        <p><b>Material :</b> {{ $furniture->material }}</p>

        <p><b>Ukuran :</b> {{ $furniture->dimensions }}</p>

        <p><b>Harga :</b> Rp {{ number_format($furniture->price) }}</p>

        <a href="/" class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection