@extends ('layouts.master')

@section('title')
    Dashboard
@endsection

@section('breadcrumb')
    @parent 
    <li class="active">Dashboard</li>
@endsection

@section("content")
<div class="row">
        <!-- Small boxes (Stat box) -->
        <!-- Box produk dihapus karena route produk.index sudah tidak ada -->
        <!-- <div class="col-lg-6 col-xs-12">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3>150</h3>
                    <p>New Orders</p>
            </div>
            <div class="icon">
                <i class="ion ion-bag"></i>
            </div>
            {{-- <a href="{{ route('produk.index') }}" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> --}}
        </div>
    </div> -->
        <!-- ./col -->
        <div class="col-lg-6 col-xs-12">
            <!-- small box -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3>44</h3>

                    <p>User Registrations</p>
                </div>
                <div class="icon">
                    <i class="ion ion-person-add"></i>
                </div>
                <a href="{{ route('user-registrations') }}" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <!-- ./col -->
    </div>
    <!-- /.row -->
    <!-- Main row -->
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">{{ session('chart_title', 'Monthly Recap Report') }}</h3>

                    <div class="box-tools pull-right">
                        <a href="{{ route('dashboard.settings') }}" class="btn btn-box-tool" title="Pengaturan"><i class="fa fa-cog"></i></a>
                        <a href="{{ route('sales.label.settings') }}" class="btn btn-box-tool" title="Pengaturan Label Chart"><i class="fa fa-font"></i></a>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-box-tool dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-wrench"></i></button>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="#">Action</a></li>
                                <li><a href="#">Another action</a></li>
                                <li><a href="#">Something else here</a></li>
                                <li class="divider"></li>
                                <li><a href="#">Separated link</a></li>
                            </ul>
                        </div>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
                    </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p class="text-center">
                                <strong>Sales: {{ session('sales_period', '1 Jan, 2025 - 30 Jul, 2025') }}</strong>
                            </p>

                            <div class="chart">
                                <!-- Sales Chart Canvas -->
                                <canvas id="salesChart" style="height: 180px;"></canvas>
                            </div>
                            <!-- /.chart-responsive -->
                        </div>
                        <!-- /.col -->
                        <div class="col-md-4">
                            <p class="text-center">
                                <strong>Goal Completion</strong>
                            </p>

                            <div class="progress-group">
                                @php $goals = session('goals', [
                                    ['label' => 'Add Products to Cart', 'current' => 160, 'target' => 200, 'color' => 'aqua'],
                                    ['label' => 'Complete Purchase', 'current' => 310, 'target' => 400, 'color' => 'red'],
                                    ['label' => 'Visit Premium Page', 'current' => 480, 'target' => 800, 'color' => 'green'],
                                    ['label' => 'Send Inquiries', 'current' => 250, 'target' => 500, 'color' => 'yellow'],
                                ]); @endphp
                                @foreach($goals as $goal)
                                <div class="progress-group">
                                    <span class="progress-text">{{ $goal['label'] }}</span>
                                    <span class="progress-number"><b>{{ $goal['current'] }}</b>/{{ $goal['target'] }}</span>
                                    <div class="progress sm">
                                        <div class="progress-bar progress-bar-{{ $goal['color'] }}" style="width: {{ $goal['target'] > 0 ? ($goal['current']/$goal['target'])*100 : 0 }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <!-- /.progress-group -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- ./box-body -->
                <div class="box-footer">
                    <div class="row">
                        <div class="col-sm-3 col-xs-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> 17%</span>
                                <h5 class="description-header">Rp35.210.430</h5>
                                <span class="description-text">TOTAL REVENUE</span>
                            </div>
                            <!-- /.description-block -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-3 col-xs-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-yellow"><i class="fa fa-caret-left"></i> 0%</span>
                                <h5 class="description-header">Rp10.390.900</h5>
                                <span class="description-text">TOTAL COST</span>
                            </div>
                            <!-- /.description-block -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-3 col-xs-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-green"><i class="fa fa-caret-up"></i> 20%</span>
                                <h5 class="description-header">Rp24.813.530</h5>
                                <span class="description-text">TOTAL PROFIT</span>
                            </div>
                            <!-- /.description-block -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-3 col-xs-6">
                            <div class="description-block">
                                <span class="description-percentage text-red"><i class="fa fa-caret-down"></i> 18%</span>
                                <h5 class="description-header">1.200</h5>
                                <span class="description-text">GOAL COMPLETIONS</span>
                            </div>
                            <!-- /.description-block -->
                        </div>
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.box-footer -->
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div> <!-- /.row (main row) -->

    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Riwayat Transaksi Kategori Terakhir</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Tanggal Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $riwayatKategori = \App\Models\Kategori::riwayatKategoriTransaksi(5); @endphp
                            @foreach($riwayatKategori as $i => $item)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $item->nama_produk }}</td>
                                <td>{{ number_format($item->harga,0,',','.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->
@endsection