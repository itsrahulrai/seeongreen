@extends('frontend.layouts.layout')

@section('title', 'Media & Insights  - Seeon Green | Leading Solar EPC & Renewable Energy Solutions')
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
                    <h1 class="text-anime-style-3" data-cursor="-opaque">Media & Insights</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Media & Insights </li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header Section End -->

<!-- Our Blog Section Start -->
<div class="our-blog">
    <div class="container">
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

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $blogs->links() }}
            </div>
        </div>

    </div>
</div>
<!-- Our Blog Section End -->

@endsection