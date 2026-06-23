@extends('frontend.layouts.layout')
@section('title', 'Partners  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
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
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Partners </h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Partners </li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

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

@endsection
