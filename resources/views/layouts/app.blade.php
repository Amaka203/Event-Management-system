<!doctype html>
<html>

<head>
    <base href="/public">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/splide/splide.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/slim-select/slimselect.css') }}" />
    <title>Eventics</title>



    <!-- tailwind css -->
    <link href="{{ asset('src/output.css') }}" rel="stylesheet" />

    <!-- custom css -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

</head>

<body>
    <!-- overlay -->
    <div class="et-overlay group">
        <div
            class="opacity-0 pointer-events-none group-[.active]:opacity-100 group-[.active]:pointer-events-auto transition ease-linear duration-300  bg-etBlack/80 fixed inset-0 z-[60]">
        </div>
    </div>
    <!-- overlay -->


    <!-- sidebar -->
    <div class="et-sidebar group">
        <div
            class=" group-[.active]:translate-x-0 translate-x-[100%] transition-transform ease-linear duration-300 fixed right-0 w-full max-w-[25%] xl:max-w-[30%] lg:max-w-[40%] md:max-w-[50%] sm:max-w-[60%] xxs:max-w-full bg-[#18377e] h-full z-[100] overflow-auto p-[50px] lg:p-[30px] space-y-[40px]">
            <!-- heading -->
            <div class="et-sidebar-heading">
                <div class="logo flex justify-between items-center">
                    <a href="index.html"><img src="assets/img/logo-white.png" alt="logo"></a>

                    <button type="button"
                        class="et-sidebar-close-btn border border-white/50 w-[45px] aspect-square shrink-0 text-white text-[22px] rounded-full hover:text-etBlue hover:bg-white"><i
                            class="fa-solid fa-xmark"></i></button>
                </div>
            </div>

            <!-- mobile menu -->
            <div class="et-header-nav-in-mobile"></div>
        </div>
    </div>


    <!-- HEADER SECTION START -->
    @include('snippets.header')
    <!-- HEADER SECTION END -->


    @yield('content')

    <!-- FOOTER SECTION START -->
    @include('snippets.footer')
    <!-- FOOTER SECTION END -->

    <!-- JS FILES -->
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/splide/splide.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/slim-select/slimselect.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/fslightbox/fslightbox.js') }}"></script>
    <script src="{{ asset('assets/vendor/splide/splide-extension-auto-scroll.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/lenis/lenis.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/splittype/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/gsap/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/gsap/gsap-scroll-trigger.min.js') }}"></script>
    <script src="../cdnjs.cloudflare.com/ajax/libs/parallax/3.1.0/parallax.min.js"></script>


    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/countdown.js') }}"></script>
    <script src="{{ asset('assets/js/accordion.js') }}"></script>
</body>

</html>