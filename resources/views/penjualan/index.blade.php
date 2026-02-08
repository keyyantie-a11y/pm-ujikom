@extends('layouts.app')

@section('content')

    @include('includes.navbar')

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0"> Data Penjualan</h3>
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
                + Tambah Penjualan
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width:5%">No</th>
                            <th style="width:20%">Tanggal</th>
                            <th style="width:30%">Pelanggan</th>
                            <th style="width:20%">Total</th>
                            <th style="width:15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualans as $pj)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td class="text-center text-nowrap">
                                    {{ \Carbon\Carbon::parse($pj->TanggalPenjualan)->format('d-m-Y') }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $pj->pelanggan->NamaPelanggan ?? '-' }}
                                </td>

                                <td class="text-end text-nowrap">
                                    Rp {{ number_format($pj->TotalHarga, 0, ',', '.') }}
                                </td>

                                <td class="text-center text-nowrap">
                                    <a href="{{ route('penjualan.show', $pj->PenjualanID) }}" class="btn btn-info btn-sm">
                                        Detail
                                    </a>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Data penjualan belum ada
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection