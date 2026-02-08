@extends('layouts.app')

@section('content')
@include('includes.navbar')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-header">Edit Pelanggan</div>
                <div class="card-body">

                    <form action="{{ route('pelanggan.update', $pelanggan->PelangganID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text"
                                   class="form-control"
                                   name="NamaPelanggan"
                                   value="{{ old('NamaPelanggan', $pelanggan->NamaPelanggan) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="Alamat"
                                      class="form-control"
                                      rows="3">{{ old('Alamat', $pelanggan->Alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="text"
                                   name="NoTelepon"
                                   class="form-control"
                                   value="{{ old('NoTelepon', $pelanggan->NoTelepon) }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
