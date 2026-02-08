@extends('layouts.app')
@section('content')
@include('includes.navbar')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Edit Produk</div>
                <div class="card-body">

                    <form action="{{ route('produk.update', $produk->ProdukID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label>Nama Produk</label>
                            <input type="text"
                                   name="NamaProduk"
                                   class="form-control @error('NamaProduk') is-invalid @enderror"
                                   value="{{ old('NamaProduk', $produk->NamaProduk) }}">
                            @error('NamaProduk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Harga</label>
                            <input type="number"
                                   name="Harga"
                                   class="form-control @error('Harga') is-invalid @enderror"
                                   value="{{ old('Harga', $produk->Harga) }}">
                            @error('Harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label>Stok</label>
                            <input type="number"
                                   name="Stok"
                                   class="form-control @error('Stok') is-invalid @enderror"
                                   value="{{ old('Stok', $produk->Stok) }}">
                            @error('Stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
