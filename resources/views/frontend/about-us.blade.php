@extends('frontend.layouts.layout')

@section('title', 'About us - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India. ')
@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')

<!-- Page Header Section Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">About us</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About us</li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->



<!-- About Us Section Start -->
<div class="about-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div class="about-us-image-box wow fadeInUp">
                    <div class="about-us-image-box-1">

                        <div class="about-us-image">
                            <figure class="image-anime">
                                <img src="{{asset('assets/images/about-us/01.webp')}}" alt="about">
                            </figure>
                        </div>

                        <div class="about-us-counter-box">
                            <h2><span class="counter">25</span>+</h2>
                            <p>Years Of Experience</p>
                        </div>
                    </div>

                    <div class="about-us-image-box-2">
                        <div class="contact-us-circle">
                            <a href="{{route('contact-us')}}">
                                <img src="{{asset('assets/images/contact-us-circle.svg')}}" alt="">
                            </a>
                        </div>

                        <div class="about-us-image">
                            <figure class="image-anime">
                                <img src="{{asset('assets/images/about-us/02.webp')}}" alt="">
                            </figure>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="about-us-content">
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Trusted By Quality Standards</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Building Confidence Through Quality & Compliance</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s"> At Seeon, every project is designed and executed according to the highest industry standards. Our commitment to engineering excellence, safety, and performance ensures maximum energy generation and long-term reliability.</p>
                    </div>

                    <div class="about-us-body">
                        <div class="about-us-item-list wow fadeInUp" data-wow-delay="0.4s">
                            <!-- About Us Item Start -->
                            <div class="about-us-item">
                                <div class="icon-box">
                                    <img src="{{asset('assets/images/icon-about-us-item-1.svg')}}" alt="">
                                </div>
                                <div class="about-us-item-content">
                                    <h3>ISO Certified Processes</h3>
                                    <p>Our team consists certified with professionals hands-on experience.</p>
                                </div>
                            </div>

                            <div class="about-us-item">
                                <div class="icon-box">
                                    <img src="{{asset('assets/images/icon-about-us-item-2.svg')}}" alt="">
                                </div>
                                <div class="about-us-item-content">
                                    <h3>IEC-Compliant Equipment</h3>
                                    <p>That's why design tailor solar system that maximize efficiency, perform.</p>
                                </div>
                            </div>

                        </div>

                        <div class="about-us-body-image">
                            <figure class="image-anime reveal">
                                <img src="{{asset('assets/images/about-us/03.webp')}}" alt="about">
                            </figure>
                        </div>
                    </div>

                    <div class="about-us-footer wow fadeInUp" data-wow-delay="0.6s">
                        <!-- About Us Button Start -->
                        <div class="about-us-btn">
                            <a href="{{route('contact-us')}}" class="btn-default">Contact us</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="faqs-counter-list wow fadeInUp">

                    <div class="faq-counter-item">
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-our-faq-counter-item-1.svg')}}" alt="">
                        </div>
                        <div class="faq-counter-item-content">
                            <h2><span class="counter">25</span>MW+</h2>
                            <p>Solar Capacity Installed</p>
                        </div>
                    </div>

                    <div class="faq-counter-item">
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-how-it-work-2.svg')}}" alt="">
                        </div>
                        <div class="faq-counter-item-content">
                            <h2><span class="counter">500</span>+</h2>
                            <p>Projects Successfully Delivered</p>
                        </div>
                    </div>

                    <div class="faq-counter-item">
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-our-faq-counter-item-3.svg')}}" alt="">
                        </div>
                        <div class="faq-counter-item-content">
                            <h2><span class="counter">100</span>+</h2>
                            <p>Commercial & Industrial Clients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Us Section End -->


<!-- How It Work Section Start -->
<div class="how-it-work-prime light-section">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Our Process</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">
                        How Our Diagnostic Services Work
                    </h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">
                        We make diagnostic testing simple, accurate, and hassle-free. From booking your appointment to delivering reliable reports, our experienced team ensures a smooth and comfortable experience at every step.
                    </p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="how-work-item-list-prime wow fadeInUp" data-wow-delay="0.4s">
                    <div class="how-work-item-prime item-1">
                        <div class="how-work-item-image-prime">
                            <figure class="image-anime">
                                <img src="{{asset('assets/images/work/how-it-work-item-image-1-prime.jpg')}}" alt="">
                            </figure>
                        </div>
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-how-it-work-item-1-prime.svg')}}" alt="">
                        </div>
                        <!-- Step 01 -->
                        <div class="how-work-item-content-prime">
                            <span>Step 01</span>
                            <h3>Consultation</h3>
                            <p>Understanding your energy needs and project goals.</p>
                        </div>
                    </div>

                    <div class="how-work-item-prime item-2">
                        <div class="how-work-item-image-prime">
                            <figure class="image-anime">
                                <img src="{{asset('assets/images/work/how-it-work-item-image-2-prime.jpg')}}" alt="">
                            </figure>
                        </div>
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-how-it-work-item-2-prime.svg')}}" alt="">
                        </div>
                        <!-- Step 02 -->
                        <div class="how-work-item-content-prime">
                            <span>Step 02</span>
                            <h3>Design & Engineering</h3>
                            <p>Creating optimized solar layouts and system designs.</p>
                        </div>
                    </div>

                    <div class="how-work-item-prime item-3">
                        <div class="how-work-item-image-prime">
                            <figure class="image-anime">
                                <img src="{{asset('assets/images/work/how-it-work-item-image-3-prime.jpg')}}" alt="">
                            </figure>
                        </div>
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-how-it-work-item-3-prime.svg')}}" alt="">
                        </div>
                        <!-- Step 03 -->
                        <div class="how-work-item-content-prime">
                            <span>Step 03</span>
                            <h3>Approvals & Installation</h3>
                            <p>Managing approvals and executing seamless installation.</p>
                        </div>
                    </div>

                    <div class="how-work-item-prime item-4">
                        <div class="how-work-item-image-prime">
                            <figure class="image-anime">
                                <img src="{{asset('assets/images/work/how-it-work-item-image-4-prime.jpg')}}" alt="">
                            </figure>
                        </div>
                        <div class="icon-box">
                            <img src="{{asset('assets/images/icon-how-it-work-item-4-prime.svg')}}" alt="">
                        </div>
                        <!-- Step 04 -->
                        <div class="how-work-item-content-prime">
                            <span>Step 04</span>
                            <h3>Commissioning & Support</h3>
                            <p>System handover with ongoing monitoring and maintenance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- How It Work Section End -->


<!-- Case Study Start -->

<div class="our-pricing-royal">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Success Stories Powered by Seeon</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Real projects. Measurable results. Trusted solar expertise.</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-md-6">
                <div class="pricing-item-royal wow fadeInUp">
                    <div class="pricing-item-header-royal">
                        <div class="pricing-item-header-image-royal">
                            <figure>
                                <img src="{{asset('assets/images/case/01.png')}}" alt="500 kW Solar Installation">
                            </figure>
                        </div>
                        <div class="pricing-item-header-content-royal">
                            <p>500 kW Solar Installation</p>
                            <h2>Delhi NCR</h2>
                        </div>
                    </div>
                    <div class="pricing-body-royal">
                        <div class="pricing-list-royal">
                            <h3>Industrial Rooftop Solar Project</h3>
                            <ul>
                                <li>Reduced dependence on conventional power</li>
                                <li>Optimized rooftop utilization</li>
                                <li>High-efficiency solar modules installed</li>
                                <li>Delivered within the committed timeline</li>
                            </ul>
                        </div>
                        <div class="pricing-btn-royal">
                            <a href="{{route('case-studies')}}" class="btn-default">View Full Case Study</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="pricing-item-royal wow fadeInUp" data-wow-delay="0.2s">
                    <div class="pricing-item-header-royal">
                        <div class="pricing-item-header-image-royal">
                            <figure>
                                <img src="{{asset('assets/images/case/02.png')}}" alt="1 MW Solar Power System">
                            </figure>
                        </div>
                        <div class="pricing-item-header-content-royal">
                            <p>1 MW Solar Power System</p>
                            <h2>Haryana</h2>
                        </div>
                    </div>
                    <div class="pricing-body-royal">
                        <div class="pricing-list-royal">
                            <h3>Commercial Solar Project</h3>
                            <ul>
                                <li>Significant long-term energy savings</li>
                                <li>Sustainable and eco-friendly operations</li>
                                <li>Advanced engineering and quality execution</li>
                                <li>End-to-end EPC management by Seeon</li>
                            </ul>
                        </div>
                        <div class="pricing-btn-royal">
                            <a href="{{route('case-studies')}}" class="btn-default">View Full Case Study</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="pricing-item-royal wow fadeInUp" data-wow-delay="0.4s">
                    <div class="pricing-item-header-royal">
                        <div class="pricing-item-header-image-royal">
                            <figure>
                                <img src="{{asset('assets/images/case/03.png')}}" alt="5 MW Solar Power Plant">
                            </figure>
                        </div>
                        <div class="pricing-item-header-content-royal">
                            <p>5 MW Solar Power Plant</p>
                            <h2>Gujarat</h2>
                        </div>
                    </div>
                    <div class="pricing-body-royal">
                        <div class="pricing-list-royal">
                            <h3>Ground-Mount Solar Project</h3>
                            <ul>
                                <li>Utility-scale power generation</li>
                                <li>Optimized land utilization</li>
                                <li>Long-term system reliability</li>
                                <li>Quality-driven execution</li>
                            </ul>
                        </div>
                        <div class="pricing-btn-royal">
                            <a href="{{route('case-studies')}}" class="btn-default">View Full Case Study</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="pricing-benefit-list-royal wow fadeInUp" data-wow-delay="0.6s">
                    <ul>
                        <li><img src="{{asset('assets/images/icon-pricing-benefit-1.svg')}}" alt="">Utility-scale power generation</li>
                        <li><img src="{{asset('assets/images/icon-pricing-benefit-2.svg')}}" alt="">Optimized land utilization</li>
                        <li><img src="{{asset('assets/images/icon-pricing-benefit-3.svg')}}" alt="">Reliable long-term performance</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection