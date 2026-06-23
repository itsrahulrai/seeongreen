@extends('frontend.layouts.layout')
@section('title', 'Utility Scale Projects  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')

@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')


<!-- Utility Scale Solar Inquiry Modal Start -->
<div class="modal fade" id="utilitySolarModal" tabindex="-1" aria-labelledby="utilitySolarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="utilitySolarModalLabel">
                    Utility Scale Solar Project Inquiry
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-4">
                    Share your utility-scale solar project details, EPC tender requirements,
                    investment opportunities, or partnership proposals. Our team will review
                    your requirements and connect with you promptly.
                </p>

                <form action="#" method="POST">

                    <div class="row">

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="organization_name"
                                placeholder="Organization / Company Name *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="contact_person"
                                placeholder="Contact Person *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="tel" class="form-control" name="phone"
                                placeholder="Phone Number *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="email" class="form-control" name="email"
                                placeholder="Email Address *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="project_location"
                                placeholder="Project Location *" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="project_capacity"
                                placeholder="Project Capacity (MW) *" required>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="3" name="land_details"
                                placeholder="Land Availability Details"></textarea>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="3" name="tender_information"
                                placeholder="EPC Tender Information"></textarea>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="3" name="investment_details"
                                placeholder="IPP / Investment Opportunity Details"></textarea>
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
<!-- Utility Scale Solar Inquiry Modal End -->

<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Utility Scale Projects</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Utility Scale Projects</li>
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
                            <img src="{{asset('assets/images/services/utility-scale-projects.webp')}}" alt="">
                        </figure>
                    </div>

                    <div class="service-entry">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Utility-Scale Solar Projects (Gujarat & Beyond)</h2>

                        <p class="wow fadeInUp">
                            Seeon Solar Energy Solutions is actively expanding its presence in the utility-scale renewable energy sector, delivering large solar infrastructure projects across Gujarat and other high-growth regions in India. Our expertise spans project development, engineering, procurement, construction, grid integration, and long-term operations support for utility-scale solar power plants.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            Through strategic industry partnerships and a growing project pipeline, we are positioned to execute large-scale solar developments ranging from 5 MW to 100 MW+ capacities. Our team combines technical expertise, strong project management capabilities, and regulatory knowledge to ensure successful delivery of utility-scale renewable energy assets.
                        </p>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">What We Offer</h2>

                            <p class="wow fadeInUp">
                                We provide comprehensive utility-scale solar EPC and project development services for Independent Power Producers (IPPs), government agencies, infrastructure developers, and institutional investors seeking reliable renewable energy solutions.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>5 MW to 100 MW+ utility-scale solar projects</li>
                                    <li>Solar farm planning, engineering, and execution</li>
                                    <li>Project feasibility and resource assessment</li>
                                    <li>Grid evacuation and transmission planning</li>
                                    <li>Procurement and supply chain management</li>
                                    <li>Complete EPC delivery and commissioning</li>
                                    <li>Operations, maintenance, and asset management</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Gujarat Collaboration & Project Pipeline</h2>

                            <p class="wow fadeInUp">
                                Gujarat continues to be one of India's leading renewable energy hubs, offering excellent solar irradiation, strong infrastructure, and supportive policy frameworks. Through our collaboration with industry-leading partners and project stakeholders, Seeon Solar Energy Solutions is actively participating in the development and execution of large-scale solar opportunities across Gujarat and neighboring states.
                            </p>

                            <p class="wow fadeInUp">
                                Our growing project pipeline includes utility-scale ground-mounted solar farms, captive solar projects, open-access developments, and government-supported renewable energy initiatives designed to meet India's rapidly increasing clean energy demand.
                            </p>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Large Project Execution Capability</h2>

                            <p class="wow fadeInUp">
                                With robust engineering resources and experienced project teams, we are capable of managing utility-scale developments exceeding 5 MW to 10 MW and beyond. From site surveys and detailed engineering to transmission connectivity and final commissioning, our EPC framework ensures efficient project delivery while maintaining strict quality and safety standards.
                            </p>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Government & Institutional Engagement</h2>

                            <p class="wow fadeInUp">
                                We continuously engage with government agencies, public-sector organizations, and infrastructure stakeholders to explore renewable energy opportunities. Where applicable, project collaborations may include Memorandums of Understanding (MoUs), Letters of Intent (LOIs), public-private partnerships, and participation in government-backed solar initiatives, reinforcing our commitment to supporting India's clean energy transition.
                            </p>
                        </div>

                        <div class="service-key-benefits">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Why Choose Seeon for Utility-Scale Solar?</h2>

                            <p class="wow fadeInUp">
                                Our utility-scale project capabilities are built around technical excellence, financial viability, and reliable long-term asset performance.
                            </p>

                            <div class="service-key-benefits-body">

                                <div class="service-benefit-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('assets/images/service-benefit-image.jpg')}}" alt="Utility Scale Solar Projects">
                                    </figure>
                                </div>

                                <div class="service-benefit-item-list">

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-1.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Proven EPC Expertise</h3>
                                            <p>Comprehensive engineering and construction capabilities for large-scale solar infrastructure projects.</p>
                                        </div>
                                    </div>

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-2.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Scalable Project Delivery</h3>
                                            <p>Execution capabilities ranging from 5 MW projects to utility-scale developments exceeding 100 MW.</p>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" class="btn-default" data-bs-toggle="modal" data-bs-target="#utilitySolarModal">
                                Partner With Us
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