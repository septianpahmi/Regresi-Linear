<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link text-center">
        {{-- <img src="dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle"> --}}
        <span class="brand-text font-weight-bold">Dashboard</span>Zazniland
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link{{ request()->routeIs('dashboard') ? ' active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-header">MASTER DATA</li>
                <li class="nav-item">
                    <a href="{{ route('data-tanah') }}"
                        class="nav-link{{ request()->routeIs('data-tanah') ? ' active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>
                            Data Tanah
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('prediksi') }}"
                        class="nav-link{{ request()->routeIs('prediksi') ? ' active' : '' }}">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            Prediksi
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
