<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/beranda" class="brand-link">
        <img src="{{ asset('lte/dist/img/logo-cozy.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Cozy Home</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->nama }}" height="60px" class="rounded-circle">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->nama }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                        with font-awesome or any other icon font library -->
                <li class="nav-item mb-2">
                    <a href="{{ url('owner') }}" class="nav-link">
                        <i class="bi bi-speedometer me-2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="#" class="nav-link">
                        <i class="bi bi-file-earmark-text-fill me-2"></i>
                        <p>
                            Data Kos
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('housing-data') }}" class="nav-link">
                                <i class="bi bi-house-door me-2"></i>
                                <p>Data Rumah Kos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('bedroom-data') }}" class="nav-link">
                                <i class="bi bi-database me-2"></i>
                                <p>Data Fasilitas Kamar Tidur</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('bathroom-data') }}" class="nav-link">
                                <i class="bi bi-database me-2"></i>
                                <p>Data Fasilitas Kamar Mandi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('regulation-data') }}" class="nav-link">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                <p>Data Peraturan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('gallery-data') }}" class="nav-link">
                                <i class="bi bi-image me-2"></i>
                                <p>Data Foto</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('location-data') }}" class="nav-link">
                                <i class="bi bi-geo-alt me-2"></i>
                                <p>Data Lokasi</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- <li class="nav-item mb-2">
                    <a href="#" class="nav-link">
                        <i class="bi bi-cart me-2"></i>
                        <p>
                            Lihat Data Pesanan Kos
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('order') }}" class="nav-link">
                                <i class="bi bi-envelope-paper-fill"></i>
                                <p>Pesanan Kos Masuk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pages/charts/flot.html" class="nav-link">
                                <i class="bi bi-envelope-check-fill"></i>
                                <p>Pesanan Kos Dikonfirmasi</p>
                            </a>
                        </li>
                    </ul>
                </li> -->
                <li class="nav-item">
                    <a href="{{ url('transaction-data') }}" class="nav-link">
                        <i class="bi bi-house-check"></i>
                        <p>
                            Data Penyewaan Kos
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/logout" class="nav-link">
                        <i class="bi bi-box-arrow-left"></i>
                        <p>
                            keluar
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>