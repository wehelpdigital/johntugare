<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'services' => Content::services(),
            'projects' => Content::featuredProjects(3),
            'posts' => Content::posts()->take(3),
            'faqs' => Content::homeFaqs(),
            'testimonials' => Content::testimonials(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'work' => Content::milestones('work'),
            'speaking' => Content::milestones('speaking'),
            'community' => Content::milestones('community'),
            'credentials' => Content::milestones('credential'),
            'services' => Content::services(),
            'faqs' => Content::faqs('about'),
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'groups' => Content::faqs()->groupBy('group'),
            'faqs' => Content::faqs(),
        ]);
    }

    public function philippines(): View
    {
        return view('pages.location-philippines', [
            'services' => Content::services(),
            'projects' => Content::featuredProjects(3),
        ]);
    }

    public function southeastAsia(): View
    {
        return view('pages.location-southeast-asia', [
            'services' => Content::services(),
            'projects' => Content::featuredProjects(3),
        ]);
    }
}
