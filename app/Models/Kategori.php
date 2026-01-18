<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $primaryKey ='id_kategori';
    protected $guarded = [];

    public static function riwayatKategoriTransaksi($limit = 5)
    {
        return self::orderByDesc('tanggal')
            ->whereNotNull('nama_produk')
            ->whereNotNull('harga')
            ->whereNotNull('tanggal')
            ->limit($limit)
            ->get();
    }
}
