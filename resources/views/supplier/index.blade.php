@extends('layouts.master')

@section('title', 'Daftar Supplier')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Daftar Supplier</h3>
    </div>
    <div class="box-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Contoh Supplier</td>
                    <td>Jl. Melati No. 2</td>
                    <td>08987654321</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
