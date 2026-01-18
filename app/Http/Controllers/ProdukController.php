<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::all()->pluck('nama_kategori','id_kategori');
        return view ('produk.index', compact('kategori'));
    }

    public function data()
    {
        $produk = Produk::leftJoin('kategori','kategori.id_kategori','produk.id_kategori')
            ->select('produk.*','nama_kategori')
            ->orderBy('kode_produk', 'asc')->get();

        return datatables()
            ->of($produk)
            ->addIndexColumn()
            ->addColumn('select_all', function ($produk){
                return '<input type="checkbox" name="id_produk[]" value="' . $produk->id_produk . '">';
            })
            ->addColumn('kode_produk', function ($produk){
                return "<span class='label label-success'>". $produk->kode_produk."</span>";
            })
            ->addColumn('harga_beli', function ($produk){
                return format_uang($produk->harga_beli);
            })
            ->addColumn('harga_jual', function ($produk){
                return format_uang($produk->harga_jual);
            })
            ->addColumn('stok', function ($produk){
                return format_uang($produk->stok);
            })
            ->addColumn('aksi', function ($produk) {
                return '
                <div class="btn-group">
                    <button onclick="editForm(`'. route('produk.update', $produk->id_produk) .'`)" class="btn btn-xs btn-info btn-flat"><i class="fa fa-pencil"></i></button>
                    <button onclick="deleteData(`'. route('produk.destroy', $produk->id_produk) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi','kode_produk','select_all'])
            ->make(true);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $produk = Produk::latest()->first() ?? new Produk();
        $request['kode_produk'] = 'P'. tambah_nol_didepan($produk->id_produk+1, 6);

        // Pastikan input angka tidak ada titik/koma
        $data = $request->all();
        $data['harga_jual'] = preg_replace('/[^0-9]/', '', $data['harga_jual']);
        $data['harga_beli'] = preg_replace('/[^0-9]/', '', $data['harga_beli']);
        $data['diskon'] = preg_replace('/[^0-9]/', '', $data['diskon']);
        $data['stok'] = preg_replace('/[^0-9]/', '', $data['stok']);

        Produk::create($data);

        return response()->json('Data Berhasil Disimpan',200);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::find($id);
        return response()->json($produk);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::find($id);
        $produk->update($request->all());

        return response()->json('Data Berhasil Disimpan',200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::find($id);
        $produk->delete();

        return response (null, 204);
    }

    public function deleteSelected(Request $request)
    {
        foreach ($request->id_produk as $id){
            $produk = Produk::find($id);
            $produk -> delete();
        }
        return response(null,204);
    }

    public function riwayatTransaksi()
    {
        // Ambil 5 transaksi terakhir beserta detail produk
        $riwayat = PenjualanDetail::with(['produk'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
        return $riwayat;
    }
}
