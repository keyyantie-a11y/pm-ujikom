@extends('layouts.app')

@section('content')
@include('includes.navbar')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Tambah Pelanggan</div>

                <div class="card-body">
                    <form action="{{ route('pelanggan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text"
                                   name="NamaPelanggan"
                                   value="{{ old('NamaPelanggan') }}"
                                   class="form-control @error('NamaPelanggan') is-invalid @enderror">

                            @error('NamaPelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="Alamat"
                                      class="form-control @error('Alamat') is-invalid @enderror"
                                      rows="3">{{ old('Alamat') }}</textarea>

                            @error('Alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="text"
                                   name="NoTelepon"
                                   value="{{ old('NoTelepon') }}"
                                   class="form-control @error('NoTelepon') is-invalid @enderror">

                            @error('NoTelepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-primary">Simpan</button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
