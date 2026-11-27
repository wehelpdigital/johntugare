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
            'agriculture' => Content::milestones('agriculture'),
            'speaking' => Content::milestones('speaking'),
            'community' => Content::milestones('community'),
            'credentials' => Content::milestones('credential'),
            'services' => Content::services(),
            'faqs' => Content::faqs('about'),
        ]);
    }

    public function games(): View
    {
        return view('pages.games', [
            'project' => Content::project('salpakan-tactics-3d-filipino-board-game'),
            'faqs' => Content::faqs()->whereIn('key', ['is-john-tugare-a-game-developer', 'what-is-salpakan-tactics'])->values(),
        ]);
    }

    public function agriculture(): View
    {
        return view('pages.agriculture', [
            'project' => Content::project('anee-io-agtech-cropping-schedule-saas'),
            'service' => Content::service('agritech-ai'),
            'post' => Content::post('ai-and-technology-in-philippine-agriculture'),
            'faqs' => Content::faqs()->whereIn('key', ['is-john-tugare-a-farmer', 'what-is-anee-io'])->values(),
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
