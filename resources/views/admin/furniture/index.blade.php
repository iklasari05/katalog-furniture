@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Kelola Data Furniture</h2>

    <a href="{{ route('furniture.create') }}" class="btn btn-success">
        + Tambah Furniture
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-dark table-bordered table-hover">

    <thead>

        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Material</th>
            <th>Harga</th>
            <th>Dimensi</th>
            <th width="180">Aksi</th>
        </tr>

    </thead>

    <tbody>

    @forelse($furnitures as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                <img src="{{ asset('assets/images/'.$item->image) }}"
                     width="100"
                     class="rounded">
            </td>

            <td>{{ $item->name }}</td>

            <td>{{ $item->category }}</td>

            <td>{{ $item->material }}</td>

            <td>Rp {{ number_format($item->price) }}</td>

            <td>{{ $item->dimensions }}</td>

            <td>

                <a href="{{ route('furniture.edit',$item->id) }}"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('furniture.destroy',$item->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button
                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                        class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="8" class="text-center">

                Belum ada data furniture.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection