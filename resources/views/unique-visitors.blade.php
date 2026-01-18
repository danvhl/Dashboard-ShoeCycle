@extends('layouts.master')
@section('title','Unique Visitors')
@section('content')
<div class="box">
    <div class="box-body">
        <h3>Unique Visitors</h3>
        <p>Jumlah pengunjung unik aplikasi Anda setiap bulan.</p>
        <canvas id="uniqueVisitorsChart" height="100"></canvas>
        <hr>
        <ul>
            <li>Pengunjung unik bulan ini: <b>1.200</b></li>
            <li>Pengunjung unik bulan lalu: <b>1.050</b></li>
        </ul>
    </div>
</div>
@push('scripts')
<script>
var ctx = document.getElementById('uniqueVisitorsChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Unique Visitors',
            data: [800, 950, 1000, 1100, 1050, 1200],
            backgroundColor: 'rgba(243,156,18,0.2)',
            borderColor: 'rgba(243,156,18,1)',
            borderWidth: 2,
            fill: true
        }]
    },
    options: { responsive: true }
});
</script>
@endpush
@endsection
