@extends('layouts.master')

@section('title', 'Tambah Pembelian Detail')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Tambah Pembelian Detail</h3>
    </div>
    <div class="box-body">
        <form action="{{ route('pembelian-detail.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>ID Pembelian</label>
                <input type="number" name="id_pembelian" class="form-control" required>
            </div>
            <div class="form-group">
                <label>ID Produk</label>
                <input type="number" name="id_produk" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Subtotal</label>
                <input type="number" name="subtotal" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pembelian-detail.index') }}" class="btn btn-default">Batal</a>
        </form>
    </div>
</div>
@endsection
