    <!-- Topbar Section Start -->
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-7">
                    <div class="topbar-contact-info">
                        <ul>
                            <li><img src="{{asset('assets/images/icon-phone-white.svg')}}" alt=""> <span> </span> <a href="tel:7065707555">+91 7065707555</a></li>
                            <!-- <li><img src="images/icon-mail-white.svg" alt=""> <span> </span> <a href="mailto:gulshankhanna1998@gmail.com"> gulshankhanna1998@gmail.com </a></li> -->
                             <li><img src="{{asset('assets/images/icon-mail-white.svg')}}" alt=""> <span> </span> <a href="mailto:seeongreen@gmail.com"> seeongreen@gmail.com </a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-5 col-md-5">
                    <div class="topbar-social-links">
                        <p> Social Media : </p>
                        <ul>
                            <li><a href="https://www.instagram.com/seeon_greenenergy?igsh=MWlhZTRidmsycWNiNw==" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://www.facebook.com/profile.php?id=61588886492530" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/117474094/admin/dashboard/" target="_blank"><i class="fa-brands fa-linkedin"></i></a></li>
                            <li><a href="https://www.youtube.com/@GulshanKhanna-h8t" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="https://x.com/GulshanKha34887" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
                            <li><a href="https://medium.com/@seeongreen" target="_blank"><i class="fa-brands fa fa-medium"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar Section End -->

    <!-- Header Start -->
    <header class="main-header">
        <div class="header-sticky">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="{{route('home')}}">
                        <img src="{{asset('assets/images/logo.png')}}" width="150px" alt="Logo">
                    </a>

                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('about-us')}}">About us</a>
                                <li class="nav-item submenu"><a class="nav-link" href="#">Solutions</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="{{route('residential-solar')}}">Residential Solar (3kW+)</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{route('c-i-solar-solutions')}}">C&I Solar (10kW+; split into Small-Scale and Large-Scale)</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{route('ground-mount-solar')}}">Ground-Mount Solar</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{route('utility-scale-projects')}}">Utility-Scale Projects</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{route('hybrid-bess-solutions')}}">Hybrid & BESS</a></li>
                                        <li class="nav-item"><a class="nav-link" href="{{route('solar-opex-resco')}}">Solar OPEX/RESCO</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="{{route('projects')}}">Projects</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('case-studies')}}">Case Studies</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('partners')}}">Partners</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('investors')}}">Investors</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('media-insights')}}">Media & Insights</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('careers')}}">Careers</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{route('contact-us')}}">Contact us</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- Main Menu End -->
                    <div class="navbar-toggle"></div>
                </div>
            </nav>
            <div class="responsive-menu"></div>
        </div>
    </header>
    <!-- Header End -->