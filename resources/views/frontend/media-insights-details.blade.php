@extends('frontend.layouts.layout')

@section('title', $blog->meta_title ?? $blog->title)

@section('meta-title', $blog->meta_title ?? $blog->title)

@section('meta-description',
    $blog->meta_description ?? Str::limit(strip_tags($blog->short_content), 160))

@section('keywords', $blog->meta_keywords ?? '')
@section('canonical', $blog->canonical_url ?? url()->current())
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
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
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

  <div class="our-blog py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Main Content -->
            <div class="col-lg-8">

                <article class="blog-details-card shadow-sm rounded-4 overflow-hidden bg-white">

                    <figure>
                        <img
                            src="{{ asset($blog->image) }}"
                            class="img-fluid w-100"
                            style="max-height:500px;object-fit:cover;"
                            alt="{{ $blog->title }}">
                    </figure>

                    <div class="p-4">

                        <div class="d-flex align-items-center mb-3">

                            <a href="#"
                                class="badge px-3 py-2 rounded-pill text-decoration-none"
                                style="background:#0c8b51;">
                                {{ $blog->category->name ?? 'Uncategorized' }}
                            </a>

                            <time class="ms-3 text-muted"
                                datetime="{{ $blog->created_at->format('Y-m-d') }}">
                                {{ $blog->created_at->format('d M, Y') }}
                            </time>

                        </div>

                        <h1 class="mb-4 fw-bold">
                            {{ $blog->title }}
                        </h1>

                        <div class="blog-content">
                            {!! $blog->content !!}
                        </div>

                    </div>

                </article>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">

                <aside>

                    <!-- Categories -->
                    <div class="shadow-sm rounded-4 p-4 bg-white mb-4">

                        <h2 class="h4 fw-bold mb-4">
                            Categories
                        </h2>

                        @foreach($categories as $category)
                        <a href="{{ route('blog.category', $category->slug) }}"
                        class="d-flex justify-content-between align-items-center border-bottom py-3 text-decoration-none text-dark">
                            <span>{{ $category->name }}</span>

                            <span class="badge bg-success rounded-pill">
                                {{ $category->blogs_count }}
                            </span>
                        </a>
                    @endforeach

                    </div>

                    <!-- Recent Posts -->
                    <div class="shadow-sm rounded-4 p-4 bg-white">

                        <h2 class="h4 fw-bold mb-4">
                            Recent Posts
                        </h2>

                        @foreach($recentBlogs as $recent)

                            <article class="d-flex mb-4">

                                <a href="{{ route('blog.details',$recent->slug) }}">
                                    <img
                                        src="{{ asset($recent->image) }}"
                                        width="90"
                                        height="90"
                                        class="rounded-3"
                                        alt="{{ $recent->title }}"
                                        loading="lazy"
                                        style="object-fit:cover;">
                                </a>

                                <div class="ms-3">

                                    <time class="text-muted"
                                        datetime="{{ $recent->created_at->format('Y-m-d') }}">
                                        {{ $recent->created_at->format('d M Y') }}
                                    </time>

                                    <h3 class="h6 mt-2 mb-0">
                                        <a href="{{ route('blog.details',$recent->slug) }}"
                                            class="text-dark text-decoration-none">
                                            {{ Str::limit($recent->title,60) }}
                                        </a>
                                    </h3>

                                </div>

                            </article>

                        @endforeach

                    </div>

                </aside>

            </div>

        </div>
    </div>
</div>


    <!-- Our Blog Section End -->

@endsection
@push('style')
    <style>
        .blog-details-card,
        .shadow-sm {
            border: 1px solid #edf1f7;
        }

        .blog-content p {
            color: #666;
            line-height: 1.9;
            margin-bottom: 20px;
        }

        .blog-content h2,
        .blog-content h3 {
            color: #1d2939;
            margin-top: 35px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .blog-content ul li {
            margin-bottom: 12px;
            color: #667085;
        }

        .shadow-sm {
            transition: .3s;
        }

        .shadow-sm:hover {
            transform: translateY(-3px);
        }

        .sidebar-title {
            position: relative;
            padding-bottom: 12px;
        }

        .sidebar-title::after {
            content: '';
            width: 60px;
            height: 3px;
            background: #0c8b51;
            position: absolute;
            left: 0;
            bottom: 0;
        }
    </style>
@endpush
