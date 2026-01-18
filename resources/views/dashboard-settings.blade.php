@extends('layouts.master')

@section('title', 'Pengaturan Dashboard')

@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Pengaturan Monthly Recap Report</h3>
    </div>
    <form action="{{ route('dashboard.settings.save') }}" method="POST">
        @csrf
        <div class="box-body">
            <div class="form-group">
                <label>Judul Chart</label>
                <input type="text" name="chart_title" class="form-control" value="{{ old('chart_title', session('chart_title', 'Monthly Recap Report')) }}">
            </div>
            <div class="form-group">
                <label>Periode Penjualan</label>
                <input type="text" name="sales_period" class="form-control" value="{{ old('sales_period', session('sales_period', '1 Jan, 2025 - 30 Jul, 2025')) }}">
            </div>
            <div class="form-group">
                <label>Goal Completion</label>
                <div id="goal-list">
                    @php
                        $goals = session('goals');
                        if (!is_array($goals) || empty($goals)) {
                            $goals = [
                                ['label' => 'Add Products to Cart', 'current' => 160, 'target' => 200, 'color' => 'aqua'],
                                ['label' => 'Complete Purchase', 'current' => 310, 'target' => 400, 'color' => 'red'],
                                ['label' => 'Visit Premium Page', 'current' => 480, 'target' => 800, 'color' => 'green'],
                                ['label' => 'Send Inquiries', 'current' => 250, 'target' => 500, 'color' => 'yellow'],
                            ];
                        }
                    @endphp
                    @foreach($goals as $i => $goal)
                    <div class="row" style="margin-bottom:10px;">
                        <div class="col-md-4"><input type="text" name="goals[{{$i}}][label]" class="form-control" value="{{ $goal['label'] }}" placeholder="Label"></div>
                        <div class="col-md-2"><input type="number" name="goals[{{$i}}][current]" class="form-control" value="{{ $goal['current'] }}" placeholder="Current"></div>
                        <div class="col-md-2"><input type="number" name="goals[{{$i}}][target]" class="form-control" value="{{ $goal['target'] }}" placeholder="Target"></div>
                        <div class="col-md-2">
                            <select name="goals[{{$i}}][color]" class="form-control">
                                <option value="aqua" {{ $goal['color']=='aqua'?'selected':'' }}>Aqua</option>
                                <option value="red" {{ $goal['color']=='red'?'selected':'' }}>Red</option>
                                <option value="green" {{ $goal['color']=='green'?'selected':'' }}>Green</option>
                                <option value="yellow" {{ $goal['color']=='yellow'?'selected':'' }}>Yellow</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-goal">Hapus</button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-info btn-sm" id="add-goal">Tambah Goal</button>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let goalIndex = {{ count($goals) }};
    document.getElementById('add-goal').onclick = function() {
        let html = `<div class='row' style='margin-bottom:10px;'>
            <div class='col-md-4'><input type='text' name='goals[${goalIndex}][label]' class='form-control' placeholder='Label'></div>
            <div class='col-md-2'><input type='number' name='goals[${goalIndex}][current]' class='form-control' placeholder='Current'></div>
            <div class='col-md-2'><input type='number' name='goals[${goalIndex}][target]' class='form-control' placeholder='Target'></div>
            <div class='col-md-2'>
                <select name='goals[${goalIndex}][color]' class='form-control'>
                    <option value='aqua'>Aqua</option>
                    <option value='red'>Red</option>
                    <option value='green'>Green</option>
                    <option value='yellow'>Yellow</option>
                </select>
            </div>
            <div class='col-md-2'><button type='button' class='btn btn-danger btn-sm remove-goal'>Hapus</button></div>
        </div>`;
        document.getElementById('goal-list').insertAdjacentHTML('beforeend', html);
        goalIndex++;
    };
    document.getElementById('goal-list').addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-goal')) {
            e.target.closest('.row').remove();
        }
    });
});
</script>
@endsection
