<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // data contoh produk (bisa diganti ambil dari DB)
    private function sampleProducts()
    {
        return [
            ['id' => 1, 'name' => 'Bakmie Original', 'price' => 20000, 'type' => 'Makanan'],
            ['id' => 2, 'name' => 'Kaos Lokal', 'price' => 75000, 'type' => 'Fashion'],
            ['id' => 3, 'name' => 'Kopi Tubruk', 'price' => 15000, 'type' => 'Minuman'],
        ];
    }

    // jenis produk untuk options select
    private function productTypes()
    {
        return ['Makanan', 'Minuman', 'Fashion', 'Elektronik', 'Jasa'];
    }

    // halaman daftar produk
    public function index()
    {
        $products = $this->sampleProducts(); // variabel array dikirim ke view
        return view('products.index', compact('products'));
    }

    // halaman form tambah produk
    public function create()
    {
        $types = $this->productTypes(); // variabel array untuk select
        return view('products.create', compact('types'));
    }

    // (opsional) store - hanya contoh menyimpan ke session atau dd
    public function store(Request $request)
    {
        // contoh validasi
        $data = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'type' => 'required|string',
        ]);

        // disini kamu bisa simpan ke DB. Untuk demo, return ke index dengan flash
        return redirect()->route('products.index')->with('success','Produk ditambahkan (demo).');
    }
}
