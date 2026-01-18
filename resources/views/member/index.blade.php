@extends('layouts.master')

@section('title', 'Daftar Member')

@section('content')
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Daftar Member</h3>
        <a href="{{ route('member.create') }}" class="btn btn-primary btn-sm pull-right">Tambah Member</a>
    </div>
    <div class="box-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $key => $member)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $member->nama }}</td>
                    <td>{{ $member->alamat }}</td>
                    <td>{{ $member->telepon }}</td>
                    <td>
                        <a href="{{ route('member.edit', $member->id_member) }}" class="btn btn-warning btn-xs">Edit</a>
                        <form action="{{ route('member.destroy', $member->id_member) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Yakin hapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data member.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
