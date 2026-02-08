@extends('layouts.app')

@section('content')

    @include('includes.navbar')
    <div class="container">
        <h4>Detail Penjualan</h4>

        <div class="card">
            <div class="card-body">
                <p><strong>ID Penjualan:</strong> {{ $penjualan->PenjualanID }}</p>
                <p><strong>Tanggal:</strong> {{ $penjualan->TanggalPenjualan }}</p>
                <p><strong>Total:</strong> Rp {{ number_format($penjualan->TotalHarga, 0, ',', '.') }}</p>

                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection