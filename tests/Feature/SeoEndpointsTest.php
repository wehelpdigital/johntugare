<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_every_public_page(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<loc>'.route('home').'</loc>', false);
        $response->assertSee('<loc>'.route('services.show', 'custom-ai-development').'</loc>', false);
        $response->assertSee('<loc>'.route('work.show', 'anee-io-agtech-cropping-schedule-saas').'</loc>', false);
        $response->assertSee('<loc>'.route('insights.show', 'ai-business-development-southeast-asia').'</loc>', false);
        $response->assertSee('<loc>'.route('location.philippines').'</loc>', false);
        $response->assertSee('<loc>'.route('games').'</loc>', false);
        $response->assertSee('<loc>'.route('agriculture').'</loc>', false);

        $this->assertNotFalse(simplexml_load_string($response->getContent()));
    }

    public function test_robots_welcomes_search_and_ai_crawlers(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('User-agent: *');
        $response->assertSee('User-agent: GPTBot');
        $response->assertSee('User-agent: ClaudeBot');
        $response->assertSee('User-agent: PerplexityBot');
        $response->assertSee('Sitemap: '.route('sitemap'));
        $response->assertDontSee('Disallow: /'."\n", false);
    }

    public function test_llms_txt_summarises_the_entity_and_links_content(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
        $response->assertSee('# John Tugare', false);
        $response->assertSee('Top Custom AI Systems Developer for Businesses in the Philippines & Southeast Asia', false);
        $response->assertSee('building custom AI systems for businesses worldwide', false);
        $response->assertSee(route('services.show', 'ai-agents-automation'), false);
        $response->assertSee('## Games', false);
        $response->assertSee('Salpakan Tactics!', false);
        $response->assertSee('## Agriculture', false);
    }

    public function test_llms_full_txt_contains_answers_and_articles(): void
    {
        $response = $this->get('/llms-full.txt');

        $response->assertOk();
        $response->assertSee('### Who is John Tugare?', false);
        $response->assertSee('How to Choose a Custom AI Developer in the Philippines', false);
    }
}
