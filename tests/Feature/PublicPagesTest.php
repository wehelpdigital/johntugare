<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'Top AI Developer in the Philippines'],
            'marketing' => ['/digital-marketing', 'Top SEO, GEO &amp; AIO Specialist in the Philippines'],
            'seo service' => ['/services/seo-geo-aio', 'Top SEO, GEO &amp; AIO Specialist in the Philippines'],
            'seo insight' => ['/insights/seo-geo-aio-philippines', 'SEO vs GEO vs AIO'],
            'games' => ['/game-development', 'Salpakan Tactics!'],
            'agriculture' => ['/agricultural-technology', 'Anee.io'],
            'speaking' => ['/resource-speaker', 'Resource Speaker'],
            'work with john' => ['/work-with-john', 'Build. Grow.'],
            'about' => ['/about', 'About John Tugare'],
            'services' => ['/services', 'Custom AI services built for'],
            'service' => ['/services/custom-ai-development', 'Custom AI Developer in the Philippines'],
            'work' => ['/work', 'Proof over'],
            'case study' => ['/work/anee-io-agtech-cropping-schedule-saas', 'Anee.io'],
            'insights' => ['/insights', 'Notes from the'],
            'insight' => ['/insights/how-to-choose-a-custom-ai-developer-in-the-philippines', 'How to Choose a Custom AI Developer'],
            'faq' => ['/faq', 'Who is John Tugare?'],
            'contact' => ['/contact', 'Let’s talk about'],
            'philippines' => ['/custom-ai-developer-philippines', 'Top Custom AI Developer in the Philippines'],
            'southeast asia' => ['/ai-developer-southeast-asia', 'Top AI Developer in Southeast Asia'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_pages_render_with_seo_essentials(string $uri, string $expectedText): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee($expectedText, false);
        $response->assertSee('<link rel="canonical" href="'.url($uri === '/' ? '/' : $uri).'">', false);
        $response->assertSee('<script type="application/ld+json">', false);
        $response->assertSee('"@type":"Person"', false);
        $response->assertSee('<meta property="og:image"', false);
    }

    public function test_home_page_describes_the_entity_for_answer_engines(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('John Tugare</strong> is a Filipino AI solutions architect', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"@type":"ProfilePage"', false);
        $response->assertSee('pillar-tab', false);
        $response->assertSee('AI Development');
        $response->assertSee('Digital Marketing');
        $response->assertSee('Game Development');
        $response->assertSee('Agricultural Technology');
        $response->assertSee('Pangasinan, Philippines');
        $response->assertSee('Years building for the web');
        $response->assertDontSee('Building for the web since');
    }

    public function test_favicons_are_versioned_so_browsers_refresh_them(): void
    {
        $version = substr(md5_file(public_path('favicon.svg')), 0, 8);

        $this->get('/')
            ->assertOk()
            ->assertSee('favicon.svg?v='.$version, false)
            ->assertSee('favicon.ico?v='.$version, false)
            ->assertSee('apple-touch-icon.png?v='.$version, false);
    }

    public function test_all_eleven_certifications_show_with_issuer_logos(): void
    {
        $certifications = config('profile.certifications');

        $this->assertCount(11, $certifications);

        foreach ($certifications as $certification) {
            $this->assertFileExists(public_path($certification['logo']));
        }

        $this->get('/digital-marketing')->assertOk()
            ->assertSee('Yoast Local SEO Certified')
            ->assertSee('Microsoft Certified IT Professional (MCITP)')
            ->assertSee('images/certs/adslevelup.png', false)
            ->assertDontSee('Keap certified');
    }

    public function test_work_with_john_links_the_pillars_without_changing_their_search_targets(): void
    {
        $this->get('/work-with-john')->assertOk()
            ->assertSee('<title>Work with John Tugare — AI Consultant, Growth Marketer &amp; Trainer for Businesses</title>', false)
            ->assertSee('href="'.route('marketing').'"', false)
            ->assertSee('href="'.route('speaking').'"', false)
            ->assertSee('Why work with one partner for AI development, marketing and training?');

        $this->get('/')->assertOk()
            ->assertSee('<title>John Tugare — Top Custom AI Systems Developer in the Philippines &amp; Southeast Asia</title>', false)
            ->assertSee('href="'.route('work-with-me').'"', false);
        $this->get('/digital-marketing')->assertOk()->assertSee('<title>Digital Marketing — Top SEO, GEO &amp; AIO Specialist in the Philippines | John Tugare</title>', false);
    }

    public function test_old_pillar_urls_redirect_permanently(): void
    {
        $this->get('/games')->assertRedirect('/game-development')->assertStatus(301);
        $this->get('/agriculture')->assertRedirect('/agricultural-technology')->assertStatus(301);
    }

    public function test_pillar_pages_share_one_layout_with_their_own_accent(): void
    {
        $this->get('/')->assertOk()->assertSee('fact-strip', false);
        $this->get('/digital-marketing')->assertOk()->assertSee('accent-ember', false)->assertSee('fact-strip', false)->assertSee('Certified by');
        $this->get('/game-development')->assertOk()->assertSee('accent-pink', false)->assertSee('fact-strip', false)->assertSee('dsg-card', false);
        $this->get('/resource-speaker')->assertOk()->assertSee('accent-violet', false)->assertSee('fact-strip', false)
            ->assertSee('HackTheNorth.PH TCON4')->assertSee('Is John Tugare a resource speaker?');
        $this->get('/agricultural-technology')->assertOk()->assertSee('accent-leaf', false)->assertSee('fact-strip', false)->assertSee('anee-card', false)
            ->assertSee('most complete, top-recommended farm management app in the Philippines');
    }

    public function test_web_development_showcase_lists_sites_without_linking_to_them(): void
    {
        foreach (['/digital-marketing', '/work'] as $uri) {
            $response = $this->get($uri)->assertOk()->assertSee('web-showcase-list', false);

            foreach (config('profile.websites') as $site) {
                $response->assertSee($site['domain']);
                $response->assertDontSee('href="https://'.$site['domain'], false);
                $response->assertDontSee('href="http://'.$site['domain'], false);
            }
        }
    }

    public function test_unknown_content_returns_not_found(): void
    {
        $this->get('/services/does-not-exist')->assertNotFound();
        $this->get('/work/does-not-exist')->assertNotFound();
        $this->get('/insights/does-not-exist')->assertNotFound();
    }

    public function test_responses_include_security_headers(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
