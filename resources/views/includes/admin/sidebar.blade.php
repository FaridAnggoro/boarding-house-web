<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Awal Brand Logo -->
    <a href="/beranda" class="brand-link">
        <img src="{{ asset('lte/dist/img/logo-cozy.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Cozy Home</span>
    </a>
    <!-- Akhir Brand Logo -->

    <!-- Awal Sidebar -->
    <div class="sidebar">

        <!-- Awal Sidebar User -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->nama }}" height="60px" class="rounded-circle">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->nama }}</a>
            </div>
        </div>
        <!-- Akhir Sidebar User -->

        <!-- Awal Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ url('admin') }}" class="nav-link active">
                        <i class="bi bi-speedometer me-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('user-data') }}" class="nav-link">
                        <i class="bi bi-people me-2"></i>
                        Data Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/info-data" class="nav-link">
                        <i class="bi bi-info-circle me-2"></i>
                        Data Informasi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/news-data" class="nav-link">
                        <i class="bi bi-journal me-2"></i>
                        Data Artikel
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="/profile-admin-index" class="nav-link">
                        <i class="bi bi-person me-2"></i>
                        <p>Profile</p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="/logout" class="nav-link">
                        <i class="bi bi-box-arrow-left me-2"></i>
                        Keluar
                    </a>
                </li>
            </ul>
        </nav>
        <!-- Akhir Sidebar Menu -->

    </div>
    <!-- Akhir Sidebar -->

</aside>