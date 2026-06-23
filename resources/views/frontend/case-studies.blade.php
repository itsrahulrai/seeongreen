@extends('frontend.layouts.layout')

@section('title', 'Case Studies - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
@section('meta-title', '')
@section('meta-description', 'Powering a sustainable future with residential, commercial, industrial, and utility-scale
    solar solutions. Seeon Green provides end-to-end solar EPC services, project development, and renewable energy expertise
    across India.')

@section('keywords', 'solar EPC company India, solar energy solutions, renewable energy company, rooftop solar,
    industrial solar installation, solar power plant, utility solar projects, clean energy solutions')
@section('content')


    <!-- Page Header Section Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Case Studies </h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Case Studies </li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->

    <!-- Case Study Start -->
    <div class="our-pricing-royal">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Success Stories Powered by Seeon</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Real projects. Measurable results. Trusted
                            solar expertise.</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($caseStudies as $item)
                    <div class="col-xl-4 col-md-6">
                        <div class="pricing-item-royal wow fadeInUp">

                            <div class="pricing-item-header-royal">
                                <div class="pricing-item-header-image-royal">
                                    <figure>
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                                    </figure>
                                </div>

                                <div class="pricing-item-header-content-royal">
                                    <p>{{ $item->title }}</p>
                                    <h2>{{ $item->location }}</h2>
                                </div>
                            </div>
                            <div class="pricing-body-royal">
                                <div class="pricing-list-royal">

                                    <h3>{{ $item->project_type }}</h3>
                                    <ul>
                                        @foreach ($item->features ?? [] as $feature)
                                            <li>{{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="pricing-btn-royal">
                                    <a href="{{ route('case.study.details', $item->slug) }}" class="btn-default">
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
                            <li><img src="{{ asset('assets/images/icon-pricing-benefit-1.svg') }}"
                                    alt="">Utility-scale power generation</li>
                            <li><img src="{{ asset('assets/images/icon-pricing-benefit-2.svg') }}" alt="">Optimized
                                land utilization</li>
                            <li><img src="{{ asset('assets/images/icon-pricing-benefit-3.svg') }}" alt="">Reliable
                                long-term performance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Case Study End -->

@endsection
