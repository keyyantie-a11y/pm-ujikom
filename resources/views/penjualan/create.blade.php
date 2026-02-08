@extends('layouts.app')

@section('content')
@include('includes.navbar')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <strong>Tambah Penjualan</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('penjualan.store') }}" method="POST">
                @csrf

                <!-- Pelanggan -->
                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select class="form-control" name="PelangganID" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->PelangganID }}">
                                {{ $p->NamaPelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Produk -->
                <div class="mb-3">
                    <label class="form-label">Produk</label>
                    <select class="form-control" name="ProdukID" required>
                        <option value="">Pilih Produk</option>
                        @foreach ($produk as $pr)
                            <option value="{{ $pr->ProdukID }}">
                                {{ $pr->NamaProduk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Jumlah -->
                <div class="mb-3">
                    <label class="form-label">Jumlah Produk</label>
                    <input type="number" name="JumlahProduk" class="form-control" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
