<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PembelianDetail;

class PembelianDetailController extends Controller
{
    public function index()
    {
        $data = PembelianDetail::orderByDesc('created_at')->get();
        return view('pembelian_detail.index', compact('data'));
    }

    public function create()
    {
        return view('pembelian_detail.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pembelian' => 'required|integer',
            'id_produk' => 'required|integer',
            'harga_beli' => 'required|integer',
            'jumlah' => 'required|integer',
            'subtotal' => 'required|integer',
        ]);
        PembelianDetail::create($request->all());
        return redirect()->route('pembelian-detail.index')->with('success', 'Data berhasil disimpan');
    }
}
