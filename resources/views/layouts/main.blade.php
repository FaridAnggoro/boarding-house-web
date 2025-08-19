<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Bootstrap Font Icon CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="../css/main.css">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <link rel="stylesheet" href="../libraries/xzoom/xzoom.css">

    <link rel="shortcut icon" href="{{ url('img/logo-cozy.png') }}" type="">
    <title>Cozy Home | @yield('title')</title>
</head>

<body class="bg-dark">

    <!-- Awal Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container">
            <a class="navbar-brand fs-2 fw-bold" href="#">
                <img src="/img/logo-cozy.png" alt="" width="50" class="d-inline-block align-text-top logo">
                Cozy Home
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#hero">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cari-kos" style="transition: all 0.5s;">Cari Kos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#informasi">Informasi</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="#berita">Artikel</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                    <li class="nav-item dropdown list-inline-item">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Selamat Datang {{ Auth::user()->nama }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            @if (Auth::user()->role->peran == 'Admin')
                            <li>
                                <a class="dropdown-item" href="/admin">Dashboard</a>
                            </li>
                            @elseif (Auth::user()->role->peran == 'Pemilik Kos')
                            <li>
                                <a class="dropdown-item" href="/owner">Dashboard</a>
                            </li>
                            @else
                            <li>
                                <a class="dropdown-item" href="/finder">Dashboard</a>
                            </li>
                            @endif
                            <hr class="dropdown-divider">
                            <li>
                                <a class="dropdown-item" href="/logout">Keluar</a>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link btn" style="background-color: #ff4081; color: #fff;" href="/login" role="button">Masuk / Daftar</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <!-- Akhir Navbar -->

    @yield('content')

    <!-- Awal Footer -->
    <footer class="border-top p-5" style="margin-top: 120px;">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="full">
                        <div class="logo_footer">
                            <a href="#"><img width="210" src="/img/logo-cozy.png" alt="#" /></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <h3 class="text-white pb-3">Cozy Home</h3>
                                <div class="col-md-6">
                                    <div class="widget_menu text-white lh-lg">
                                        <ul class="list-unstyled">
                                            <li><a href="/" class="text-decoration-none fw-light text-white">Beranda</a></li>
                                            <li><a href="{{ url('about') }}" class="text-decoration-none fw-light text-white">Tentang Kami</a></li>
                                            <li><a href="{{ url('profile-finder-index') }}" class="text-decoration-none fw-light text-white">Profile</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="widget_menu text-white lh-lg">
                                        <ul class="list-unstyled">
                                            <li><a href="#" class="text-decoration-none fw-light text-white">Pusat Bantuan</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="widget_menu text-white fw-light">
                                <h3 class="text-white pb-3">Hubungi Kami</h3>
                                <div>
                                    <ul class="list-unstyled lh-lg">
                                        <li>
                                            <i class="bi bi-whatsapp"></i>
                                            <a href="" class="text-decoration-none text-white text-lighter">081380090207</a>
                                        </li>
                                        <li>
                                            <i class="bi bi-envelope-fill"></i>
                                            <a href="" class="text-decoration-none text-white text-lighter">faridanggoro01@gmail.com</a>
                                        </li>
                                    </ul>
                                </div>
                                <span>Jam Operasional</span>
                                <div>
                                    <ul class="list-unstyled">
                                        <li>Senin - Jumat: 10.00 - 19.00</li>
                                        <li>Sabtu - Minggu: 10.30 - 17.00</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Akhir Footer -->

    <div class="cpy_ p-2" style="background-color: #383c44;">
        <p class="mx-auto text-white text-center">© 2024 All Rights Reserved By <a href="https://html.design/" class="text-decoration-none" style="color: #ff4081;">Farid Anggoro</a><br>

            Distributed By <a href="https://themewagon.com/" target="_blank" class="text-decoration-none" style="color: #ff4081;">Cozy Home</a>

        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <script src="../js/app.js"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        const map = L.map('map').setView([-6.324936080651669, 106.86546885175446], 10);

        const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        var marker1 = L.marker([-6.303725890057743, 106.86986111286951], {}).addTo(map).bindPopup("<h5>Kos Panorama</h5> <p>Rumah Kos <small> (-6.303845435695944, 106.86914054778903) </small> </p> <img src='../img/kos-2.png' width= 280px; />").openPopup();
        var marker2 = L.marker([-6.3063217090879204, 106.87115636566755], {}).addTo(map).bindPopup("<h5>Kos H Eko</h5> <p>Rumah Kos <small> (-6.3063217090879204, 106.87115636566755) </small> </p> <img src='../img/kos-1.png' width= 280px; />").openPopup();
        var marker4 = L.marker([-6.3055460107329715, 106.86822288866257], {}).addTo(map).bindPopup("<h5>Kos Bu Anis</h5> <p>Rumah Kos <small> (-6.3055460107329715, 106.86822288866257) </small> </p> <img src='../img/kos-3.png' width= 280px; />").openPopup();
    </script>

    <script src="../../../public/libraries/xzoom/xzoom.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.xzoom, .xzoom-gallery').xzoom({
                zoomWidth: 500,
                title: false,
                tint: '#333',
                Xoffset: 15
            })
        })
    </script>


</body>

</html>