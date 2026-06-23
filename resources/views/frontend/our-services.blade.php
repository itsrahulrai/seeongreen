@extends('frontend.layouts.layout')

@section('title', 'Our Service - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India. ')
@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')



<!-- Our Service Section Start -->
<div class="our-services light-section">
    <div class="container">
        <div class="row">
            <!-- Service 01 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item wow fadeInUp">
                    <div class="service-item-image">
                        <figure>
                            <a href="{{route('residential-solar')}}" data-cursor-text="View">
                                <img src="{{asset('assets/images/services/residential-solar.webp')}}" alt="residential-solar">
                            </a>
                        </figure>
                    </div>
                    <div class="service-item-body">
                        <div class="service-item-content">
                            <h2><a href="{{route('residential-solar')}}">Residential Solar</a></h2>
                            <p> Transform your home with reliable and cost-effective rooftop solar solutions from Seeon Solar Energy</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('residential-solar')}}" class="readmore-btn">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 02 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item-image">
                        <figure>
                            <a href="{{route('c-i-solar-solutions')}}" data-cursor-text="View">
                                <img src="{{asset('assets/images/services/solar-solutions.webp')}}" alt="c&i solar solutions">
                            </a>
                        </figure>
                    </div>
                    <div class="service-item-body">
                        <div class="service-item-content">
                            <h2><a href="{{route('c-i-solar-solutions')}}">C&I Solar Solutions</a></h2>
                            <p>Reduce operational costs and improve energy efficiency with customized Commercial & Industrial (C&I) solar</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('c-i-solar-solutions')}}" class="readmore-btn">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 03 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item-image">
                        <figure>
                            <a href="{{route('ground-mount-solar')}}" data-cursor-text="View">
                                <img src="{{asset('assets/images/services/solar-solutions01.webp')}}" alt="Ground Mount Solar">
                            </a>
                        </figure>
                    </div>
                    <div class="service-item-body">
                        <div class="service-item-content">
                            <h2><a href="{{route('ground-mount-solar')}}">Ground Mount Solar</a></h2>
                            <p>Harness the power of large-scale solar energy with professionally engineered Ground-Mount Solar EPC</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('ground-mount-solar')}}" class="readmore-btn">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 04 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item wow fadeInUp">
                    <div class="service-item-image">
                        <figure>
                            <a href="{{route('utility-scale-projects')}}" data-cursor-text="View">
                                <img src="{{asset('assets/images/services/utility-scale-projects.webp')}}" alt="utility-scale-projects">
                            </a>
                        </figure>
                    </div>
                    <div class="service-item-body">
                        <div class="service-item-content">
                            <h2><a href="{{route('utility-scale-projects')}}">Utility Scale Projects</a></h2>
                            <p>Seeon Solar Energy Solutions is actively expanding its presence in the utility-scale renewable energy sector.</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('utility-scale-projects')}}" class="readmore-btn">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 05 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item-image">
                        <figure>
                            <a href="{{route('hybrid-bess-solutions')}}" data-cursor-text="View">
                                <img src="{{asset('assets/images/services/hybrid-bess-solutions.webp')}}" alt="hybrid-bess-solutions">
                            </a>
                        </figure>
                    </div>
                    <div class="service-item-body">
                        <div class="service-item-content">
                            <h2><a href="{{route('hybrid-bess-solutions')}}">Hybrid & BESS Solutions</a></h2>
                            <p>The future of energy lies in intelligent power management. Seeon Solar Energy Solutions offers advanced</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('hybrid-bess-solutions')}}" class="readmore-btn">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 06 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item-image">
                        <figure>
                            <a href="{{route('solar-opex-resco')}}" data-cursor-text="View">
                                <img src="{{asset('assets/images/services/solar-opex-resco.webp')}}" alt="">
                            </a>
                        </figure>
                    </div>
                    <div class="service-item-body">
                        <div class="service-item-content">
                            <h2><a href="s{{route('solar-opex-resco')}}">Solar OPEX / RESCO</a></h2>
                            <p>Accelerate your transition to clean energy without making a large upfront investment through Seeon Solar</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('solar-opex-resco')}}" class="readmore-btn">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Our Service Section End -->



@endsection