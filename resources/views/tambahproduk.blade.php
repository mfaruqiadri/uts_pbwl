@extends('layout')

@section('content')
    <h1>Form Tambah Produk</h1>

    <form>
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Kode Produk</label>
                <input type="text" class="form-control" placeholder="Input Kode Produk">
            </div>
            <div class="col-md-3">
                <label>Nama Produk</label>
                <input type="text" class="form-control" placeholder="Input Nama Produk">
            </div>
            <div class="col-md-3">
                <label>Jenis Produk</label>
                <select class="form-select">
                    @for ($i = 0; $i < count($jenis); $i++)
                        <option>{{ $jenis[$i] }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label>Harga</label>
                <input type="number" class="form-control" placeholder="Input Harga">
            </div>
        </div>
        <button class="btn btn-success w-100">Simpan</button>
    </form>
@endsection
