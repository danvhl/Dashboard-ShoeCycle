@extends('layouts.master')

@section('title', 'Pengaturan Label Chart')

@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Pengaturan Label Chart</h3>
    </div>
    <div class="box-body">
        <form id="labelForm">
            <div class="form-group">
                <label>Label 1</label>
                <input type="text" id="salesLabel1" class="form-control" value="Electronics">
            </div>
            <div class="form-group">
                <label>Label 2</label>
                <input type="text" id="salesLabel2" class="form-control" value="Digital Goods">
            </div>
            <div class="form-group">
                <label>Balik Arah Grafik</label>
                <select id="reverseChart" class="form-control">
                    <option value="0">Normal</option>
                    <option value="1">Dibalik</option>
                </select>
            </div>
            <button type="button" class="btn btn-primary" onclick="saveLabels()">Simpan</button>
        </form>
    </div>
</div>
<script>
function saveLabels() {
    var label1 = document.getElementById('salesLabel1').value;
    var label2 = document.getElementById('salesLabel2').value;
    var reverse = document.getElementById('reverseChart').value;
    sessionStorage.setItem('salesLabel1', label1);
    sessionStorage.setItem('salesLabel2', label2);
    sessionStorage.setItem('reverseChart', reverse);
    window.salesLabel1 = label1;
    window.salesLabel2 = label2;
    window.reverseChart = reverse;
    alert('Pengaturan berhasil diubah! Silakan refresh dashboard.');
}
// Set default value on load
if(sessionStorage.getItem('reverseChart')) {
    document.getElementById('reverseChart').value = sessionStorage.getItem('reverseChart');
}
</script>
@endsection
