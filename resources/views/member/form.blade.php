@extends('layouts.master')

@section('title', isset($member) ? 'Edit Member' : 'Tambah Member')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">{{ isset($member) ? 'Edit Member' : 'Tambah Member' }}</h3>
    </div>
    <div class="box-body">
        <form action="{{ isset($member) ? route('member.update', $member->id_member) : route('member.store') }}" method="POST">
            @csrf
            @if(isset($member))
                @method('PUT')
            @endif
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $member->nama ?? '') }}" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $member->alamat ?? '') }}" required>
            </div>
            <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $member->telepon ?? '') }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('member.index') }}" class="btn btn-default">Batal</a>
        </form>
    </div>
</div>
@endsection
