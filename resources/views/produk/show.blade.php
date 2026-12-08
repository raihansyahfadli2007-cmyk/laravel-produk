@extends('layoutes.main')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('index.index') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Detail Produk</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            Detail: {{ $id->nama }}
        </div>
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $id->nama }}</p>
            <p><strong>Jenis:</strong> {{ $id->jenis }}</p>
            <p><strong>Harga Jual:</strong> {{ $id->harga_jual }}</p>
            <p><strong>Harga Beli:</strong> {{ $id->harga_beli }}</p>
            <p><strong>Deskripsi:</strong> {{ $id->deskripsi ?? '-' }}</p>
            <p><strong>Foto:</strong></p>
            @if(!empty($id->foto) && $id->foto !== 'nophoto.jpg')
                <img src="{{ url('image/' . $id->foto) }}" alt="{{ $id->nama }}" class="rounded" style="width: 100%; max-width: 200px; height: auto;">
            @else
                <img src="{{ url('image/nophoto.jpg') }}" alt="No Foto" class="rounded" style="width: 100%; max-width: 200px; height: auto;">
            @endif
            <div class="mt-4">
                <a href="{{ route('index.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('index.edit', $id->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection