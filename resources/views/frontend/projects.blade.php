@extends('frontend.layouts.layout')

@section('title', 'Projects - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')

@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')


<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Projects </h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Projects </li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->


<!-- Our Core Feature Section Start -->
<div class="our-services-royal light-section">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Featured Projects</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Powering Success Across India</h2>
                    <p>A growing portfolio of residential, commercial, industrial, and utility-scale solar projects.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp">
                    <div class="service-item-image-royal">
                        <a href="" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/01.png')}}" alt="500 kW Industrial Rooftop">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="">Delhi NCR</a></h2>
                            <p>500 kW Industrial Rooftop</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item-image-royal">
                        <a href="" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/02.png')}}" alt="1 MW Factory Solar Plant">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="">Haryana</a></h2>
                            <p>1 MW Factory Solar Plant</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item-image-royal">
                        <a href="" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/0.png')}}" alt="250 kW Commercial Rooftop">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="">Noida</a></h2>
                            <p>250 kW Commercial Rooftop</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item-image-royal">
                        <a href="" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/03.png')}}" alt="5 MW Ground Mount Project">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="">Gujarat</a></h2>
                            <p>5 MW Ground Mount Project</p>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-12">
                <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.6s">
                    <div class="satisfy-client-images">
                        <div class="satisfy-client-image add-more">
                            <img src="{{asset('assets/images/icon-phone-white.svg')}}" alt="">
                        </div>
                    </div>
                    <p>Explore our complete range of solar solutions designed for homes, businesses, industries, and utility-scale projects - <a href="solutions.html">View All Projects</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Core Feature Section End -->



@endsection