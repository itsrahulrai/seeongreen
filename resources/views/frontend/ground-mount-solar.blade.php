@extends('frontend.layouts.layout')
@section('title','Ground Mount Solar  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')
@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')


<!-- Ground Mounted Solar Inquiry Modal Start -->
<div class="modal fade" id="groundSolarModal" tabindex="-1" aria-labelledby="groundSolarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="groundSolarModalLabel">
                    Ground-Mounted Solar Project Inquiry
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-4">
                    Planning a commercial solar farm or industrial ground-mounted solar installation?
                    Share your project details and our experts will provide a customized feasibility
                    assessment and proposal.
                </p>

                <form action="#" method="POST">

                    <div class="row">
                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="contact_person"
                                placeholder="Enter Contact Person Name" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="company_name"
                                placeholder="Enter Company Name">
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="tel" class="form-control" name="phone"
                                placeholder="Enter Phone Number" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="email" class="form-control" name="email"
                                placeholder="Enter Email Address" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="project_location"
                                placeholder="Enter Project Location" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="land_area"
                                placeholder="e.g. 5 Acres / 20,000 Sq. Ft." required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="power_capacity"
                                placeholder="e.g. 500 kW / 2 MW" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="energy_consumption"
                                placeholder="e.g. 50,000 kWh" required>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="5" name="message"
                                placeholder="Provide additional details about your project"></textarea>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn-default">
                                Submit Project Details
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
<!-- Ground Mounted Solar Inquiry Modal End -->


<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Ground Mount Solar</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Ground Mount Solar </li>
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
                            <img src="{{asset('assets/images/services/solar-solutions01.webp')}}" alt="">
                        </figure>
                    </div>

                    <div class="service-entry">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Ground-Mount Solar EPC Solutions</h2>

                        <p class="wow fadeInUp">
                            Harness the power of large-scale solar energy with professionally engineered Ground-Mount Solar EPC solutions from Seeon Solar Energy Solutions. Ideal for commercial solar farms, industrial facilities, large campuses, and utility-scale projects, our ground-mounted systems are designed to maximize energy generation while utilizing available land efficiently.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            We provide complete turnkey EPC services covering land assessment, engineering design, procurement, installation, grid integration, and long-term support. Our experienced team manages every stage of project development, ensuring optimal performance, regulatory compliance, and reliable energy generation for decades.
                        </p>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">What We Offer</h2>

                            <p class="wow fadeInUp">
                                Our ground-mounted solar solutions are customized to meet the requirements of industrial consumers, commercial developers, and utility-scale energy projects. Every installation is designed to deliver maximum output and long-term financial returns.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>Commercial and industrial ground-mounted solar plants</li>
                                    <li>Utility-scale and captive solar power projects</li>
                                    <li>Comprehensive land survey and feasibility studies</li>
                                    <li>Advanced engineering and system design</li>
                                    <li>Grid evacuation planning and interconnection support</li>
                                    <li>End-to-end EPC execution and project management</li>
                                    <li>Performance monitoring and O&M services</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">End-to-End Project Development</h2>

                            <p class="wow fadeInUp">
                                Our dedicated engineering team manages every aspect of ground-mounted solar project development, including site assessment, topographical surveys, soil investigations, structural engineering, electrical design, procurement, installation, commissioning, and grid connectivity. This comprehensive approach ensures efficient project delivery and long-term operational reliability.
                            </p>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Trusted Industry Partnerships</h2>

                            <p class="wow fadeInUp">
                                Seeon Solar Energy Solutions collaborates with leading industry partners to deliver high-quality solar infrastructure projects. Our association with KP Green for Gujarat government solar initiatives reflects our commitment to engineering excellence, project quality, and reliable execution standards. These partnerships strengthen our ability to deliver scalable renewable energy solutions across India.
                            </p>
                        </div>

                        <div class="service-key-benefits">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Key Benefits</h2>

                            <p class="wow fadeInUp">
                                Ground-mounted solar systems offer exceptional scalability, energy generation potential, and long-term returns for businesses seeking sustainable power solutions.
                            </p>

                            <div class="service-key-benefits-body">

                                <div class="service-benefit-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('assets/images/service-benefit-image.jpg')}}" alt="Ground Mount Solar EPC Benefits">
                                    </figure>
                                </div>

                                <div class="service-benefit-item-list">

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-1.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Large-Scale Energy Production</h3>
                                            <p>Generate significant amounts of clean electricity with systems designed for maximum efficiency and output.</p>
                                        </div>
                                    </div>

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-2.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Optimized Land Utilization</h3>
                                            <p>Transform available land into a productive renewable energy asset with carefully engineered layouts.</p>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" class="btn-default" data-bs-toggle="modal" data-bs-target="#groundSolarModal">
                                Discuss Your Project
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
