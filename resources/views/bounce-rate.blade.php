@extends('layouts.master')
@section('title','Bounce Rate')
@section('content')
<div class="box">
    <div class="box-body">
        <h3>Bounce Rate</h3>
        <p>Persentase pengunjung yang keluar dari aplikasi setelah melihat satu halaman saja.</p>
        <div class="alert alert-info">Contoh: Bounce rate rendah menandakan pengunjung tertarik dengan konten Anda.</div>
        <canvas id="bounceRateChart" height="100"></canvas>
    </div>
</div>
@push('scripts')
<script>
// Contoh data statis, bisa diganti dengan data dinamis dari backend
var ctx = document.getElementById('bounceRateChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Bounce Rate (%)',
            data: [40, 38, 35, 32, 30, 28],
            backgroundColor: 'rgba(60,141,188,0.2)',
            borderColor: 'rgba(60,141,188,1)',
            borderWidth: 2,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, max: 100 } }
    }
});
</script>
@endpush
@endsection
