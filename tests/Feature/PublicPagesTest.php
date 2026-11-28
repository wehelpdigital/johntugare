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
            'home' => ['/', 'Top AI Developer &amp; SEO, GEO, AIO Specialist in the Philippines'],
            'seo service' => ['/services/seo-geo-aio', 'Top SEO, GEO &amp; AIO Specialist in the Philippines'],
            'seo insight' => ['/insights/seo-geo-aio-philippines', 'SEO vs GEO vs AIO'],
            'games' => ['/games', 'Salpakan Tactics!'],
            'agriculture' => ['/agriculture', 'Anee.io'],
            'about' => ['/about', 'About John Tugare'],
            'services' => ['/services', 'Custom AI services built for'],
            'service' => ['/services/custom-ai-development', 'Custom AI Developer in the Philippines'],
            'work' => ['/work', 'Proof over'],
            'case study' => ['/work/anee-io-agtech-cropping-schedule-saas', 'Anee.io'],
            'insights' => ['/insights', 'Notes from the'],
            'insight' => ['/insights/how-to-choose-a-custom-ai-developer-in-the-philippines', 'How to Choose a Custom AI Developer'],
            'faq' => ['/faq', 'Who is John Tugare?'],
            'contact' => ['/contact', 'DM me,'],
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
        $response->assertSee('"@type":"VideoGame"', false);
        $response->assertSee('Dragon Scale Games');
        $response->assertSee('Anee.io');
        $response->assertSee('dsg-card', false);
        $response->assertSee('anee-card', false);
        $response->assertSee('Pangasinan, Philippines');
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
