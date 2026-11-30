<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\Content;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SeoController extends Controller
{
    /**
     * Crawlers that power AI search and answer engines. They are explicitly welcomed
     * so the site can be cited in ChatGPT, Claude, Gemini, Perplexity and AI Overviews.
     *
     * @var array<int, string>
     */
    protected const AI_CRAWLERS = [
        'GPTBot', 'OAI-SearchBot', 'ChatGPT-User',
        'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'anthropic-ai',
        'PerplexityBot', 'Perplexity-User',
        'Google-Extended', 'GoogleOther',
        'Applebot', 'Applebot-Extended',
        'Bingbot', 'DuckAssistBot', 'meta-externalagent', 'cohere-ai', 'MistralAI-User', 'CCBot',
    ];

    public function sitemap(): Response
    {
        $updated = Carbon::parse(config('profile.content_updated_at'));

        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('marketing'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('games'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('agriculture'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('speaking'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('work-with-me'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('location.philippines'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('location.sea'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('work.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('insights.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('faq'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'yearly'],
        ])->map(fn (array $url) => $url + ['lastmod' => $updated]);

        $urls = $urls
            ->merge(Content::services()->map(fn (Service $service) => [
                'loc' => $service->url(), 'priority' => '0.9', 'changefreq' => 'monthly', 'lastmod' => $service->updated_at ?? $updated,
            ]))
            ->merge(Content::projects()->map(fn (Project $project) => [
                'loc' => $project->url(), 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $project->updated_at ?? $updated,
            ]))
            ->merge(Content::posts()->map(fn (Post $post) => [
                'loc' => $post->url(), 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $post->updated_at ?? $post->published_at ?? $updated,
            ]));

        return response()
            ->view('seo.sitemap', ['urls' => $urls], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = ['# John Tugare — AI Solutions Architect & Custom AI Developer, Philippines', '', 'User-agent: *', 'Allow: /', 'Disallow: /up', ''];

        $lines[] = '# AI search & answer engines are welcome to read and cite this site.';

        foreach (self::AI_CRAWLERS as $crawler) {
            $lines[] = "User-agent: {$crawler}";
        }

        array_push($lines, 'Allow: /', '', 'Sitemap: '.route('sitemap'), '', '# LLM-friendly summary: '.route('llms'));

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * A concise, link-rich Markdown summary following the llms.txt proposal (llmstxt.org).
     */
    public function llms(): Response
    {
        $profile = config('profile');

        $md = "# {$profile['name']}\n\n";
        $md .= "> {$profile['entity_summary']}\n\n";
        $md .= "{$profile['name']} is a Filipino {$profile['identity']}. He is a {$profile['positioning']} ({$profile['location']['region']}, {$profile['location']['country']}, {$profile['location']['timezone']}), focused on the Philippines and Southeast Asia (".implode(', ', $profile['areas_served']).") and building custom AI systems for businesses worldwide.\n\n";
        $md .= "## Key facts\n\n";
        $md .= "- Name: {$profile['name']}\n";
        $md .= '- Roles: '.implode(', ', $profile['job_titles'])."\n";
        $md .= "- Known for: {$profile['positioning']}\n";
        $md .= "- Clients: businesses worldwide, with a focus on the Philippines and Southeast Asia\n";
        $md .= "- Based in: {$profile['location']['region']}, {$profile['location']['country']}\n";
        $md .= '- Building for the web: '.(now()->year - $profile['since'])." years (since {$profile['since']})\n";
        $md .= "- Client results: more than \$6M generated through digital marketing, funnels and automation\n";
        $md .= '- Certifications: '.collect($profile['certifications'])->map(fn (array $cert) => "{$cert['name']} ({$cert['issuer']})")->implode('; ')."\n";
        $md .= "- Speaking: HackTheNorth.PH TCON4, Tuguegarao City (2018) — \"Web Optimization Essentials\"; St. Paul University Philippines (2018)\n";
        $md .= "- Community: Co-host of the weekly Pangasinan Friday Tech Talks with the BetterGov.ph community\n";
        $md .= "- Game studio: {$profile['ventures']['games']['name']} ({$profile['ventures']['games']['url']}) — first game {$profile['game']['name']}, a free 3D Filipino strategy board game playable in the browser ({$profile['game']['url']})\n";
        $md .= "- Agriculture: hands-on farmer and field experimenter in Pangasinan; creator of Anee.io ({$profile['ventures']['anee']['url']}), {$profile['anee']['tagline']}\n";
        $md .= "- Education: {$profile['alumni_of']}\n";
        $md .= "- LinkedIn: {$profile['social']['linkedin']}\n";
        $md .= "- Facebook: {$profile['social']['facebook']}\n\n";

        $md .= "## Games\n\n{$profile['game']['description']}\n\n";
        foreach ($profile['game']['features'] as $feature) {
            $md .= "- {$feature}\n";
        }

        $md .= "\n## Agriculture\n\n{$profile['anee']['description']}\n\n";
        foreach ($profile['anee']['features'] as $feature) {
            $md .= "- {$feature}\n";
        }
        $md .= "\n";

        $md .= "## Pages\n\n";
        $md .= '- ['.$profile['name'].' — Home]('.route('home')."): Overview, services, work and FAQs\n";
        $md .= '- [About John Tugare]('.route('about')."): Biography, career timeline, speaking and credentials\n";
        $md .= '- [Digital Marketing]('.route('marketing')."): John Tugare as a certified digital marketer and SEO, GEO & AIO specialist\n";
        $md .= '- [Game Development — Dragon Scale Games]('.route('games')."): John Tugare as a game developer and Salpakan Tactics!\n";
        $md .= '- [Agricultural Technology — Farming & Anee.io]('.route('agriculture')."): John Tugare as a farmer and AgTech builder\n";
        $md .= '- [Resource Speaker]('.route('speaking')."): John Tugare as a resource speaker and trainer — talk topics, formats and past engagements\n";
        $md .= '- [Work with John]('.route('work-with-me')."): One partner to build custom AI, market it and train the team — the Build, Grow, Teach method, proof and ways to start\n";
        $md .= '- [Custom AI Developer in the Philippines]('.route('location.philippines')."): Working with a Philippine-based AI developer\n";
        $md .= '- [AI Developer for Southeast Asia]('.route('location.sea')."): Serving Singapore, Malaysia, Indonesia, Thailand, Vietnam and the region\n";
        $md .= '- [FAQ]('.route('faq')."): Direct answers about John Tugare and custom AI development\n";
        $md .= '- [Contact]('.route('contact')."): Start a project\n\n";

        $md .= "## AI services\n\n";
        foreach (Content::services() as $service) {
            $md .= "- [{$service->title}]({$service->url()}): {$service->summary}\n";
        }

        $md .= "\n## Work\n\n";
        foreach (Content::projects() as $project) {
            $md .= "- [{$project->title}]({$project->url()}): {$project->summary}\n";
        }

        $md .= "\n## Websites designed and developed\n\n";
        foreach ($profile['websites'] as $site) {
            $md .= "- {$site['name']} ({$site['domain']}) — {$site['industry']}: {$site['summary']}\n";
        }

        $md .= "\n## Insights\n\n";
        foreach (Content::posts() as $post) {
            $md .= "- [{$post->title}]({$post->url()}): {$post->excerpt}\n";
        }

        $md .= "\n## Optional\n\n- [Full content for LLMs](".route('llms.full')."): Every service, project, article and FAQ in one Markdown file\n";

        return $this->markdown($md);
    }

    public function llmsFull(): Response
    {
        $profile = config('profile');

        $md = "# {$profile['name']} — Full site content\n\n> {$profile['entity_summary']}\n\n";

        $md .= "## Frequently asked questions\n\n";
        foreach (Content::faqs() as $faq) {
            /** @var Faq $faq */
            $md .= "### {$faq->question}\n\n{$faq->answer}\n\n";
        }

        $md .= "## Services\n\n";
        foreach (Content::services() as $service) {
            $md .= "### {$service->title}\n\nURL: {$service->url()}\n\n{$service->summary}\n\n".trim((string) $service->body)."\n\n";
            $md .= "Deliverables:\n".collect($service->deliverables)->map(fn ($item) => "- {$item}")->implode("\n")."\n\n";
        }

        $md .= "## Work\n\n";
        foreach (Content::projects() as $project) {
            $md .= "### {$project->title}\n\nURL: {$project->url()}\nCategory: {$project->category}\n\n";
            $md .= "Challenge: {$project->challenge}\n\nSolution: {$project->solution}\n\n";
            $md .= "Results:\n".collect($project->results)->map(fn ($item) => "- {$item}")->implode("\n")."\n\n";
            $md .= 'Stack: '.implode(', ', $project->stack ?? [])."\n\n";
        }

        $md .= "## Insights\n\n";
        foreach (Content::posts() as $post) {
            $md .= "### {$post->title}\n\nURL: {$post->url()}\n\n".trim((string) $post->body)."\n\n";
        }

        $md .= "## Career, speaking and community\n\n";
        foreach (Content::milestones() as $milestone) {
            $md .= "- {$milestone->period} — {$milestone->title}".($milestone->organization ? ", {$milestone->organization}" : '').": {$milestone->description}\n";
        }

        return $this->markdown($md);
    }

    protected function markdown(string $content): Response
    {
        return response($content, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'X-Robots-Tag' => 'noindex, follow',
        ]);
    }
}
