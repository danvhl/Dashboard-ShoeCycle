@extends('layouts.master')
@section('title','User Registrations')
@section('content')
<div class="box">
    <div class="box-body">
        <h3>User Registrations</h3>
        <p>Statistik pendaftaran user baru setiap bulan.</p>
        <canvas id="userRegChart" height="100"></canvas>
        <hr>
        <h4>Daftar User Terbaru</h4>
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Tanggal Daftar</th></tr></thead>
            <tbody>
                <!-- Contoh statis, bisa diganti data dinamis -->
                <tr><td>1</td><td>Dani</td><td>dani@gmail.com</td><td>2025-06-01</td></tr>
                <tr><td>2</td><td>Admin2</td><td>admin2@gmail.com</td><td>2025-06-10</td></tr>
            </tbody>
        </table>
    </div>
</div>
@push('scripts')
<script>
var ctx = document.getElementById('userRegChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Registrasi User',
            data: [5, 8, 12, 7, 10, 15],
            backgroundColor: 'rgba(0,166,90,0.7)'
        }]
    },
    options: { responsive: true }
});
</script>
@endpush
@endsection
