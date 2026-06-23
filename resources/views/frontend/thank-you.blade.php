@extends('frontend.layouts.layout')
@section('title', 'Thank You - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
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
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Thank You</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Thank You</li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->



<!-- Thank You Section Start -->
<div class="about-us py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center bg-white p-5 rounded shadow-sm">

                    <div class="mb-4">
                        <i class="fa fa-check-circle text-success" style="font-size:80px;"></i>
                    </div>

                    <h2 class="mb-3">Thank You!</h2>

                    <p class="lead text-muted">
                        Your enquiry has been submitted successfully.
                    </p>

                    <p class="mb-4">
                        Thank you for contacting <strong>Seeon Green Energy</strong>. Our team will review your request and get back to you shortly.
                    </p>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('home') }}" class="btn btn-success px-4 py-3">
                            <i class="fa fa-home me-2"></i> Back to Home
                        </a>

                        <a href="{{ route('contact-us') }}" class="btn btn-outline-success px-4 py-3">
                            <i class="fa fa-envelope me-2"></i> Contact Us
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Thank You Section End -->







@endsection