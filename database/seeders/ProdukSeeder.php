<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        // ... kode store kamu ...
    }

    public function show(Produk $id)
    {
        return view('produk.show', compact('id'));
    }

    public function edit(Produk $id)
    {
        return view('produk.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        // ... kode update kamu ...
    }

    public function destroy(Produk $id)
    {
        $id->delete();
        return redirect()->route('index.index')->with('success', 'Data berhasil di hapus');
    }
}