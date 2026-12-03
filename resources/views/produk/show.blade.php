@extends('layouts.main')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Produk</h1>
    <div class="card mb-4">
        <div class="card-header">
            <a href="{{ route('index.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            @if(!empty($id->foto))
                <img src="{{ url('image/' . $id->foto) }}" alt="Foto Produk" class="rounded mb-3" style="max-width: 200px;">
            @else
                <img src="{{ url('image/nophoto.jpg') }}" alt="No Foto" class="rounded mb-3" style="max-width: 200px;">
            @endif
            <p><strong>Nama:</strong> {{ $id->nama }}</p>
            <p><strong>Jenis:</strong> {{ $id->jenis }}</p>
            <p><strong>Harga Jual:</strong> {{ $id->harga_jual }}</p>
            <p><strong>Harga Beli:</strong> {{ $id->harga_beli }}</p>
            <p><strong>Deskripsi:</strong> {{ $id->deskripsi }}</p>
        </div>
    </div>
</div>
@endsection