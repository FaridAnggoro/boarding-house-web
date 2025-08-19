<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ url('img/logo-cozy.png') }}" type="">
    <title>Cozy Home | @yield('title')</title>

    @include('includes.finder.style')

</head>

<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__wobble rounded-circle" src="{{ asset('lte/dist/img/logo-cozy.png') }}" alt="AdminLTELogo" height="100" width="100">
            <h1>Cozy Home</h1>
        </div>

        @include('includes.finder.navbar')

        @include('includes.finder.sidebar')

        <!-- Content Wrapper. Contains page content -->
        @yield('content')
        <!-- /.content-wrapper -->

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->

        @include('includes.finder.footer')

    </div>
    <!-- ./wrapper -->

    @include('includes.finder.script')

</body>

</html>