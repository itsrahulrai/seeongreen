@extends('frontend.layouts.layout')

@section('title', 'Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description',
'Powering a sustainable future with residential, commercial, industrial, and utility-scale solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise across India.')

@section('keywords',
'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar, industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')



<!-- Hero Section Start -->
<div class="hero dark-section">
    <!-- Video Start -->
    <div class="hero-bg-video">
        <video autoplay muted playsinline loop id="myvideo">
            <source src="{{asset('assets/images/vodeo/hero-video.mp4')}}" type="video/mp4">
        </video>
    </div>
    <!-- Video End -->
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <!-- Hero Content Start -->
                <div class="hero-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Seeon Solar Energy Solutions</span>
                        <h1 class="text-anime-style-3" data-cursor="-opaque">India’s Fastest-Growing Solar Solutions</h1>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Powering India with trusted solar solutions for residential, commercial, industrial, and utility projects through expert EPC, IPP, OPEX/RESCO, Hybrid, and Battery Storage services.</p>
                    </div>
                    <!-- Section Title End -->

                    <!-- Hero Content Body Start -->
                    <div class="hero-content-body wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Hero Button Start -->
                        <div class="hero-btn ">
                            <a href="{{route('contact-us')}}" class="btn-default btn-highlighted">Get Free Consultation</a>
                        </div>

                      
                        <!-- Hero Button End -->

                        <!-- Video Play Button Start -->
                        <div class="video-play-button" data-cursor-text="Play">
                            <a href="https://www.youtube.com/@GulshanKhanna-h8t" class="popup-video">
                                <span><i class="fa-solid fa-play"></i></span>
                                <p>Watch Our Story</p>
                            </a>
                        </div>
                        <!-- Video Play Button End -->
                    </div>


                </div>
                <!-- Hero Content End -->
            </div>
        </div>
    </div>
</div>
<!-- Hero Section End -->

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
                            <a href="{{route('about-us')}}" class="btn-default">More About Us</a>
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


<!-- Our Service Section Start -->
<div class="our-services light-section">
    <div class="container">
        <div class="row section-row align-items-end">
            <div class="col-xl-7">
                <div class="section-title">
                    <span class="section-sub-title wow fadeInUp">Our Solutions</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">
                        Complete Solar Energy Solutions for Every Need
                    </h2>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="section-content-btn">
                    <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                        <p>From residential rooftops to utility-scale projects, we deliver reliable EPC, OPEX/RESCO, Hybrid and BESS solutions across India.</p>
                    </div>

                    <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                        <a class="btn-default" href="{{route('our-services')}}">Explore Solutions</a>
                    </div>
                </div>
            </div>
        </div>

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
                            <h2><a href="{{route('solar-opex-resco')}}">Solar OPEX / RESCO</a></h2>
                            <p>Accelerate your transition to clean energy without making a large upfront investment through Seeon Solar</p>
                        </div>
                        <div class="service-item-btn">
                            <a href="{{route('solar-opex-resco')}}" class="readmore-btn">Learn More</a>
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
                    <p>
                        From consultation and engineering to installation and maintenance –
                        <a href="javascript:void(0);">we deliver reliable solar solutions built to perform for decades.</a>
                    </p>
                    <ul>
                        <li><span class="counter">25</span>MW+</li>
                        <li>
                            <i class="fa-solid fa-solar-panel"></i>
                        </li>
                        <li>500+ Projects Delivered</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Service Section End -->

<!-- Why Choose Us Section Start -->
<div class="why-choose-us">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="why-choose-us-content">
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Why Choose Seeon</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Why Businesses & Homeowners Choose Seeon</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We are committed to delivering reliable, high-quality solar solutions you can trust. With expert guidance, advanced technology, and end-to-end support.</p>
                    </div>

                    <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="why-choose-item-content">
                            <h3>Quality-Driven Engineering</h3>
                            <p>Advanced design practices and premium-grade components.</p>
                        </div>
                    </div>
                    <br>
                    <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="why-choose-item-content">
                            <h3>On-Time Project Delivery</h3>
                            <p>Strict project timelines with professional execution.</p>
                        </div>
                    </div>
                    <br>
                    <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="why-choose-item-content">
                            <h3>Transparent Process</h3>
                            <p>Clear communication from consultation to commissioning.</p>
                        </div>
                    </div>
                    <div class="why-choose-btn wow fadeInUp" data-wow-delay="0.2s">
                        <a href="{{route('projects')}}" class="btn-default">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="why-choose-us-image-box">
                    <div class="why-choose-image-box-1 wow fadeInUp">
                        <div class="why-choose-image">
                            <figure>
                                <img src="{{asset('assets/images/services/process.webp')}}" alt="">
                            </figure>
                        </div>

                        <div class="why-choose-scrolling-ticker">
                            <div class="scrolling-ticker-box">
                                <div class="scrolling-content">
                                    <span>Residential Solar Solutions</span>
                                    <span>C&I Solar Projects</span>
                                    <span>Ground Mount Solar EPC</span>
                                    <span>Utility Scale Solar Development</span>
                                    <span>Hybrid & BESS Solutions</span>
                                    <span>Solar OPEX / RESCO Model</span>
                                    <span>Net Metering Support</span>
                                    <span>Turnkey EPC Services</span>
                                    <span>Solar Engineering Excellence</span>
                                    <span>Clean Energy Solutions</span>
                                </div>

                                <div class="scrolling-content">
                                    <span>Residential Solar Solutions</span>
                                    <span>C&I Solar Projects</span>
                                    <span>Ground Mount Solar EPC</span>
                                    <span>Utility Scale Solar Development</span>
                                    <span>Hybrid & BESS Solutions</span>
                                    <span>Solar OPEX / RESCO Model</span>
                                    <span>Net Metering Support</span>
                                    <span>Turnkey EPC Services</span>
                                    <span>Solar Engineering Excellence</span>
                                    <span>Clean Energy Solutions</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="why-choose-us-content">
                        <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="why-choose-item-content">
                                <h3>Future-Ready Solutions</h3>
                                <p>Hybrid systems, battery storage, and scalable energy infrastructure.</p>
                            </div>
                        </div>
                        <br>
                        <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="why-choose-item-content">
                                <h3>Safety & Compliance</h3>
                                <p>Industry-standard safety protocols and regulatory compliance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="why-choose-us-footer wow fadeInUp" data-wow-delay="0.2s">
                    <div class="why-choose-footer-list">
                        <ul>
                            <li>Renewable Energy</li>
                            <li>Residential Solar</li>
                            <li>Sustainable Energy</li>
                            <li>Solar Battery Storage</li>
                        </ul>
                    </div>

                    <div class="section-footer-text section-satisfy-img">
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image add-more">
                                <i><img src="{{asset('assets/images/icon-phone-white.svg')}}" alt=""></i>
                            </div>
                        </div>
                        <p>Ready to power your future with clean energy? <a href="{{route('contact-us')}}">Get a Free Solar Quote</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Why Choose Us Section End -->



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
                        <a href="{{route('projects')}}" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/01.png')}}" alt="500 kW Industrial Rooftop">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="{{route('projects')}}">Delhi NCR</a></h2>
                            <p>500 kW Industrial Rooftop</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item-image-royal">
                        <a href="{{route('projects')}}" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/02.png')}}" alt="1 MW Factory Solar Plant">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="{{route('projects')}}">Haryana</a></h2>
                            <p>1 MW Factory Solar Plant</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="service-item-royal wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item-image-royal">
                        <a href="{{route('projects')}}" data-cursor-text="View">
                            <figure>
                                <img src="{{asset('assets/images/project/0.png')}}" alt="250 kW Commercial Rooftop">
                            </figure>
                        </a>
                    </div>
                    <div class="service-item-body-royal">
                        <div class="service-item-content-royal">
                            <h2><a href="{{route('projects')}}">Noida</a></h2>
                            <p>250 kW Commercial Rooftop</p>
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
                    <p>Explore our complete range of solar solutions designed for homes, businesses, industries, and utility-scale projects - <a href="{{route('projects')}}">View All Projects</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Core Feature Section End -->


<!-- How It Work Section Start -->
<div class="how-it-work-prime light-section">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Our Process</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">
                        How Our Services Work
                    </h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">
                       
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
            @foreach($caseStudies as $caseStudy)

    <div class="col-xl-4 col-md-6">
        <div class="pricing-item-royal wow fadeInUp">

            <div class="pricing-item-header-royal">

                <div class="pricing-item-header-image-royal">
                    <figure>

                        @if($caseStudy->image)
                        <img src="{{ asset($caseStudy->image) }}"
                            alt="{{ $caseStudy->title }}">
                        @else
                        <img src="{{ asset('assets/images/case/01.png') }}"
                            alt="{{ $caseStudy->title }}">
                        @endif

                    </figure>
                </div>

                <div class="pricing-item-header-content-royal">
                    <p>{{ $caseStudy->title }}</p>
                    <h2>{{ $caseStudy->location }}</h2>
                </div>

            </div>

            <div class="pricing-body-royal">

                <div class="pricing-list-royal">

                    <h3>{{ $caseStudy->project_type }}</h3>

                    <ul>

                        @if($caseStudy->features)

                        @foreach($caseStudy->features as $feature)

                        @if(!empty($feature))
                        <li>{{ $feature }}</li>
                        @endif

                        @endforeach

                        @endif

                    </ul>

                </div>

                <div class="pricing-btn-royal">

                    <a href="{{ route('case.study.details',$caseStudy->slug) }}"
                        class="btn-default">

                        View Full Case Study

                    </a>

                </div>

            </div>

        </div>
    </div>

    @endforeach
           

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

<!-- Case Study End -->


<!-- Our Approach Section Start -->
<div class="our-approach light-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-7">
                <div class="our-approach-content">
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Our Approach</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Grow Your Solar Business With Seeon</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Join Seeon Solar Energy Solutions' growing network of channel and installation partners. Gain access to project opportunities, technical expertise, and dedicated support while delivering reliable solar solutions across India. </p>
                    </div>
                    <div class="approach-item-list">
                        <div class="approach-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{asset('assets/images/icon-our-approach-item-1.svg')}}" alt="">
                            </div>
                            <div class="approach-item-content">
                                <h3>Project Opportunities</h3>
                                <p>Access a steady pipeline of residential, commercial, and industrial solar projects.</p>
                            </div>
                        </div>

                        <div class="approach-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{asset('assets/images/icon-our-approach-item-2.svg')}}" alt="">
                            </div>
                            <div class="approach-item-content">
                                <h3>Technical Support</h3>
                                <p>Receive expert guidance, engineering assistance, and installation support from our team.</p>
                            </div>
                        </div>

                        <div class="approach-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{asset('assets/images/icon-our-approach-item-3.svg')}}" alt="">
                            </div>
                            <div class="approach-item-content">
                                <h3>Business Growth</h3>
                                <p>Expand your market reach and build long-term success through a trusted partnership.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="approach-image">
                    <figure class="image-anime reveal">
                        <img src="{{asset('assets/images/project/parther.png')}}" alt="">
                    </figure>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Approach Section End -->


<!-- Our Blog Section Start -->
<div class="our-blog">
    <div class="container">
        <div class="row section-row align-items-center">
            <div class="col-xl-6">
                <div class="section-title">
                    <span class="section-sub-title wow fadeInUp">Solar Insights</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">
                        Insights from the renewable energy sector
                    </h2>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="section-content-btn">
                    <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                        <p>Discover valuable insights, industry developments, policy updates, and emerging solar technologies that help businesses and homeowners make smarter energy decisions.</p>
                    </div>
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                        <a href="{{route('media-insights')}}" class="btn-default">View All Blogs</a>
                    </div>
                </div>
            </div>
        </div>

      <div class="row">
            @foreach($blogs as $blog)
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="post-item wow fadeInUp">
                    <div class="post-item-image">
                        <a href="{{ route('blog.details', $blog->slug) }}" data-cursor-text="View">
                            <figure>
                                <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}">
                            </figure>
                        </a>
                    </div>

                    <div class="post-item-body">
                        <div class="post-item-tag">
                            <a href="#">
                                {{ $blog->category->name ?? 'Uncategorized' }}
                            </a>
                        </div>

                        <div class="post-item-body-content">
                            <div class="post-item-content">
                                <h2>
                                    <a href="{{ route('blog.details', $blog->slug) }}">
                                        {{ Str::limit($blog->title, 60) }}
                                    </a>
                                </h2>
                            </div>

                            <div class="post-item-btn">
                                <a href="{{ route('blog.details', $blog->slug) }}" class="readmore-btn">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>
<!-- Our Blog Section End -->


@endsection