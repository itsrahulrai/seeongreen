@extends('frontend.layouts.layout')
@section('title', 'Contact us - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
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
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Contact us </h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Contact us </li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<!-- Page Contact Us Start -->
<div class="page-contact-us">
    <div class="container">
        <div class="row">
            <div class="col-xl-5">
                <!-- Contact Us Contant Start -->
                <div class="contact-us-content wow fadeInUp">
                    <!-- Contact Us Image Start -->
                    <div class="contact-us-image">
                        <figure class="image-anime">
                            <img src="{{asset('assets/images/contact-us-img.jpg')}}" alt="">
                        </figure>
                    </div>
                    <!-- Contact Us Image End -->

                    <!-- Contact Us Body Start -->
                    <div class="contact-us-body wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Contact Us Body Title Start -->
                        <div class="contact-us-body-title">
                            <h2>Contact Information</h2>
                        </div>
                        <!-- Contact Us Body Title End -->

                        <!-- Contact Info Item List Start -->
                        <div class="contact-info-item-list">
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item">
                                <div class="icon-box">
                                    <img src="{{asset('assets/images/icon-phone-white.svg')}}" alt="">
                                </div>
                                <div class="contact-info-item-content">
                                    <p>Phone Number</p>
                                    <h3><a href="tel:7065707555">+91 7065707555</a></h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item">
                                <div class="icon-box">
                                    <img src="{{asset('assets/images/icon-mail-white.svg')}}" alt="">
                                </div>
                                <div class="contact-info-item-content">
                                    <p>Email Address</p>
                                    <!-- <h3><a href="mailto:proposals@seeon.com">proposals@seeon.com</a></h3> -->
                                    <h3><a href="mailto:seeongreen@gmail.com">seeongreen@gmail.com</a></h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item">
                                <div class="icon-box">
                                    <img src="{{asset('assets')}}images/icon-location-white.svg" alt="">
                                </div>
                                <div class="contact-info-item-content">
                                    <p>Our Location</p>
                                    <h3>WZ-182, Palam Village, South West Delhi, New Delhi -110045</h3>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                        </div>
                        <!-- Contact Info Item List End -->
                    </div>
                    <!-- Contact Us Body End -->
                </div>
                <!-- Contact Us Contant End -->
            </div>

            <div class="col-xl-7">
                <!-- Contact Us Form Start -->
                <div class="contact-us-form">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Get In Touch</h2>
                        <p class="wow fadeInUp">Whether you have questions about our services, want a free consultation, or need support for your existing system, our team is ready to assist.</p>
                    </div>
                    <!-- Section Title End -->

                    <!-- Contact Form Start -->
                    <div class="contact-form">
                        <form id="contactForms" action="{{route('contact.submit')}}" method="POST" >
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6 mb-4">
                                    <label>First Name *</label>
                                    <input type="text" name="fname" class="form-control" id="fname" placeholder="Enter First Name" oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'')" required>
                                    <div class="text-danger small error-message"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>Last Name *</label>
                                    <input type="text" name="lname" class="form-control" id="lname" placeholder="Enter Last Name" oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'')" required>
                                    <div class="text-danger small error-message"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>Phone Number *</label>
                                    <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Phone Number" maxlength="10"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                    <div class="text-danger small error-message"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <label>Email Address *</label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email Address" >
                                    <div class="text-danger small error-message"></div>
                                </div>

                                <div class="form-group col-md-12 mb-5">
                                    <label>Message</label>
                                    <textarea name="message" class="form-control" id="message" rows="6" placeholder="Any Message..."></textarea>
                                    <div class="text-danger small error-message"></div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn-default">Submit Message</button>
                                    <div id="msgSubmit" class="h3 hidden"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- Contact Form End -->
                </div>
                <!-- Contact Us Form End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Contact Us End -->
<!-- Google Map Start -->
<div class="google-map">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Our Location</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Connecting you to clean energy</h2>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">No matter where you are, our expert team is ready to provide reliable solar solutions, on-site support, and consultations to help you transition to sustainable energy with ease.</p>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <!-- Google Map Iframe Start -->
                <div class="google-map-iframe wow fadeInUp" data-wow-delay="0.4s">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.3758532775946!2d77.0780316!3d28.588499300000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d1b6fe3cba6fb%3A0x59b275196f959230!2sSeeon%20Green%20Energy%20Pvt%20Ltd!5e0!3m2!1sen!2sin!4v1781852435133!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <!-- Google Map Iframe End -->
            </div>
        </div>
    </div>
</div>
<!-- Google Map End -->



@endsection

@push('scripts')
    
<script>
document.getElementById('contactForms').addEventListener('submit', function(e) {

    let valid = true;

    // Clear old errors
    document.querySelectorAll('.error-message').forEach(el => {
        el.innerHTML = '';
    });

    let fname = document.getElementById('fname');
    let lname = document.getElementById('lname');
    let phone = document.getElementById('phone');
    let email = document.getElementById('email');
    let message = document.getElementById('message');

    // First Name
    if (!/^[A-Za-z ]+$/.test(fname.value.trim())) {
        fname.nextElementSibling.innerHTML = "First name should contain only letters.";
        valid = false;
    }

    // Last Name
    if (!/^[A-Za-z ]+$/.test(lname.value.trim())) {
        lname.nextElementSibling.innerHTML = "Last name should contain only letters.";
        valid = false;
    }

    // Phone Number
    if (!/^[0-9]{10}$/.test(phone.value.trim())) {
        phone.nextElementSibling.innerHTML = "Please enter a valid 10-digit mobile number.";
        valid = false;
    }

    // Email
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(email.value.trim())) {
        email.nextElementSibling.innerHTML = "Please enter a valid email address.";
        valid = false;
    }

    // Message
    let msg = message.value.toLowerCase();

    // Block script tags and adult links
    let blockedWords = [
        "<script",
        "porn",
        "xxx",
        "sex",
        "adult",
        "http://",
        "https://",
        "www."
    ];

    for (let word of blockedWords) {
        if (msg.includes(word)) {
            message.nextElementSibling.innerHTML =
                "Invalid content detected in message.";
            valid = false;
            break;
        }
    }

    if (!valid) {
        e.preventDefault();
    }

});
</script>
@endpush