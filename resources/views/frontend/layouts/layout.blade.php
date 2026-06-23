<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>@yield('title', 'Seeon Solar Energy Solutions | Residential, C&I & Utility Solar EPC Company India')</title>
    <meta name="title" content="@yield('meta-title', '')">

        <meta name="description"
            content="@yield('meta-description', 'Seeon is a fast-growing solar EPC & IPP company delivering Residential, C&I, Ground-Mount, Utility-Scale, Hybrid & BESS solar solutions across India with quality-driven engineering and on-time project execution.')">
        <meta name="keywords"
            content="@yield('keywords', 'Seeon Solar, Solar EPC Company India, Residential Solar, Commercial Solar, Industrial Solar, Rooftop Solar, Utility Scale Solar, Ground Mount Solar, Hybrid Solar, BESS Solutions, Solar RESCO, OPEX Solar, Renewable Energy India')">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta name="author" content="Hover Business Services LLP">

    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
    <!-- Custom Fonts Css-->
    <link href="css/fonts.css" rel="stylesheet" media="screen">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="{{asset('assets/css/slicknav.min.css')}}" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.min.css')}}">
    <!-- Font Awesome Icon Css-->
    <link href="{{asset('assets/css/all.min.css')}}" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="{{asset('assets/css/animate.css')}}" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="{{asset('assets/css/mousecursor.css')}}">
    <!-- Main Custom Css -->
    <link href="{{asset('assets/css/custom.css')}}" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @stack('style')
</head>

<body>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="images/loader.svg" alt=""></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Header Area Start Here -->

  
        @include('frontend.includes.header')


    <!-- Header Area End Here -->

        @yield('content')

    <!-- Main Footer Start -->

        @include('frontend.includes.footer')


    <!-- Main Footer End -->

    </footer>

    <!-- <a href="tel:7065707555" class="float-call">
        <i class="fa-solid fa-phone"></i>
    </a>

    <a href="https://wa.me/917065707555" class="float-whatsapp" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
    </a> -->

    <a href="{{route('contact-us')}}" class="float-consultation">
        Get Free Consultation
    </a>

    <!-- Jquery Library File -->
    <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap js file -->
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
    <!-- Validator js file -->
    <script src="{{asset('assets/js/validator.min.js')}}"></script>
    <!-- SlickNav js file -->
    <script src="{{asset('assets/js/jquery.slicknav.js')}}"></script>
    <!-- Swiper js file -->
    <script src="{{asset('assets/js/swiper-bundle.min.js')}}"></script>
    <!-- Counter js file -->
    <script src="{{asset('assets/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.counterup.min.js')}}"></script>
    <!-- Magnific js file -->
    <script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
    <!-- SmoothScroll -->
    <script src="{{asset('assets/js/SmoothScroll.js')}}"></script>
    <!-- Parallax js -->
    <script src="{{asset('assets/js/parallaxie.js')}}"></script>
    <!-- MagicCursor js file -->
    <script src="{{asset('assets/js/gsap.min.js')}}"></script>
    <script src="{{asset('assets/js/magiccursor.js')}}"></script>
    <!-- Text Effect js file -->
    <script src="{{asset('assets/js/SplitText.min.js')}}"></script>
    <script src="{{asset('assets/js/ScrollTrigger.min.js')}}"></script>
    <!-- YTPlayer js File -->
    <script src="{{asset('assets/js/jquery.mb.YTPlayer.min.js')}}"></script>
    <!-- Wow js file -->
    <script src="{{asset('assets/js/wow.min.js')}}"></script>
    <!-- Main Custom js file -->
    <script src="{{asset('assets/js/function.js')}}"></script>
    @stack('scripts')
</body>

</html>