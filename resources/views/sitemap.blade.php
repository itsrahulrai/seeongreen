<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    {{-- Home --}}
    <url>
        <loc>{{ url('/') }}</loc>
        <priority>1.0</priority>
    </url>

    {{-- Static Pages --}}
    @php
        $staticPages = [
            'about-us',
            'residential-solar',
            'c-i-solar-solutions',
            'ground-mount-solar',
            'utility-scale-projects',
            'hybrid-bess-solutions',
            'solar-opex-resco',
            'projects',
            'our-services',
            'partners',
            'investors',
            'careers',
            'contact-us',
            'blogs',
            'media-insights',
            'case-studies',
            'gallery'
        ];
    @endphp

    @foreach($staticPages as $page)
    <url>
        <loc>{{ url($page) }}</loc>
        <priority>0.8</priority>
    </url>
    @endforeach


    {{-- Blogs --}}
    @foreach($blogs as $blog)
    <url>
        <loc>{{ route('blog.details',$blog->slug) }}</loc>
        <lastmod>{{ $blog->updated_at->toAtomString() }}</lastmod>
        <priority>0.8</priority>
    </url>
    @endforeach

    {{-- Case Studies --}}
    @foreach($caseStudies as $caseStudy)
    <url>
        <loc>{{ route('case.study.details',$caseStudy->slug) }}</loc>
        <lastmod>{{ $caseStudy->updated_at->toAtomString() }}</lastmod>
        <priority>0.8</priority>
    </url>
    @endforeach


    {{-- CMS Pages --}}
    @foreach($pages as $page)
    <url>
        <loc>{{ url($page->slug) }}</loc>
        <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
        <priority>0.7</priority>
    </url>
    @endforeach

</urlset>