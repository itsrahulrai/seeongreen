<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\CaseStudy;
use App\Models\Page;

class SitemapController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->get();
        $caseStudies = CaseStudy::latest()->get();
        $pages = Page::latest()->get();

        return response()
            ->view('sitemap', compact(
                'blogs',
                'caseStudies',
                'pages'
            ))
            ->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        return response()->view('robots')
            ->header('Content-Type', 'text/plain');
    }
}