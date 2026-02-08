<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Produk;

class PenjualanController extends Controller
{
    public function show($id)
{
    $penjualan = Penjualan::with(['pelanggan', 'detailpenjualan.produk'])
        ->findOrFail($id);

    return view('penjualan.show', compact('penjualan'));
}

    public function index()
    {
        $penjualans = Penjualan::with('pelanggan')->get();
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        return view('penjualan.create', [
            'pelanggan' => Pelanggan::all(),
            'produk' => Produk::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'PelangganID' => 'required',
            'ProdukID' => 'required',
            'JumlahProduk' => 'required|numeric|min:1'
        ]);

        $produk = Produk::findOrFail($request->ProdukID);
        $subtotal = $produk->Harga * $request->JumlahProduk;

        $penjualan = Penjualan::create([
            'TanggalPenjualan' => now(),
            'TotalHarga' => $subtotal,
            'PelangganID' => $request->PelangganID
        ]);

        DetailPenjualan::create([
            'PenjualanID' => $penjualan->PenjualanID,
            'ProdukID' => $request->ProdukID,
            'JumlahProduk' => $request->JumlahProduk,
            'Subtotal' => $subtotal
        ]);

        $produk->decrement('Stok', $request->JumlahProduk);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil');
    }
}
