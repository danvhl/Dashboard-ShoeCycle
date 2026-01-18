<aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->
                <div class="user-panel">
                    <div class="pull-left image">
                        @if(auth()->check() && auth()->user()->profile_photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="img-circle" alt="User Image">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'User') }}" class="img-circle" alt="User Image">
                        @endif
                    </div>
                    <div class="pull-left info">
                        <p>{{ auth()->check() ? auth()->user()->name : 'User' }}</p>
                        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                    </div>
                </div>
                <!-- search form -->
                <!-- /.search form -->
                <!-- sidebar menu: : style can be found in sidebar.less -->
                <ul class="sidebar-menu" data-widget="tree">
                    <li>
                        <a href="{{route('dashboard')}} ">
                            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="header">MASTER</li>
                    <li>
                        <a href="{{route ('kategori.index')}}">
                            <i class="fa fa-cube"></i> <span>Kategori</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('member.index') }}">
                            <i class="fa fa-id-card"></i> <span>Member</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('supplier.index') }}">
                            <i class="fa fa-truck"></i> <span>Supplier</span>
                        </a>
                    </li>
                    <li class="treeview">
                        <a href="{{ route('pembelian-detail.index') }}">
                            <i class="fa fa-arrow-circle-down"></i> <span>Pembelian Detail</span>
                        </a>
                    </li>
                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>
