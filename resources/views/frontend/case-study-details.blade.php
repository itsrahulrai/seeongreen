@extends('frontend.layouts.layout')

@section('title', $caseStudy->meta_title ?? $caseStudy->title)
@section('meta-title', $caseStudy->meta_title ?? $caseStudy->title)
@section('meta-description', $caseStudy->meta_description)
@section('keywords', $caseStudy->meta_keywords)

@section('content')

<!-- Page Header Start -->
<div class="page-header dark-section parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3">
                        {{ $caseStudy->title }}
                    </h1>

                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Home</a>
                            </li>

                            <li class="breadcrumb-item">
                                <a href="{{ route('case-studies') }}">Case Studies</a>
                            </li>

                            <li class="breadcrumb-item active">
                                {{ $caseStudy->title }}
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->


<section class="case-study-single py-5">
    <div class="container">

        <div class="row align-items-center">

            <!-- Image -->
            <div class="col-lg-6 mb-5">

                <div class="project-image">
                    <img src="{{ asset($caseStudy->image) }}"
                        alt="{{ $caseStudy->title }}"
                        class="img-fluid rounded-4 shadow">
                </div>

            </div>

            <!-- Content -->
            <div class="col-lg-6">

                <div class="section-title">

                    <span class="sub-title">
                        {{ $caseStudy->project_type }}
                    </span>

                    <h2>
                        {{ $caseStudy->title }}
                    </h2>

                </div>

                <div class="project-content">

                    {!! $caseStudy->overview !!}

                </div>

            </div>

        </div>



        <!-- Information Cards -->
        <div class="row mt-5">

            @if($caseStudy->capacity_kw)
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="project-info-card card-blue">
                    <div class="project-icon">
                        <i class="fa-solid fa-solar-panel"></i>
                    </div>

                    <h3>{{ $caseStudy->capacity_kw }} kW</h3>

                    <p>System Capacity</p>

                </div>
            </div>
            @endif


            @if($caseStudy->location)
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="project-info-card card-green">

                    <div class="project-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <h3>{{ $caseStudy->location }}</h3>

                    <p>Project Location</p>

                </div>
            </div>
            @endif


            @if($caseStudy->industry)
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="project-info-card card-orange">

                    <div class="project-icon">
                        <i class="fa-solid fa-industry"></i>
                    </div>

                    <h3>{{ $caseStudy->industry }}</h3>

                    <p>Industry Type</p>

                </div>
            </div>
            @endif


            @if($caseStudy->completion_time)
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="project-info-card card-purple">

                    <div class="project-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <h3>{{ $caseStudy->completion_time }}</h3>

                    <p>Completion Time</p>

                </div>
            </div>
            @endif

        </div>


        <!-- Highlights -->
        @if($caseStudy->features)

        <div class="row mt-5">

            <div class="col-lg-12">

                <div class="section-title text-center">
                    <span class="sub-title">
                        Project Highlights
                    </span>

                    <h2>
                        Key Achievements
                    </h2>
                </div>

            </div>

            @foreach($caseStudy->features as $feature)

            @if(!empty($feature))

            <div class="col-lg-6 mb-4">

                <div class="highlight-box">

                    <i class="fa-solid fa-circle-check"></i>

                    <span>{{ $feature }}</span>

                </div>

            </div>

            @endif

            @endforeach

        </div>

        @endif


    </div>
</section>


@endsection
@push('style')
<style>

/* ===============================
   PROJECT INFO CARD
================================= */
.project-content{
    text-align: justify;
}

.project-info-card{
    border-radius:25px;
    padding:40px 30px;
    text-align:center;
    height:100%;
    transition:all .4s ease;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    position:relative;
    overflow:hidden;
}

.project-info-card:hover{
    transform:translateY(-8px);
}

/* Card Colors */

.card-blue{
    background:linear-gradient(135deg,#EAF4FF,#D7E9FF);
    border:1px solid #B7D4FF;
}

.card-green{
    background:linear-gradient(135deg,#E9FFF4,#D5F7E7);
    border:1px solid #B5E9CE;
}

.card-orange{
    background:linear-gradient(135deg,#FFF6E9,#FFE8C7);
    border:1px solid #FFD9A0;
}

.card-purple{
    background:linear-gradient(135deg,#F7F0FF,#E9D8FF);
    border:1px solid #D5B9FF;
}

/* Icon */

.project-icon{
    width:80px;
    height:80px;
    margin:0 auto 20px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;  
    background:rgba(255,255,255,.7);
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card-blue .project-icon{
    color:#0A5BD8;
}

.card-green .project-icon{
    color:#22A447;
}

.card-orange .project-icon{
    color:#FF8800;
}

.card-purple .project-icon{
    color:#7B3FF2;
}

.project-icon i{
    font-size:34px;
}

/* Content */

.project-info-card h3{
    color:#1B1B1B;
    font-size:28px;
    font-weight:700;
    margin-bottom:10px;
    line-height:1.3;
}

.project-info-card p{
    color:#666;
    font-size:16px;
    margin:0;
    font-weight:500;
}

/* ===============================
   HIGHLIGHT BOX
================================= */

.highlight-box{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 30px rgba(0,0,0,.08);
    display:flex;
    align-items:center;
    height:100%;
    transition:.3s ease;
}

.highlight-box:hover{
    transform:translateY(-5px);
}

.highlight-box i{
    color:#22A447;
    font-size:24px;
    margin-right:15px;
}

.highlight-box span{
    font-size:17px;
    font-weight:500;
}

/* ===============================
   MOBILE
================================= */

@media(max-width:767px){

    .project-info-card{
        padding:25px 15px;
    }

    .project-icon{
        width:60px;
        height:60px;
    }

    .project-icon i{
        font-size:24px;
    }

    .project-info-card h3{
        font-size:18px;
    }

    .project-info-card p{
        font-size:13px;
    }

    .highlight-box{
        padding:18px;
    }

    .highlight-box span{
        font-size:15px;
    }

}

</style>
@endpush