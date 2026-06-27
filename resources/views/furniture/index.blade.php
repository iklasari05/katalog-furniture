@extends('layouts.app')

@section('content')

<h2 class="mb-4">Katalog Furniture</h2>
<div class="row">

@foreach($furnitures as $item)

<div class="col-md-4">

    <div class="card mb-4 shadow">

        <img src="{{ asset('assets/images/'.$item->image) }}"
             class="card-img-top"
             height="300">

        <div class="card-body">

            <h5>{{ $item->name }}</h5>

            <p>Kategori : {{ $item->category }}</p>

            <p>Rp {{ number_format($item->price) }}</p>

            <a href="/detail/{{ $item->id }}"
               class="btn btn-dark">
               Detail
            </a>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection