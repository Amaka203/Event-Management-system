<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/public">
    <meta charset="utf-8">
    <title>Dashboard | Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
        content="A fully featured admin theme which can be used to build CRM, CMS, etc., Tailwind, TailwindCSS, Tailwind CSS 3"
        name="description">
    <meta content="Coderthemes" name="author">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('dashboard_assets/images/favicon.ico') }}">

    <!-- plugin css -->
    <link href="{{ asset('dashboard_assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet"
        type="text/css">

    <!-- App css -->
    <link href="{{ asset('dashboard_assets/css/app.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Icons css -->
    <link href="{{ asset('dashboard_assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Theme Config Js -->
    <script src="{{ asset('dashboard_assets/js/config.js') }}"></script>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>

<body>

    <div class="flex wrapper">

        <!-- Sidenav Menu -->
        @include('partials.admin.sidebar')
        <!-- Sidenav Menu End  -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="page-content">

            <!-- Topbar Start -->
            @include('partials.admin.header')
            <!-- Topbar End -->

            

            @yield('content')


            <!-- Footer Start -->
            @include('partials.admin.footer')
            <!-- Footer End -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>



    <!-- Plugin Js -->
    <script src="{{ asset('dashboard_assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/lucide/umd/lucide.min.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/%40frostui/tailwindcss/frostui.js') }}"></script>

    <!-- App Js -->
    <script src="{{ asset('dashboard_assets/js/app.js') }}"></script>

    <!-- Apex Charts js -->
    <script src="{{ asset('dashboard_assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Vector Map Js -->
    <script src="{{ asset('dashboard_assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/jsvectormap/maps/world.js') }}"></script>

    <!-- Dashboard App js -->
    <script src="{{ asset('dashboard_assets/js/pages/dashboard.js') }}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
    @if (session('success') || session('error') || session('info') || session('warning'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @if (session('success'))
                    iziToast.success({
                        title: 'Success',
                        message: @json(session('success')),
                        position: 'topRight',
                        timeout: 5000,
                        pauseOnHover: true,
                        progressBar: true,
                        animateInside: true,
                        transitionIn: 'fadeInLeft',
                        transitionOut: 'fadeOutRight'
                    });
                @elseif (session('error'))
                    iziToast.error({
                        title: 'Error',
                        message: @json(session('error')),
                        position: 'topRight',
                        timeout: 5000,
                        pauseOnHover: true,
                        progressBar: true,
                        animateInside: true,
                        transitionIn: 'fadeInLeft',
                        transitionOut: 'fadeOutRight'
                    });
                @elseif (session('info'))
                    iziToast.info({
                        title: 'Info',
                        message: @json(session('info')),
                        position: 'topRight',
                        timeout: 5000,
                        pauseOnHover: true,
                        progressBar: true,
                        animateInside: true,
                        transitionIn: 'fadeInLeft',
                        transitionOut: 'fadeOutRight'
                    });
                @elseif (session('warning'))
                    iziToast.warning({
                        title: 'Warning',
                        message: @json(session('warning')),
                        position: 'topRight',
                        timeout: 5000,
                        pauseOnHover: true,
                        progressBar: true,
                        animateInside: true,
                        transitionIn: 'fadeInLeft',
                        transitionOut: 'fadeOutRight'
                    });
                @endif
            });
        </script>
    @endif
</body>

</html>