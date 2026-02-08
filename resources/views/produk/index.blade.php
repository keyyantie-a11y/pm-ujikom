@extends('layouts.app')

@section('content')
    @include('includes.navbar')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-8">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        Data Produk
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-end mb-3">
                            <a href="/produk/create" class="btn btn-primary">
                                Tambah Produk
                            </a>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($produks as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->NamaProduk }}</td>
                                        <td>{{ $item->Harga }}</td>
                                        <td>{{ $item->Stok }}</td>
                                         <td>
    <a href="{{ url('produk/edit/'.$item->ProdukID) }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ url('produk/delete/'.$item->ProdukID) }}"
          method="POST"
          class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin mau dihapus?')">
            Delete
        </button>
    </form>
</td>


                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tidak ada data produk
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $produks->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection