@extends('layouts.app')

@section('content')
@include('includes.navbar')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Tambah Produk</div>

                <div class="card-body">
                    <form action="{{ route('produk.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="NamaProduk" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Harga</label>
                            <textarea name="Harga" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="text" name="Stok" class="form-control">
                        </div>

                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection