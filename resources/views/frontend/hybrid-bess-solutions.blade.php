@extends('frontend.layouts.layout')

@section('title', 'Hybrid & BESS Solutions  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')

@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')




<!-- Stay Informed Modal Start -->
<div class="modal fade" id="stayInformedModal" tabindex="-1" aria-labelledby="stayInformedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="stayInformedModalLabel">
                    Register Your Interest
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-4">
                    Stay informed about our upcoming Hybrid Energy, Battery Storage,
                    Wind Energy, Green Hydrogen solutions, and renewable energy opportunities.
                </p>

                <form action="#" method="POST">

                    <div class="row">

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="name"
                                placeholder="Full Name *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="email" class="form-control" name="email"
                                placeholder="Email Address *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="company_name"
                                placeholder="Company Name">
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="industry_type"
                                placeholder="Industry Type">
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <input type="text" class="form-control" name="location"
                                placeholder="Location">
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="4" name="message"
                                placeholder="Areas of Interest (Hybrid Energy, BESS, Wind, Green Hydrogen, etc.)"></textarea>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn-default">
                                Subscribe & Stay Updated
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
<!-- Stay Informed Modal End -->

<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Hybrid & BESS Solutions</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Hybrid & BESS Solutions</li>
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
                            <img src="{{asset('assets/images/services/hybrid-bess-solutions.webp')}}" alt="">
                        </figure>
                    </div>

                    <div class="service-entry">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Hybrid Solar & Battery Energy Storage Solutions (BESS)</h2>

                        <p class="wow fadeInUp">
                            The future of energy lies in intelligent power management. Seeon Solar Energy Solutions offers advanced Hybrid Solar and Battery Energy Storage System (BESS) solutions that combine solar generation with energy storage technology to deliver reliable, efficient, and sustainable power. These systems enable businesses, industries, institutions, and commercial facilities to maximize solar utilization while ensuring uninterrupted energy availability.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            By integrating battery storage with solar power, organizations can store excess energy generated during the day and utilize it during peak demand periods, grid outages, or nighttime operations. Hybrid energy systems provide greater energy independence, improved operational reliability, and long-term protection against rising electricity costs.
                        </p>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">What We Offer</h2>

                            <p class="wow fadeInUp">
                                Our hybrid renewable energy solutions are designed to help organizations optimize energy consumption, improve resilience, and prepare for the next generation of clean power infrastructure.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Solar + Battery Energy Storage (BESS) integration</li>
                                    <li>Peak load management and demand optimization</li>
                                    <li>Backup power and energy resilience solutions</li>
                                    <li>Smart energy management systems</li>
                                    <li>Grid-support and energy balancing capabilities</li>
                                    <li>Commercial, industrial, and institutional applications</li>
                                    <li>Customized hybrid system design and deployment</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Benefits of Hybrid Solar + Storage</h2>

                            <p class="wow fadeInUp">
                                Hybrid energy systems provide a strategic advantage by combining renewable energy generation with advanced storage technology. This approach allows organizations to maximize solar self-consumption while maintaining consistent power availability.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp">
                                <ul>
                                    <li>Round-the-clock power availability</li>
                                    <li>Reduced dependence on the electricity grid</li>
                                    <li>Enhanced protection during outages and disruptions</li>
                                    <li>Lower peak demand charges and energy costs</li>
                                    <li>Improved grid stability and power quality</li>
                                    <li>Greater renewable energy utilization</li>
                                    <li>Future-ready infrastructure for evolving energy markets</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Future-Ready Energy Solutions</h2>

                            <p class="wow fadeInUp">
                                As the energy landscape continues to evolve, businesses are seeking smarter and more resilient power solutions. Hybrid solar and battery storage systems provide the flexibility required to adapt to changing energy demands, sustainability targets, and grid conditions while delivering long-term operational and financial benefits.
                            </p>

                            <p class="wow fadeInUp">
                                These technologies represent an important step toward decentralized, intelligent, and carbon-neutral energy ecosystems that will define the future of industrial and commercial power consumption.
                            </p>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Coming Soon</h2>

                            <p class="wow fadeInUp">
                                Seeon Solar Energy Solutions is continuously expanding its renewable energy portfolio to support the next generation of clean energy infrastructure.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp">
                                <ul>
                                    <li>Wind Energy Solutions</li>
                                    <li>Green Hydrogen Integration</li>
                                    <li>Advanced Energy Storage Technologies</li>
                                    <li>Integrated Renewable Energy Parks</li>
                                </ul>
                            </div>

                            <p class="wow fadeInUp">
                                Stay connected with us to receive updates on these upcoming technologies and future project opportunities.
                            </p>
                        </div>

                        <div class="service-key-benefits">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Key Benefits</h2>

                            <p class="wow fadeInUp">
                                Hybrid energy systems offer a powerful combination of sustainability, reliability, and cost optimization for modern businesses and institutions.
                            </p>

                            <div class="service-key-benefits-body">

                                <div class="service-benefit-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('assets/images/service-benefit-image.jpg')}}" alt="Hybrid Solar and Battery Storage">
                                    </figure>
                                </div>

                                <div class="service-benefit-item-list">

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-1.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>24/7 Energy Availability</h3>
                                            <p>Store excess solar power and use it whenever needed, including evenings and outages.</p>
                                        </div>
                                    </div>

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-2.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Grid Stability & Reliability</h3>
                                            <p>Improve energy resilience while supporting stable and efficient power management.</p>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" class="btn-default" data-bs-toggle="modal" data-bs-target="#stayInformedModal">
                                Register Your Interest
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Service Single End -->

@endsection