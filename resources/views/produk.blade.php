@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Halaman Produk</h1>
        <a href="{{ url('/produk/tambah') }}" class="btn btn-primary">Tambah Produk</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Jenis Produk</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < count($produk); $i++)
                <tr>
                    <td>{{ $produk[$i]['kode'] }}</td>
                    <td>{{ $produk[$i]['nama'] }}</td>
                    <td>{{ $produk[$i]['jenis'] }}</td>
                    <td>{{ $produk[$i]['harga'] }}</td>
                </tr>
            @endfor
        </tbody>
    </table>
@endsection
