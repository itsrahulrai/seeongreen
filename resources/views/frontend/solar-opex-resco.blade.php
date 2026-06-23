@extends('frontend.layouts.layout')

@section('title', 'Solar OPEX / RESCO  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')
@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')



<!-- OPEX / RESCO Inquiry Modal Start -->
<div class="modal fade" id="opexModelModal" tabindex="-1" aria-labelledby="opexModelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="opexModelModalLabel">
                    OPEX / RESCO Solar Enquiry
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-4">
                    Discover how a zero-CAPEX solar solution can reduce energy costs and support your sustainability goals. Share your project details and our experts will recommend the most suitable OPEX, IPP, or RESCO model.
                </p>

                <form action="#" method="POST">

                    <div class="row">

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="company_name"
                                placeholder="Company Name *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="contact_person"
                                placeholder="Contact Person *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="email" class="form-control" name="email"
                                placeholder="Email Address *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="tel" class="form-control" name="phone"
                                placeholder="Phone Number *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="project_location"
                                placeholder="Project Location *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <select class="form-control" name="site_type" required>
                                <option value="">Site Type *</option>
                                <option>Industrial</option>
                                <option>Commercial</option>
                                <option>Institutional</option>
                            </select>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="roof_land_area"
                                placeholder="Available Roof / Land Area">
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="electricity_consumption"
                                placeholder="Monthly Electricity Consumption">
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <input type="text" class="form-control" name="project_capacity"
                                placeholder="Preferred Project Capacity (kW / MW)">
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="4" name="message"
                                placeholder="Additional Project Information"></textarea>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn-default">
                                Submit Enquiry
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
<!-- OPEX / RESCO Inquiry Modal End -->

<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Solar OPEX / RESCO</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Solar OPEX / RESCO </li>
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
                            <img src="{{asset('assets/images/services/solar-opex-resco.webp')}}" alt="">
                        </figure>
                    </div>

                    <div class="service-entry">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Solar IPP / OPEX / RESCO Solutions</h2>

                        <p class="wow fadeInUp">
                            Accelerate your transition to clean energy without making a large upfront investment through Seeon Solar Energy Solutions' IPP, OPEX, and RESCO models. Designed for commercial, industrial, institutional, and large energy consumers, these solutions allow organizations to benefit from solar power while preserving capital for core business operations.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            Under the RESCO (Renewable Energy Service Company) model, Seeon designs, finances, installs, owns, operates, and maintains the solar power plant on your premises or designated land. Instead of investing in the system, you simply pay for the electricity generated at a pre-agreed tariff, typically lower than conventional grid power rates.
                        </p>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">What We Offer</h2>

                            <p class="wow fadeInUp">
                                Our flexible OPEX and RESCO solutions help organizations adopt renewable energy with minimal risk and maximum financial efficiency.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Build-Own-Operate solar projects on client-owned land or rooftops</li>
                                    <li>Zero or minimal upfront capital investment</li>
                                    <li>Long-term Power Purchase Agreements (PPAs)</li>
                                    <li>Customized OPEX and RESCO project structures</li>
                                    <li>Commercial, industrial, and institutional applications</li>
                                    <li>Complete project management and operations support</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">How the RESCO Model Works</h2>

                            <p class="wow fadeInUp">
                                With the RESCO model, your organization provides the installation site while Seeon handles the entire project lifecycle—from investment and construction to operation and maintenance. You receive clean solar power without purchasing the system and pay only for the energy consumed.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp">
                                <ul>
                                    <li>No CAPEX investment required</li>
                                    <li>Pay only for electricity generated</li>
                                    <li>Predictable long-term energy costs</li>
                                    <li>Reduced dependence on grid electricity</li>
                                    <li>Immediate sustainability benefits</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Why Choose OPEX / RESCO?</h2>

                            <p class="wow fadeInUp">
                                OPEX-based solar solutions enable organizations to enjoy the benefits of renewable energy without the financial burden and operational responsibilities associated with system ownership.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp">
                                <ul>
                                    <li>Zero upfront capital expenditure</li>
                                    <li>Lower electricity costs from day one</li>
                                    <li>Maintenance and operations included</li>
                                    <li>No technology or performance risk</li>
                                    <li>Improved cash flow management</li>
                                    <li>Scalable for future expansion</li>
                                    <li>Supports ESG and sustainability goals</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-key-benefits">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Key Benefits</h2>

                            <p class="wow fadeInUp">
                                Our OPEX and RESCO offerings provide a practical and cost-effective pathway to renewable energy adoption while eliminating ownership complexities.
                            </p>

                            <div class="service-key-benefits-body">

                                <div class="service-benefit-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('assets/images/service-benefit-image.jpg')}}" alt="Solar RESCO and OPEX Model">
                                    </figure>
                                </div>

                                <div class="service-benefit-item-list">

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-1.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>No Upfront Investment</h3>
                                            <p>Start benefiting from solar energy without significant capital expenditure.</p>
                                        </div>
                                    </div>

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-2.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Maintenance Included</h3>
                                            <p>Our team handles system monitoring, maintenance, and performance optimization.</p>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" class="btn-default" data-bs-toggle="modal" data-bs-target="#opexModelModal">
                                Enquire for OPEX Model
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