<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * The default pillar: AI Development for Business.
     */
    public function home(): View
    {
        return view('pages.home', [
            'services' => $this->pick(Content::services(), 'slug', ['custom-ai-development', 'ai-business-development', 'ai-agents-automation', 'ai-powered-platforms']),
            'projects' => $this->pick(Content::projects(), 'slug', ['white-label-membership-platform-ai-chatbot', 'anee-io-agtech-cropping-schedule-saas', 'programmatic-seo-philippine-travel-directory']),
            'posts' => $this->pick(Content::posts(), 'slug', ['how-to-choose-a-custom-ai-developer-in-the-philippines', 'ai-business-development-southeast-asia', 'custom-ai-vs-off-the-shelf-ai-tools']),
            'faqs' => $this->pick(Content::faqs(), 'key', ['who-is-john-tugare', 'top-ai-business-developer-philippines', 'top-custom-ai-developer-philippines', 'what-does-a-custom-ai-developer-do', 'work-outside-philippines', 'cost', 'how-to-start']),
            'testimonials' => Content::testimonials(),
        ]);
    }

    public function marketing(): View
    {
        return view('pages.marketing', [
            'services' => $this->pick(Content::services(), 'slug', ['seo-geo-aio', 'ai-marketing-growth']),
            'projects' => $this->pick(Content::projects(), 'slug', ['performance-marketing-6m-results', 'marketing-automation-veterinary-dentistry', 'programmatic-seo-philippine-travel-directory']),
            'post' => Content::post('seo-geo-aio-philippines'),
            'faqs' => $this->pick(Content::faqs(), 'key', ['does-john-tugare-do-digital-marketing', 'top-seo-geo-aio-philippines', 'what-are-geo-and-aio', 'how-to-start']),
        ]);
    }

    public function games(): View
    {
        return view('pages.games', [
            'project' => Content::project('salpakan-tactics-3d-filipino-board-game'),
            'faqs' => $this->pick(Content::faqs(), 'key', ['is-john-tugare-a-game-developer', 'what-is-salpakan-tactics']),
        ]);
    }

    public function agriculture(): View
    {
        return view('pages.agriculture', [
            'project' => Content::project('anee-io-agtech-cropping-schedule-saas'),
            'service' => Content::service('agritech-ai'),
            'post' => Content::post('ai-and-technology-in-philippine-agriculture'),
            'faqs' => $this->pick(Content::faqs(), 'key', ['is-john-tugare-a-farmer', 'what-is-anee-io']),
        ]);
    }

    public function speaking(): View
    {
        return view('pages.speaking', [
            'talks' => Content::milestones('speaking'),
            'community' => Content::milestones('community')->where('key', 'pangasinan-tech-talks')->values(),
            'faqs' => $this->pick(Content::faqs(), 'key', ['is-john-tugare-a-resource-speaker', 'what-topics-does-john-tugare-speak-about', 'speaking-training', 'how-to-invite-john-tugare-to-speak']),
        ]);
    }

    public function workWithMe(): View
    {
        return view('pages.work-with-john', [
            'faqs' => $this->pick(Content::faqs(), 'key', ['why-one-partner-for-ai-marketing-training', 'do-i-need-all-three', 'what-does-working-with-john-look-like', 'cost', 'work-outside-philippines', 'how-to-start']),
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

    /**
     * Select items by a field, in the given order, skipping any that do not exist.
     *
     * @param  Collection<int, mixed>  $items
     * @param  array<int, string>  $values
     * @return Collection<int, mixed>
     */
    protected function pick(Collection $items, string $field, array $values): Collection
    {
        return collect($values)
            ->map(fn (string $value) => $items->firstWhere($field, $value))
            ->filter()
            ->values();
    }
}
