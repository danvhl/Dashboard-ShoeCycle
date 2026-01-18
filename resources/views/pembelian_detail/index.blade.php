@extends('layouts.master')

@section('title', 'Pembelian Detail')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Daftar Pembelian Detail</h3>
        <a href="{{ route('pembelian-detail.create') }}" class="btn btn-primary btn-sm pull-right">Tambah Data</a>
    </div>
    <div class="box-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pembelian</th>
                    <th>ID Produk</th>
                    <th>Harga Beli</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->id_pembelian }}</td>
                    <td>{{ $row->id_produk }}</td>
                    <td>{{ number_format($row->harga_beli,0,',','.') }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ number_format($row->subtotal,0,',','.') }}</td>
                    <td>{{ $row->created_at->format('d-m-Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
