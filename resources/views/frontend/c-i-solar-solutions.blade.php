@extends('frontend.layouts.layout')
@section('title', 'C&I Solar Solutions  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')

@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')


<!-- Solar Inquiry Modal Start -->
<div class="modal fade" id="solarInquiryModal" tabindex="-1" aria-labelledby="solarInquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="solarInquiryModalLabel">
                    Solar Project Inquiry
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-4">
                    Whether you operate a warehouse, factory, institution, or commercial facility,
                    our experts can evaluate your site and recommend the most suitable solar
                    solution for your energy requirements.
                </p>

                <form action="#" method="POST">
                    <div class="row">
                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="contact_person"
                                placeholder="Enter Contact Person Name" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="company_name"
                                placeholder="Enter Company Name" required>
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
                            <input type="text" class="form-control" name="location"
                                placeholder="Enter Project Location" required>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <select class="form-control" name="site_type" required>
                                <option value="">Select Site Type</option>
                                <option>Industrial Facility</option>
                                <option>Commercial Building</option>
                                <option>Warehouse</option>
                                <option>Factory</option>
                                <option>Institution</option>
                                <option>Office Complex</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="consumption"
                                placeholder="e.g. 5000 kWh">
                        </div>

                        <div class="form-group col-md-6 mb-4">
                            <input type="text" class="form-control" name="solar_capacity"
                                placeholder="e.g. 100 kW">
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <textarea class="form-control" rows="5" name="message"
                                placeholder="Tell us about your project requirements"></textarea>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn-default">
                                Submit Inquiry
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
<!-- Solar Inquiry Modal End -->

<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">C&I Solar Solutions</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="./">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">C&I Solar Solutions </li>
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
                            <img src="{{asset('assets/images/services/solar-solutions.webp')}}" alt="">
                        </figure>
                    </div>

                    <div class="service-entry">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Small-Scale Commercial & Industrial Solar (10–500 kW)</h2>

                        <p class="wow fadeInUp">
                            Reduce operational costs and improve energy efficiency with customized Commercial & Industrial (C&I) solar solutions from Seeon Solar Energy Solutions. Designed for warehouses, manufacturing units, educational institutions, hospitals, retail facilities, and SMEs across North India, our solar systems help businesses generate clean energy while significantly lowering dependence on rising grid electricity costs.
                        </p>

                        <p class="wow fadeInUp" data-wow-delay="0.2s">
                            We provide complete end-to-end EPC services, including energy assessment, engineering design, utility approvals, installation, commissioning, and ongoing support. Whether you prefer a direct investment model (CAPEX) or a flexible RESCO/OPEX arrangement, our team helps you choose the most suitable financing option for your business objectives and budget.
                        </p>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">What We Offer</h2>

                            <p class="wow fadeInUp">
                                Our small-scale C&I solar solutions are designed to maximize energy generation, reduce operating expenses, and improve long-term business sustainability. Every project is engineered to match your facility's power consumption and future expansion plans.
                            </p>

                            <div class="service-offer-box-list wow fadeInUp" data-wow-delay="0.2s">
                                <ul>
                                    <li>10 kW to 500 kW customized rooftop solar systems</li>
                                    <li>Warehouses, factories, SMEs, schools, colleges, and hospitals</li>
                                    <li>CAPEX, OPEX, and RESCO financing options</li>
                                    <li>Detailed energy analysis and system design</li>
                                    <li>Net-metering and utility approval assistance</li>
                                    <li>End-to-end EPC execution and maintenance support</li>
                                </ul>
                            </div>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">North India Project Experience</h2>

                            <p class="wow fadeInUp">
                                With successful commercial and industrial solar installations across Delhi NCR, Noida, Greater Noida, Ghaziabad, Gurugram, Faridabad, Sonipat, Panipat, Jaipur, Chandigarh, and other industrial hubs in North India, our team understands local regulations, utility requirements, and business energy challenges. This regional expertise enables us to deliver projects efficiently while ensuring maximum performance and long-term reliability.
                            </p>
                        </div>

                        <div class="service-offer-box">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Example Project</h2>

                            <p class="wow fadeInUp">
                                A 250 kW rooftop solar system installed for a logistics warehouse in Noida helped the client significantly reduce monthly electricity expenses while improving sustainability performance. The project was delivered on schedule and now generates reliable clean energy, reducing dependence on conventional power sources and improving long-term operational savings.
                            </p>
                        </div>

                        <div class="service-key-benefits">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Key Benefits</h2>

                            <p class="wow fadeInUp">
                                Our C&I solar systems help businesses improve profitability, reduce energy costs, and achieve sustainability targets while ensuring reliable power generation.
                            </p>

                            <div class="service-key-benefits-body">

                                <div class="service-benefit-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('assets/images/service-benefit-image.jpg')}}" alt="Commercial and Industrial Solar Benefits">
                                    </figure>
                                </div>

                                <div class="service-benefit-item-list">

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-1.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Lower Operating Costs</h3>
                                            <p>Reduce electricity expenses and improve business profitability through self-generated solar power.</p>
                                        </div>
                                    </div>

                                    <div class="service-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="icon-box">
                                            <img src="{{asset('assets/images/icon-service-benefit-2.svg')}}" alt="">
                                        </div>

                                        <div class="service-benefit-item-content">
                                            <h3>Flexible Financing Options</h3>
                                            <p>Choose CAPEX, OPEX, or RESCO models to adopt solar energy with minimal financial burden.</p>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="button" class="btn-default" data-bs-toggle="modal" data-bs-target="#solarInquiryModal">
                                Schedule a Site Survey
                            </button>

                            <button type="button" class="btn-default ms-2" data-bs-toggle="modal" data-bs-target="#solarInquiryModal">
                                Request Proposal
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
