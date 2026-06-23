@extends('frontend.layouts.layout')
@section('title', 'Residential Solar  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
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
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Residential Solar</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Residential Solar </li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<!-- Page Service Single Start -->
<div class="page-service-single">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 order-2 order-lg-1">

                @include('frontend.side-bar')


            </div>

            <div class="col-lg-8 order-1 order-lg-2">
                <div class="service-single-content">
                    <div class="page-single-image">
                        <figure class="image-anime reveal">
                            <img src="{{asset('assets/images/services/residential-solar.webp')}}" alt="">
                        </figure>
                    </div>

                    <div class="service-entry">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Residential Solar</h2>

                        <p class="wow fadeInUp">
                            Transform your home with reliable and cost-effective rooftop solar solutions from Seeon Solar Energy Solutions. Designed for homeowners across Delhi NCR, our residential solar systems help reduce electricity bills, increase energy independence, and take advantage of government solar subsidy programs. Whether you need a 3kW, 5kW, or larger system, we deliver customized solar solutions tailored to your energy consumption and rooftop space.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            From consultation and site assessment to engineering design, approvals, installation, and commissioning, we provide complete end-to-end EPC services. Our experienced team ensures a smooth and hassle-free solar installation process with fast turnaround times, allowing you to start generating clean energy and savings as quickly as possible.
                        </p>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">What We Offer</h2>

                            <p class="wow fadeInUp">
                                Our residential rooftop solar solutions are engineered to maximize energy production, optimize rooftop utilization, and deliver long-term savings. Every system is designed using advanced engineering practices and premium solar components.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Residential rooftop solar systems starting from 3kW+</li>
                                    <li>CAD-precision solar system design and engineering</li>
                                    <li>High-efficiency branded solar panels and inverters</li>
                                    <li>Complete net-metering application and approval support</li>
                                    <li>Government subsidy guidance and assistance</li>
                                    <li>End-to-end EPC installation and after-sales support</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Local Delhi NCR Experience</h2>

                            <p class="wow fadeInUp">
                                With successful residential solar installations across Delhi, Noida, Greater Noida, Ghaziabad, Gurugram, Faridabad, and surrounding NCR regions, our team understands local regulations, utility requirements, and net-metering procedures. This local expertise helps us deliver projects efficiently while ensuring complete compliance and maximum system performance.
                            </p>
                        </div>

                        <div class="service-key-benefits">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Key Benefits</h2>

                            <p class="wow fadeInUp">
                                Our residential solar solutions help homeowners reduce energy costs, improve sustainability, and enjoy reliable power generation for decades.
                            </p>

                            <div class="service-key-benefits-body">

                                <div class="service-benefit-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('assets/images/service-benefit-image.jpg')}}" alt="Residential Solar Benefits">
                                    </figure>
                                </div>

                                <div class="service-benefit-item-list">

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-1.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Lower Electricity Bills</h3>
                                            <p>Generate your own clean power and significantly reduce monthly electricity expenses.</p>
                                        </div>
                                    </div>

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-2.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Subsidy & Net-Metering Benefits</h3>
                                            <p>Take advantage of government incentives and earn credits for excess energy exported to the grid.</p>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Service Single End -->


@endsection